@php
    $nav = [
        ['label' => 'All Tools', 'url' => url('/all-tools'), 'active' => request()->is('all-tools')],
        ['label' => 'Categories', 'url' => url('/categories'), 'active' => request()->is('categories')],
        ['label' => 'Blog', 'url' => url('/blog'), 'active' => request()->is('blog', 'blog/*')],
        ['label' => 'About', 'url' => url('/about'), 'active' => request()->is('about')],
    ];
@endphp
<header
    x-data="{ open: false, close(focus = true) { this.open = false; document.body.classList.remove('overflow-hidden'); if (focus) this.$refs.toggle.focus() } }"
    x-effect="open && document.body.classList.add('overflow-hidden')"
    @keydown.escape.window="open && close()"
    @resize.window="open && innerWidth >= 768 && close(false)"
    class="sticky top-0 z-40 border-b border-line bg-surface"
>
    <div class="mx-auto flex h-14 max-w-6xl items-center justify-between gap-3 px-4 sm:px-6 md:h-16 md:gap-6 lg:px-8">
        <a href="{{ url('/') }}" aria-label="Toolbit home" class="flex shrink-0 items-center rounded-md focus-ring">
            <x-brand.logo />
        </a>

        <nav aria-label="Main" class="hidden md:block">
            <ul class="flex items-center gap-6">
                @foreach ($nav as $item)
                    <li>
                        <a href="{{ $item['url'] }}"
                           @if ($item['active']) aria-current="page" @endif
                           @class([
                               'rounded py-2 text-[13px] font-medium transition-colors duration-150 motion-reduce:transition-none focus-ring',
                               'text-primary-ink' => $item['active'],
                               'text-ink-muted hover:text-ink' => ! $item['active'],
                           ])>{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="flex items-center gap-2">
            <x-search variant="compact" id="header-search" class="hidden sm:block sm:w-48 lg:w-64" />
            <x-theme-toggle />
            <button type="button" x-ref="toggle" @click="open ? close() : open = true"
                    :aria-expanded="open.toString()" aria-expanded="false" aria-controls="mobile-menu"
                    class="grid size-10 place-items-center rounded-[10px] border border-line bg-surface text-ink hover:border-primary md:hidden focus-ring">
                <span class="sr-only" x-text="open ? 'Close menu' : 'Open menu'">Open menu</span>
                <x-icons.menu class="size-6" x-show="!open" />
                <x-icons.x class="size-6" x-show="open" x-cloak />
            </button>
        </div>
    </div>

    <div id="mobile-menu" x-show="open" x-cloak class="absolute inset-x-0 top-14 max-h-[calc(100dvh-3.5rem)] overflow-y-auto border-b border-line bg-surface shadow-lg md:hidden">
        <div class="p-4 sm:hidden">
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
                               'bg-primary-soft text-primary-ink' => $item['active'],
                               'text-ink' => ! $item['active'],
                           ])>{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</header>
