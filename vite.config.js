import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';
import tailwindcss from '@tailwindcss/vite';
import { ViteImageOptimizer } from 'vite-plugin-image-optimizer';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/vrx/main.jsx',
            ],
            refresh: true,
        }),
        react(),
        tailwindcss(),
        ViteImageOptimizer({
            jpg: { quality: 68 },
            jpeg: { quality: 68 },
            png: { quality: 70, compressionLevel: 9 },
            webp: { quality: 70 },
        }),
    ],
    build: {
        cssCodeSplit: true,
        assetsInlineLimit: 2048,
        rollupOptions: {
            output: {
                manualChunks(id) {
                    if (id.includes('node_modules/gsap')) return 'gsap';
                    if (id.includes('node_modules/react') || id.includes('node_modules/react-dom')) {
                        return 'react-vendor';
                    }
                    return undefined;
                },
            },
        },
    },
    server: {
        host: '127.0.0.1',
        port: 5173,
        strictPort: true,
        cors: true,
        hmr: {
            host: '127.0.0.1',
            port: 5173,
        },
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
