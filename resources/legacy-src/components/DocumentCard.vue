<script setup>
import { computed, reactive, ref } from 'vue'
import http, { parseError } from '@/api/http'
import { compressImage, formatBytes } from '@/utils/image'
import { askConfirm } from '@/composables/confirm'
import { useToastStore } from '@/stores/toast'
import { documentText, t } from '@/i18n'

const props = defineProps({
  doc: { type: Object, required: true }, // {key,label,required,max_files,hint}
  files: { type: Array, default: () => [] },
  maxMb: { type: Number, default: 10 },
})
const emit = defineEmits(['added', 'replaced', 'removed'])
const toast = useToastStore()

const uploading = ref([]) // [{id, name, progress}]
const busyId = ref(null)

const isTouch = typeof window !== 'undefined' && window.matchMedia?.('(pointer: coarse)').matches
const slotsLeft = computed(() => Math.max(0, props.doc.max_files - props.files.length - uploading.value.length))
const camera = computed(() => (props.doc.key === 'pasfoto' ? 'user' : 'environment'))

function isPdf(file) {
  return file.type === 'application/pdf' || /\.pdf$/i.test(file.name || '')
}

async function prepare(file) {
  if (!file.type.startsWith('image/') && !isPdf(file)) {
    throw new Error(t('document.fileType'))
  }
  const ready = isPdf(file) ? file : await compressImage(file)
  if (ready.size > props.maxMb * 1024 * 1024) {
    throw new Error(t('document.tooLarge', { size: formatBytes(ready.size), max: props.maxMb }))
  }
  return ready
}

async function onPick(event) {
  const picked = Array.from(event.target.files || []).slice(0, slotsLeft.value)
  event.target.value = '' // izinkan memilih file yang sama lagi
  for (const original of picked) {
    const item = reactive({ id: `${Date.now()}-${Math.random().toString(36).slice(2)}`, name: original.name, progress: 0 })
    uploading.value.push(item)
    try {
      const file = await prepare(original)
      const body = new FormData()
      body.append('type', props.doc.key)
      body.append('file', file)
      const { data } = await http.post('/documents', body, {
        onUploadProgress: (e) => { item.progress = e.total ? Math.round((e.loaded / e.total) * 100) : 0 },
      })
      emit('added', data.file)
      toast.success(t('document.uploaded'))
    } catch (e) {
      toast.error(e.response ? parseError(e).message : e.message)
    } finally {
      uploading.value = uploading.value.filter((u) => u.id !== item.id)
    }
  }
}

async function onReplace(event, record) {
  const original = event.target.files?.[0]
  event.target.value = ''
  if (!original) return
  busyId.value = record.id
  try {
    const file = await prepare(original)
    const body = new FormData()
    body.append('file', file)
    const { data } = await http.post(`/documents/${record.id}/replace`, body)
    emit('replaced', data.file)
    toast.success(t('document.replaced'))
  } catch (e) {
    toast.error(e.response ? parseError(e).message : e.message)
  } finally {
    busyId.value = null
  }
}

async function remove(record) {
  const confirmed = await askConfirm({
    title: t('document.deleteTitle'),
    message: `${documentText(props.doc, 'label')}: ${t('document.deleteConfirm')}`,
    confirmText: t('document.yesDelete'),
    cancelText: t('document.cancel'),
    tone: 'danger',
  })
  if (!confirmed) return

  busyId.value = record.id
  try {
    await http.delete(`/documents/${record.id}`)
    emit('removed', record.id)
    toast.success(t('document.deleted'))
  } catch (e) {
    toast.error(parseError(e).message)
  } finally {
    busyId.value = null
  }
}
</script>

<template>
  <section class="card p-5" :aria-labelledby="'doc-' + doc.key">
    <div class="flex flex-wrap items-start justify-between gap-2">
      <div>
        <h3 :id="'doc-' + doc.key" class="text-base font-semibold">{{ documentText(doc, 'label') }}</h3>
        <p class="mt-1 text-sm text-graphite-500">{{ documentText(doc, 'hint') }}</p>
      </div>
      <div class="flex items-center gap-2 text-xs">
        <span
          class="rounded-full px-2.5 py-1 font-medium"
          :class="doc.required ? 'bg-seal-50 text-seal-700' : 'bg-graphite-100 text-graphite-600'"
        >{{ doc.required ? t('common.required') : t('common.optional') }}</span>
        <span class="text-graphite-500">{{ files.length }}/{{ doc.max_files }} {{ t('common.files') }}</span>
      </div>
    </div>

    <ul v-if="files.length || uploading.length" class="mt-4 grid grid-cols-2 gap-4">
      <li v-for="f in files" :key="f.id" class="overflow-hidden rounded-lg border border-graphite-200">
        <a :href="f.url" target="_blank" rel="noopener noreferrer" class="block bg-graphite-100">
          <div v-if="f.is_pdf" class="flex aspect-[4/3] w-full flex-col items-center justify-center gap-2 bg-seal-50 text-seal-700">
            <svg viewBox="0 0 24 24" class="h-9 w-9" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M6 2.8h7l5 5V21H6z" />
              <path d="M13 2.8v5h5M9 13h6M9 16.5h4" />
            </svg>
            <span class="text-[11px] font-semibold uppercase tracking-wide">PDF</span>
          </div>
          <img v-else :src="f.url" :alt="`${documentText(doc, 'label')}: ${f.original_name}`" loading="lazy" class="aspect-[4/3] w-full object-cover" />
        </a>
        <div class="p-2.5">
          <p class="truncate text-xs text-graphite-600" :title="f.original_name">{{ f.original_name }}</p>

          <div class="mt-2 flex items-center gap-3 text-xs font-medium">
            <span v-if="busyId === f.id" class="inline-flex items-center gap-1.5 text-graphite-600"><span class="spinner" /> {{ t('document.processing') }}</span>
            <template v-else>
              <label class="cursor-pointer text-graphite-700 hover:text-seal-700 hover:underline">
                {{ t('document.replace') }}
                <input type="file" accept="image/jpeg,image/png,image/webp,application/pdf,.pdf" class="sr-only" @change="onReplace($event, f)" />
              </label>
              <button type="button" class="text-seal-700 hover:underline" @click="remove(f)">{{ t('document.delete') }}</button>
            </template>
          </div>
        </div>
      </li>

      <li v-for="u in uploading" :key="u.id" class="flex flex-col justify-center rounded-lg border border-dashed border-graphite-300 bg-graphite-50 p-3">
        <p class="truncate text-xs text-graphite-600">{{ u.name }}</p>
        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-graphite-200" role="progressbar" :aria-valuenow="u.progress" aria-valuemin="0" aria-valuemax="100">
          <div class="h-full bg-seal-600 transition-all" :style="{ width: Math.max(u.progress, 8) + '%' }" />
        </div>
        <p class="mt-1.5 text-xs text-graphite-500">{{ u.progress < 100 ? t('document.uploading') : t('document.optimizing') }}</p>
      </li>
    </ul>

    <div v-if="slotsLeft > 0" class="mt-4 flex flex-wrap gap-2">
      <label class="btn btn-secondary cursor-pointer">
        {{ files.length ? t('document.add') : t('document.choose') }}
        <input type="file" accept="image/jpeg,image/png,image/webp,application/pdf,.pdf" :multiple="slotsLeft > 1" class="sr-only" @change="onPick" />
      </label>
      <label v-if="isTouch" class="btn btn-secondary cursor-pointer">
        {{ t('document.takePhoto') }}
        <input type="file" accept="image/*" :capture="camera" class="sr-only" @change="onPick" />
      </label>
    </div>
  </section>
</template>
