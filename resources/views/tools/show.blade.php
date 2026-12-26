{{-- Default tool page (from Sanka's tool_page_vaultbox_desktop.html). A tool may override with tools/<slug>.blade.php. --}}
@php
    use Illuminate\Support\Facades\Vite;

    $platformNames = ['windows' => 'Windows', 'macos' => 'macOS', 'linux' => 'Linux', 'android' => 'Android', 'ios' => 'iOS', 'web' => 'Web'];
    $platformIcon = fn (string $p) => $p === 'web' ? 'icons.globe' : "icons.platform-{$p}";
    $platforms = collect($tool->platforms ?? [])->filter(fn ($p) => isset($platformNames[$p]))->values();
    $hasRelease = (bool) $tool->version;
    $repoUrl = $tool->repo_url;
    $repoName = \Illuminate\Support\Str::after($repoUrl, 'https://github.com/');
    $releaseUrl = $hasRelease ? rtrim($repoUrl, '/').'/releases/tag/'.rawurlencode($tool->version) : null;
    $license = in_array($tool->license, [null, '', 'NOASSERTION'], true) ? null : $tool->license;
    $released = $tool->released_at;
    $h2 = 'mb-4 text-xl leading-7 font-semibold sm:text-2xl sm:leading-8';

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
        {{-- Without JS every download and install tab is shown instead of hidden. --}}
        <noscript><style>[x-cloak] { display: block !important; }</style></noscript>
        <script type="application/ld+json">{!! \App\Core\StructuredData::encode($sd->softwareApplication($tool, url('/'.$tool->slug), $screenshots->pluck('src')->all())) !!}</script>
        @if ($faq)
            <script type="application/ld+json">{!! \App\Core\StructuredData::encode($faq) !!}</script>
        @endif
    </x-slot:head>

    <div class="mx-auto flex max-w-6xl flex-col gap-8 px-4 pt-4 pb-10 sm:px-6 sm:pb-14 lg:gap-10 lg:px-8">
        {{-- 1. Header + download card --}}
        <div class="grid grid-cols-[minmax(0,1fr)] items-start gap-6 lg:grid-cols-12 lg:gap-8">
            <div class="flex min-w-0 flex-col gap-4 lg:col-span-7">
                <div class="grid grid-cols-[auto_minmax(0,1fr)] items-center gap-x-3 gap-y-3 sm:items-start sm:gap-x-4 sm:gap-y-1">
                    <span class="grid size-12 place-items-center overflow-hidden rounded-xl border border-line bg-surface sm:row-span-2 sm:size-16" aria-hidden="true">
                        @if ($icon = $tool->iconUrl())
                            <img src="{{ $icon }}" alt="" width="64" height="64" class="size-full object-contain p-1" decoding="async">
                        @else
                            <x-brand.mark class="size-8 opacity-25 sm:size-10" />
                        @endif
                    </span>
                    <div class="flex min-w-0 flex-wrap items-center gap-x-3 gap-y-1">
                        <h1 class="min-w-0 text-[26px] leading-8 font-bold break-words sm:text-[32px] sm:leading-10">{{ $tool->name }}</h1>
                        @if ($hasRelease)<span class="rounded-full bg-primary-soft px-2.5 py-0.5 font-mono text-xs leading-5 font-medium text-primary-ink tabular-nums">{{ $tool->version }}</span>@endif
                    </div>
                    <p class="col-span-2 text-base leading-6 text-pretty text-ink-muted sm:col-span-1 sm:col-start-2 sm:text-lg sm:leading-7">{{ $tool->description }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
                    <a href="{{ $repoUrl }}" rel="nofollow noopener" class="inline-flex min-h-9 max-w-full items-center gap-1.5 rounded-lg border border-line bg-surface px-2.5 font-mono text-[13px] text-ink hover:border-primary focus-ring">
                        <x-icons.github class="size-4 shrink-0 text-ink-muted" /><span class="truncate">{{ $repoName }}</span>
                    </a>
                    @if ($license)
                        <span class="inline-flex items-center gap-1 rounded-full bg-success px-2.5 py-1 text-xs leading-4 font-medium text-surface"><x-icons.check class="size-3.5" />{{ $license }} License</span>
                    @endif
                    @if ($released)
                        <span class="inline-flex items-center gap-1.5 text-sm text-ink-muted"><x-icons.calendar class="size-4" />Released <time datetime="{{ $released->toDateString() }}">{{ $released->format('M j, Y') }}</time></span>
                    @endif
                </div>
                @if ($platforms->isNotEmpty())
                    <ul class="flex flex-wrap gap-1.5" aria-label="Platforms">
                        @foreach ($platforms as $p)
                            <li class="inline-flex items-center gap-1.5 rounded-full border border-line bg-bg-subtle px-2.5 py-1 text-xs leading-4 font-medium"><x-dynamic-component :component="$platformIcon($p)" class="size-3.5" />{{ $platformNames[$p] }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
            <div class="min-w-0 lg:col-span-5"><x-tool.download-card :tool="$tool" /></div>
        </div>

        {{-- 2. Screenshots --}}
        @if ($screenshots->isNotEmpty())
            <section aria-labelledby="shots-h"
                     x-data="{ i: 0, n: {{ $screenshots->count() }}, opener: null,
                               open(k, el) { this.i = k; this.opener = el; this.$refs.box.showModal() },
                               close() { this.$refs.box.close() },
                               go(d) { this.i = (this.i + d + this.n) % this.n } }">
                <h2 id="shots-h" class="{{ $h2 }}">Screenshots</h2>
                <ul class="relative -mx-4 flex snap-x scroll-px-4 gap-3 overflow-x-auto px-4 pb-2 sm:mx-0 sm:grid sm:grid-cols-2 sm:gap-4 sm:overflow-visible sm:p-0 lg:grid-cols-3">
                    @foreach ($screenshots as $k => $shot)
                        <li class="w-[82%] shrink-0 snap-start sm:w-auto">
                            <button type="button" @click="open({{ $k }}, $el)" class="relative flex h-full w-full flex-col overflow-hidden rounded-xl border border-line bg-surface text-left hover:border-primary focus-ring">
                                <img src="{{ $shot['src'] }}" alt="{{ $shot['alt'] }}" width="{{ $shot['w'] }}" height="{{ $shot['h'] }}" loading="lazy" decoding="async"
                                     @class(['h-44 w-full bg-bg-subtle', 'object-contain' => $shot['portrait'], 'object-cover' => ! $shot['portrait']])>
                                <span class="flex w-full flex-1 items-center justify-between gap-3 border-t border-line px-4 py-2.5 text-[13px] leading-5 font-medium">
                                    <span class="line-clamp-2" aria-hidden="true">{{ $shot['alt'] }}</span>
                                    <x-icons.zoom-in class="size-[18px] shrink-0 text-ink-muted" /><span class="sr-only">Open larger view</span>
                                </span>
                            </button>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-3 text-xs leading-5 text-ink-muted">
                    Screenshots from the
                    <a href="{{ $repoUrl }}" rel="nofollow noopener" class="underline underline-offset-2 hover:text-primary-ink">{{ $repoName }}</a>
                    repository, &copy; its authors, used under {{ $license ? 'its '.$license.' licence' : 'the repository licence' }}
                    (<a href="{{ $repoUrl }}/blob/HEAD/{{ $tool->license_file ?: 'LICENSE' }}" rel="nofollow noopener" class="underline underline-offset-2 hover:text-primary-ink">licence text</a>).
                </p>

                <dialog x-ref="box" @close="opener && opener.focus()" @click.self="close()" @keydown.left="go(-1)" @keydown.right="go(1)"
                        class="m-auto w-[calc(100%-2rem)] max-w-4xl overflow-hidden rounded-2xl border border-line bg-surface p-0 text-ink backdrop:bg-[#101828]/80" aria-label="Screenshot viewer">
                    <div class="flex items-center justify-between gap-2 border-b border-line py-1.5 pr-1.5 pl-4">
                        <span class="text-sm text-ink-muted tabular-nums" aria-live="polite" x-text="(i + 1) + ' / ' + n"></span>
                        <span class="flex">
                            <button type="button" @click="go(-1)" class="grid size-11 place-items-center rounded-lg hover:bg-bg-subtle focus-ring" aria-label="Previous screenshot"><x-icons.chevron-right class="size-5 rotate-180" /></button>
                            <button type="button" @click="go(1)" class="grid size-11 place-items-center rounded-lg hover:bg-bg-subtle focus-ring" aria-label="Next screenshot"><x-icons.chevron-right class="size-5" /></button>
                            <button type="button" @click="close()" class="grid size-11 place-items-center rounded-lg hover:bg-bg-subtle focus-ring" aria-label="Close"><x-icons.x class="size-5" /></button>
                        </span>
                    </div>
                    @foreach ($screenshots as $k => $shot)
                        <figure x-show="i === {{ $k }}" x-cloak>
                            <img src="{{ $shot['src'] }}" alt="{{ $shot['alt'] }}" width="{{ $shot['w'] }}" height="{{ $shot['h'] }}" loading="lazy" class="h-auto max-h-[70vh] w-full bg-bg object-contain">
                            <figcaption class="px-4 py-3 text-sm leading-5" aria-hidden="true">{{ $shot['alt'] }}</figcaption>
                        </figure>
                    @endforeach
                </dialog>
            </section>
        @endif

        {{-- 3. Main column + sidebar --}}
        <div class="grid grid-cols-[minmax(0,1fr)] items-start gap-6 lg:grid-cols-12 lg:gap-8">
            <div class="flex min-w-0 flex-col gap-6 lg:col-span-8 lg:gap-8">
                @if ($overview['intro'] !== '')
                    <x-tool.panel title="Overview" id="overview"><div class="prose-content tool-prose">{!! $overview['intro'] !!}</div></x-tool.panel>
                @endif

                @if ($features->isNotEmpty())
                    <x-tool.panel title="Key features">
                        <ul class="grid gap-x-6 gap-y-4 sm:grid-cols-2">
                            @foreach ($features as $f)
                                <li class="flex gap-2.5 text-[15px] leading-6">
                                    <x-icons.check class="mt-0.5 size-5 shrink-0 text-success" />
                                    <span class="min-w-0"><span class="block font-semibold">{{ $f['title'] }}</span>@if ($f['text'])<span class="block text-ink-muted">{{ $f['text'] }}</span>@endif</span>
                                </li>
                            @endforeach
                        </ul>
                    </x-tool.panel>
                @endif

                @foreach ($overview['sections'] as $section)
                    <x-tool.panel :title="$section['title']"><div class="prose-content tool-prose">{!! $section['html'] !!}</div></x-tool.panel>
                @endforeach

                @if ($installSteps || $installMerged)
                    <x-tool.panel title="How to install" id="install">
                        @if ($installMerged && $installMerged['intro'] !== '')
                            <div class="prose-content tool-prose">{!! $installMerged['intro'] !!}</div>
                        @endif
                        @if ($installSteps)
                        <div x-data="{ tab: @js($installSteps[0]['platform']) }"
                             x-init="const ua = navigator.userAgent; const tabs = {{ Js::from(array_column($installSteps, 'platform')) }};
                                     const g = /Android/i.test(ua) ? 'android' : /iPhone|iPad|iPod/i.test(ua) ? 'ios' : /Mac OS X/i.test(ua) ? 'macos' : /Windows/i.test(ua) ? 'windows' : /Linux|X11/i.test(ua) ? 'linux' : null;
                                     if (tabs.includes(g)) tab = g">
                            <div role="tablist" aria-label="Platform" class="relative -mx-4 flex gap-1 overflow-x-auto overflow-y-hidden border-b border-line px-4 sm:mx-0 sm:px-0">
                                @foreach ($installSteps as $s)
                                    <button type="button" role="tab" id="tab-{{ $s['platform'] }}" aria-controls="panel-{{ $s['platform'] }}"
                                            :aria-selected="(tab === @js($s['platform'])).toString()"
                                            @click="tab = @js($s['platform'])"
                                            :class="tab === @js($s['platform']) ? 'border-primary text-primary-ink' : 'border-transparent text-ink-muted hover:text-ink'"
                                            class="flex min-h-11 shrink-0 items-center gap-2 border-b-2 px-3 text-sm font-semibold whitespace-nowrap focus-ring">
                                        <x-dynamic-component :component="$platformIcon($s['platform'])" class="size-4" />{{ $s['label'] }}
                                    </button>
                                @endforeach
                            </div>
                            @foreach ($installSteps as $s)
                                <div role="tabpanel" id="panel-{{ $s['platform'] }}" aria-labelledby="tab-{{ $s['platform'] }}"
                                     x-show="tab === @js($s['platform'])" @if (! $loop->first) x-cloak @endif
                                     class="prose-content tool-prose install-steps pt-5">{!! $s['html'] !!}</div>
                            @endforeach
                        </div>
                        @endif
                        @foreach ($installMerged['sections'] ?? [] as $s)
                            <h3 class="mt-6 text-lg font-semibold text-ink">{{ $s['title'] }}</h3>
                            <div class="prose-content tool-prose install-steps pt-2">{!! $s['html'] !!}</div>
                        @endforeach
                        @if (in_array('how-to-install', $pages, true))
                            <a href="{{ url('/'.$tool->slug.'/how-to-install') }}" class="mt-2 inline-flex min-h-11 items-center gap-1 rounded text-sm font-medium text-primary-ink hover:underline focus-ring">Full install guide <x-icons.arrow-right class="size-4" /></a>
                        @endif
                    </x-tool.panel>
                @endif

                @if ($hasRelease)
                    <section aria-labelledby="release-h">
                        <h2 id="release-h" class="{{ $h2 }}">{{ $releaseNotes ? 'Latest release notes' : 'Latest release' }}</h2>
                        @if ($releaseNotes)
                            <details open class="group rounded-xl border border-line bg-surface">
                                <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between gap-4 rounded-xl p-4 focus-ring [&::-webkit-details-marker]:hidden">
                                    <span class="flex min-w-0 flex-wrap items-center gap-x-3 text-sm"><span class="font-mono">{{ $tool->version }}</span>@if ($released)<time datetime="{{ $released->toDateString() }}" class="text-ink-muted">{{ $released->format('M j, Y') }}</time>@endif</span>
                                    <x-icons.chevron-right class="size-5 shrink-0 rotate-90 text-ink-muted transition-transform duration-200 group-open:-rotate-90 motion-reduce:transition-none" />
                                </summary>
                                <div class="border-t border-line p-4">
                                    <div class="prose-content tool-prose">{!! $releaseNotes !!}</div>
                                    <a href="{{ $releaseUrl }}" rel="nofollow noopener" class="mt-2 inline-flex min-h-11 items-center gap-1 rounded text-sm font-medium text-primary-ink hover:underline focus-ring">View release on GitHub <x-icons.external-link class="size-4" /></a>
                                </div>
                            </details>
                        @else
                            <div class="flex flex-wrap items-center gap-x-3 rounded-xl border border-line bg-surface px-4 py-2 text-sm">
                                <span class="font-mono">{{ $tool->version }}</span>
                                @if ($released)<time datetime="{{ $released->toDateString() }}" class="text-ink-muted">{{ $released->format('M j, Y') }}</time>@endif
                                <a href="{{ $releaseUrl }}" rel="nofollow noopener" class="inline-flex min-h-11 items-center gap-1 rounded font-medium text-primary-ink hover:underline focus-ring sm:ml-auto">View release on GitHub <x-icons.external-link class="size-4" /></a>
                            </div>
                        @endif
                    </section>
                @endif

                @if ($overview['faqs'])
                    <section id="faq" aria-labelledby="faq-h">
                        <h2 id="faq-h" class="{{ $h2 }}">{{ $tool->name }} FAQ</h2>
                        <div class="flex flex-col gap-2">
                            @foreach ($overview['faqs'] as $item)
                                <details class="group rounded-xl border border-line bg-surface">
                                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 rounded-xl p-4 focus-ring [&::-webkit-details-marker]:hidden">
                                        <h3 class="min-w-0 text-base leading-6 font-semibold sm:text-lg sm:leading-[26px]">{{ $item['q'] }}</h3>
                                        <x-icons.chevron-right class="size-5 shrink-0 rotate-90 text-ink-muted transition-transform duration-200 group-open:-rotate-90 motion-reduce:transition-none" />
                                    </summary>
                                    <div class="border-t border-line px-4 pt-3 pb-4"><div class="prose-content tool-prose">{!! $item['html'] !!}</div></div>
                                </details>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>
            <div class="min-w-0 self-stretch lg:col-span-4"><x-tool.sidebar :tool="$tool" :pages="$pages" /></div>
        </div>

        <x-ad-slot name="content-mid" />

        {{-- 4. Same category, then related (other categories, shared platforms). Published tools only. --}}
        @if (($sameCategory ?? collect())->isNotEmpty())
            <section aria-labelledby="same-category-h">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <h2 id="same-category-h" class="{{ $h2 }}">More in {{ $tool->category->name }}</h2>
                    <a href="{{ url('/'.$tool->category->slug) }}" class="inline-flex min-h-11 items-center gap-1.5 rounded text-sm font-medium text-primary-ink hover:underline focus-ring">All {{ $tool->category->name }} <x-icons.arrow-right class="size-4" /></a>
                </div>
                <div class="grid grid-cols-[minmax(0,1fr)] gap-3 sm:gap-6 md:grid-cols-3">
                    @foreach ($sameCategory as $r)<x-home.tool-card :tool="$r" />@endforeach
                </div>
            </section>
        @endif
        @if ($related->isNotEmpty())
            <section aria-labelledby="related-h">
                <h2 id="related-h" class="{{ $h2 }}">Related tools</h2>
                <div class="grid grid-cols-[minmax(0,1fr)] gap-3 sm:gap-6 md:grid-cols-3">
                    @foreach ($related->take(3) as $r)<x-home.tool-card :tool="$r" />@endforeach
                </div>
            </section>
        @endif

        <p class="border-t border-line pt-4 text-center text-sm leading-[22px] text-ink-muted">Toolbit does not endorse {{ $tool->name }} and is not affiliated with its authors or repository.</p>
    </div>
</x-layouts.app>
