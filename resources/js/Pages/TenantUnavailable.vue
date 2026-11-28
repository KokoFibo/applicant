<script setup>
import { Link } from '@inertiajs/vue3'
import Button from 'primevue/button'
import GuestLayout from '@/layouts/GuestLayout.vue'
import { t } from '@/i18n'

defineProps({
    host: { type: String, default: '' },
})
</script>

<template>
    <GuestLayout
        :eyebrow="t('tenant.eyebrow')"
        :title="t('tenant.title')"
        :subtitle="t('tenant.subtitle')"
        compact
    >
        <div class="empty-state">
            <span class="empty-state__icon"><i class="pi pi-globe" /></span>
            <p v-if="host">{{ t('tenant.unregistered', { host }) }}</p>
            <p>{{ t('tenant.check') }}</p>
        </div>
        <Link href="/">
            <Button :label="t('tenant.retry')" icon="pi pi-refresh" class="w-full" />
        </Link>
    </GuestLayout>
</template>
