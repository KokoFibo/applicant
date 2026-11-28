<script setup>
import { useToastStore } from '@/stores/toast'
import { t } from '@/i18n'

const toast = useToastStore()

const visual = {
  success: {
    frame: 'border-emerald-200',
    icon: 'bg-emerald-50 text-emerald-700',
    bar: 'bg-emerald-500',
    title: 'toast.successTitle',
  },
  error: {
    frame: 'border-seal-200',
    icon: 'bg-seal-50 text-seal-700',
    bar: 'bg-seal-600',
    title: 'toast.errorTitle',
  },
  warning: {
    frame: 'border-amber-200',
    icon: 'bg-amber-50 text-amber-700',
    bar: 'bg-amber-500',
    title: 'toast.warningTitle',
  },
  info: {
    frame: 'border-graphite-200',
    icon: 'bg-graphite-100 text-graphite-700',
    bar: 'bg-graphite-500',
    title: 'toast.infoTitle',
  },
}
</script>

<template>
  <Teleport to="body">
    <div
      class="pointer-events-none fixed inset-x-3 top-[max(0.75rem,env(safe-area-inset-top))] z-[120] flex flex-col gap-2 sm:inset-x-auto sm:right-5 sm:top-5 sm:w-[22rem]"
      aria-live="polite"
      aria-atomic="false"
    >
      <TransitionGroup name="toast">
        <article
          v-for="item in toast.items"
          :key="item.id"
          class="pointer-events-auto relative overflow-hidden rounded-xl border bg-white shadow-[0_16px_40px_-16px_rgba(31,33,37,0.38)]"
          :class="visual[item.type].frame"
          :role="item.type === 'error' ? 'alert' : 'status'"
        >
          <div class="flex gap-3 p-3.5 pr-10 sm:p-4 sm:pr-11">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full" :class="visual[item.type].icon">
              <svg v-if="item.type === 'success'" viewBox="0 0 24 24" class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m5 12 4 4L19 6" />
              </svg>
              <svg v-else-if="item.type === 'error'" viewBox="0 0 24 24" class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="m7 7 10 10M17 7 7 17" />
              </svg>
              <svg v-else-if="item.type === 'warning'" viewBox="0 0 24 24" class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 8v5M12 17h.01M10.3 3.7 2.5 17.2A1.7 1.7 0 0 0 4 19.8h16a1.7 1.7 0 0 0 1.5-2.6L13.7 3.7a2 2 0 0 0-3.4 0Z" />
              </svg>
              <svg v-else viewBox="0 0 24 24" class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <path d="M12 11v5M12 8h.01" />
              </svg>
            </span>

            <div class="min-w-0 pt-0.5">
              <p class="text-[13px] font-semibold leading-5 text-graphite-900">
                {{ item.title || t(visual[item.type].title) }}
              </p>
              <p class="mt-0.5 break-words text-[13px] leading-5 text-graphite-600">{{ item.message }}</p>
            </div>
          </div>

          <button
            type="button"
            class="absolute right-2 top-2 inline-flex h-7 w-7 items-center justify-center rounded-md text-graphite-400 transition-colors hover:bg-graphite-100 hover:text-graphite-700"
            :aria-label="t('common.close')"
            @click="toast.dismiss(item.id)"
          >
            <svg viewBox="0 0 20 20" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
              <path d="m5 5 10 10M15 5 5 15" />
            </svg>
          </button>

          <span class="absolute inset-x-0 bottom-0 h-0.5 opacity-60" :class="visual[item.type].bar" />
        </article>
      </TransitionGroup>
    </div>
  </Teleport>
</template>

<style scoped>
.toast-enter-active,
.toast-leave-active {
  transition: opacity 180ms ease, transform 220ms cubic-bezier(0.2, 0.8, 0.2, 1);
}

.toast-enter-from,
.toast-leave-to {
  opacity: 0;
  transform: translateY(-8px) scale(0.98);
}

.toast-move {
  transition: transform 220ms ease;
}

@media (max-width: 639px) {
  .toast-enter-from,
  .toast-leave-to {
    transform: translateY(-10px) scale(0.99);
  }
}
</style>
