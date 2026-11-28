<script setup>
import { useTenantStore } from '@/stores/tenant'
import LanguageToggle from './LanguageToggle.vue'
import { t } from '@/i18n'
const tenant = useTenantStore()
</script>

<template>
  <main class="relative flex min-h-screen items-center justify-center bg-graphite-50 px-6">
    <div class="absolute right-4 top-4">
      <LanguageToggle />
    </div>
    <div class="max-w-md text-center">
      <h1 class="text-2xl font-semibold">
        {{ tenant.error === 'unregistered' ? t('tenant.unregisteredTitle') : t('tenant.errorTitle') }}
      </h1>
      <p class="mt-3 text-graphite-600">
        {{ tenant.error === 'unregistered'
          ? t('tenant.unregisteredText')
          : t('tenant.errorText') }}
      </p>
      <p v-if="tenant.error === 'network' && tenant.detail" class="mt-2 text-sm text-graphite-500">{{ tenant.detail }}</p>
      <button v-if="tenant.error === 'network'" type="button" class="btn btn-primary mt-6" @click="tenant.load(true)">{{ t('common.retry') }}</button>
    </div>
  </main>
</template>
