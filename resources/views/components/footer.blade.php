@php
    $footerCategories = \App\Models\Category::published()
        ->whereHas('tools', fn ($q) => $q->published())
        ->orderBy('sort_order')->get(['name', 'slug']);
    $popularTools = \App\Models\Tool::published()->where('is_featured', true)->orderBy('sort_order')->limit(6)->get(['name', 'slug']);
    $colTitle = 'font-sans text-[13px] font-medium tracking-normal text-white';
    $link = 'inline-block rounded py-1 sm:py-0 text-[13px] text-[#A3B1C6] hover:text-white focus-ring';
@endphp
<footer @class(['bg-navy py-8 sm:py-12 text-slate-300', 'mt-24' => ! request()->is('/')])>
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-x-4 gap-y-6 sm:grid-cols-3 sm:gap-8 lg:grid-cols-[5fr_2fr_3fr_2fr]">
            <div class="col-span-2 sm:col-span-3 lg:col-span-1">
                <a href="{{ url('/') }}" aria-label="Toolbit home" class="inline-block rounded focus-ring"><x-brand.logo on="dark" /></a>
                <p class="mt-3 max-w-sm text-[13px] leading-5 text-[#A3B1C6]">A free catalogue of open-source desktop and mobile tools. Every download links to the project's official GitHub repository.</p>
            </div>
            <div>
                <h2 class="{{ $colTitle }}">Tools</h2>
                <ul class="mt-2 sm:mt-3 sm:space-y-1">
                    <li><a href="{{ url('/all-tools') }}" class="{{ $link }}">All tools</a></li>
                    @foreach ($popularTools as $t)
                        <li><a href="{{ url('/'.$t->slug) }}" class="{{ $link }}">{{ $t->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h2 class="{{ $colTitle }}">Categories</h2>
                <ul class="mt-2 sm:mt-3 sm:space-y-1">
                    @foreach ($footerCategories as $c)
                        <li><a href="{{ url('/'.$c->slug) }}" class="{{ $link }}">{{ $c->name }}</a></li>
                    @endforeach
                    <li><a href="{{ url('/categories') }}" class="{{ $link }}">All categories</a></li>
                </ul>
            </div>
            <div class="col-span-2 sm:col-span-1">
                <h2 class="{{ $colTitle }}">Company</h2>
                <ul class="mt-2 flex flex-wrap gap-x-6 sm:mt-3 sm:block sm:space-y-1">
                    @foreach (['about' => 'About', 'contact' => 'Contact', 'blog' => 'Blog', 'privacy' => 'Privacy'] as $path => $label)
                        <li><a href="{{ url('/'.$path) }}" class="{{ $link }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="mt-6 flex sm:mt-10 flex-col gap-2 border-t border-[#22304D] pt-5 text-[13px] text-[#A3B1C6] sm:flex-row sm:justify-between">
            <p>&copy; {{ date('Y') }} Toolbit. Tools belong to their developers; Toolbit does not endorse or host them.</p>
            <p>toolbit.vip</p>
        </div>
    </div>
</footer>
