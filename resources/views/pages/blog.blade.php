<x-layouts.app
    title="Toolbit Blog: Guides and Tips for Everyday Online Tasks"
    description="Guides and practical tips from Toolbit on working with text, images, PDFs, code and numbers."
    :canonical="url('/blog')"
    :robots="$posts->isEmpty() ? 'noindex, follow' : null"
    :breadcrumbs="[['label' => 'Home', 'url' => url('/')], ['label' => 'Blog']]">
    <div class="mx-auto max-w-6xl px-4 pb-12 sm:px-6 lg:px-8">
        <h1 class="mt-4 mb-6 text-[28px] leading-[34px] font-bold tracking-tight md:mb-8 md:text-4xl md:leading-[44px]">Blog</h1>
        @if ($posts->isNotEmpty())
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3 md:gap-6">
                @foreach ($posts as $post)<x-post-card :post="$post" />@endforeach
            </div>
            <div class="mt-8">{{ $posts->links() }}</div>
        @else
            <p class="text-ink-muted">Articles will be listed here once they are published.</p>
        @endif
    </div>
</x-layouts.app>
