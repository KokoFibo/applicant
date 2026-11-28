<script setup>
import { onMounted, ref } from 'vue'
import { useRoute } from 'vue-router'
import http, { parseError } from '@/api/http'
import AuthLayout from '@/components/AuthLayout.vue'
import AlertBox from '@/components/AlertBox.vue'
import { useToastStore } from '@/stores/toast'
import { t } from '@/i18n'

const route = useRoute()
const toast = useToastStore()
const state = ref('loading') // loading | success | error
const message = ref('')

onMounted(async () => {
  const { id, hash, expires, signature } = route.query
  if (!id || !hash || !expires || !signature) {
    state.value = 'error'
    message.value = t('verify.incomplete')
    return
  }
  try {
    const { data } = await http.post('/email/verify', { id, hash, expires, signature })
    message.value = data.message
    state.value = 'success'
    toast.success(data.message)
  } catch (e) {
    message.value = parseError(e).message
    state.value = 'error'
    toast.error(message.value)
  }
})
</script>

<template>
  <AuthLayout
    :title="state === 'success' ? t('verify.successTitle') : state === 'error' ? t('verify.errorTitle') : t('verify.loadingTitle')"
  >
    <div v-if="state === 'loading'" class="flex items-center gap-3 text-graphite-600"><span class="spinner" /> {{ t('verify.wait') }}</div>

    <div v-else-if="state === 'success'" class="space-y-5">
      <AlertBox type="success">{{ message }}</AlertBox>
      <RouterLink :to="{ name: 'login' }" class="btn btn-primary btn-lg w-full">{{ t('verify.loginNow') }}</RouterLink>
    </div>

    <div v-else class="space-y-5">
      <AlertBox>{{ message }}</AlertBox>
      <RouterLink :to="{ name: 'check-email' }" class="btn btn-primary btn-lg w-full">{{ t('verify.requestNew') }}</RouterLink>
    </div>
  </AuthLayout>
</template>
