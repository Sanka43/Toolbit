@props(['post'])
<x-card as="article" :hover="true" inner="flex flex-col p-5">
    <h3 class="text-base font-semibold md:text-lg">
        <a href="{{ url('/blog/'.$post->slug) }}" class="rounded text-ink after:absolute after:inset-0 after:content-[''] hover:text-primary-ink focus-ring">{{ $post->title }}</a>
    </h3>
    @if ($post->excerpt)<p class="mt-2 line-clamp-2 text-sm text-ink-muted">{{ $post->excerpt }}</p>@endif
    <time datetime="{{ $post->published_at->toDateString() }}" class="mt-3 text-sm text-ink-muted">{{ $post->published_at->format('j M Y') }}</time>
</x-card>
