{{-- Button or link. variant: primary|secondary|ghost; size: md|sm. Renders <a> when href is set. --}}
@props(['variant' => 'primary', 'size' => 'md', 'href' => null])
@php
    $classes = \Illuminate\Support\Arr::toCssClasses([
        'inline-flex items-center justify-center gap-2 rounded-xl font-semibold transition-colors duration-150 motion-reduce:transition-none focus-ring active:translate-y-px',
        'h-11 px-5 text-[15px]' => $size === 'md',
        'h-10 px-4 text-sm' => $size === 'sm',
        'bg-primary text-white hover:bg-primary-dark' => $variant === 'primary',
        'border border-line bg-surface text-ink hover:border-primary' => $variant === 'secondary',
        'text-primary-ink hover:bg-primary-soft' => $variant === 'ghost',
    ]);
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button', 'class' => $classes]) }}>{{ $slot }}</button>
@endif
