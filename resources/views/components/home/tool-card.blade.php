{{-- Home tool card: name, version, description, platforms (manifest/GitHub data only). --}}
@props(['tool'])
@php
    $platformNames = ['windows' => 'Windows', 'macos' => 'macOS', 'linux' => 'Linux', 'android' => 'Android', 'ios' => 'iOS', 'web' => 'Web'];
    $platforms = collect($tool->platforms ?? [])->filter(fn ($p) => isset($platformNames[$p]));
@endphp
<article class="relative flex h-full flex-col justify-between gap-4 rounded-xl border border-line bg-surface p-4 sm:p-6 transition-colors duration-[120ms] ease-out hover:border-primary motion-reduce:transition-none">
    <div class="flex flex-col gap-3 sm:gap-4">
        <div class="flex items-center gap-4">
            <span class="grid size-10 sm:size-11 shrink-0 place-items-center overflow-hidden rounded-lg border border-line bg-surface" aria-hidden="true">
                @if ($icon = $tool->iconUrl())
                    <img src="{{ $icon }}" alt="" width="44" height="44" loading="lazy" decoding="async" class="size-full object-contain p-1">
                @else
                    <x-brand.mark class="size-6 opacity-25" />
                @endif
            </span>
            <div class="min-w-0">
                <h3 class="text-lg leading-[26px] font-semibold tracking-normal">
                    <a href="{{ url('/'.$tool->slug) }}" class="rounded text-ink after:absolute after:inset-0 after:rounded-xl after:content-[''] focus-ring">{{ $tool->name }}</a>
                </h3>
                @if ($tool->version)<p class="truncate font-mono text-xs leading-[18px] font-medium text-ink-muted tabular-nums">{{ $tool->version }}</p>@endif
            </div>
        </div>
        @if ($tool->description)<p class="line-clamp-3 text-sm leading-[22px] sm:text-[15px] sm:leading-6 text-pretty text-ink-muted">{{ $tool->description }}</p>@endif
    </div>
    <div class="flex items-center justify-between gap-2 border-t border-line pt-3">
        <div class="flex flex-wrap items-center gap-1">
            @foreach ($platforms as $p)<span class="rounded-full bg-bg-subtle px-2 py-0.5 text-[11px] leading-4 font-semibold tracking-[0.2px] text-ink-muted">{{ $platformNames[$p] }}</span>@endforeach
        </div>
        <span class="inline-flex shrink-0 items-center gap-1 text-[13px] font-medium text-primary-ink" aria-hidden="true">View tool <x-icons.arrow-right class="size-4" /></span>
    </div>
</article>
