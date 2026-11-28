<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import http, { parseError } from '@/api/http'
import AuthLayout from '@/components/AuthLayout.vue'
import FormField from '@/components/FormField.vue'
import PasswordInput from '@/components/PasswordInput.vue'
import { useToastStore } from '@/stores/toast'
import { t, translateApiMessage } from '@/i18n'

const router = useRouter()
const toast = useToastStore()
const form = reactive({ email: '', password: '', password_confirmation: '' })
const errors = ref({})
const loading = ref(false)

async function submit() {
  errors.value = {}
  if (form.password !== form.password_confirmation) {
    errors.value = { password_confirmation: translateApiMessage('Konfirmasi password tidak sama.') }
    return
  }
  loading.value = true
  try {
    await http.post('/register', { ...form })
    toast.success(t('register.success'))
    router.push({ name: 'check-email', query: { email: form.email.trim().toLowerCase() } })
  } catch (e) {
    const p = parseError(e)
    errors.value = p.errors
    if (!Object.keys(p.errors).length) toast.error(p.message)
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <AuthLayout :title="t('register.title')" :subtitle="t('register.subtitle')">
    <form class="space-y-5" novalidate @submit.prevent="submit">
      <FormField id="email" :label="t('common.email')" :error="errors.email" required>
        <input id="email" v-model="form.email" type="email" autocomplete="email" inputmode="email" class="input" :class="{ 'input-error': errors.email }" />
      </FormField>

      <FormField id="password" :label="t('common.password')" :error="errors.password" :hint="t('register.passwordHint')" required>
        <PasswordInput id="password" v-model="form.password" autocomplete="new-password" :invalid="!!errors.password" />
      </FormField>

      <FormField id="password_confirmation" :label="t('register.repeatPassword')" :error="errors.password_confirmation" required>
        <PasswordInput id="password_confirmation" v-model="form.password_confirmation" autocomplete="new-password" :invalid="!!errors.password_confirmation" />
      </FormField>

      <button type="submit" class="btn btn-primary btn-lg w-full" :disabled="loading">
        <span v-if="loading" class="spinner" /> {{ t('register.submit') }}
      </button>

      <p class="text-center text-sm text-graphite-600">
        {{ t('register.haveAccount') }}
        <RouterLink :to="{ name: 'login' }" class="font-semibold text-seal-700 hover:underline">{{ t('common.login') }}</RouterLink>
      </p>
    </form>
  </AuthLayout>
</template>
