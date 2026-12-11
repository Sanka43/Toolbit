{{-- Default tool page (docs/design/tool-page.md). A tool may override with tools/<slug>.blade.php. --}}
@php
    use Illuminate\Support\Facades\Vite;
    use Illuminate\Support\Number;

    $platformNames = ['windows' => 'Windows', 'macos' => 'macOS', 'linux' => 'Linux', 'android' => 'Android', 'ios' => 'iOS', 'web' => 'Web'];
    $platformIcon = fn (string $p) => $p === 'web' ? 'icons.globe' : "icons.platform-{$p}";
    $size = fn ($bytes) => $bytes ? Number::fileSize((int) $bytes, 1) : null;

    $downloads = collect($tool->downloads ?? [])->filter(fn ($d) => ! empty($d['url']))->values();
    $platforms = collect($tool->platforms ?? [])->filter(fn ($p) => isset($platformNames[$p]))->values();
    $webUrl = $platforms->contains('web') ? $tool->homepage_url : null;
    $hasRelease = (bool) $tool->version;
    $repoUrl = $tool->repo_url;
    $repoName = \Illuminate\Support\Str::after($repoUrl, 'https://github.com/');
    $releasesUrl = rtrim($repoUrl, '/').'/releases';
    $releaseUrl = $hasRelease ? $releasesUrl.'/tag/'.rawurlencode($tool->version) : null;
    $license = in_array($tool->license, [null, '', 'NOASSERTION'], true) ? null : $tool->license;

    $screenshots = collect($tool->screenshots ?? [])
        ->filter(fn ($s) => ! empty($s['alt']) && is_file(base_path("tools/{$tool->slug}/screenshots/{$s['file']}")))
        ->map(function ($s) use ($tool) {
            $path = base_path("tools/{$tool->slug}/screenshots/{$s['file']}");
            [$w, $h] = @getimagesize($path) ?: [1280, 720];

            return ['src' => Vite::asset("tools/{$tool->slug}/screenshots/{$s['file']}"), 'alt' => $s['alt'], 'w' => $w, 'h' => $h, 'portrait' => $h > $w];
        })->values();

    $features = collect($tool->features ?? [])->map(function ($f) {
        // "Title: text" — split on the last ": " before the sentence so titles like "Tap Away: Arrow Game" survive.
        $pos = strrpos(\Illuminate\Support\Str::before($f, '.'), ': ');

        return $pos === false ? ['title' => $f, 'text' => null] : ['title' => substr($f, 0, $pos), 'text' => ucfirst(substr($f, $pos + 2))];
    });

    $pageLabels = ['how-to-install' => 'How to install', 'changelog' => 'Changelog', 'download' => 'Download'];
    $released = $tool->released_at;
@endphp
<x-layouts.app
    :title="($page['title'] ?? $tool->name).' | Toolbit'"
    :description="$page['description'] ?? $tool->description"
    :canonical="url('/'.$tool->slug)"
    :breadcrumbs="[['label' => 'Home', 'url' => url('/')], ['label' => $tool->category->name, 'url' => url('/'.$tool->category->slug)], ['label' => $tool->name]]">
    @php
        $sd = app(\App\Core\StructuredData::class);
        $faq = isset($page['html']) ? $sd->faqPage($page['html']) : null;
    @endphp
    <x-slot:head>
        <script type="application/ld+json">{!! \App\Core\StructuredData::encode($sd->softwareApplication($tool, url('/'.$tool->slug))) !!}</script>
        @if ($faq)
            <script type="application/ld+json">{!! \App\Core\StructuredData::encode($faq) !!}</script>
        @endif
    </x-slot:head>

    {{-- 1. Hero --}}
    <section class="mt-4 border-y border-line bg-bg-subtle py-10 md:py-14">
        <div class="mx-auto grid max-w-6xl grid-cols-[minmax(0,1fr)] items-start gap-8 px-4 sm:px-6 lg:grid-cols-[minmax(0,1fr)_380px] lg:gap-10 lg:px-8">
            <div class="min-w-0">
                <span class="grid size-16 place-items-center rounded-xl bg-primary-soft text-primary">
                    <x-dynamic-component :component="$tool->category->iconComponent()" class="size-8" />
                </span>
                <h1 class="mt-4 text-[28px] leading-[34px] font-bold tracking-tight md:text-4xl md:leading-[44px]">{{ $tool->name }}</h1>
                <p class="mt-2 max-w-xl text-lg text-ink-muted">{{ $tool->description }}</p>
                <div class="mt-4 flex flex-wrap items-center gap-2 text-sm text-ink-muted">
                    @if ($hasRelease)
                        <span class="rounded-full border border-line bg-white px-2.5 py-0.5 font-mono text-ink">{{ $tool->version }}</span>
                    @endif
                    @if ($released)
                        <span>Released <time datetime="{{ $released->toDateString() }}">{{ $released->format('j M Y') }}</time></span>
                    @endif
                    @foreach ($platforms as $p)
                        <span class="inline-flex items-center gap-1 rounded-full border border-line bg-white px-2.5 py-0.5 text-xs font-medium text-ink">
                            <x-dynamic-component :component="$platformIcon($p)" class="size-3.5" />{{ $platformNames[$p] }}
                        </span>
                    @endforeach
                </div>
            </div>

            {{-- Download card: no ads anywhere near it (rule 8). --}}
            <div id="download" class="w-full rounded-xl border border-line bg-white p-5 shadow-sm"
                 x-data="{ detected: null }"
                 x-init="const ua = navigator.userAgent; const plats = {{ Js::from($downloads->pluck('platform')) }};
                         const guess = /Android/i.test(ua) ? 'android' : /iPhone|iPad|iPod/i.test(ua) ? 'ios' : /Windows/i.test(ua) ? 'windows' : /Mac OS X/i.test(ua) ? 'macos' : /Linux|X11/i.test(ua) ? 'linux' : null;
                         detected = plats.includes(guess) ? guess : null">
                <h2 class="sr-only">Download</h2>
                @if ($downloads->isNotEmpty() || $webUrl)
                    <ul class="flex flex-col gap-2">
                        @foreach ($downloads as $d)
                            <li :style="detected === @js($d['platform']) && 'order:-1'">
                                <a href="{{ $d['url'] }}" rel="nofollow noopener" data-platform="{{ $d['platform'] }}"
                                   :class="detected === @js($d['platform']) ? 'h-12 bg-primary text-white border-primary hover:bg-primary-dark font-semibold' : 'h-11 hover:bg-bg-subtle'"
                                   class="flex h-11 items-center justify-between gap-3 rounded-lg border border-line-strong px-3 transition-colors duration-150 motion-reduce:transition-none focus-ring">
                                    <span class="flex min-w-0 items-center gap-2">
                                        <x-dynamic-component :component="$platformIcon($d['platform'])" class="size-5 shrink-0" />
                                        <span class="truncate" x-text="detected === @js($d['platform']) ? @js('Download for '.($platformNames[$d['platform']] ?? $d['label'])) : @js($d['label'])">{{ $d['label'] }}</span>
                                    </span>
                                    <span class="flex shrink-0 items-center gap-2 text-xs" :class="detected === @js($d['platform']) ? 'text-white/90' : 'text-ink-muted'">
                                        @if ($s = $size($d['size_bytes'] ?? null)){{ $s }}@endif
                                        <x-icons.download class="size-4" />
                                    </span>
                                </a>
                                <p x-show="detected === @js($d['platform'])" x-cloak class="mt-1 truncate text-xs text-ink-muted">{{ $d['file'] }}@if ($s = $size($d['size_bytes'] ?? null)) · {{ $s }}@endif</p>
                            </li>
                        @endforeach
                        @if ($webUrl)
                            <li>
                                <a href="{{ $webUrl }}" target="_blank" rel="noopener" data-platform="web"
                                   @class([
                                       'flex items-center justify-between gap-3 rounded-lg px-3 transition-colors duration-150 motion-reduce:transition-none focus-ring',
                                       'h-12 bg-primary font-semibold text-white hover:bg-primary-dark' => $downloads->isEmpty(),
                                       'h-11 border border-line-strong hover:bg-bg-subtle' => $downloads->isNotEmpty(),
                                   ])>
                                    <span class="flex items-center gap-2"><x-icons.globe class="size-5" />{{ $downloads->isEmpty() ? 'Open web version' : 'Play in browser' }}</span>
                                    <x-icons.external-link class="size-4" />
                                    <span class="sr-only">(opens in a new tab)</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                @elseif ($hasRelease)
                    <a href="{{ $releasesUrl }}" rel="nofollow noopener" class="flex h-12 items-center justify-center gap-2 rounded-lg bg-primary font-semibold text-white hover:bg-primary-dark focus-ring">Download from GitHub <x-icons.external-link class="size-4" /></a>
                    <p class="mt-2 text-xs text-ink-muted">Builds are listed on the project's GitHub releases page.</p>
                @else
                    <a href="{{ $repoUrl }}" rel="nofollow noopener" class="flex h-12 items-center justify-center gap-2 rounded-lg bg-primary font-semibold text-white hover:bg-primary-dark focus-ring">View on GitHub <x-icons.external-link class="size-4" /></a>
                @endif

                <div class="mt-4 border-t border-line pt-3">
                    <a href="{{ $releasesUrl }}" rel="nofollow noopener" class="flex min-h-11 items-center justify-center gap-2 rounded-lg text-sm font-semibold text-primary hover:bg-primary-soft focus-ring">
                        <x-icons.github class="size-4" />All releases on GitHub<x-icons.external-link class="size-4" />
                    </a>
                </div>
                <p class="mt-3 text-xs text-ink-muted">Downloads come directly from GitHub.</p>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        {{-- 2. Screenshots --}}
        @if ($screenshots->isNotEmpty())
            <section class="py-12 md:py-16" aria-labelledby="shots-h"
                     x-data="{ i: 0, n: {{ $screenshots->count() }}, opener: null,
                               open(k, el) { this.i = k; this.opener = el; this.$refs.box.showModal() },
                               close() { this.$refs.box.close() },
                               go(d) { this.i = (this.i + d + this.n) % this.n } }">
                <h2 id="shots-h" class="mb-6 text-[22px] leading-7 font-bold md:mb-8 md:text-[28px] md:leading-9">Screenshots</h2>
                <ul class="-mx-4 flex snap-x snap-mandatory gap-3 overflow-x-auto px-4 pb-2 md:mx-0 md:grid md:grid-cols-2 md:gap-4 md:overflow-visible md:px-0 lg:grid-cols-3">
                    @foreach ($screenshots as $k => $shot)
                        <li @class(['w-[85%] shrink-0 snap-start md:w-auto', 'lg:col-span-2 lg:row-span-2' => $loop->first])>
                            <button type="button" @click="open({{ $k }}, $el)" class="relative block w-full overflow-hidden rounded-xl border border-line bg-bg-subtle focus-ring">
                                <img src="{{ $shot['src'] }}" alt="{{ $shot['alt'] }}" width="{{ $shot['w'] }}" height="{{ $shot['h'] }}"
                                     @if (! $loop->first) loading="lazy" @endif decoding="async"
                                     @class(['h-auto w-full', 'mx-auto max-w-[240px]' => $shot['portrait']])>
                                <span class="sr-only">Open larger view</span>
                            </button>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-3 text-xs text-ink-muted">
                    Screenshots &copy; 2026 rajpoot-8047, from the
                    <a href="{{ $repoUrl }}" rel="nofollow noopener" class="underline underline-offset-2 hover:text-primary">{{ $repoName }}</a>
                    repository, used under its MIT showcase licence
                    (<a href="{{ $repoUrl }}/blob/main/LICENSE" rel="nofollow noopener" class="underline underline-offset-2 hover:text-primary">licence text</a>).
                </p>

                <dialog x-ref="box" @close="opener && opener.focus()" @click.self="close()"
                        class="m-0 h-full max-h-none w-full max-w-none bg-ink/90 p-4 backdrop:bg-ink/60" aria-label="Screenshot viewer">
                    <div class="flex h-full flex-col items-center justify-center gap-4" @keydown.left="go(-1)" @keydown.right="go(1)">
                        @foreach ($screenshots as $k => $shot)
                            <img x-show="i === {{ $k }}" x-cloak src="{{ $shot['src'] }}" alt="{{ $shot['alt'] }}" width="{{ $shot['w'] }}" height="{{ $shot['h'] }}" loading="lazy" class="h-auto max-h-[85vh] w-auto max-w-full rounded-lg">
                        @endforeach
                        <div class="flex items-center gap-3 text-white">
                            <button type="button" @click="go(-1)" class="grid size-11 place-items-center rounded-full bg-white/10 hover:bg-white/20 focus-ring" aria-label="Previous screenshot"><x-icons.chevron-right class="size-5 rotate-180" /></button>
                            <span class="text-sm" x-text="(i + 1) + ' / ' + n"></span>
                            <button type="button" @click="go(1)" class="grid size-11 place-items-center rounded-full bg-white/10 hover:bg-white/20 focus-ring" aria-label="Next screenshot"><x-icons.chevron-right class="size-5" /></button>
                            <button type="button" @click="close()" class="grid size-11 place-items-center rounded-full bg-white/10 hover:bg-white/20 focus-ring" aria-label="Close"><x-icons.x class="size-5" /></button>
                        </div>
                    </div>
                </dialog>
            </section>
        @endif

        {{-- 3. Features --}}
        @if ($features->isNotEmpty())
            <section class="py-12 md:py-16" aria-labelledby="features-h">
                <h2 id="features-h" class="mb-6 text-[22px] leading-7 font-bold md:mb-8 md:text-[28px] md:leading-9">Features</h2>
                <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($features as $f)
                        <li class="flex gap-3">
                            <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-primary-soft text-primary"><x-icons.check class="size-4" /></span>
                            <span>
                                <span class="block font-semibold">{{ $f['title'] }}</span>
                                @if ($f['text'])<span class="block text-sm text-ink-muted">{{ $f['text'] }}</span>@endif
                            </span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        <div class="mt-12"><x-ad-slot name="content-mid" /></div>

        {{-- 4. Install --}}
        @if ($installSteps)
            <section class="py-12 md:py-16" aria-labelledby="install-h"
                     x-data="{ tab: @js($installSteps[0]['platform']) }"
                     x-init="const ua = navigator.userAgent; const tabs = {{ Js::from(array_column($installSteps, 'platform')) }};
                             const g = /Android/i.test(ua) ? 'android' : /iPhone|iPad|iPod|Mac OS X/i.test(ua) ? 'macos' : /Windows/i.test(ua) ? 'windows' : /Linux|X11/i.test(ua) ? 'linux' : null;
                             if (tabs.includes(g)) tab = g">
                <h2 id="install-h" class="mb-6 text-[22px] leading-7 font-bold md:mb-8 md:text-[28px] md:leading-9">How to install</h2>
                <div role="tablist" aria-label="Platform" class="-mx-4 flex gap-2 overflow-x-auto border-b border-line px-4 md:mx-0 md:px-0">
                    @foreach ($installSteps as $s)
                        <button type="button" role="tab" id="tab-{{ $s['platform'] }}" aria-controls="panel-{{ $s['platform'] }}"
                                :aria-selected="(tab === @js($s['platform'])).toString()" :tabindex="tab === @js($s['platform']) ? 0 : -1"
                                @click="tab = @js($s['platform'])"
                                :class="tab === @js($s['platform']) ? 'border-primary text-primary' : 'border-transparent text-ink-muted hover:text-ink'"
                                class="-mb-px flex min-h-11 shrink-0 items-center gap-2 border-b-2 px-3 text-sm font-semibold whitespace-nowrap focus-ring">
                            <x-dynamic-component :component="$platformIcon($s['platform'])" class="size-4" />{{ $s['label'] }}
                        </button>
                    @endforeach
                </div>
                @foreach ($installSteps as $s)
                    <div role="tabpanel" id="panel-{{ $s['platform'] }}" aria-labelledby="tab-{{ $s['platform'] }}"
                         x-show="tab === @js($s['platform'])" @if (! $loop->first) x-cloak @endif
                         class="prose-content install-steps pt-6">{!! $s['html'] !!}</div>
                @endforeach
                @if (in_array('how-to-install', $pages, true))
                    <a href="{{ url('/'.$tool->slug.'/how-to-install') }}" class="mt-2 inline-flex items-center gap-1 rounded text-sm font-semibold text-primary hover:text-primary-dark focus-ring">Full install guide <x-icons.arrow-right class="size-4" /></a>
                @endif
            </section>
        @endif

        {{-- 5. Release --}}
        @if ($hasRelease)
            <section class="py-12 md:py-16" aria-labelledby="release-h">
                <h2 id="release-h" class="mb-6 text-[22px] leading-7 font-bold md:mb-8 md:text-[28px] md:leading-9">Latest release</h2>
                <div class="rounded-xl border border-line p-5" x-data="{ more: false }">
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-sm">
                        <span class="font-mono text-ink">{{ $tool->version }}</span>
                        @if ($released)<time datetime="{{ $released->toDateString() }}" class="text-ink-muted">{{ $released->format('j M Y') }}</time>@endif
                        <a href="{{ $releaseUrl }}" rel="nofollow noopener" class="inline-flex items-center gap-1 rounded font-semibold text-primary hover:text-primary-dark focus-ring">View release on GitHub <x-icons.external-link class="size-4" /></a>
                    </div>
                    @if ($releaseNotes)
                        <div class="prose-content mt-4 overflow-hidden" :class="more ? '' : 'max-h-64'">{!! $releaseNotes !!}</div>
                        <button type="button" @click="more = !more" class="mt-2 min-h-11 rounded text-sm font-semibold text-primary focus-ring" x-text="more ? 'Show less' : 'Show full notes'">Show full notes</button>
                    @endif
                </div>
            </section>
        @endif

        {{-- 6. About (index.md) --}}
        @if ($page)
            <section class="py-12 md:py-16">
                <div class="prose-content tool-about">{!! preg_replace('#<h1>.*?</h1>#s', '<h2>About '.e($tool->name).'</h2>', $page['html'], 1) !!}</div>
            </section>
        @endif

        {{-- 7. Details --}}
        <section class="py-12 md:py-16" aria-labelledby="details-h">
            <h2 id="details-h" class="mb-6 text-[22px] leading-7 font-bold md:mb-8 md:text-[28px] md:leading-9">Details</h2>
            <dl class="grid grid-cols-[auto_1fr] gap-x-6 gap-y-2 text-sm">
                @if ($hasRelease)<dt class="font-semibold">Version</dt><dd class="font-mono">{{ $tool->version }}</dd>@endif
                @if ($platforms->isNotEmpty())<dt class="font-semibold">Platforms</dt><dd>{{ $platforms->map(fn ($p) => $platformNames[$p])->join(', ') }}</dd>@endif
                @if ($license)<dt class="font-semibold">License</dt><dd><a href="{{ $repoUrl }}/blob/HEAD/LICENSE" rel="nofollow noopener" class="text-primary underline underline-offset-2">{{ $license }}</a></dd>@endif
                <dt class="font-semibold">Source</dt><dd class="min-w-0 break-words"><a href="{{ $repoUrl }}" rel="nofollow noopener" class="text-primary underline underline-offset-2">{{ $repoName }}</a></dd>
                @if ($tool->homepage_url)<dt class="font-semibold">Website</dt><dd class="min-w-0 break-words"><a href="{{ $tool->homepage_url }}" rel="nofollow noopener" target="_blank" class="text-primary underline underline-offset-2">{{ parse_url($tool->homepage_url, PHP_URL_HOST) }}</a></dd>@endif
                <dt class="font-semibold">Category</dt><dd><a href="{{ url('/'.$tool->category->slug) }}" class="text-primary underline underline-offset-2">{{ $tool->category->name }}</a></dd>
            </dl>
            @if ($pages)
                <ul class="mt-6 space-y-2">
                    @foreach ($pages as $p)
                        <li><a href="{{ url('/'.$tool->slug.'/'.$p) }}" class="inline-flex min-h-11 items-center gap-1 rounded font-semibold text-primary hover:text-primary-dark focus-ring">{{ $pageLabels[$p] ?? \Illuminate\Support\Str::headline($p) }} <x-icons.arrow-right class="size-4" /></a></li>
                    @endforeach
                </ul>
            @endif
        </section>

        {{-- 8. Related --}}
        @if ($related->isNotEmpty())
            <section class="py-12 md:py-16" aria-labelledby="related-h">
                <h2 id="related-h" class="mb-6 text-[22px] leading-7 font-bold md:mb-8 md:text-[28px] md:leading-9">Related tools</h2>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:gap-6 lg:grid-cols-3">
                    @foreach ($related->take(3) as $r)<x-tool-card :tool="$r" />@endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts.app>
