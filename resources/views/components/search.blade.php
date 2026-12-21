@props(['variant' => 'hero', 'id' => 'hero-search', 'value' => ''])
@php $hero = $variant === 'hero'; @endphp
<form role="search" method="GET" action="{{ url('/all-tools') }}" {{ $attributes->merge(['class' => 'w-full']) }}>
    <div @class([
        'flex items-center border bg-surface text-left transition-colors duration-150 focus-within:border-primary motion-reduce:transition-none',
        'gap-3 rounded-2xl border-[1.5px] border-line py-1.5 pr-1.5 pl-3.5 shadow-[0_12px_40px_-20px_rgb(37_99_235/0.5)] sm:rounded-[20px] sm:py-2 sm:pr-2 sm:pl-5' => $hero,
        'gap-2 rounded-[10px] border-line bg-bg-subtle py-1 pr-1 pl-3' => ! $hero,
    ])>
        <x-icons.search @class(['shrink-0 text-ink-muted', 'size-5' => $hero, 'size-4' => ! $hero]) />
        <label for="{{ $id }}" class="sr-only">Search tools</label>
        <input id="{{ $id }}" type="search" name="q" value="{{ $value }}" maxlength="100" autocomplete="off"
               placeholder="{{ $hero ? 'Search tools, e.g. sideloader, games' : 'Search tools' }}"
               @class([
                   'min-w-0 flex-1 bg-transparent text-ink placeholder:text-ink-faint focus:outline-none',
                   'h-11 text-[17px]' => $hero,
                   'h-9 text-base sm:h-8 sm:text-sm' => ! $hero,
               ])>
        @if ($hero)
            <button type="submit" class="inline-flex h-11 shrink-0 items-center gap-2 rounded-xl bg-primary px-3.5 font-semibold text-white transition-colors duration-150 hover:bg-primary-dark motion-reduce:transition-none sm:px-5 focus-ring">
                <span class="sr-only sm:not-sr-only">Search</span>
                <x-icons.arrow-right class="size-[18px]" />
            </button>
        @else
            <kbd class="hidden rounded-[5px] border border-line px-1.5 text-[11px] font-medium text-ink-muted sm:inline">/</kbd>
            <button type="submit" class="sr-only">Search</button>
        @endif
    </div>
</form>
