import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/css/theme-tefxia.css', 'resources/css/mobile.css', 'resources/css/vivid.css', 'resources/css/admin.css', 'resources/js/app.js', 'resources/js/admin.js'],
            refresh: true,
        }),
    ],
    build: {
        chunkSizeWarningLimit: 900,
    },
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
