<x-layouts.app
    :title="$q !== '' ? 'Search results for “'.$q.'” | Toolbit' : 'All Free Online Tools | Toolbit'"
    description="Browse every free online tool on Toolbit, from text and image tools to PDF, developer, calculator and network utilities."
    :canonical="url('/all-tools')"
    :robots="($q !== '' || ! $hasTools) ? 'noindex, follow' : null"
    :breadcrumbs="[['label' => 'Home', 'url' => url('/')], ['label' => 'All Tools']]">
    <div class="mx-auto max-w-6xl px-4 pb-12 sm:px-6 lg:px-8">
        <h1 class="mt-4 text-[30px] leading-9 font-bold md:text-[40px] md:leading-[48px]">All tools</h1>
        @if ($intro ?? null)<div class="prose-content mt-4 max-w-3xl">{!! $intro['html'] !!}</div>@endif
        <x-search class="mt-6 max-w-2xl" :value="$q" id="tools-search" />

        @if ($tools->isNotEmpty())
            <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($tools as $tool)<x-tool-card :tool="$tool" />@endforeach
            </div>
        @else
            <div class="mt-10 flex flex-col items-start gap-2">
                <x-icons.search class="size-8 text-ink-faint" />
                @if ($q !== '')
                    <p class="break-words [overflow-wrap:anywhere] text-ink-muted">No tools match “{{ $q }}”.</p>
                @else
                    <p class="text-ink-muted">The first tools are being built and tested. They will appear here once they work.</p>
                @endif
                <a href="{{ url('/categories') }}" class="rounded text-sm font-semibold text-primary hover:text-primary-dark focus-ring">Browse categories &rarr;</a>
            </div>
        @endif
    </div>
</x-layouts.app>
