import { defineStore } from 'pinia'

let sequence = 0
const timers = new Map()

export const useToastStore = defineStore('toast', {
  state: () => ({ items: [] }),
  actions: {
    show({ message, type = 'info', title = '', duration } = {}) {
      if (!message) return

      const item = {
        id: ++sequence,
        message: String(message),
        type: ['success', 'error', 'warning', 'info'].includes(type) ? type : 'info',
        title: title || '',
      }
      this.items.push(item)

      const timeout = duration ?? (item.type === 'error' ? 6500 : 4500)
      if (timeout > 0) {
        timers.set(item.id, window.setTimeout(() => this.dismiss(item.id), timeout))
      }
      return item.id
    },

    dismiss(id) {
      const timeout = timers.get(id)
      if (timeout) window.clearTimeout(timeout)
      timers.delete(id)
      this.items = this.items.filter((item) => item.id !== id)
    },

    clear() {
      for (const timeout of timers.values()) window.clearTimeout(timeout)
      timers.clear()
      this.items = []
    },

    success(message, options = {}) {
      return this.show({ ...options, message, type: 'success' })
    },

    error(message, options = {}) {
      return this.show({ ...options, message, type: 'error' })
    },

    warning(message, options = {}) {
      return this.show({ ...options, message, type: 'warning' })
    },

    info(message, options = {}) {
      return this.show({ ...options, message, type: 'info' })
    },
  },
})
