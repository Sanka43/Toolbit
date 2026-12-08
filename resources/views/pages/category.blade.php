<x-layouts.app
    :title="($page['title'] ?? $category->name.' Tools').' | Toolbit'"
    :description="$page['description'] ?? $category->description ?? 'Free '.$category->name.' tools on Toolbit.'"
    :canonical="url('/'.$category->slug)"
    :robots="$tools->isEmpty() ? 'noindex, follow' : null"
    :breadcrumbs="[['label' => 'Home', 'url' => url('/')], ['label' => $category->name]]">
    <div class="mx-auto max-w-6xl px-4 pb-4 sm:px-6 lg:px-8">
        <div class="mt-4 flex items-center gap-4">
            <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-primary-soft text-primary">
                <x-dynamic-component :component="$category->iconComponent()" class="size-6" />
            </span>
            @if ($tools->isNotEmpty())
                <p class="text-sm text-ink-muted">{{ trans_choice(':count tool|:count tools', $tools->count()) }}</p>
            @endif
        </div>

        @if ($tools->isNotEmpty())
            <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 md:gap-6 lg:grid-cols-3">
                @foreach ($tools as $tool)<x-tool-card :tool="$tool" />@endforeach
            </div>
            <x-ad-slot name="content-mid" />
        @endif

        @if ($page)
            <article class="prose-content mt-6">{!! $page['html'] !!}</article>
        @else
            <h1 class="mt-6 text-[28px] leading-[34px] font-bold tracking-tight md:text-4xl md:leading-[44px]">{{ $category->name }} tools</h1>
        @endif
    </div>

    @if ($otherCategories->isNotEmpty())
        <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 md:py-16 lg:px-8">
            <h2 class="text-[22px] leading-7 font-bold md:text-[28px] md:leading-9 mb-6 md:mb-8">Other categories</h2>
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                @foreach ($otherCategories as $other)<x-category-card :category="$other" />@endforeach
            </div>
        </section>
    @endif
</x-layouts.app>
