@php
    // Layout: Sanka's home_desktop.html design. All counts are live from the database.
    $wrap = 'mx-auto max-w-6xl px-4 sm:px-6 lg:px-8';
    $liveCategories = $homeCategories;
    $categoryCount = $liveCategories->count();
    $toolCount = (int) $liveCategories->sum('tools_count');
    $tools = $featuredTools->concat($latestTools)->unique('id')->take(6);
    $stats = [
        [$toolCount, \Illuminate\Support\Str::plural('Indexed tool', $toolCount)],
        [$categoryCount, \Illuminate\Support\Str::plural('Category', $categoryCount)],
        [$platformCount, \Illuminate\Support\Str::plural('Platform', $platformCount), 'covered'],
    ];
@endphp
<x-layouts.app
    title="Toolbit: Free Open-Source Tools, Linked to GitHub Releases"
    description="Toolbit is a catalogue of free, open-source apps for Windows, macOS, Linux and Android. Every download links to the developer's own GitHub release."
    :canonical="url('/')">
    <x-slot:head>
        <x-home.json-ld :items="$homeJsonLd" />
    </x-slot:head>

    {{-- Hero --}}
    <section class="border-b border-line bg-surface py-8 sm:py-12" aria-labelledby="hero-h">
        <div class="{{ $wrap }}">
            <div class="mx-auto flex max-w-3xl flex-col items-start gap-4 sm:items-center sm:gap-6 sm:text-center">
                <p class="inline-flex items-center gap-2 rounded-full bg-primary-soft px-3 py-1 sm:px-4 text-[11px] leading-4 font-semibold tracking-[0.2px] text-primary-ink">
                    <span class="size-2 rounded-full bg-accent" aria-hidden="true"></span>
                    Open source · Direct GitHub releases
                </p>
                <h1 id="hero-h" class="text-[30px] leading-9 font-bold text-balance sm:text-[44px] sm:leading-[52px]">Discover open-source desktop &amp; mobile tools, straight from GitHub</h1>
                <p class="max-w-2xl text-[15px] leading-6 text-pretty text-ink-muted sm:text-lg sm:leading-7">Toolbit is a curated directory of free utilities. Every listing links directly to the project's official GitHub release, with no mirrors, wrappers or re-uploads.</p>
                <form role="search" method="GET" action="{{ url('/all-tools') }}" class="flex w-full max-w-2xl items-center gap-2 rounded-xl border border-line bg-bg-subtle p-1 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary">
                    <x-icons.search class="ml-2 size-5 shrink-0 text-ink-muted sm:ml-3 sm:size-[22px]" />
                    <label for="hero-search" class="sr-only">Search tools by name</label>
                    <input id="hero-search" type="search" name="q" maxlength="100" autocomplete="off" placeholder="Search tools by name"
                           class="h-10 min-w-0 flex-1 bg-transparent px-1 text-base text-ink placeholder:text-ink-muted focus:outline-none sm:text-[15px]">
                    <button type="submit" class="inline-flex h-10 shrink-0 items-center rounded-lg bg-primary px-4 text-[13px] font-medium text-white hover:bg-primary-dark focus-ring sm:px-6 dark:text-[#0b1220] dark:hover:bg-[#60a5fa]"><span class="sm:hidden">Go</span><span class="hidden sm:inline">Search</span></button>
                </form>
                @if ($toolCount > 0)
                    <ul class="grid w-full auto-cols-fr grid-flow-col gap-2 pt-1 sm:flex sm:w-auto sm:items-center sm:justify-center sm:gap-x-8 sm:pt-2">
                        @foreach ($stats as $stat)
                            @php([$n, $label] = $stat)
                            @continue($n === 0)
                            <li class="flex flex-col items-center rounded-lg bg-bg-subtle p-2 text-center sm:flex-row sm:gap-2 sm:rounded-none sm:bg-transparent sm:p-0 sm:not-first:border-l sm:not-first:border-line sm:not-first:pl-8">
                                <span class="font-display text-lg leading-[26px] font-semibold tabular-nums sm:text-2xl sm:leading-8">{{ $n }}</span>
                                <span class="text-xs leading-5 text-ink-muted sm:text-[13px]">{{ $label }}@isset($stat[2])<span class="hidden sm:inline"> {{ $stat[2] }}</span>@endisset</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </section>

    {{-- Categories: only those with published tools --}}
    <section id="categories" class="py-8 sm:py-12" aria-labelledby="cats-h">
        <div class="{{ $wrap }}">
            <x-home.heading id="cats-h" title="Browse by category" lead="Explore open-source utilities by the job they do." :link="url('/categories')" link-label="All categories" short-label="View all" />
            @if ($categoryCount > 0)
                <div @class(['grid grid-cols-2 gap-2 sm:gap-4', 'md:grid-cols-3' => $categoryCount % 3 === 0 && $categoryCount % 4 !== 0, 'lg:grid-cols-4' => $categoryCount % 3 !== 0 || $categoryCount % 4 === 0])>
                    @foreach ($liveCategories as $category)
                        <a href="{{ url('/'.$category->slug) }}" class="flex items-center gap-2.5 rounded-xl border border-line bg-surface p-3 transition-colors duration-[120ms] ease-out hover:border-primary motion-reduce:transition-none focus-ring sm:gap-4 sm:p-4">
                            <span class="grid shrink-0 place-items-center text-primary sm:size-10 sm:rounded-lg sm:bg-bg-subtle" aria-hidden="true"><x-dynamic-component :component="$category->iconComponent()" class="size-5 sm:size-[22px]" /></span>
                            <span class="min-w-0">
                                <h3 class="text-sm leading-5 font-semibold tracking-normal text-ink sm:text-lg sm:leading-[26px]">{{ $category->name }}</h3>
                                <span class="block text-[13px] leading-5 text-ink-muted">{{ trans_choice(':count tool|:count tools', $category->tools_count) }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-ink-muted">The first tools are being added. Categories appear here once they have a published tool.</p>
            @endif
        </div>
    </section>

    <x-ad-slot name="home-banner" />

    {{-- Tools: featured first, topped up with the latest additions --}}
    @if ($tools->isNotEmpty())
        <section id="tools" class="pb-8 sm:pb-12" aria-labelledby="tools-h">
            <div class="{{ $wrap }}">
                <x-home.heading id="tools-h" title="Featured & latest tools" lead="Open-source releases ready to download from GitHub." :link="url('/all-tools')" :link-label="$toolCount > 1 ? 'View all '.$toolCount.' tools' : 'View all tools'" short-label="All tools" />
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-6 lg:grid-cols-3">
                    @foreach ($tools as $tool)<x-home.tool-card :tool="$tool" />@endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- How it works --}}
    <section id="how" class="border-y border-line bg-surface py-8 sm:py-12" aria-labelledby="how-h">
        <div class="{{ $wrap }}">
            <x-home.heading id="how-h" title="How Toolbit works" lead="Every file comes directly from the developer's GitHub repository." />
            <ol class="grid gap-2 sm:gap-4 md:grid-cols-3 lg:gap-6">
                @foreach ([
                    ['icons.search', 'Find a tool', 'Search by name or browse a category to find focused open-source software.'],
                    ['icons.file-text', 'Check the release', 'Review the version, the platforms and the GitHub repository before you download.'],
                    ['icons.download', 'Download from GitHub', 'Click through to the official GitHub release. Nothing is rehosted or altered.'],
                ] as [$icon, $stepTitle, $stepText])
                    <li class="flex items-start gap-4 rounded-xl border border-line bg-bg p-4 md:flex-col md:gap-3 lg:p-6">
                        <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-primary-soft text-primary-ink" aria-hidden="true"><x-dynamic-component :component="$icon" class="size-[22px]" /></span>
                        <div>
                            <h3 class="text-base leading-6 font-semibold tracking-normal sm:text-lg sm:leading-[26px]">{{ $loop->iteration }}. {{ $stepTitle }}</h3>
                            <p class="mt-1 text-sm leading-5 text-pretty text-ink-muted sm:text-[15px] sm:leading-6">{{ $stepText }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Blog: hidden until there is a published post --}}
    @if ($posts->isNotEmpty())
        <section id="blog" class="py-8 sm:py-12" aria-labelledby="posts-h">
            <div class="{{ $wrap }}">
                <x-home.heading id="posts-h" title="From the Toolbit blog" :link="url('/blog')" link-label="Read all articles" short-label="All posts" />
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3 lg:gap-6">
                    @foreach ($posts as $post)
                        <article class="relative flex h-full flex-col gap-2 rounded-xl border border-line bg-surface p-4 transition-colors duration-[120ms] sm:p-6 hover:border-primary motion-reduce:transition-none">
                            <time datetime="{{ $post->published_at->toDateString() }}" class="font-mono text-xs text-ink-muted">{{ $post->published_at->format('j M Y') }}</time>
                            <h3 class="text-lg leading-[26px] font-semibold tracking-normal"><a href="{{ url('/blog/'.$post->slug) }}" class="rounded after:absolute after:inset-0 after:rounded-xl after:content-[''] focus-ring">{{ $post->title }}</a></h3>
                            @if ($post->excerpt)<p class="text-[13px] leading-5 text-ink-muted">{{ $post->excerpt }}</p>@endif
                            <span class="mt-auto inline-flex items-center gap-1 pt-2 text-[13px] font-medium text-primary-ink" aria-hidden="true">Read article <x-icons.arrow-right class="size-4" /></span>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- SEO text + FAQ (config/home.php, same list feeds the FAQPage JSON-LD) --}}
    <section @class(['bg-surface py-8 sm:py-12', 'border-t border-line' => $posts->isNotEmpty()]) aria-labelledby="why-h">
        <div class="{{ $wrap }} grid grid-cols-[minmax(0,1fr)] gap-8 lg:grid-cols-12">
            <div class="flex flex-col gap-4 text-[15px] leading-6 text-pretty text-ink-muted max-lg:order-last lg:col-span-5">
                <h2 id="why-h" class="text-[22px] leading-[30px] font-semibold sm:text-2xl sm:leading-8 text-ink">Why use an open-source tool catalogue?</h2>
                <p>Finding reliable free software shouldn't mean wading through bundled installers or third-party download mirrors. Toolbit lists open-source projects for Windows, macOS, Linux, Android and iOS, with the version and platform support in one place.</p>
                <p>No files are hosted on toolbit.vip. Every download button points to the GitHub releases published by the tool's own developers, so you get the file they built, along with its release notes.</p>
                <p>Toolbit is not affiliated with the projects it lists and does not audit their code. Check the repository and its open issues before you install anything.</p>
            </div>
            @if ($faqs)
                <div id="faq" class="lg:col-span-7">
                    <h2 class="mb-4 text-[22px] leading-[30px] font-semibold sm:text-2xl sm:leading-8">Frequently asked questions</h2>
                    <div class="flex flex-col gap-2">
                        @foreach ($faqs as $faq)
                            <details class="group rounded-xl border border-line bg-bg" @if ($loop->first) open @endif>
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 rounded-xl p-4 font-display text-base leading-6 font-semibold focus-ring sm:text-lg sm:leading-[26px] [&::-webkit-details-marker]:hidden">
                                    {{ $faq['q'] }}
                                    <x-icons.chevron-right class="size-5 shrink-0 rotate-90 text-ink-muted transition-transform duration-200 group-open:-rotate-90 motion-reduce:transition-none" />
                                </summary>
                                <p class="border-t border-line px-4 pt-3 pb-4 text-[15px] leading-6 text-ink-muted">{{ $faq['a'] }}</p>
                            </details>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
