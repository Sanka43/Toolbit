<?php

namespace App\Core;

/**
 * The one place that maps a release asset filename to a platform.
 * Used by the download card so the browser can put the asset for the visitor's OS first.
 */
final class AssetPlatform
{
    /** Extension (lower-case, without dot) => platform. Longer, multi-part extensions are checked first. */
    public const EXTENSIONS = [
        'apk' => 'android', 'aab' => 'android', 'xapk' => 'android', 'apks' => 'android',
        'exe' => 'windows', 'msi' => 'windows', 'msix' => 'windows', 'appx' => 'windows',
        'dmg' => 'macos', 'pkg' => 'macos',
        'appimage' => 'linux', 'deb' => 'linux', 'rpm' => 'linux', 'flatpak' => 'linux', 'snap' => 'linux',
        'ipa' => 'ios',
    ];

    /** Platform for an asset filename or URL, or null when the extension says nothing (zip, tar.gz, ...). */
    public static function fromFilename(?string $name): ?string
    {
        if ($name === null || $name === '') {
            return null;
        }
        $path = parse_url($name, PHP_URL_PATH) ?: $name;
        $ext = strtolower(pathinfo(rawurldecode($path), PATHINFO_EXTENSION));

        return self::EXTENSIONS[$ext] ?? null;
    }

    /**
     * Platform of one manifest download: the filename wins when it is specific, otherwise the declared platform.
     *
     * @param  array{platform?: string, file?: string|null, url?: string|null}  $download
     */
    public static function forDownload(array $download): ?string
    {
        return self::fromFilename($download['file'] ?? null)
            ?? self::fromFilename($download['url'] ?? null)
            ?? ($download['platform'] ?? null);
    }
}
