@props(['tool', 'new' => false])
<a href="{{ url('/'.$tool->slug) }}"
   class="group relative flex gap-4 rounded-xl border border-line bg-white p-4 transition-colors duration-150 hover:border-line-strong hover:shadow-sm motion-reduce:transition-none md:p-5 focus-ring">
    <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-primary-soft text-primary">
        <x-dynamic-component :component="$tool->category?->iconComponent() ?? 'icons.logo'" class="size-5" />
    </span>
    <span class="min-w-0">
        <h3 class="text-base font-semibold text-ink group-hover:text-primary md:text-lg">{{ $tool->name }}</h3>
        @if ($tool->description)
            <p class="mt-1 line-clamp-2 text-sm text-ink-muted">{{ $tool->description }}</p>
        @endif
    </span>
    @if ($new)
        <span class="absolute right-3 top-3 rounded-full bg-primary-soft px-2 py-0.5 text-xs font-semibold text-primary">New</span>
    @endif
</a>
