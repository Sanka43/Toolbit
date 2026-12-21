{{-- Section heading: pixel mark + h2, optional lead and right-side link. --}}
@props(['title', 'lead' => null, 'link' => null, 'linkLabel' => null, 'id' => null])
<div {{ $attributes->merge(['class' => 'mb-6 flex flex-wrap items-end justify-between gap-x-4 gap-y-2']) }}>
    <div class="min-w-0">
        <h2 @if ($id) id="{{ $id }}" @endif class="section-title">{{ $title }}</h2>
        @if ($lead)<p class="mt-1.5 text-ink-muted">{{ $lead }}</p>@endif
    </div>
    @if ($link)
        <a href="{{ $link }}" class="rounded text-sm font-semibold text-primary-ink hover:underline focus-ring">{{ $linkLabel }} &rarr;</a>
    @endif
</div>
