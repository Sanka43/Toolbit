@props(['post'])
<a href="{{ url('/blog/'.$post->slug) }}" class="group flex flex-col rounded-xl border border-line bg-white p-5 hover:border-line-strong hover:shadow-sm focus-ring">
    <h3 class="text-base font-semibold text-ink group-hover:text-primary md:text-lg">{{ $post->title }}</h3>
    @if ($post->excerpt)<p class="mt-2 line-clamp-2 text-sm text-ink-muted">{{ $post->excerpt }}</p>@endif
    <time datetime="{{ $post->published_at->toDateString() }}" class="mt-3 text-sm text-ink-muted">{{ $post->published_at->format('j M Y') }}</time>
</a>
