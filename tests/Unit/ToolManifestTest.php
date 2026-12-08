<?php

use App\Core\ToolManifest;

function manifest(array $override = []): array
{
    return array_replace([
        'name' => 'Demo',
        'slug' => 'demo',
        'category' => 'games',
        'status' => 'draft',
        'repo' => 'Some-Owner/demo.app',
        'description' => 'A demo tool.',
        'download' => ['fallback' => 'https://github.com/Some-Owner/demo.app/releases/latest'],
        'downloads' => [[
            'platform' => 'windows', 'label' => 'Windows installer', 'file' => 'Demo.exe',
            'url' => 'https://github.com/some-owner/demo.app/releases/download/v1/Demo.exe', 'size_bytes' => 10,
        ]],
    ], $override);
}

it('accepts a valid manifest from any owner', function () {
    expect(ToolManifest::errors(manifest(), 'demo', ['games']))->toBe([]);
});

it('reports a missing required field', function () {
    $m = manifest();
    unset($m['repo']);
    expect(ToolManifest::errors($m, 'demo'))->toContain('repo is required and must be a non-empty string');
});

it('rejects a host that is not allow-listed', function () {
    $errors = ToolManifest::errors(manifest(['downloads' => [[
        'platform' => 'linux', 'label' => 'Linux', 'file' => 'a.deb', 'url' => 'https://evil.example/a.deb',
    ]]]), 'demo');
    expect(implode(';', $errors))->toContain('host "evil.example" is not allowed');
});

it('rejects http links', function () {
    $errors = ToolManifest::errors(manifest(['download' => ['fallback' => 'http://github.com/Some-Owner/demo.app/releases']]), 'demo');
    expect(implode(';', $errors))->toContain('must be an https:// URL');
});

it('rejects a github link to another repo', function () {
    $errors = ToolManifest::errors(manifest(['download' => ['fallback' => 'https://github.com/Some-Owner/demo.app-evil/releases']]), 'demo');
    expect(implode(';', $errors))->toContain('must point inside https://github.com/Some-Owner/demo.app/');
});

it('rejects a slug that differs from the folder', function () {
    expect(implode(';', ToolManifest::errors(manifest(), 'other')))->toContain('must equal the folder name');
});

it('rejects an unknown category, bad repo and duplicate platform', function () {
    $d = manifest()['downloads'][0];
    $errors = implode(';', ToolManifest::errors(manifest(['repo' => '-bad/x', 'downloads' => [$d, $d]]), 'demo', ['text-tools']));
    expect($errors)->toContain('does not exist')->toContain('owner/repo')->toContain('listed twice');
});
