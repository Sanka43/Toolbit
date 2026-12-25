<x-layouts.app
    :title="($page['title'] ?? $category->name.' Tools').' | Toolbit'"
    :description="$page['description'] ?? $category->description ?? 'Free '.$category->name.' tools on Toolbit.'"
    :canonical="url('/'.$category->slug)"
    :robots="$tools->isEmpty() ? 'noindex, follow' : null"
    :breadcrumbs="[['label' => 'Home', 'url' => url('/')], ['label' => $category->name]]">
    <div class="mx-auto max-w-6xl px-4 pb-4 sm:px-6 lg:px-8">
        <div class="mt-4 flex items-center gap-4">
            <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-primary to-[#1E3A8A] text-white">
                <x-dynamic-component :component="$category->iconComponent()" class="size-6" />
            </span>
            @if ($tools->isNotEmpty())
                <p class="text-sm text-ink-muted">{{ trans_choice(':count tool|:count tools', $tools->count()) }}</p>
            @endif
        </div>

        @php
            // Intro (H1 + text before the first H2) goes above the tool grid; the rest goes below it.
            [$intro, $rest] = $page ? array_pad(preg_split('/(?=<h2[\s>])/i', $page['html'], 2), 2, '') : ['', ''];
        @endphp
        @if ($page)
            <div class="prose-content mt-6">{!! $intro !!}</div>
        @else
            <h1 class="mt-6 text-[30px] leading-9 font-bold md:text-[40px] md:leading-[48px]">{{ $category->name }} tools</h1>
        @endif

        @if ($tools->isNotEmpty())
            <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($tools as $tool)<x-tool-card :tool="$tool" />@endforeach
            </div>
            <x-ad-slot name="content-mid" />
        @endif

        @if ($rest !== '')
            <article class="prose-content mt-10">{!! $rest !!}</article>
        @endif
    </div>

    @if ($otherCategories->isNotEmpty())
        <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 md:py-16 lg:px-8">
            <h2 class="section-title mb-6">Other categories</h2>
            <div class="grid grid-cols-2 gap-3 min-[420px]:grid-cols-3 sm:grid-cols-[repeat(auto-fill,minmax(132px,1fr))]">
                @foreach ($otherCategories as $other)<x-category-card :category="$other" />@endforeach
            </div>
        </section>
    @endif
</x-layouts.app>
