{{-- Toolbit T mark, redrawn from resources/images/brand/logo-mark.svg. variant: light|dark --}}
@props(['variant' => 'light'])
@php $d = $variant === 'dark'; @endphp
<svg {{ $attributes->merge(['class' => 'size-8']) }} viewBox="0 0 64 64" aria-hidden="true" focusable="false"><rect x="6" y="18" width="36" height="12" fill="{{ $d ? '#3B82F6' : '#2563EB' }}"/><path d="M22 30H44V18H54V46L38 58L22 50Z" fill="{{ $d ? '#3B82F6' : '#2563EB' }}"/><rect x="44" y="4" width="10" height="10" fill="{{ $d ? '#22D3EE' : '#2563EB' }}"/><path d="M22 41L38 58L22 50Z" fill="{{ $d ? '#020617' : '#101828' }}"/></svg>
