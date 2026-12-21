import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// "/" focuses the page's search box (hero on home, header elsewhere).
document.addEventListener('keydown', (e) => {
    if (e.key !== '/' || e.ctrlKey || e.metaKey || e.altKey) return;
    const t = e.target;
    if (t instanceof HTMLElement && (t.isContentEditable || /^(INPUT|TEXTAREA|SELECT)$/.test(t.tagName))) return;
    const box = document.querySelector('#hero-search') ?? [...document.querySelectorAll('input[type="search"]')].find((el) => el.offsetParent !== null);
    if (box) {
        e.preventDefault();
        box.focus();
    }
});
