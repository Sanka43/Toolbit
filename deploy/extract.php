<?php

// One-shot release extractor. Uploaded next to index.php by the deploy
// workflow, called once with the deploy token, then deletes itself.
// Standalone on purpose: it must work before Laravel exists on the server.

declare(strict_types=1);

$root = dirname(__DIR__);
$zipPath = $root.'/release.zip';

function deny(): never
{
    http_response_code(404);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    deny();
}

$env = @file_get_contents($root.'/.env');
if ($env === false || ! preg_match('/^DEPLOY_HOOK_TOKEN=(\S{32,})\s*$/m', $env, $m)) {
    deny();
}

$given = (string) ($_SERVER['HTTP_X_DEPLOY_TOKEN'] ?? '');
if (! hash_equals(trim($m[1], "\"'"), $given)) {
    deny();
}

header('Content-Type: text/plain');
@set_time_limit(600);

if (! is_file($zipPath)) {
    http_response_code(500);
    exit("release.zip not found\n");
}

$zip = new ZipArchive;
if ($zip->open($zipPath) !== true) {
    http_response_code(500);
    exit("cannot open release.zip\n");
}

if (! $zip->extractTo($root)) {
    $zip->close();
    http_response_code(500);
    exit("extract failed\n");
}

$count = $zip->numFiles;
$zip->close();
@unlink($zipPath);

foreach (glob($root.'/bootstrap/cache/*.php') ?: [] as $cached) {
    @unlink($cached);
}

foreach (['storage/framework/cache/data', 'storage/framework/sessions', 'storage/framework/views', 'storage/logs', 'bootstrap/cache'] as $dir) {
    if (! is_dir($root.'/'.$dir)) {
        @mkdir($root.'/'.$dir, 0755, true);
    }
}

if (function_exists('opcache_reset')) {
    @opcache_reset();
}

@unlink(__FILE__);

echo "extracted {$count} entries\n";
