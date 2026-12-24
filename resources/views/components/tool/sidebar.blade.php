{{-- Tool sidebar: guides navigation + details. Shared by the tool page and its supporting pages. --}}
@props(['tool', 'pages' => [], 'current' => 'index'])
@php
    $platformNames = ['windows' => 'Windows', 'macos' => 'macOS', 'linux' => 'Linux', 'android' => 'Android', 'ios' => 'iOS', 'web' => 'Web'];
    $platforms = collect($tool->platforms ?? [])->filter(fn ($p) => isset($platformNames[$p]));
    $license = in_array($tool->license, [null, '', 'NOASSERTION'], true) ? null : $tool->license;
    $repoName = \Illuminate\Support\Str::after($tool->repo_url, 'https://github.com/');
    $labels = ['how-to-install' => 'How to install '.$tool->name, 'changelog' => 'Changelog', 'download' => 'Download'];
    $links = [['slug' => 'index', 'label' => 'Overview', 'url' => url('/'.$tool->slug)]];
    foreach ($pages as $p) {
        $links[] = ['slug' => $p, 'label' => $labels[$p] ?? \Illuminate\Support\Str::headline($p), 'url' => url('/'.$tool->slug.'/'.$p)];
    }
    $row = 'flex min-h-11 items-center justify-between gap-3 rounded-lg px-3 py-2 text-sm leading-5 font-medium focus-ring';
    $link = 'rounded text-primary-ink underline underline-offset-2 hover:no-underline focus-ring';
@endphp
<aside class="flex min-w-0 flex-col gap-4 lg:sticky lg:top-24" aria-label="{{ $tool->name }} guides and details">
    <x-tool.panel title="Documentation & guides" small>
        <nav aria-label="{{ $tool->name }} pages" class="flex flex-col gap-1">
            @foreach ($links as $l)
                <a href="{{ $l['url'] }}" @if ($l['slug'] === $current) aria-current="page" @endif
                   @class([$row, 'bg-primary-soft text-primary-ink' => $l['slug'] === $current, 'text-ink hover:bg-bg-subtle' => $l['slug'] !== $current])>
                    <span class="min-w-0 break-words">{{ $l['label'] }}</span><x-icons.arrow-right class="size-4 shrink-0" />
                </a>
            @endforeach
            <a href="{{ rtrim($tool->repo_url, '/') }}/releases" rel="nofollow noopener" class="{{ $row }} text-ink hover:bg-bg-subtle">
                <span>All releases on GitHub</span><x-icons.external-link class="size-4 shrink-0" />
            </a>
        </nav>
    </x-tool.panel>
    <x-tool.panel title="Details" small>
        <dl class="grid grid-cols-[auto_minmax(0,1fr)] gap-x-5 gap-y-2 text-sm leading-[22px] [&_dd]:break-words [&_dt]:text-ink-muted">
            @if ($tool->version)<dt>Version</dt><dd class="font-mono">{{ $tool->version }}</dd>@endif
            @if ($platforms->isNotEmpty())<dt>Platforms</dt><dd>{{ $platforms->map(fn ($p) => $platformNames[$p])->join(', ') }}</dd>@endif
            @if ($license)<dt>License</dt><dd><a href="{{ $tool->repo_url }}/blob/HEAD/{{ $tool->license_file ?: 'LICENSE' }}" rel="nofollow noopener" class="{{ $link }}">{{ $license }}</a></dd>@endif
            <dt>Source</dt><dd><a href="{{ $tool->repo_url }}" rel="nofollow noopener" class="{{ $link }}">{{ $repoName }}</a></dd>
            @if ($tool->homepage_url)<dt>Website</dt><dd><a href="{{ $tool->homepage_url }}" rel="nofollow noopener" target="_blank" class="{{ $link }}">{{ parse_url($tool->homepage_url, PHP_URL_HOST) }}</a></dd>@endif
            <dt>Category</dt><dd><a href="{{ url('/'.$tool->category->slug) }}" class="{{ $link }}">{{ $tool->category->name }}</a></dd>
        </dl>
    </x-tool.panel>
</aside>
