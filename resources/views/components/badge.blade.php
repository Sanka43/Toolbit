{{-- Small pill. variant: neutral|version. --}}
@props(['variant' => 'neutral'])
<span {{ $attributes->class([
    'inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium',
    'border border-line bg-bg-subtle text-ink' => $variant === 'neutral',
    'bg-primary-soft text-primary-ink tabular-nums' => $variant === 'version',
]) }}>{{ $slot }}</span>
