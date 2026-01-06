// vite.config.js

import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            // Adicione o novo arquivo CSS na lista de entrada
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/themes/filament.css', // <<-- Adicione esta linha
            ],
            refresh: true,
        }),
    ],
});