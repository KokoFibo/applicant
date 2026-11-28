<script setup>
import { onBeforeUnmount, ref } from 'vue'
import { useRoute } from 'vue-router'
import http, { parseError } from '@/api/http'
import AuthLayout from '@/components/AuthLayout.vue'
import FormField from '@/components/FormField.vue'
import { useToastStore } from '@/stores/toast'
import { t } from '@/i18n'

const route = useRoute()
const toast = useToastStore()
const email = ref(String(route.query.email || ''))
const hasEmail = !!email.value
const loading = ref(false)
const cooldown = ref(hasEmail ? 30 : 0)
let timer = null

function startCooldown(seconds = 60) {
  cooldown.value = seconds
  clearInterval(timer)
  timer = setInterval(() => {
    cooldown.value -= 1
    if (cooldown.value <= 0) clearInterval(timer)
  }, 1000)
}
if (hasEmail) startCooldown(30)
onBeforeUnmount(() => clearInterval(timer))

async function resend() {
  loading.value = true
  try {
    await http.post('/email/resend', { email: email.value })
    toast.success(t('checkEmail.sent'))
    startCooldown(60)
  } catch (e) {
    toast.error(parseError(e).message)
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <AuthLayout
    :title="hasEmail ? t('checkEmail.title') : t('checkEmail.resendTitle')"
    :subtitle="hasEmail ? t('checkEmail.sentTo', { email }) : t('checkEmail.enterEmail')"
  >
    <div class="space-y-5">
      <FormField v-if="!hasEmail" id="email" :label="t('common.email')" required>
        <input id="email" v-model="email" type="email" autocomplete="email" class="input" />
      </FormField>

      <p v-if="hasEmail" class="text-sm text-graphite-600">
        {{ t('checkEmail.spam') }}
      </p>

      <button type="button" class="btn btn-secondary w-full" :disabled="loading || cooldown > 0 || !email" @click="resend">
        <span v-if="loading" class="spinner" />
        {{ cooldown > 0 ? t('checkEmail.resendIn', { seconds: cooldown }) : t('checkEmail.resendTitle') }}
      </button>

      <p class="text-center text-sm text-graphite-600">
        {{ t('checkEmail.confirmed') }}
        <RouterLink :to="{ name: 'login' }" class="font-semibold text-seal-700 hover:underline">{{ t('common.login') }}</RouterLink>
      </p>
    </div>
  </AuthLayout>
</template>
