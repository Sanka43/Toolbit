<x-layouts.app
    title="Toolbit: Free Online Tools for Text, Images, PDFs and Code"
    description="Toolbit is a growing set of free, focused online tools for text, images, PDFs, numbers and code. Fast, private and no sign-up."
    :canonical="url('/')">
    <section class="bg-bg-subtle py-12 md:py-24">
        <div class="mx-auto max-w-2xl px-4 text-center sm:px-6">
            <h1 class="text-3xl font-extrabold tracking-tight md:text-5xl">Free online tools that just work</h1>
            <p class="mt-4 text-ink-muted">Text, image, PDF, developer and everyday tools. Fast, private, no sign-up.</p>
            <x-search class="mt-8" />
            @if ($popularTools->isNotEmpty())
                <ul class="mt-6 flex snap-x gap-2 overflow-x-auto pb-1 sm:flex-wrap sm:justify-center sm:overflow-visible">
                    @foreach ($popularTools->take(4) as $tool)
                        <li class="snap-start shrink-0"><a href="{{ url('/'.$tool->slug) }}" class="inline-flex min-h-11 items-center rounded-full border border-line bg-white px-4 text-sm font-medium text-ink hover:border-line-strong focus-ring">{{ $tool->name }}</a></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    @if ($popularTools->isNotEmpty())
        <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 md:py-16 lg:px-8">
            <div class="mb-6 flex items-baseline justify-between gap-4 md:mb-8">
                <h2 class="text-[22px] leading-7 font-bold md:text-[28px] md:leading-9">Popular tools</h2>
                <a href="{{ url('/all-tools') }}" class="rounded text-sm font-semibold text-primary hover:text-primary-dark focus-ring">View all &rarr;</a>
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:gap-6 lg:grid-cols-3">
                @foreach ($popularTools as $tool)<x-tool-card :tool="$tool" />@endforeach
            </div>
        </section>
        <x-ad-slot name="home-banner" />
    @endif

    @if ($recentTools->isNotEmpty())
        <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 md:py-16 lg:px-8">
            <h2 class="text-[22px] leading-7 font-bold md:text-[28px] md:leading-9 mb-6 md:mb-8">Recently added</h2>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:gap-6 lg:grid-cols-3">
                @foreach ($recentTools as $tool)<x-tool-card :tool="$tool" new />@endforeach
            </div>
        </section>
    @endif

    @if ($categories->isNotEmpty())
        <section class="bg-bg-subtle py-12 md:py-16">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="mb-6 flex items-baseline justify-between gap-4 md:mb-8">
                    <h2 class="text-[22px] leading-7 font-bold md:text-[28px] md:leading-9">Browse by category</h2>
                    <a href="{{ url('/categories') }}" class="rounded text-sm font-semibold text-primary hover:text-primary-dark focus-ring">All categories &rarr;</a>
                </div>
                <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                    @foreach ($categories as $category)<x-category-card :category="$category" />@endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($posts->isNotEmpty())
        <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 md:py-16 lg:px-8">
            <div class="mb-6 flex items-baseline justify-between gap-4 md:mb-8">
                <h2 class="text-[22px] leading-7 font-bold md:text-[28px] md:leading-9">Latest articles</h2>
                <a href="{{ url('/blog') }}" class="rounded text-sm font-semibold text-primary hover:text-primary-dark focus-ring">Blog &rarr;</a>
            </div>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3 md:gap-6">
                @foreach ($posts as $post)<x-post-card :post="$post" />@endforeach
            </div>
        </section>
    @endif
</x-layouts.app>
