<script setup>
import { computed } from 'vue'
import { Head, Link } from '@inertiajs/vue3'
import Button from 'primevue/button'
import Message from 'primevue/message'
import GuestLayout from '@/layouts/GuestLayout.vue'
import { t } from '@/i18n'

const props = defineProps({
    status: { type: String, default: 'error' },
    message: { type: String, default: '' },
})

const successful = computed(() => props.status === 'success')
</script>

<template>
    <Head :title="successful ? t('auth.verifiedTitle') : t('auth.failedTitle')" />
    <GuestLayout
        :eyebrow="t('auth.verification')"
        :title="successful ? t('auth.verifiedTitle') : t('auth.failedTitle')"
        compact
    >
        <div class="result-visual" :class="{ 'result-visual--success': successful }">
            <span><i :class="successful ? 'pi pi-check' : 'pi pi-exclamation-triangle'" /></span>
        </div>
        <Message :severity="successful ? 'success' : 'error'" :closable="false">
            {{ message }}
        </Message>
        <Link :href="successful ? '/login' : '/check-email'">
            <Button
                :label="successful ? t('auth.enterPortal') : t('auth.requestNew')"
                :icon="successful ? 'pi pi-arrow-right' : 'pi pi-refresh'"
                :iconPos="successful ? 'right' : 'left'"
                class="button-large"
            />
        </Link>
    </GuestLayout>
</template>
