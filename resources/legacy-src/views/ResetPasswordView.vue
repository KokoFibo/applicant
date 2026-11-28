<script setup>
import { reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import http, { parseError } from '@/api/http'
import AuthLayout from '@/components/AuthLayout.vue'
import FormField from '@/components/FormField.vue'
import PasswordInput from '@/components/PasswordInput.vue'
import AlertBox from '@/components/AlertBox.vue'
import { useToastStore } from '@/stores/toast'
import { t, translateApiMessage } from '@/i18n'

const route = useRoute()
const router = useRouter()
const toast = useToastStore()
const token = String(route.query.token || '')
const email = String(route.query.email || '')

const form = reactive({ password: '', password_confirmation: '' })
const errors = ref({})
const done = ref(false)
const loading = ref(false)

async function submit() {
  errors.value = {}
  if (form.password !== form.password_confirmation) {
    errors.value = { password_confirmation: translateApiMessage('Konfirmasi password tidak sama.') }
    return
  }
  loading.value = true
  try {
    await http.post('/reset-password', { token, email, ...form })
    done.value = true
    toast.success(t('reset.success'))
    setTimeout(() => router.push({ name: 'login' }), 2500)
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
  <AuthLayout :title="t('reset.title')" :subtitle="email ? t('reset.forAccount', { email }) : ''">
    <AlertBox v-if="!token || !email">{{ t('reset.invalidLink') }} <RouterLink :to="{ name: 'forgot-password' }" class="font-semibold underline">{{ t('reset.requestNew') }}</RouterLink>.</AlertBox>

    <div v-else-if="done" class="space-y-5">
      <AlertBox type="success">{{ t('reset.success') }}</AlertBox>
      <RouterLink :to="{ name: 'login' }" class="btn btn-primary btn-lg w-full">{{ t('reset.loginNow') }}</RouterLink>
    </div>

    <form v-else class="space-y-5" novalidate @submit.prevent="submit">
      <AlertBox v-if="errors.email">{{ errors.email }}
        <RouterLink :to="{ name: 'forgot-password' }" class="mt-1 block font-semibold underline">{{ t('reset.requestNew') }}</RouterLink>
      </AlertBox>

      <FormField id="password" :label="t('reset.newPassword')" :error="errors.password" :hint="t('register.passwordHint')" required>
        <PasswordInput id="password" v-model="form.password" autocomplete="new-password" :invalid="!!errors.password" />
      </FormField>
      <FormField id="password_confirmation" :label="t('reset.repeatNewPassword')" :error="errors.password_confirmation" required>
        <PasswordInput id="password_confirmation" v-model="form.password_confirmation" autocomplete="new-password" :invalid="!!errors.password_confirmation" />
      </FormField>

      <button type="submit" class="btn btn-primary btn-lg w-full" :disabled="loading">
        <span v-if="loading" class="spinner" /> {{ t('reset.save') }}
      </button>
    </form>
  </AuthLayout>
</template>
