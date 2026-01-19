import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: false, // Disable HMR completely
        }),
        tailwindcss(),
    ],
    server: {
        hmr: false, // Disable Hot Module Replacement
        watch: null, // Disable file watching
    },
});
