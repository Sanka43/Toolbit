{{-- Blog article. Source: content/blog/<slug>.md, indexed by blog:sync. --}}
@php
    $updated = $post->content_updated_at?->gt($post->published_at) ? $post->content_updated_at : null;
    $shown = $updated ?? $post->published_at;
@endphp
<x-layouts.app
    :title="$post->meta_title ?: $post->title"
    :description="$post->meta_description"
    :canonical="$url"
    og-type="article"
    :og-image="$image"
    :breadcrumbs="[['label' => 'Home', 'url' => url('/')], ['label' => 'Blog', 'url' => url('/blog')], ['label' => $post->title]]">
    <x-slot:head>
        @foreach ($jsonLd as $block)
            <script type="application/ld+json">{!! \App\Core\StructuredData::encode($block) !!}</script>
        @endforeach
    </x-slot:head>
    <div class="mx-auto grid max-w-6xl grid-cols-[minmax(0,1fr)] gap-x-12 px-4 pt-4 pb-12 sm:px-6 lg:grid-cols-[minmax(0,1fr)_17rem] lg:px-8">
        <article class="min-w-0">
            <header class="max-w-[65ch]">
                <h1 class="text-[28px] leading-[34px] font-bold tracking-tight text-balance md:text-4xl md:leading-[44px]">{{ $post->title }}</h1>
                <p class="mt-4 text-sm text-ink-muted">By Toolbit · {{ $updated ? 'Updated' : 'Published' }} <time datetime="{{ $shown->toDateString() }}">{{ $shown->format('j F Y') }}</time></p>
            </header>
            @if ($image)
                <figure class="mt-6 max-w-[65ch]">
                    <img src="{{ $image }}" alt="{{ $post->featured_image_alt }}" width="1280" height="666" fetchpriority="high" class="h-auto w-full rounded-xl border border-line">
                    @if ($post->image_credit)
                        <figcaption class="mt-2 text-sm text-ink-muted">
                            @if ($post->image_credit_url)
                                <a href="{{ $post->image_credit_url }}" class="underline underline-offset-2 focus-ring">{{ $post->image_credit }}</a>
                            @else
                                {{ $post->image_credit }}
                            @endif
                        </figcaption>
                    @endif
                </figure>
            @endif
            @if (count($toc) > 2)
                <details class="mt-6 max-w-[65ch] rounded-xl border border-line bg-surface p-4 lg:hidden">
                    <summary class="cursor-pointer font-semibold focus-ring">On this page</summary>
                    <ul class="mt-2 text-sm">
                        @foreach ($toc as $item)
                            <li><a href="#{{ $item['id'] }}" class="block py-2 text-primary-ink focus-ring">{{ $item['label'] }}</a></li>
                        @endforeach
                    </ul>
                </details>
            @endif
            <div class="prose-content blog-article mt-8">{!! $html !!}</div>
        </article>
        <aside class="max-lg:mt-10 max-lg:max-w-[65ch]">
            <div class="flex flex-col gap-6 lg:sticky lg:top-24">
                @if (count($toc) > 2)
                    <nav aria-label="On this page" class="max-lg:hidden">
                        <p class="font-semibold">On this page</p>
                        <ul class="mt-3 flex flex-col gap-2 border-l border-line pl-4 text-sm">
                            @foreach ($toc as $item)
                                <li><a href="#{{ $item['id'] }}" class="text-ink-muted hover:text-primary-ink focus-ring">{{ $item['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </nav>
                @endif
                @if ($tool)
                    <div class="rounded-xl border border-line bg-surface p-5">
                        <p class="font-semibold">Get {{ $tool->name }}</p>
                        <p class="mt-1 text-sm text-ink-muted">Downloads come from the official GitHub releases.</p>
                        <a href="{{ url('/'.$tool->slug) }}" class="mt-4 inline-flex min-h-11 items-center rounded-xl bg-primary px-5 font-semibold text-white hover:bg-primary-dark focus-ring">See {{ $tool->name }} downloads</a>
                    </div>
                @endif
            </div>
        </aside>
    </div>
</x-layouts.app>
