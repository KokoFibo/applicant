<script setup>
import BrandMark from './BrandMark.vue'
import LanguageToggle from './LanguageToggle.vue'
import { t } from '@/i18n'
defineProps({
  title: { type: String, required: true },
  subtitle: { type: String, default: '' },
})
</script>

<template>
  <div class="grid min-h-screen lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)]">
    <!-- Panel merek: cincin segel dari logo sebagai satu-satunya ornamen -->
    <aside class="relative hidden overflow-hidden bg-graphite-900 text-white lg:flex lg:flex-col lg:justify-between lg:p-12">
      <div class="relative z-10 flex items-center justify-between gap-4">
        <RouterLink :to="{ name: 'home' }" class="w-fit rounded-md" :aria-label="t('common.home')">
          <BrandMark light :size="44" />
        </RouterLink>
        <LanguageToggle class="!border-white/30 !bg-white/10 !text-white hover:!bg-white/20" />
      </div>

      <svg class="pointer-events-none absolute -bottom-40 -right-40 h-[34rem] w-[34rem] text-seal-600" viewBox="0 0 200 200" fill="none" aria-hidden="true">
        <circle cx="100" cy="100" r="92" stroke="currentColor" stroke-width="14" />
        <circle cx="100" cy="100" r="60" stroke="currentColor" stroke-width="6" opacity=".7" />
      </svg>

      <div class="relative z-10 max-w-sm">
        <h2 class="font-display text-3xl font-semibold leading-tight text-white">{{ t('auth.portalTitle') }}</h2>
        <p class="mt-4 text-graphite-300">{{ t('auth.portalDescription') }}</p>
      </div>
    </aside>

    <main class="flex flex-col justify-center bg-white px-5 py-10 sm:px-10">
      <div class="mx-auto w-full max-w-md">
        <div class="mb-8 flex items-center justify-between gap-4 lg:hidden">
          <RouterLink :to="{ name: 'home' }" class="inline-block rounded-md" :aria-label="t('common.home')">
            <BrandMark :size="36" />
          </RouterLink>
          <LanguageToggle />
        </div>
        <h1 class="text-2xl font-semibold sm:text-3xl">{{ title }}</h1>
        <p v-if="subtitle" class="mt-2 text-graphite-600">{{ subtitle }}</p>
        <div class="mt-8">
          <slot />
        </div>
      </div>
    </main>
  </div>
</template>
