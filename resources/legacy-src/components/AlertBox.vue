<script setup>
defineProps({
  type: { type: String, default: 'error' }, // error | success | info
})
</script>

<template>
  <div
    :role="type === 'error' ? 'alert' : 'status'"
    class="flex items-start gap-3 rounded-xl border px-4 py-3.5 text-sm shadow-[0_1px_2px_rgba(31,33,37,0.03)]"
    :class="{
      'border-seal-200 bg-seal-50 text-seal-800': type === 'error',
      'border-emerald-200 bg-emerald-50 text-emerald-800': type === 'success',
      'border-graphite-200 bg-graphite-100 text-graphite-700': type === 'info',
    }"
  >
    <span
      class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full"
      :class="type === 'error' ? 'bg-seal-100 text-seal-700' : type === 'success' ? 'bg-emerald-100 text-emerald-700' : 'bg-white text-graphite-600'"
    >
      <svg v-if="type === 'success'" viewBox="0 0 20 20" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m4 10 4 4 8-8" />
      </svg>
      <svg v-else-if="type === 'error'" viewBox="0 0 20 20" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
        <path d="m6 6 8 8M14 6l-8 8" />
      </svg>
      <svg v-else viewBox="0 0 20 20" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="10" cy="10" r="7.5" />
        <path d="M10 9v4M10 6.5h.01" />
      </svg>
    </span>
    <div class="min-w-0 flex-1 leading-6"><slot /></div>
  </div>
</template>
