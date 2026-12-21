<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Artisan;
use Throwable;

/**
 * Post-deploy steps for hosts without shell access (cPanel + FTP deploy).
 * Called once by the Deploy workflow after the upload; 404s unless the token matches.
 */
class DeployHookController extends Controller
{
    private const COMMANDS = [
        'optimize:clear' => [],
        'migrate' => ['--force' => true],
        'db:seed' => ['--class' => 'CategorySeeder', '--force' => true],
        'tools:sync' => [],
        'blog:sync' => [],
        'config:cache' => [],
        'route:cache' => [],
        'view:cache' => [],
    ];

    public function __invoke(Request $request): Response
    {
        $token = (string) config('app.deploy_hook_token');
        $given = (string) $request->header('X-Deploy-Token', '');

        abort_if($token === '' || ! hash_equals($token, $given), 404);

        @set_time_limit(300);
        $log = [];

        foreach (self::COMMANDS as $command => $args) {
            try {
                $code = Artisan::call($command, $args);
                $log[] = "[{$code}] {$command}\n".trim(Artisan::output());
                if ($code !== 0) {
                    return response(implode("\n\n", $log), 500)->header('Content-Type', 'text/plain');
                }
            } catch (Throwable $e) {
                $log[] = "[error] {$command}: ".$e->getMessage();

                return response(implode("\n\n", $log), 500)->header('Content-Type', 'text/plain');
            }
        }

        return response(implode("\n\n", $log), 200)->header('Content-Type', 'text/plain');
    }
}
