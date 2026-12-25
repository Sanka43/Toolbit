{{-- Download card: platform switcher, one main button per build. No ads anywhere near it (rule 8). --}}
@props(['tool'])
@php
    $platformNames = ['windows' => 'Windows', 'macos' => 'macOS', 'linux' => 'Linux', 'android' => 'Android', 'ios' => 'iOS', 'web' => 'Web'];
    $downloads = collect($tool->downloads ?? [])->filter(fn ($d) => ! empty($d['url']))->values()
        ->map(fn ($d) => $d + ['os' => \App\Core\AssetPlatform::forDownload($d)]);
    $perPlatform = $downloads->countBy('platform');
    $name = fn ($d) => $platformNames[$d['platform']] ?? $d['label'];
    $size = fn ($bytes) => $bytes ? \Illuminate\Support\Number::fileSize((int) $bytes, 1) : null;
    $webUrl = in_array('web', $tool->platforms ?? [], true) ? $tool->homepage_url : null;
    $repoName = \Illuminate\Support\Str::after($tool->repo_url, 'https://github.com/');
    $releasesUrl = rtrim($tool->repo_url, '/').'/releases';
    $primary = 'flex min-h-12 w-full items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2 text-center text-base leading-6 font-semibold text-white transition-colors duration-150 hover:bg-primary-dark motion-reduce:transition-none focus-ring dark:text-[#0b1220] dark:hover:bg-[#60a5fa]';
    $secondary = 'flex min-h-11 w-full items-center justify-center gap-2 rounded-lg border border-line-strong px-4 py-2 text-sm font-semibold text-ink hover:bg-bg-subtle focus-ring';
@endphp
<div id="download" class="flex min-w-0 scroll-mt-24 flex-col gap-4 rounded-2xl border border-line bg-surface p-4 sm:p-6"
     x-data="{ cur: 0, mine: -1 }"
     x-init="const ud = (navigator.userAgentData && navigator.userAgentData.platform) || ''; const ua = ud + ' ' + navigator.userAgent;
             const os = {{ Js::from($downloads->pluck('os')) }};
             const guess = /Android/i.test(ua) ? 'android' : /iPhone|iPad|iPod/i.test(ua) ? 'ios' : /Windows/i.test(ua) ? 'windows' : /mac ?OS|Mac OS X|Macintosh/i.test(ua) ? 'macos' : /Linux|X11|Chrome ?OS/i.test(ua) ? 'linux' : null;
             mine = os.indexOf(guess); cur = Math.max(0, mine)">
    <div class="flex items-center justify-between gap-3">
        <h2 class="text-lg leading-[26px] font-semibold">{{ $tool->version ? 'Get latest release' : 'Get '.$tool->name }}</h2>
        @if ($tool->version)<span class="min-w-0 truncate font-mono text-xs text-ink-muted tabular-nums">{{ $tool->version }}</span>@endif
    </div>

    @if ($downloads->isNotEmpty())
        @if ($downloads->count() > 1)
            <div role="group" aria-label="Select platform" class="flex flex-wrap gap-2">
                @foreach ($downloads as $i => $d)
                    <button type="button" @click="cur = {{ $i }}" :aria-pressed="(cur === {{ $i }}).toString()" data-os="{{ $d['os'] }}"
                            :style="mine === {{ $i }} ? 'order:-1' : ''"
                            :class="cur === {{ $i }} ? 'bg-primary-soft text-primary-ink' : 'bg-bg-subtle text-ink-muted hover:text-ink'"
                            class="inline-flex min-h-11 items-center gap-1.5 rounded-lg px-3 text-[13px] font-medium focus-ring sm:min-h-9">
                        <x-dynamic-component :component="'icons.platform-'.$d['platform']" class="size-4" />{{ $perPlatform[$d['platform']] > 1 ? $d['label'] : $name($d) }}
                        <span x-show="mine === {{ $i }}" x-cloak class="text-[11px] font-semibold uppercase tracking-wide text-success">· Your system</span>
                    </button>
                @endforeach
            </div>
        @endif
        @foreach ($downloads as $i => $d)
            <div x-show="cur === {{ $i }}" @if (! $loop->first) x-cloak @endif>
                <a href="{{ $d['url'] }}" rel="nofollow noopener" data-platform="{{ $d['platform'] }}" data-os="{{ $d['os'] }}" class="{{ $primary }}">
                    <x-icons.download class="size-5 shrink-0" />Download for {{ $name($d) }}
                </a>
                <div class="mt-3 rounded-lg bg-bg-subtle px-3 py-2">
                    <p class="text-[13px] leading-5 text-ink-muted">{{ $d['label'] }}</p>
                    <p class="flex items-baseline justify-between gap-3 font-mono text-xs leading-5">
                        <span class="min-w-0 break-all">{{ $d['file'] ?? basename(parse_url($d['url'], PHP_URL_PATH)) }}</span>
                        @if ($s = $size($d['size_bytes'] ?? null))<span class="shrink-0 text-ink-muted tabular-nums">{{ $s }}</span>@endif
                    </p>
                </div>
            </div>
        @endforeach
        @if ($downloads->count() > 1)
            <noscript>
                <ul class="flex flex-col gap-2 border-t border-line pt-3 text-sm" aria-label="All downloads">
                    @foreach ($downloads->slice(1) as $d)
                        <li><a href="{{ $d['url'] }}" rel="nofollow noopener" data-platform="{{ $d['platform'] }}" class="font-medium text-primary-ink hover:underline">Download for {{ $name($d) }}</a> <span class="text-ink-muted">({{ $d['label'] }})</span></li>
                    @endforeach
                </ul>
            </noscript>
        @endif
    @elseif (! $webUrl && $tool->version)
        <a href="{{ $releasesUrl }}" rel="nofollow noopener" class="{{ $primary }}">Download from GitHub <x-icons.external-link class="size-4" /></a>
    @elseif (! $webUrl)
        <a href="{{ $tool->repo_url }}" rel="nofollow noopener" class="{{ $primary }}">View on GitHub <x-icons.external-link class="size-4" /></a>
    @endif

    @if ($webUrl)
        <a href="{{ $webUrl }}" target="_blank" rel="noopener" data-platform="web" class="{{ $downloads->isEmpty() ? $primary : $secondary }}">
            <x-icons.globe class="size-5" />{{ $downloads->isEmpty() ? 'Open web version' : 'Play in browser' }}<span class="sr-only"> (opens in a new tab)</span>
        </a>
    @endif

    <div class="border-t border-line pt-2">
        <a href="{{ $releasesUrl }}" rel="nofollow noopener" class="inline-flex min-h-11 items-center gap-1.5 rounded text-sm font-medium text-primary-ink hover:underline focus-ring">View all releases on GitHub <x-icons.external-link class="size-4" /></a>
        <p class="flex items-start gap-1.5 text-[13px] leading-5 text-ink-muted">
            <x-icons.shield-check class="mt-0.5 size-4 shrink-0 text-success" />
            <span class="min-w-0 break-words">Downloads come directly from github.com/{{ $repoName }}.</span>
        </p>
    </div>
</div>
