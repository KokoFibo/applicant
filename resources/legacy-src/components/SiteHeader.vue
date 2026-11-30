<script setup>
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import BrandMark from './BrandMark.vue'
import LanguageToggle from './LanguageToggle.vue'
import { t } from '@/i18n'

defineProps({
  logoSize: { type: Number, default: 32 },
})

const auth = useAuthStore()
const router = useRouter()

async function logout() {
  await auth.logout()
  router.push({ name: 'home' })
}
</script>

<template>
  <header class="sticky top-0 z-20 border-b border-graphite-200 bg-white/95 backdrop-blur">
    <div class="mx-auto flex h-14 max-w-6xl items-center justify-between px-3 sm:h-16 sm:px-6">
      <RouterLink :to="{ name: 'home' }" class="rounded-md" :aria-label="t('common.home')">
        <BrandMark :size="logoSize" compact-on-mobile />
      </RouterLink>

      <nav class="flex items-center gap-2" :aria-label="t('common.mainMenu')">
        <LanguageToggle />
        <template v-if="auth.user">
          <span class="hidden max-w-[16rem] truncate text-sm text-graphite-600 sm:inline">{{ auth.user.email }}</span>
          <RouterLink v-if="$route.name !== 'application'" :to="{ name: 'application' }" class="btn btn-primary !px-3 !py-1.5 !text-xs sm:!px-5 sm:!py-2.5 sm:!text-sm">{{ t('common.form') }}</RouterLink>
          <button type="button" class="btn btn-secondary !px-3 !py-1.5 !text-xs sm:!px-5 sm:!py-2.5 sm:!text-sm" @click="logout">{{ t('common.logout') }}</button>
        </template>
        <template v-else>
          <RouterLink :to="{ name: 'login' }" class="btn btn-ghost !px-2.5 !py-1.5 !text-xs sm:!px-5 sm:!py-2.5 sm:!text-sm">{{ t('common.login') }}</RouterLink>
          <RouterLink :to="{ name: 'register' }" class="btn btn-primary !px-3 !py-1.5 !text-xs sm:!px-5 sm:!py-2.5 sm:!text-sm">{{ t('common.register') }}</RouterLink>
        </template>
      </nav>
    </div>
  </header>
</template>
