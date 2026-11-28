<script setup>
import { Link } from '@inertiajs/vue3'
import Toast from 'primevue/toast'
import ConfirmDialog from 'primevue/confirmdialog'
import BrandLogo from '@/components/BrandLogo.vue'
import FlashAlerts from '@/components/FlashAlerts.vue'
import LanguageSwitch from '@/components/LanguageSwitch.vue'
import { useBrandTheme } from '@/composables/useBrandTheme'
import { t } from '@/i18n'

defineProps({
    title: { type: String, required: true },
    subtitle: { type: String, default: '' },
    eyebrow: { type: String, default: 'Portal Karier' },
    compact: { type: Boolean, default: false },
})

useBrandTheme()
</script>

<template>
    <div class="guest-shell">
        <aside class="guest-visual" aria-hidden="true">
            <div class="guest-visual__top">
                <Link href="/" class="brand-link brand-link--inverse">
                    <BrandLogo :size="46" inverse />
                </Link>
                <span class="guest-visual__badge"><i class="pi pi-shield" /> {{ t('common.secureRecruitment') }}</span>
            </div>

            <div class="guest-visual__center">
                <span class="eyebrow eyebrow--light">{{ t('auth.careerStart') || 'Karier dimulai di sini' }}</span>
                <h2>{{ t('auth.asideTitle') || 'Satu ruang untuk melamar, melengkapi data, dan memantau progres.' }}</h2>
                <p>{{ t('auth.asideDescription') || 'Proses yang sederhana, transparan, dan dapat diselesaikan dari perangkat apa pun.' }}</p>

                <div class="orbit-art">
                    <span class="orbit orbit--one" />
                    <span class="orbit orbit--two" />
                    <span class="orbit orbit--three" />
                    <span class="orbit-core"><i class="pi pi-arrow-up-right" /></span>
                    <span class="orbit-chip orbit-chip--top"><i class="pi pi-check" /> {{ t('auth.profileComplete') || 'Profil lengkap' }}</span>
                    <span class="orbit-chip orbit-chip--bottom"><i class="pi pi-file-check" /> {{ t('auth.safeDocs') || 'Dokumen aman' }}</span>
                </div>
            </div>

            <div class="guest-visual__bottom">
                <span><i class="pi pi-lock" /> {{ t('common.protectedSession') }}</span>
                <span><i class="pi pi-cloud" /> {{ t('common.flexibleAccess') }}</span>
            </div>
        </aside>

        <main class="guest-content" :class="{ 'guest-content--compact': compact }">
            <div class="guest-content__mobile-brand">
                <Link href="/" class="brand-link"><BrandLogo :size="38" /></Link>
                <LanguageSwitch />
            </div>
            <div class="guest-panel">
                <div class="guest-heading">
                    <span class="eyebrow">{{ eyebrow }}</span>
                    <h1>{{ title }}</h1>
                    <p v-if="subtitle">{{ subtitle }}</p>
                </div>
                <FlashAlerts />
                <slot />
            </div>
            <p class="guest-legal">© {{ new Date().getFullYear() }} Portal Karier. {{ t('common.privacyNote') }}</p>
        </main>
        <Toast position="top-right" />
        <ConfirmDialog />
    </div>
</template>
