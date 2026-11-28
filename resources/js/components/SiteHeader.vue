<script setup>
import { Link, router, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import Button from 'primevue/button'
import BrandLogo from './BrandLogo.vue'
import LanguageSwitch from './LanguageSwitch.vue'
import { t } from '@/i18n'

const page = usePage()
const user = computed(() => page.props.auth?.user)

function logout() {
    router.post('/logout')
}
</script>

<template>
    <header class="site-header">
        <div class="site-header__inner">
            <Link href="/" class="brand-link" aria-label="Beranda">
                <BrandLogo :size="38" />
            </Link>

            <nav class="site-nav" aria-label="Navigasi utama">
                <Link href="/" class="site-nav__link">{{ t('nav.home') }}</Link>
                <a href="/#alur" class="site-nav__link">{{ t('nav.flow') }}</a>
                <a href="/#dokumen" class="site-nav__link">{{ t('nav.documents') }}</a>
                <LanguageSwitch />

                <template v-if="user">
                    <Link href="/application">
                        <Button :label="t('common.form')" icon="pi pi-arrow-right" iconPos="right" size="small" />
                    </Link>
                    <Button :label="t('common.logout')" severity="secondary" text size="small" @click="logout" />
                </template>
                <template v-else>
                    <Link href="/login">
                        <Button :label="t('nav.login')" icon="pi pi-sign-in" severity="secondary" text size="small" />
                    </Link>
                    <Link href="/register">
                        <Button :label="t('nav.register')" icon="pi pi-arrow-up-right" size="small" />
                    </Link>
                </template>
            </nav>
        </div>
    </header>
</template>
