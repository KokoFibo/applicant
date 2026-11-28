<script setup>
import Toast from 'primevue/toast'
import SiteHeader from '@/components/SiteHeader.vue'
import SiteFooter from '@/components/SiteFooter.vue'
import FlashAlerts from '@/components/FlashAlerts.vue'
import { useBrandTheme } from '@/composables/useBrandTheme'

useBrandTheme()
</script>

<template>
    <div class="public-shell">
        <SiteHeader />
        <main class="public-main">
            <FlashAlerts />
            <slot />
        </main>
        <SiteFooter />
        <Toast position="top-right" />
    </div>
</template>
