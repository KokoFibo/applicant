<script setup>
import { onBeforeUnmount, onMounted, watch } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useTenantStore } from '@/stores/tenant'
import TenantUnavailable from '@/components/TenantUnavailable.vue'
import ToastHost from '@/components/ToastHost.vue'
import ConfirmDialog from '@/components/ConfirmDialog.vue'
import { t } from '@/i18n'

const router = useRouter()
const route = useRoute()
const auth = useAuthStore()
const tenant = useTenantStore()

watch(
  () => tenant.name,
  (name) => {
    document.title = `${t('brand.fallback')} | ${name}`
  },
  { immediate: true },
)

// Sesi berakhir (401 dari server): kembali ke halaman login
function onExpired() {
  if (!auth.user) return
  auth.setUser(null)
  router.push({ name: 'login', query: { redirect: route.fullPath, expired: '1' } })
}

onMounted(() => window.addEventListener('auth:expired', onExpired))
onBeforeUnmount(() => window.removeEventListener('auth:expired', onExpired))
</script>

<template>
  <ToastHost />
  <ConfirmDialog />
  <TenantUnavailable v-if="tenant.error" />
  <RouterView v-else />
</template>
