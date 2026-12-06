import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { resolve } from 'path';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        viteStaticCopy({
            targets: [
                { src: 'resources/fonts/*.woff2', dest: 'fonts' },
            ],
        }),
    ],
    
    resolve: {
        alias: {
            '@': resolve(__dirname, 'resources/js'),
        },
    },
    build: {
        target: 'safari15',
        cssTarget: 'safari15',
        sourcemap: false,
        chunkSizeWarningLimit: 800,
        rollupOptions: {
            output: {
                manualChunks: {
                    chart: ['chart.js'],
                    tiptap: [
                        '@tiptap/core',
                        '@tiptap/starter-kit',
                        '@tiptap/extension-link',
                        '@tiptap/extension-placeholder',
                    ],
                    sortable: ['sortablejs'],
                },
            },
        },
    },
    server: {
        host: 'localhost',
        port: 5173,
        strictPort: true,
        hmr: { host: 'admin.repohelp.ru' },
        origin: 'https://admin.repohelp.ru',
        watch: {
            ignored: [
                '**/vendor/**',
                '**/node_modules/**',
                '**/storage/**',
                '**/.git/**',
                '**/public/build/**',
                '**/bootstrap/cache/**',
            ],
        },
    },
});