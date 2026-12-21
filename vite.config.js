import { globSync } from 'node:fs';
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

// Global entries shared by every page.
const globalEntries = ['resources/css/app.css', 'resources/js/app.js'];

// Module entries (Phase 2): each tool module registers its own explicit
// entries here, e.g. 'modules/WordCounter/Assets/js/word-counter.js'.
// Never serve raw module source from public/.
// Per-tool assets: screenshots in tools/<slug>/screenshots are versioned via the
// Vite manifest and referenced with Vite::asset(); never served raw from public/.
const moduleEntries = [...globSync('tools/*/screenshots/*.{jpg,jpeg,png,webp}'), ...globSync('tools/*/icon.{svg,png,webp}')];

// Brand files (favicon) and fonts (preloaded from the layout), versioned through the manifest.
const brandEntries = [...globSync('resources/images/brand/*.svg'), ...globSync('resources/fonts/*.woff2')];

// Blog images, named by `image:` in content/blog/*.md front matter.
const blogEntries = globSync('resources/images/blog/*.{jpg,jpeg,png,webp}');

export default defineConfig({
    plugins: [
        laravel({
            input: [...globalEntries, ...brandEntries, ...blogEntries, ...moduleEntries],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
