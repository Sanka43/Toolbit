<?php

use App\Core\AssetPlatform;

it('maps asset filenames to platforms', function (string $file, ?string $platform) {
    expect(AssetPlatform::fromFilename($file))->toBe($platform);
})->with([
    ['app-universal.apk', 'android'],
    ['Setup-1.2.exe', 'windows'],
    ['tool_x64.MSI', 'windows'],
    ['Tool-1.0.dmg', 'macos'],
    ['tool.pkg', 'macos'],
    ['Tool-1.0-x86_64.AppImage', 'linux'],
    ['tool_1.0_amd64.deb', 'linux'],
    ['tool-1.0.x86_64.rpm', 'linux'],
    ['App.ipa', 'ios'],
    ['https://github.com/o/r/releases/download/v1/termux-app_v0.118.3%2Bgithub-debug_universal.apk', 'android'],
    ['source.zip', null],
    ['tool.tar.gz', null],
    ['', null],
]);

it('falls back to the declared platform when the filename is not specific', function () {
    expect(AssetPlatform::forDownload(['platform' => 'linux', 'file' => 'tool-linux.tar.gz', 'url' => 'https://github.com/o/r/a.tar.gz']))->toBe('linux')
        ->and(AssetPlatform::forDownload(['platform' => 'windows', 'file' => 'app.zip', 'url' => 'https://github.com/o/r/app.apk']))->toBe('android')
        ->and(AssetPlatform::forDownload(['platform' => 'macos', 'file' => 'App.dmg']))->toBe('macos');
});
