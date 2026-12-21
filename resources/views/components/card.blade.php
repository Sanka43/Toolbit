{{-- Pixel-Bit card: bottom-right diagonal cut. size: sm|md. hover: lift + brand border + pixel particles. --}}
@props(['size' => 'md', 'hover' => false, 'as' => 'div', 'inner' => ''])
<{{ $as }} {{ $attributes->class(['cut', 'cut-sm' => $size === 'sm', 'cut-hover pixel-host' => $hover]) }}>
    <div class="cut-in {{ $inner }}">{{ $slot }}</div>
    @if ($hover)<x-pixel-bits />@endif
</{{ $as }}>
