{{-- Supporting tool page (how-to-install, changelog, ...). --}}
@php $label = ['how-to-install' => 'How to install', 'changelog' => 'Changelog', 'download' => 'Download'][$pageSlug] ?? \Illuminate\Support\Str::headline($pageSlug); @endphp
<x-layouts.app
    :title="($page['title'] ?: $tool->name.' '.$label).' | Toolbit'"
    :description="$page['description'] ?: $tool->description"
    :canonical="url('/'.$tool->slug.'/'.$pageSlug)"
    :breadcrumbs="[['label' => 'Home', 'url' => url('/')], ['label' => $tool->category->name, 'url' => url('/'.$tool->category->slug)], ['label' => $tool->name, 'url' => url('/'.$tool->slug)], ['label' => $label]]">
    <div class="mx-auto grid max-w-6xl grid-cols-[minmax(0,1fr)] items-start gap-6 px-4 pt-4 pb-10 sm:px-6 sm:pb-14 lg:grid-cols-12 lg:gap-8 lg:px-8">
        <div class="flex min-w-0 flex-col gap-6 lg:col-span-8">
            <article class="min-w-0 rounded-xl border border-line bg-surface p-4 sm:p-8"><div class="prose-content tool-prose install-steps">{!! $page['html'] !!}</div>
                @if ($nextStep ?? null)
                    <p class="mt-6 border-t border-line pt-4 text-[15px] leading-6" data-next-step>
                        <span class="font-semibold">Next step:</span>
                        <a href="{{ $nextStep['url'] }}" class="font-medium text-primary-ink underline-offset-2 hover:underline focus-ring">{{ $nextStep['label'] }}</a>
                    </p>
                @endif
            </article>
            <x-tool.panel :title="'Get '.$tool->name" small>
                <p class="text-[15px] leading-6 text-ink-muted">Download links for every platform are on the {{ $tool->name }} page. Downloads come directly from GitHub.</p>
                <a href="{{ url('/'.$tool->slug) }}#download" class="mt-4 inline-flex min-h-11 items-center gap-2 rounded-lg bg-primary px-5 font-semibold text-white hover:bg-primary-dark focus-ring dark:text-[#0b1220] dark:hover:bg-[#60a5fa]">Go to downloads <x-icons.arrow-right class="size-4" /></a>
            </x-tool.panel>
        </div>
        <div class="min-w-0 self-stretch lg:col-span-4"><x-tool.sidebar :tool="$tool" :pages="$pages" :current="$pageSlug" /></div>
    </div>
</x-layouts.app>
