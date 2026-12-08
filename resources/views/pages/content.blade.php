<x-layouts.app
    :title="str_contains($page['title'], 'Toolbit') ? $page['title'] : $page['title'].' | Toolbit'"
    :description="$page['description']"
    :canonical="url('/'.$slug)"
    :breadcrumbs="[['label' => 'Home', 'url' => url('/')], ['label' => \Illuminate\Support\Str::of($page['title'])->before(' Toolbit')->trim()->value() ?: $page['title']]]">
    <article class="prose-content mx-auto max-w-6xl px-4 pt-4 pb-12 sm:px-6 lg:px-8">
        <div class="max-w-prose">{!! $page['html'] !!}</div>
    </article>
</x-layouts.app>
