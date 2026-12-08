@props(['variant' => 'hero', 'id' => 'hero-search', 'value' => ''])
@php $hero = $variant === 'hero'; @endphp
<form role="search" method="GET" action="{{ url('/all-tools') }}" {{ $attributes->merge(['class' => 'relative w-full']) }}>
    <label for="{{ $id }}" class="sr-only">Search tools</label>
    <x-icons.search @class(['pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-ink-faint']) />
    <input id="{{ $id }}" type="search" name="q" value="{{ $value }}" maxlength="100" autocomplete="off"
           placeholder="Search free tools, e.g. word counter"
           @class([
               'w-full rounded-full border border-line-strong bg-white pl-12 text-base text-ink placeholder:text-ink-faint focus-ring',
               'h-14 pr-16 shadow-sm sm:pr-28' => $hero,
               'h-11 pr-14' => ! $hero,
           ])>
    <button type="submit" aria-label="Search tools"
            @class([
                'absolute top-1/2 flex -translate-y-1/2 items-center justify-center gap-2 rounded-full bg-primary font-semibold text-white transition-colors duration-150 hover:bg-primary-dark motion-reduce:transition-none focus-ring',
                'right-2 h-10 px-3 sm:px-5' => $hero,
                'right-1 h-9 px-3' => ! $hero,
            ])>
        <x-icons.search @class(['size-5', 'sm:hidden' => $hero]) />
        @if ($hero)<span class="hidden sm:inline">Search</span>@endif
    </button>
</form>
