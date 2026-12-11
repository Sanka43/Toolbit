{{-- Supporting tool page (how-to-install, changelog, ...). --}}
@php $label = ['how-to-install' => 'How to install', 'changelog' => 'Changelog', 'download' => 'Download'][$pageSlug] ?? \Illuminate\Support\Str::headline($pageSlug); @endphp
<x-layouts.app
    :title="($page['title'] ?: $tool->name.' '.$label).' | Toolbit'"
    :description="$page['description'] ?: $tool->description"
    :canonical="url('/'.$tool->slug.'/'.$pageSlug)"
    :breadcrumbs="[['label' => 'Home', 'url' => url('/')], ['label' => $tool->category->name, 'url' => url('/'.$tool->category->slug)], ['label' => $tool->name, 'url' => url('/'.$tool->slug)], ['label' => $label]]">
    <div class="mx-auto max-w-6xl px-4 pt-4 pb-12 sm:px-6 lg:px-8">
        <article class="prose-content install-steps">{!! $page['html'] !!}</article>
        <div class="mt-10 max-w-prose rounded-xl border border-line bg-bg-subtle p-5">
            <p class="font-semibold">Get {{ $tool->name }}</p>
            <p class="mt-1 text-sm text-ink-muted">Download links for every platform are on the {{ $tool->name }} page. Downloads come directly from GitHub.</p>
            <a href="{{ url('/'.$tool->slug) }}#download" class="mt-4 inline-flex h-11 items-center gap-2 rounded-lg bg-primary px-5 font-semibold text-white hover:bg-primary-dark focus-ring">Go to downloads <x-icons.arrow-right class="size-4" /></a>
        </div>
    </div>
</x-layouts.app>
