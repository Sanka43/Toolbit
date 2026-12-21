{{-- Mark + wordmark. "on" = auto (follows theme) | dark (always on a dark background, e.g. the footer). --}}
@props(['on' => 'auto'])
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2']) }}>
    @if ($on === 'dark')
        <x-brand.mark variant="dark" />
    @else
        <x-brand.mark class="logo-light size-8" />
        <x-brand.mark variant="dark" class="logo-dark size-8" />
    @endif
    <span @class(['font-display text-[21px] leading-none font-bold tracking-[-0.03em]', 'text-white' => $on === 'dark', 'text-ink' => $on !== 'dark'])>Tool<span @class(['text-[#60A5FA]' => $on === 'dark', 'text-primary' => $on !== 'dark'])>Bit</span></span>
</span>
