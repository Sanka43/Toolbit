@php
    $nav = [
        ['label' => 'Home', 'url' => url('/'), 'active' => request()->is('/')],
        ['label' => 'All Tools', 'url' => url('/all-tools'), 'active' => request()->is('all-tools')],
        ['label' => 'Categories', 'url' => url('/categories'), 'active' => request()->is('categories')],
        ['label' => 'Blog', 'url' => url('/blog'), 'active' => request()->is('blog', 'blog/*')],
        ['label' => 'About', 'url' => url('/about'), 'active' => request()->is('about')],
        ['label' => 'Contact', 'url' => url('/contact'), 'active' => request()->is('contact')],
    ];
@endphp
<header
    x-data="{ open: false, close(focus = true) { this.open = false; document.body.classList.remove('overflow-hidden'); if (focus) this.$refs.toggle.focus() } }"
    x-effect="open && document.body.classList.add('overflow-hidden')"
    @keydown.escape.window="open && close()"
    class="sticky top-0 z-40 border-b border-line bg-white/95 backdrop-blur"
>
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <a href="{{ url('/') }}" aria-label="Toolbit home" class="flex items-center gap-2 rounded-md text-xl font-extrabold tracking-tight text-ink focus-ring">
            <x-icons.logo class="size-6 text-primary" />
            <span>Tool<span class="text-primary">bit</span></span>
        </a>

        <nav aria-label="Main" class="hidden lg:block">
            <ul class="flex items-center gap-1">
                @foreach ($nav as $item)
                    <li>
                        <a href="{{ $item['url'] }}"
                           @if ($item['active']) aria-current="page" @endif
                           @class([
                               'rounded-md px-3 py-2 text-sm font-medium transition-colors duration-150 motion-reduce:transition-none focus-ring',
                               'bg-primary-soft text-primary' => $item['active'],
                               'text-ink-muted hover:text-ink' => ! $item['active'],
                           ])>{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="flex items-center gap-1">
            <a href="{{ url('/all-tools') }}" aria-label="Search tools"
               @if (request()->is('/')) @click.prevent="document.getElementById('hero-search')?.focus()" @endif
               class="hidden size-11 place-items-center rounded-lg text-ink-muted hover:bg-bg-subtle hover:text-ink md:grid focus-ring">
                <x-icons.search />
            </a>
            <button type="button" x-ref="toggle" @click="open ? close() : open = true"
                    :aria-expanded="open.toString()" aria-expanded="false" aria-controls="mobile-menu"
                    class="grid size-11 place-items-center rounded-lg text-ink hover:bg-bg-subtle lg:hidden focus-ring">
                <span class="sr-only" x-text="open ? 'Close menu' : 'Open menu'">Open menu</span>
                <x-icons.menu class="size-6" x-show="!open" />
                <x-icons.x class="size-6" x-show="open" x-cloak />
            </button>
        </div>
    </div>

    <div id="mobile-menu" x-show="open" x-cloak class="absolute inset-x-0 top-16 max-h-[calc(100vh-4rem)] overflow-y-auto border-b border-line bg-white shadow-lg lg:hidden">
        <div class="p-4">
            <x-search variant="compact" id="mobile-search" />
        </div>
        <nav aria-label="Mobile">
            <ul class="border-t border-line">
                @foreach ($nav as $item)
                    <li>
                        <a href="{{ $item['url'] }}" @click="close(false)"
                           @if ($item['active']) aria-current="page" @endif
                           @class([
                               'flex h-12 items-center border-b border-line px-4 text-base font-medium focus-ring',
                               'bg-primary-soft text-primary' => $item['active'],
                               'text-ink' => ! $item['active'],
                           ])>{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</header>
