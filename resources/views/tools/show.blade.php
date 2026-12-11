{{-- Minimal default tool page (Forge, 2.3). Pixel replaces the layout in 2.5; keep the data contract. --}}
<x-layouts.app
    :title="($page['title'] ?? $tool->name).' | Toolbit'"
    :description="$page['description'] ?? $tool->description"
    :canonical="url('/'.$tool->slug)"
    :breadcrumbs="[['label' => 'Home', 'url' => url('/')], ['label' => $tool->category->name, 'url' => url('/'.$tool->category->slug)], ['label' => $tool->name]]">
    <div class="mx-auto max-w-6xl px-4 pb-8 sm:px-6 lg:px-8">
        <h1 class="mt-4 text-3xl font-bold">{{ $tool->name }}</h1>
        <p class="mt-2 text-ink-muted">{{ $tool->description }}</p>

        <ul class="mt-6 flex flex-wrap gap-3">
            @foreach ($tool->downloads ?? [] as $download)
                <li><a href="{{ $download['url'] }}" rel="nofollow noopener" data-platform="{{ $download['platform'] }}" class="inline-flex min-h-11 items-center rounded-lg bg-primary px-4 font-semibold text-white focus-ring">Download {{ $download['label'] }}@if (! empty($download['size_bytes'])) ({{ \Illuminate\Support\Number::fileSize($download['size_bytes'], 1) }})@endif</a></li>
            @endforeach
            <li><a href="{{ $tool->fallback_url }}" rel="nofollow noopener" class="inline-flex min-h-11 items-center rounded-lg border border-line px-4 font-semibold focus-ring">All releases on GitHub</a></li>
        </ul>

        <dl class="mt-6 grid gap-2 text-sm sm:grid-cols-2">
            @if ($tool->version)<div><dt class="font-semibold">Version</dt><dd>{{ $tool->version }}</dd></div>@endif
            <div><dt class="font-semibold">License</dt><dd>{{ $tool->license ?: 'See repository' }}</dd></div>
            <div><dt class="font-semibold">Source</dt><dd><a href="{{ $tool->repo_url }}" rel="noopener" class="text-primary">{{ \Illuminate\Support\Str::after($tool->repo_url, 'https://github.com/') }}</a></dd></div>
            @if ($tool->homepage_url)<div><dt class="font-semibold">Website</dt><dd><a href="{{ $tool->homepage_url }}" rel="nofollow noopener" class="text-primary">{{ parse_url($tool->homepage_url, PHP_URL_HOST) }}</a></dd></div>@endif
        </dl>

        @if ($page)
            <div class="prose mt-8 max-w-none">{!! $page['html'] !!}</div>
        @endif

        @if ($pages)
            <ul class="mt-6 space-y-1">
                @foreach ($pages as $p)<li><a href="{{ url('/'.$tool->slug.'/'.$p) }}" class="text-primary">{{ \Illuminate\Support\Str::headline($p) }}</a></li>@endforeach
            </ul>
        @endif

        @if ($related->isNotEmpty())
            <h2 class="mt-10 text-xl font-bold">Related tools</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">@foreach ($related as $r)<x-tool-card :tool="$r" />@endforeach</div>
        @endif
    </div>
</x-layouts.app>
