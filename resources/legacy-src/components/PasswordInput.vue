<script setup>
import { ref } from 'vue'
import { t } from '@/i18n'
defineProps({
  modelValue: { type: String, default: '' },
  id: { type: String, required: true },
  autocomplete: { type: String, default: 'current-password' },
  invalid: { type: Boolean, default: false },
})
defineEmits(['update:modelValue'])
const visible = ref(false)
</script>

<template>
  <div class="relative">
    <input
      :id="id"
      :type="visible ? 'text' : 'password'"
      :value="modelValue"
      :autocomplete="autocomplete"
      class="input pr-12"
      :class="{ 'input-error': invalid }"
      @input="$emit('update:modelValue', $event.target.value)"
    />
    <button
      type="button"
      class="absolute inset-y-0 right-2 my-1.5 inline-flex w-8 items-center justify-center rounded-md text-graphite-600 hover:bg-graphite-100"
      :aria-pressed="visible"
      :aria-label="visible ? t('common.hide') : t('common.show')"
      :title="visible ? t('common.hide') : t('common.show')"
      @click="visible = !visible"
    >
      <svg
        v-if="visible"
        viewBox="0 0 24 24"
        class="h-5 w-5"
        fill="none"
        stroke="currentColor"
        stroke-width="1.8"
        stroke-linecap="round"
        stroke-linejoin="round"
        aria-hidden="true"
      >
        <path d="M2.25 12s3.5-6.75 9.75-6.75S21.75 12 21.75 12 18.25 18.75 12 18.75 2.25 12 2.25 12Z" />
        <circle cx="12" cy="12" r="3" />
        <path d="m4 4 16 16" />
      </svg>
      <svg
        v-else
        viewBox="0 0 24 24"
        class="h-5 w-5"
        fill="none"
        stroke="currentColor"
        stroke-width="1.8"
        stroke-linecap="round"
        stroke-linejoin="round"
        aria-hidden="true"
      >
        <path d="M2.25 12s3.5-6.75 9.75-6.75S21.75 12 21.75 12 18.25 18.75 12 18.75 2.25 12 2.25 12Z" />
        <circle cx="12" cy="12" r="3" />
      </svg>
      <span class="sr-only">{{ visible ? t('common.hide') : t('common.show') }}</span>
    </button>
  </div>
</template>
