import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [laravel({
            input: [
            'resources/scss/main.scss',
            'resources/js/app.js',
            // 'resources/js/panelist-login-background.js', // <- add
            // 'resources/scss/management.scss',
        ], 
            refresh: true,
        }),
    ],
    server: {
        host: '127.0.0.1',
        port: 3000,
    },
});
