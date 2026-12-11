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
const moduleEntries = globSync('tools/*/screenshots/*.{jpg,jpeg,png,webp}');

export default defineConfig({
    plugins: [
        laravel({
            input: [...globalEntries, ...moduleEntries],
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
