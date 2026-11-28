import { reactive } from 'vue'

export const confirmState = reactive({
  open: false,
  title: '',
  message: '',
  confirmText: '',
  cancelText: '',
  tone: 'warning',
})

let pendingResolve = null

export function askConfirm({
  title = '',
  message = '',
  confirmText = '',
  cancelText = '',
  tone = 'warning',
} = {}) {
  if (pendingResolve) pendingResolve(false)

  Object.assign(confirmState, {
    open: true,
    title,
    message,
    confirmText,
    cancelText,
    tone: ['warning', 'danger', 'info'].includes(tone) ? tone : 'warning',
  })

  return new Promise((resolve) => {
    pendingResolve = resolve
  })
}

export function settleConfirm(confirmed) {
  if (!confirmState.open) return

  confirmState.open = false
  const resolve = pendingResolve
  pendingResolve = null
  resolve?.(!!confirmed)
}

export function cancelConfirm() {
  settleConfirm(false)
}
