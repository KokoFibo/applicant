<script setup>
import { computed } from 'vue'
import { locale, t, toggleLocale } from '@/i18n'

const label = computed(() => (locale.value === 'id' ? t('language.chineseShort') : t('language.indonesianShort')))
const ariaLabel = computed(() => (locale.value === 'id' ? t('language.switchToChinese') : t('language.switchToIndonesian')))
</script>

<template>
  <button
    type="button"
    class="inline-flex h-8 min-w-8 items-center justify-center rounded-md border border-graphite-300 bg-white px-2 text-[11px] font-semibold text-graphite-700 transition-colors hover:bg-graphite-100"
    :aria-label="ariaLabel"
    :title="ariaLabel"
    @click="toggleLocale"
  >
    {{ label }}
  </button>
</template>
