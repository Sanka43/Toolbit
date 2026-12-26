<x-layouts.app
    title="Tool Categories: Text, Image, PDF, Developer and More | Toolbit"
    description="Browse Toolbit by category: text and writing, image, PDF, calculators, developer, generators, internet and network, and date and time tools."
    :canonical="url('/categories')"
    :breadcrumbs="[['label' => 'Home', 'url' => url('/')], ['label' => 'Categories']]">
    <div class="mx-auto max-w-6xl px-4 pb-12 sm:px-6 lg:px-8">
        <h1 class="mt-4 mb-6 text-[28px] leading-[34px] font-bold tracking-tight md:mb-8 md:text-4xl md:leading-[44px]">Categories</h1>
        @if ($intro)<div class="prose-content mb-8 max-w-3xl">{!! $intro['html'] !!}</div>@endif
        @if ($intro)<div class="prose-content mb-8 max-w-3xl">{!! $intro['html'] !!}</div>@endif
        <div class="grid grid-cols-2 gap-3 min-[420px]:grid-cols-3 sm:grid-cols-[repeat(auto-fill,minmax(132px,1fr))]">
            @foreach ($categories as $category)<x-category-card :category="$category" />@endforeach
        </div>
    </div>
</x-layouts.app>
