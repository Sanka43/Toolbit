@props(['name'])
@if (config('ads.enabled') && config("ads.slots.{$name}", false))
    <aside aria-label="Advertisement" data-ad-slot="{{ $name }}" class="mx-auto my-8 w-full max-w-[728px] text-center">
        <p class="mb-1 text-xs text-ink-faint">Advertisement</p>
        <div class="min-h-[100px] rounded-xl border border-dashed border-line bg-bg-subtle md:min-h-[90px]"></div>
    </aside>
@endif
