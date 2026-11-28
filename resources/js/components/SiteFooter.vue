<script setup>
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import BrandLogo from './BrandLogo.vue'
import { t, translateCompanyName } from '@/i18n'

const page = usePage()
const tenant = computed(() => page.props.tenant)
const companyName = computed(() => translateCompanyName(tenant.value?.name || 'Portal Karier'))
const year = computed(() => page.props.app?.year || new Date().getFullYear())
</script>

<template>
    <footer class="site-footer">
        <div class="site-footer__inner">
            <BrandLogo :size="34" />
            <p>© {{ year }} {{ companyName }}. {{ t('footer.note') }}</p>
            <div class="site-footer__meta">
                <span><i class="pi pi-lock" /> {{ t('common.encrypted') }}</span>
                <span><i class="pi pi-shield" /> {{ t('common.protectedData') }}</span>
            </div>
        </div>
    </footer>
</template>
