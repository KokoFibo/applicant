import { computed, watchEffect } from 'vue'
import { usePage } from '@inertiajs/vue3'

function hexToRgb(hex) {
    const normalized = String(hex || '').replace('#', '')
    if (!/^[0-9a-f]{6}$/i.test(normalized)) return null
    return [
        parseInt(normalized.slice(0, 2), 16),
        parseInt(normalized.slice(2, 4), 16),
        parseInt(normalized.slice(4, 6), 16),
    ]
}

function shade(rgb, factor) {
    const target = factor < 0 ? 0 : 255
    const amount = Math.abs(factor)
    return rgb.map((channel) => Math.round(channel + (target - channel) * amount))
}

export function useBrandTheme() {
    const page = usePage()
    const tenant = computed(() => page.props.tenant)

    watchEffect(() => {
        const root = document.documentElement
        const color = tenant.value?.primary_color || '#b7352c'
        const rgb = hexToRgb(color) || [183, 53, 44]
        root.style.setProperty('--brand', color)
        root.style.setProperty('--brand-rgb', rgb.join(', '))
        root.style.setProperty('--brand-dark', `rgb(${shade(rgb, -0.33).join(', ')})`)
        root.style.setProperty('--brand-soft', `rgba(${rgb.join(', ')}, 0.10)`)
        root.style.setProperty('--brand-softer', `rgba(${rgb.join(', ')}, 0.055)`)
        document.querySelector('meta[name="theme-color"]')?.setAttribute('content', color)

    })

    return { tenant }
}
