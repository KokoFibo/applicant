<script setup>
import { onMounted, reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import http, { parseError } from '@/api/http'
import { useAuthStore } from '@/stores/auth'
import AuthLayout from '@/components/AuthLayout.vue'
import FormField from '@/components/FormField.vue'
import PasswordInput from '@/components/PasswordInput.vue'
import AlertBox from '@/components/AlertBox.vue'
import { useToastStore } from '@/stores/toast'
import { t, translateApiMessage } from '@/i18n'

const route = useRoute()
const router = useRouter()
const auth = useAuthStore()
const toast = useToastStore()

const form = reactive({ email: '', password: '' })
const errors = ref({})
const message = ref('')
const unverified = ref(false)
const loading = ref(false)

onMounted(() => {
  if (route.query.expired) toast.info(t('login.expired'))
})

async function submit() {
  errors.value = {}
  message.value = ''
  unverified.value = false
  resendInfo.value = ''
  loading.value = true
  try {
    await auth.login(form.email, form.password)
    toast.success(t('login.success'))
    const redirect = typeof route.query.redirect === 'string' && route.query.redirect.startsWith('/') && !route.query.redirect.startsWith('//')
      ? route.query.redirect
      : '/formulir'
    router.push(redirect)
  } catch (e) {
    const p = parseError(e)
    if (p.code === 'email_not_verified') {
      unverified.value = true
      message.value = p.message
    } else if (Object.keys(p.errors).length) {
      errors.value = p.errors
      toast.error(p.message)
    } else {
      toast.error(p.message)
    }
  } finally {
    loading.value = false
  }
}

async function resend() {
  try {
    await http.post('/email/resend', { email: form.email })
    toast.success(t('login.resendSent'))
  } catch (e) {
    toast.error(parseError(e).message)
  }
}
</script>

<template>
  <AuthLayout :title="t('login.title')" :subtitle="t('login.subtitle')">
    <form class="space-y-5" novalidate @submit.prevent="submit">
      <AlertBox v-if="message">
        {{ message }}
        <button v-if="unverified" type="button" class="mt-2 block font-semibold underline" @click="resend">{{ t('login.resend') }}</button>
      </AlertBox>
      <FormField id="email" :label="t('common.email')" :error="errors.email" required>
        <input id="email" v-model="form.email" type="email" autocomplete="username" inputmode="email" class="input" :class="{ 'input-error': errors.email }" />
      </FormField>

      <FormField id="password" :label="t('common.password')" :error="errors.password" required>
        <PasswordInput id="password" v-model="form.password" autocomplete="current-password" :invalid="!!errors.password" />
      </FormField>

      <div class="text-right text-sm">
        <RouterLink :to="{ name: 'forgot-password' }" class="font-medium text-seal-700 hover:underline">{{ t('login.forgot') }}</RouterLink>
      </div>

      <button type="submit" class="btn btn-primary btn-lg w-full" :disabled="loading">
        <span v-if="loading" class="spinner" /> {{ t('login.submit') }}
      </button>

      <p class="text-center text-sm text-graphite-600">
        {{ t('login.noAccount') }}
        <RouterLink :to="{ name: 'register' }" class="font-semibold text-seal-700 hover:underline">{{ t('common.register') }}</RouterLink>
      </p>
      <p class="rounded-lg bg-graphite-100 px-4 py-3 text-sm text-graphite-600">
        {{ t('login.previousAccount') }}
      </p>
    </form>
  </AuthLayout>
</template>
