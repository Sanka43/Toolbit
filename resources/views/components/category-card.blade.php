@props(['category'])
<a href="{{ url('/'.$category->slug) }}"
   class="group flex flex-col rounded-xl border border-line bg-white p-4 transition-colors duration-150 hover:border-primary hover:shadow-sm motion-reduce:transition-none sm:p-5 focus-ring">
    <span class="grid size-10 place-items-center rounded-xl bg-primary-soft text-primary sm:size-12">
        <x-dynamic-component :component="$category->iconComponent()" class="size-6" />
    </span>
    <h3 class="mt-4 text-base font-semibold text-ink md:text-lg">{{ $category->name }}</h3>
    @if (($category->tools_count ?? 0) > 0)
        <p class="text-sm text-ink-muted">{{ trans_choice(':count tool|:count tools', $category->tools_count) }}</p>
    @endif
    <x-icons.arrow-right class="mt-3 size-4 text-primary transition-transform duration-150 group-hover:translate-x-0.5 motion-reduce:transition-none" />
</a>
