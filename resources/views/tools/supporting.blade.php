{{-- Minimal supporting page (Forge, 2.3). Pixel restyles in 2.5. --}}
<x-layouts.app
    :title="($page['title'] ?: $tool->name.' '.\Illuminate\Support\Str::headline($pageSlug)).' | Toolbit'"
    :description="$page['description'] ?: $tool->description"
    :canonical="url('/'.$tool->slug.'/'.$pageSlug)"
    :breadcrumbs="[['label' => 'Home', 'url' => url('/')], ['label' => $tool->name, 'url' => url('/'.$tool->slug)], ['label' => \Illuminate\Support\Str::headline($pageSlug)]]">
    <div class="prose mx-auto max-w-3xl px-4 pb-8 sm:px-6">{!! $page['html'] !!}</div>
</x-layouts.app>
