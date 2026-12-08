@php
    $footerCategories = \App\Models\Category::published()->orderBy('sort_order')->get(['name', 'slug']);
    $popularTools = \App\Models\Tool::published()->where('is_featured', true)->orderBy('sort_order')->limit(6)->get(['name', 'slug']);
    $colTitle = 'text-xs font-semibold uppercase tracking-wide text-ink';
    $link = 'rounded text-sm text-ink-muted hover:text-primary focus-ring';
@endphp
<footer class="mt-16 border-t border-line bg-bg-subtle py-12">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-8 md:grid-cols-4">
            <div class="col-span-2 md:col-span-1">
                <a href="{{ url('/') }}" aria-label="Toolbit home" class="rounded text-xl font-extrabold tracking-tight text-ink focus-ring">Tool<span class="text-primary">bit</span></a>
                <p class="mt-2 text-sm text-ink-muted">Small, focused online tools for everyday tasks.</p>
            </div>
            @if ($footerCategories->isNotEmpty())
                <div>
                    <h2 class="{{ $colTitle }}">Categories</h2>
                    <ul class="mt-4 space-y-2">
                        @foreach ($footerCategories as $c)
                            <li><a href="{{ url('/'.$c->slug) }}" class="{{ $link }}">{{ $c->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if ($popularTools->isNotEmpty())
                <div>
                    <h2 class="{{ $colTitle }}">Popular tools</h2>
                    <ul class="mt-4 space-y-2">
                        @foreach ($popularTools as $t)
                            <li><a href="{{ url('/'.$t->slug) }}" class="{{ $link }}">{{ $t->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div>
                <h2 class="{{ $colTitle }}">Company</h2>
                <ul class="mt-4 space-y-2">
                    <li><a href="{{ url('/about') }}" class="{{ $link }}">About</a></li>
                    <li><a href="{{ url('/contact') }}" class="{{ $link }}">Contact</a></li>
                    <li><a href="{{ url('/blog') }}" class="{{ $link }}">Blog</a></li>
                    <li><a href="{{ url('/privacy') }}" class="{{ $link }}">Privacy Policy</a></li>
                </ul>
            </div>
        </div>
        <div class="mt-10 flex flex-col gap-2 border-t border-line pt-6 text-sm text-ink-muted sm:flex-row sm:justify-between">
            <p>&copy; {{ date('Y') }} Toolbit</p>
        </div>
    </div>
</footer>
