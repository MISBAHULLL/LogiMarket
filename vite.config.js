import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                // React SPA entry (optional, safely coexists with existing Blade views)
                'resources/js/main.tsx',
            ],
            refresh: true,
        }),
        tailwindcss(),
        react(),
    ],
});
