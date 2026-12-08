# Deploy (toolbit.vip)

Push to `main` → **CI** (`.github/workflows/ci.yml`) → on success **Deploy** (`.github/workflows/deploy.yml`). Deploy can also be run by hand (Actions → Deploy → Run workflow). If `DEPLOY_HOST` is not set, Deploy skips cleanly.

Vendor (`--no-dev`) and Vite assets are built in GitHub Actions and rsynced; the server needs no Composer or Node.

## Server requirements
- Ubuntu 22.04/24.04, Nginx, MySQL 8
- PHP 8.4+ FPM + CLI with: `mbstring intl pdo_mysql gd zip bcmath xml curl fileinfo opcache`
- `rsync` installed

```bash
sudo apt install nginx mysql-server rsync php8.4-fpm php8.4-cli php8.4-mysql php8.4-mbstring \
  php8.4-intl php8.4-gd php8.4-zip php8.4-bcmath php8.4-xml php8.4-curl php8.4-opcache
```

## Layout (`DEPLOY_PATH`, e.g. `/var/www/toolbit`)
```
releases/<git-sha>/      # one per deploy, last 5 kept
shared/.env              # production env (never in git)
shared/storage/          # logs, sessions, cache, uploads (persists across releases)
current -> releases/<sha>  # atomic symlink, Nginx points here
.previous_release        # used for automatic rollback
```

## One-time setup
```bash
sudo adduser --disabled-password deploy
sudo usermod -aG www-data deploy
sudo mkdir -p /var/www/toolbit/shared/storage
sudo chown -R deploy:www-data /var/www/toolbit
sudo chmod -R 775 /var/www/toolbit/shared/storage
# create shared/.env from .env.example: APP_ENV=production, APP_DEBUG=false,
# APP_URL=https://toolbit.vip, DB_* credentials, then:
sudo -u deploy nano /var/www/toolbit/shared/.env      # set APP_KEY via: php -r "echo 'base64:'.base64_encode(random_bytes(32)).PHP_EOL;"
chmod 640 /var/www/toolbit/shared/.env
```
PHP-FPM pool should run as `www-data` (group can read `.env`, write storage).

### Allow FPM reload without password
`/etc/sudoers.d/deploy-fpm` (edit with `sudo visudo -f`):
```
deploy ALL=(root) NOPASSWD: /usr/bin/systemctl reload php8.4-fpm
```
Different PHP version or command → set secret `DEPLOY_RELOAD_CMD`.

### SSH key
On your machine:
```bash
ssh-keygen -t ed25519 -f toolbit_deploy -C "github-deploy" -N ""
ssh-copy-id -i toolbit_deploy.pub deploy@SERVER      # or append to ~deploy/.ssh/authorized_keys
ssh-keyscan -p 22 SERVER                              # output → DEPLOY_KNOWN_HOSTS
```
Private key `toolbit_deploy` → `DEPLOY_SSH_KEY`, then delete the local copy if not needed.

## GitHub secrets (Settings → Secrets and variables → Actions)
| Secret | Required | Example / notes |
|---|---|---|
| `DEPLOY_HOST` | yes (empty = deploy disabled) | `203.0.113.10` |
| `DEPLOY_USER` | yes | `deploy` |
| `DEPLOY_SSH_KEY` | yes | private ed25519 key, full text |
| `DEPLOY_PATH` | yes | `/var/www/toolbit` |
| `DEPLOY_PORT` | no | default `22` |
| `DEPLOY_URL` | yes | `https://toolbit.vip/up` (health check, expects 2xx/3xx) |
| `DEPLOY_KNOWN_HOSTS` | yes | output of `ssh-keyscan` |
| `DEPLOY_RELOAD_CMD` | no | default `sudo /usr/bin/systemctl reload php8.4-fpm` |

The workflow uses a GitHub Environment named `production` (add protection rules there if wanted).

## Nginx
`/etc/nginx/sites-available/toolbit`:
```nginx
server {
    listen 80;
    listen 443 ssl http2;
    server_name toolbit.vip www.toolbit.vip;
    root /var/www/toolbit/current/public;
    index index.php;

    ssl_certificate     /etc/ssl/cloudflare/toolbit.pem;   # Cloudflare Origin Certificate
    ssl_certificate_key /etc/ssl/cloudflare/toolbit.key;

    client_max_body_size 25m;
    add_header X-Content-Type-Options nosniff;
    add_header X-Frame-Options SAMEORIGIN;
    add_header Referrer-Policy strict-origin-when-cross-origin;

    location / { try_files $uri $uri/ /index.php?$query_string; }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_param DOCUMENT_ROOT $realpath_root;
    }

    location ~* \.(css|js|woff2|svg|png|jpg|webp|ico)$ { expires 30d; access_log off; }
    location ~ /\.(?!well-known) { deny all; }
}
```
`$realpath_root` matters: it resolves the `current` symlink so OPcache picks up each new release.
`sudo ln -s /etc/nginx/sites-available/toolbit /etc/nginx/sites-enabled/ && sudo nginx -t && sudo systemctl reload nginx`

## Cloudflare
- DNS: `A` records for `toolbit.vip` and `www` → server IP, **proxied** (orange cloud).
- SSL/TLS mode: **Full (strict)**. Create an Origin Certificate (SSL/TLS → Origin Server), install at the paths above.
- Enable "Always Use HTTPS". Don't cache HTML until pages are stable; static assets are hashed by Vite and safe to cache.
- Optional: restrict ports 80/443 to Cloudflare IP ranges (ufw) so origin isn't hit directly.
- Laravel behind the proxy: trust proxies (`bootstrap/app.php` → `$middleware->trustProxies(at: '*')`) so HTTPS URLs and client IPs (rate limiting) are correct.

## Rollback
- Automatic: if the health check fails, `current` is switched back to the previous release and FPM reloaded.
- Manual: `ln -sfn /var/www/toolbit/releases/<sha> /var/www/toolbit/current.tmp && mv -Tf /var/www/toolbit/current.tmp /var/www/toolbit/current` then reload FPM.
- Migrations are **not** rolled back automatically. Keep migrations additive/backward-compatible.
