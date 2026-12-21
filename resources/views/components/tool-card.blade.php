{{-- Tool card: name, repo, description, version + platforms (manifest/GitHub data only). --}}
@props(['tool', 'new' => false])
@php
    $platformNames = ['windows' => 'Windows', 'macos' => 'macOS', 'linux' => 'Linux', 'android' => 'Android', 'ios' => 'iOS', 'web' => 'Web'];
    $platforms = collect($tool->platforms ?? [])->filter(fn ($p) => isset($platformNames[$p]))->values();
    $repo = $tool->repo_url ? \Illuminate\Support\Str::after($tool->repo_url, 'https://github.com/') : null;
@endphp
<x-card as="article" :hover="true" inner="flex flex-col gap-3.5 p-5">
    <div class="flex items-center gap-3.5">
        <span class="grid size-12 shrink-0 place-items-center overflow-hidden rounded-xl border border-line bg-surface" aria-hidden="true">
            @if ($icon = $tool->iconUrl())
                <img src="{{ $icon }}" alt="" width="48" height="48" loading="lazy" decoding="async" class="size-full object-contain p-1">
            @else
                <x-brand.mark class="size-7 opacity-25" />
            @endif
        </span>
        <div class="min-w-0">
            <h3 class="text-[19px] leading-6 font-bold">
                <a href="{{ url('/'.$tool->slug) }}" class="rounded text-ink after:absolute after:inset-0 after:content-[''] hover:text-primary-ink focus-ring">{{ $tool->name }}</a>
            </h3>
            @if ($repo)<p class="truncate font-mono text-[12.5px] text-ink-muted">{{ $repo }}</p>@endif
        </div>
        @if ($new)<x-badge variant="version" class="ml-auto self-start">New</x-badge>@endif
    </div>
    @if ($tool->description)
        <p class="line-clamp-3 text-[14.5px] leading-6 text-ink-muted">{{ $tool->description }}</p>
    @endif
    @if ($tool->version || $platforms->isNotEmpty())
        <div class="flex flex-wrap gap-1.5">
            @if ($tool->version)<x-badge variant="version">{{ $tool->version }}</x-badge>@endif
            @foreach ($platforms as $p)<x-badge>{{ $platformNames[$p] }}</x-badge>@endforeach
        </div>
    @endif
    <div class="mt-auto flex items-center justify-between gap-3 border-t border-dashed border-line pt-3.5 text-[13px] text-ink-muted">
        <span class="min-w-0 truncate">{{ $tool->category?->name }}@if ($tool->released_at) · released <time datetime="{{ $tool->released_at->toDateString() }}">{{ $tool->released_at->format('j M Y') }}</time>@endif</span>
        <span class="inline-flex h-[38px] shrink-0 items-center rounded-xl bg-primary px-3.5 text-sm font-semibold text-white" aria-hidden="true">View tool</span>
    </div>
</x-card>
