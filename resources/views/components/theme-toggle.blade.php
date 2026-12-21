{{-- Light/dark switch. The head script sets the starting theme; this saves an explicit choice. --}}
<button type="button" x-data
        @click="const r = document.documentElement, t = r.dataset.theme === 'dark' ? 'light' : 'dark'; r.dataset.theme = t; try { localStorage.setItem('theme', t) } catch (e) {}"
        aria-label="Switch colour theme" title="Switch colour theme"
        {{ $attributes->merge(['class' => 'grid size-10 shrink-0 place-items-center rounded-[10px] border border-line bg-surface text-ink hover:border-primary focus-ring']) }}>
    <svg class="theme-moon size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></svg>
    <svg class="theme-sun size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
</button>
