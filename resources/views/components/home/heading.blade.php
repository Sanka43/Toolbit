{{-- Home section heading: title, lead, optional right-side link (shortLabel replaces linkLabel below sm). --}}
@props(['id', 'title', 'lead' => null, 'link' => null, 'linkLabel' => null, 'shortLabel' => null])
<div class="mb-4 flex items-center justify-between gap-4 sm:mb-6 sm:items-end">
    <div class="min-w-0">
        <h2 id="{{ $id }}" class="text-[22px] leading-[30px] font-bold sm:text-[32px] sm:leading-10">{{ $title }}</h2>
        @if ($lead)<p class="mt-1 hidden text-[15px] leading-6 text-ink-muted sm:block">{{ $lead }}</p>@endif
    </div>
    @if ($link)
        <a href="{{ $link }}" class="inline-flex shrink-0 items-center gap-1 rounded py-2 text-[13px] sm:py-0 font-medium text-primary-ink hover:underline focus-ring">@if ($shortLabel)<span class="sm:hidden">{{ $shortLabel }}</span><span class="hidden sm:inline">{{ $linkLabel }}</span>@else{{ $linkLabel }}@endif <x-icons.arrow-right class="size-4" /></a>
    @endif
</div>
