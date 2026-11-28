<script setup>
import { ref } from 'vue'
import http, { parseError } from '@/api/http'
import AuthLayout from '@/components/AuthLayout.vue'
import FormField from '@/components/FormField.vue'
import AlertBox from '@/components/AlertBox.vue'
import { useToastStore } from '@/stores/toast'
import { locale, t } from '@/i18n'

const toast = useToastStore()
const email = ref('')
const done = ref(false)
const loading = ref(false)

async function submit() {
  loading.value = true
  try {
    await http.post('/forgot-password', { email: email.value, locale: locale.value })
    done.value = true
    toast.success(t('forgot.sent'))
  } catch (e) {
    const p = parseError(e)
    toast.error(p.errors.email || p.message)
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <AuthLayout :title="t('forgot.title')" :subtitle="t('forgot.subtitle')">
    <div v-if="done" class="space-y-5">
      <AlertBox type="success">{{ t('forgot.sent') }}</AlertBox>
      <RouterLink :to="{ name: 'login' }" class="btn btn-secondary w-full">{{ t('forgot.back') }}</RouterLink>
    </div>

    <form v-else class="space-y-5" novalidate @submit.prevent="submit">
      <FormField id="email" :label="t('common.email')" required>
        <input id="email" v-model="email" type="email" autocomplete="email" inputmode="email" class="input" />
      </FormField>
      <button type="submit" class="btn btn-primary btn-lg w-full" :disabled="loading || !email">
        <span v-if="loading" class="spinner" /> {{ t('forgot.send') }}
      </button>
      <p class="text-center text-sm">
        <RouterLink :to="{ name: 'login' }" class="font-semibold text-seal-700 hover:underline">{{ t('forgot.back') }}</RouterLink>
      </p>
    </form>
  </AuthLayout>
</template>
