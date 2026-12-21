{{-- Compact category card: icon + name + real published-tool count. --}}
@props(['category'])
@php $count = (int) ($category->tools_count ?? 0); @endphp
<x-card size="sm" :hover="true" inner="flex">
    <a href="{{ url('/'.$category->slug) }}" class="flex min-h-[104px] w-full flex-col gap-2 p-3.5 text-ink focus:outline-none focus-visible:bg-primary-soft">
        <span class="grid size-8 place-items-center rounded-lg bg-primary-soft text-primary-ink">
            <x-dynamic-component :component="$category->iconComponent()" class="size-[18px]" />
        </span>
        <span class="text-sm leading-5 font-semibold">{{ $category->name }}</span>
        <span class="mt-auto text-xs text-ink-muted tabular-nums">{{ $count > 0 ? trans_choice(':count tool|:count tools', $count) : 'No tools yet' }}</span>
    </a>
</x-card>
