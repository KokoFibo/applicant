<script setup>
import { nextTick, onBeforeUnmount, ref, watch } from 'vue'
import { cancelConfirm, confirmState, settleConfirm } from '@/composables/confirm'
import { t } from '@/i18n'

const cancelButton = ref(null)
let previousOverflow = ''

function onKeydown(event) {
  if (!confirmState.open) return
  if (event.key === 'Escape') {
    event.preventDefault()
    cancelConfirm()
  }
}

watch(
  () => confirmState.open,
  async (open) => {
    if (open) {
      previousOverflow = document.body.style.overflow
      document.body.style.overflow = 'hidden'
      document.addEventListener('keydown', onKeydown)
      await nextTick()
      cancelButton.value?.focus()
    } else {
      document.body.style.overflow = previousOverflow
      document.removeEventListener('keydown', onKeydown)
    }
  },
)

onBeforeUnmount(() => {
  document.body.style.overflow = previousOverflow
  document.removeEventListener('keydown', onKeydown)
})
</script>

<template>
  <Teleport to="body">
    <Transition name="dialog">
      <div
        v-if="confirmState.open"
        class="fixed inset-0 z-[130] flex items-end justify-center bg-graphite-900/45 p-0 backdrop-blur-[2px] sm:items-center sm:p-5"
        @mousedown.self="cancelConfirm"
      >
        <section
          role="alertdialog"
          aria-modal="true"
          aria-labelledby="confirm-title"
          aria-describedby="confirm-description"
          class="w-full rounded-t-2xl border border-graphite-200 bg-white p-5 pb-[max(1.25rem,env(safe-area-inset-bottom))] shadow-2xl sm:max-w-md sm:rounded-2xl sm:p-6"
        >
          <div class="flex items-start gap-3.5">
            <span
              class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full"
              :class="confirmState.tone === 'danger' ? 'bg-seal-50 text-seal-700' : confirmState.tone === 'info' ? 'bg-graphite-100 text-graphite-700' : 'bg-amber-50 text-amber-700'"
            >
              <svg v-if="confirmState.tone === 'danger'" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 7h16M9 7V4h6v3M6.5 7l.8 13h9.4l.8-13M10 11v5M14 11v5" />
              </svg>
              <svg v-else-if="confirmState.tone === 'info'" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <path d="M12 11v5M12 8h.01" />
              </svg>
              <svg v-else viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 8v5M12 17h.01M10.3 3.7 2.5 17.2A1.7 1.7 0 0 0 4 19.8h16a1.7 1.7 0 0 0 1.5-2.6L13.7 3.7a2 2 0 0 0-3.4 0Z" />
              </svg>
            </span>

            <div class="min-w-0 flex-1">
              <h2 id="confirm-title" class="font-display text-lg font-semibold leading-6 text-graphite-900">
                {{ confirmState.title || t('confirm.defaultTitle') }}
              </h2>
              <p id="confirm-description" class="mt-1.5 text-sm leading-6 text-graphite-600">
                {{ confirmState.message }}
              </p>
            </div>
          </div>

          <div class="mt-6 grid grid-cols-2 gap-2 sm:flex sm:justify-end">
            <button ref="cancelButton" type="button" class="btn btn-secondary !px-3" @click="cancelConfirm">
              {{ confirmState.cancelText || t('confirm.cancel') }}
            </button>
            <button
              type="button"
              class="btn"
              :class="confirmState.tone === 'danger' ? 'bg-seal-600 text-white hover:bg-seal-700' : 'btn-primary'"
              @click="settleConfirm(true)"
            >
              {{ confirmState.confirmText || t('confirm.continue') }}
            </button>
          </div>
        </section>
      </div>
    </Transition>
  </Teleport>
</template>

<style scoped>
.dialog-enter-active,
.dialog-leave-active {
  transition: opacity 180ms ease;
}

.dialog-enter-active section,
.dialog-leave-active section {
  transition: transform 220ms cubic-bezier(0.2, 0.8, 0.2, 1), opacity 180ms ease;
}

.dialog-enter-from,
.dialog-leave-to {
  opacity: 0;
}

.dialog-enter-from section,
.dialog-leave-to section {
  opacity: 0;
  transform: translateY(20px) scale(0.985);
}

@media (min-width: 640px) {
  .dialog-enter-from section,
  .dialog-leave-to section {
    transform: translateY(8px) scale(0.98);
  }
}
</style>
