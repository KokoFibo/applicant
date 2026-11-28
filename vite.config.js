import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'
import vue from '@vitejs/plugin-vue'

export default defineConfig({
    // The frontend does not consume VITE_* secrets. Keep Vite from reading the
    // private backend .env file and bundle exposed values into client assets.
    envDir: 'resources/js',
    plugins: [
        laravel({
            input: ['resources/legacy-src/main.js'],
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    resolve: {
        alias: {
            '@': '/resources/legacy-src',
        },
    },
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
})
