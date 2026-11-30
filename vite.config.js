import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'
import vue from '@vitejs/plugin-vue'

export default defineConfig({
    // The frontend does not consume VITE_* variables. Keep env loading pointed at
    // an empty frontend directory so the private backend .env is never read.
    envDir: 'resources',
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
