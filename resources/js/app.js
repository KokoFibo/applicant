import '../css/app.css'
import 'primeicons/primeicons.css'

import { createApp, h } from 'vue'
import { createInertiaApp } from '@inertiajs/vue3'
import PrimeVue from 'primevue/config'
import Aura from '@primeuix/themes/aura'
import ToastService from 'primevue/toastservice'
import ConfirmationService from 'primevue/confirmationservice'

createInertiaApp({
    title: (title) => {
        const applicationName = document.querySelector('meta[name="application-name"]')?.content || 'Portal Karier'
        return title ? `${title} · ${applicationName}` : applicationName
    },
    resolve: (name) => {
        const pages = import.meta.glob('./Pages/**/*.vue')
        const page = pages[`./Pages/${name}.vue`]

        if (!page) {
            throw new Error(`Halaman Inertia tidak ditemukan: ${name}`)
        }

        return page()
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(PrimeVue, {
                ripple: true,
                theme: {
                    preset: Aura,
                    options: {
                        darkModeSelector: false,
                        cssLayer: false,
                    },
                },
            })
            .use(ToastService)
            .use(ConfirmationService)
            .mount(el)
    },
    progress: {
        color: '#0f766e',
        showSpinner: false,
    },
})
