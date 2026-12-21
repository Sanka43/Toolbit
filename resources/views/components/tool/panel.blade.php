{{-- Tool page card: bordered surface with an optional H2 (plain text). --}}
@props(['title' => null, 'small' => false])
<section {{ $attributes->class('min-w-0 rounded-xl border border-line bg-surface p-4 sm:p-6') }} @if ($title) aria-label="{{ $title }}" @endif>
    @if ($title)
        <h2 @class(['mb-3 font-semibold', 'text-lg leading-[26px]' => $small, 'text-xl leading-7 sm:text-2xl sm:leading-8' => ! $small])>{{ $title }}</h2>
    @endif
    {{ $slot }}
</section>
