<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import http, { parseError } from '@/api/http'
import { useAuthStore } from '@/stores/auth'
import { useMetaStore } from '@/stores/meta'
import { ALL_FIELDS, SECTIONS } from '@/config/fields'
import SiteHeader from '@/components/SiteHeader.vue'
import SiteFooter from '@/components/SiteFooter.vue'
import SectionForm from '@/components/SectionForm.vue'
import DocumentCard from '@/components/DocumentCard.vue'
import FormField from '@/components/FormField.vue'
import AlertBox from '@/components/AlertBox.vue'
import { askConfirm } from '@/composables/confirm'
import { useToastStore } from '@/stores/toast'
import { documentText, fieldText, formatDate, sectionText, t } from '@/i18n'

const auth = useAuthStore()
const meta = useMetaStore()
const toast = useToastStore()

const STEPS = [
  ...SECTIONS.map((s) => ({ key: s.key, title: s.title })),
  { key: 'dokumen', title: 'Dokumen' },
  { key: 'kirim', title: 'Tinjau dan kirim' },
]
const DOC_STEP = STEPS.findIndex((s) => s.key === 'dokumen')
const REVIEW_STEP = STEPS.length - 1

const loading = ref(true)
const loadError = ref('')
const files = ref([])
const step = ref(0)
const form = reactive({})
const errors = ref({})
const saving = ref(false)
const submitting = ref(false)
const submitted = ref(false)

const user = computed(() => auth.user || {})
const current = computed(() => STEPS[step.value])
const currentSection = computed(() => SECTIONS.find((s) => s.key === current.value.key))
const isSubmitted = computed(() => user.value.status === 1)

function stepTitle(stepItem) {
  if (stepItem.key === 'dokumen') return t('app.documents')
  if (stepItem.key === 'kirim') return t('app.review')
  return sectionText(stepItem, 'title')
}

// ---------- Data ----------
function fillForm(fields = ALL_FIELDS) {
  for (const f of fields) form[f.name] = user.value[f.name] ?? f.default ?? ''
}

const stored = (name) => String(user.value[name] ?? '').trim()
const sectionComplete = (sec) => sec.fields.filter((f) => !f.optional).every((f) => stored(f.name) !== '')
const filesFor = (key) => files.value.filter((f) => f.type === key)
const docsComplete = computed(() => meta.documents.filter((d) => d.required).every((d) => filesFor(d.key).length > 0))
const missingDocs = computed(() => meta.documents.filter((d) => d.required && filesFor(d.key).length === 0))

function stepDone(i) {
  const key = STEPS[i].key
  if (key === 'dokumen') return docsComplete.value
  if (key === 'kirim') return isSubmitted.value
  return sectionComplete(SECTIONS.find((s) => s.key === key))
}

function isDirty(sec) {
  return sec.fields.some((f) => String(form[f.name] ?? '').trim() !== stored(f.name))
}

async function load() {
  loading.value = true
  loadError.value = ''
  try {
    await meta.load()
    const { data } = await http.get('/documents')
    files.value = data.files
    fillForm()
    const firstOpen = STEPS.findIndex((_, i) => i < REVIEW_STEP && !stepDone(i))
    step.value = isSubmitted.value ? REVIEW_STEP : firstOpen === -1 ? REVIEW_STEP : firstOpen
  } catch (e) {
    loadError.value = parseError(e).message
  } finally {
    loading.value = false
  }
}
onMounted(load)

// ---------- Navigasi ----------
async function goTo(i) {
  if (i === step.value) return
  if (currentSection.value && isDirty(currentSection.value)) {
    const confirmed = await askConfirm({
      title: t('app.unsavedTitle'),
      message: t('app.unsavedConfirm'),
      confirmText: t('app.leaveWithoutSaving'),
      cancelText: t('common.back'),
      tone: 'warning',
    })
    if (!confirmed) return
  }
  if (currentSection.value) fillForm(currentSection.value.fields) // buang perubahan yang tidak disimpan
  errors.value = {}
  step.value = i
  window.scrollTo(0, 0)
}

async function saveSection(andNext = true) {
  const sec = currentSection.value
  errors.value = {}
  saving.value = true
  try {
    const payload = Object.fromEntries(sec.fields.map((f) => [f.name, form[f.name]]))
    const { data } = await http.put(`/profile/${sec.key}`, payload)
    auth.setUser(data.user)
    fillForm(sec.fields) // tampilkan versi yang sudah dirapikan server
    if (andNext) {
      step.value += 1
      window.scrollTo(0, 0)
    } else {
      toast.success(t('app.saved'), { title: t('app.savedTitle') })
    }
  } catch (e) {
    const p = parseError(e)
    errors.value = p.errors
    if (Object.keys(p.errors).length) {
      toast.warning(t('app.invalidFields'))
    } else {
      toast.error(p.message)
    }
    window.scrollTo(0, 0)
  } finally {
    saving.value = false
  }
}

// ---------- Dokumen ----------
const onAdded = (file) => files.value.push(file)
const onReplaced = (file) => { files.value = files.value.map((f) => (f.id === file.id ? file : f)) }
const onRemoved = (id) => { files.value = files.value.filter((f) => f.id !== id) }

// ---------- Kirim ----------
async function submit() {
  submitting.value = true
  try {
    const { data } = await http.post('/profile/submit')
    auth.setUser(data.user)
    submitted.value = true
    toast.success(t('app.submitSuccess'), { title: t('app.savedTitle') })
    window.scrollTo(0, 0)
  } catch (e) {
    const p = parseError(e)
    toast.error(p.errors.submit || p.message)
  } finally {
    submitting.value = false
  }
}

function display(f) {
  const v = user.value[f.name]
  if (v === null || v === undefined || v === '') return '-'
  if (f.options) return meta.labelOf(f.options, v)
  if (f.type === 'date') return formatDate(v)
  return v
}
</script>

<template>
  <div class="flex min-h-screen flex-col">
    <SiteHeader />

    <main class="mx-auto w-full max-w-4xl flex-1 px-4 py-8 sm:px-6 sm:py-10">
      <div v-if="loading" class="flex items-center justify-center gap-3 py-24 text-graphite-600"><span class="spinner" /> {{ t('common.loading') }}</div>

      <div v-else-if="loadError" class="mx-auto max-w-md space-y-4 py-16 text-center">
        <AlertBox>{{ loadError }}</AlertBox>
        <button type="button" class="btn btn-primary" @click="load">{{ t('common.retry') }}</button>
      </div>

      <template v-else>
        <div class="flex flex-wrap items-end justify-between gap-3">
          <div>
            <h1 class="text-2xl font-semibold sm:text-3xl">{{ t('app.title') }}</h1>
            <p class="mt-1 text-graphite-600">{{ t('app.subtitle') }}</p>
          </div>
          <span
            class="rounded-full px-3 py-1 text-sm font-medium"
            :class="isSubmitted ? 'bg-emerald-50 text-emerald-700' : 'bg-graphite-200 text-graphite-700'"
          >{{ isSubmitted ? t('app.submitted') : t('app.notSubmitted') }}</span>
        </div>

        <!-- Langkah: grid 3 kolom di HP (2 baris), satu baris memanjang di layar lebar -->
        <nav class="mt-7" :aria-label="t('app.stepsLabel')">
          <ol class="grid grid-cols-3 gap-2 md:flex">
            <li v-for="(s, i) in STEPS" :key="s.key" class="md:flex-1">
              <button
                type="button"
                class="flex h-full w-full flex-col items-center justify-start gap-1.5 rounded-lg border px-2 py-2.5 text-center text-xs font-medium leading-tight transition-colors md:flex-row md:gap-2.5 md:px-3 md:text-left md:text-sm md:font-normal"
                :class="i === step ? 'border-seal-600 bg-white font-semibold text-graphite-900 md:font-semibold' : 'border-graphite-200 bg-white text-graphite-600 hover:bg-graphite-100'"
                :aria-current="i === step ? 'step' : undefined"
                @click="goTo(i)"
              >
                <span
                  class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-semibold md:h-6 md:w-6"
                  :class="stepDone(i) ? 'bg-emerald-600 text-white' : i === step ? 'bg-seal-600 text-white' : 'bg-graphite-200 text-graphite-700'"
                >
                  <svg v-if="stepDone(i)" viewBox="0 0 20 20" class="h-3.5 w-3.5" fill="currentColor" aria-hidden="true"><path d="M8.3 14.3 4.7 10.7l1.4-1.4 2.2 2.2 5.6-5.6 1.4 1.4-7 7z" /></svg>
                  <template v-else>{{ i + 1 }}</template>
                </span>
                <span>{{ stepTitle(s) }}</span>
              </button>
            </li>
          </ol>
        </nav>

        <!-- Bagian formulir -->
        <section v-if="currentSection" class="card mt-6 p-5 sm:p-7" :aria-labelledby="'step-title'">
          <h2 id="step-title" class="text-xl font-semibold">{{ sectionText(currentSection, 'title') }}</h2>
          <p class="mt-1 text-graphite-600">{{ sectionText(currentSection, 'description') }}</p>

          <div class="mt-6 space-y-5">
            <FormField v-if="currentSection.key === 'pribadi'" id="f-email" :label="t('common.email')" :hint="t('app.emailLocked')">
              <input id="f-email" type="email" class="input" :value="user.email" disabled />
            </FormField>
            <SectionForm :fields="currentSection.fields" :form="form" :errors="errors" />
          </div>

          <div class="mt-8 flex flex-wrap items-center justify-between gap-3 border-t border-graphite-200 pt-5">
            <button type="button" class="btn btn-secondary" :disabled="step === 0 || saving" @click="goTo(step - 1)">{{ t('common.back') }}</button>
            <div class="flex flex-wrap gap-2">
              <button v-if="isSubmitted" type="button" class="btn btn-secondary" :disabled="saving" @click="saveSection(false)">{{ t('app.saveChanges') }}</button>
              <button type="button" class="btn btn-primary" :disabled="saving" @click="saveSection(true)">
                <span v-if="saving" class="spinner" /> {{ t('app.saveNext') }}
              </button>
            </div>
          </div>
        </section>

        <!-- Dokumen -->
        <section v-else-if="current.key === 'dokumen'" class="mt-6" aria-labelledby="step-title">
          <div class="card p-5 sm:p-7">
            <h2 id="step-title" class="text-xl font-semibold">{{ t('app.documents') }}</h2>
            <p class="mt-1 text-graphite-600">{{ t('app.documentsDescription', { max: meta.maxUploadMb }) }}</p>
          </div>

          <h3 class="mb-3 mt-8 text-lg font-semibold">{{ t('app.requiredDocs') }}</h3>
          <div class="grid gap-4 md:grid-cols-2">
            <DocumentCard
              v-for="d in meta.documents.filter((x) => x.required)" :key="d.key"
              :doc="d" :files="filesFor(d.key)" :max-mb="meta.maxUploadMb"
              @added="onAdded" @replaced="onReplaced" @removed="onRemoved"
            />
          </div>

          <h3 class="mb-3 mt-8 text-lg font-semibold">{{ t('app.optionalDocs') }}</h3>
          <div class="grid gap-4 md:grid-cols-2">
            <DocumentCard
              v-for="d in meta.documents.filter((x) => !x.required)" :key="d.key"
              :doc="d" :files="filesFor(d.key)" :max-mb="meta.maxUploadMb"
              @added="onAdded" @replaced="onReplaced" @removed="onRemoved"
            />
          </div>

          <div class="mt-8 flex items-center justify-between gap-3">
            <button type="button" class="btn btn-secondary" @click="goTo(step - 1)">{{ t('common.back') }}</button>
            <button type="button" class="btn btn-primary" @click="goTo(step + 1)">{{ t('app.continueReview') }}</button>
          </div>
        </section>

        <!-- Tinjau dan kirim -->
        <section v-else class="mt-6 space-y-5" aria-labelledby="step-title">
          <div v-if="submitted" class="card border-emerald-200 bg-emerald-50 p-5 sm:p-7">
            <h2 class="text-xl font-semibold text-emerald-800">{{ t('app.sentTitle') }}</h2>
            <p class="mt-1 text-emerald-800">{{ t('app.sentText') }}</p>
          </div>

          <div class="card p-5 sm:p-7">
            <h2 id="step-title" class="text-xl font-semibold">{{ t('app.review') }}</h2>
            <p class="mt-1 text-graphite-600">{{ t('app.reviewHint') }}</p>
          </div>

          <div v-for="(sec, i) in SECTIONS" :key="sec.key" class="card p-5 sm:p-7">
            <div class="flex items-center justify-between gap-3">
              <h3 class="text-lg font-semibold">{{ sectionText(sec, 'title') }}</h3>
              <button type="button" class="text-sm font-semibold text-seal-700 hover:underline" @click="goTo(i)">{{ t('common.change') }}</button>
            </div>
            <dl class="mt-4 grid gap-x-6 gap-y-3 sm:grid-cols-2">
              <div
                v-for="f in sec.fields.filter((x) => !x.schoolDetail || meta.hasSchoolDetail(user.pendidikan))"
                :key="f.name"
                :class="f.span === 2 ? 'sm:col-span-2' : ''"
              >
                <dt class="text-sm text-graphite-500">{{ fieldText(f, 'label') }}</dt>
                <dd class="mt-0.5 break-words font-medium text-graphite-900">{{ display(f) }}</dd>
              </div>
            </dl>
          </div>

          <div class="card p-5 sm:p-7">
            <div class="flex items-center justify-between gap-3">
              <h3 class="text-lg font-semibold">{{ t('app.documents') }}</h3>
              <button type="button" class="text-sm font-semibold text-seal-700 hover:underline" @click="goTo(DOC_STEP)">{{ t('common.change') }}</button>
            </div>
            <ul class="mt-4 grid gap-2 sm:grid-cols-2">
              <li v-for="d in meta.documents" :key="d.key" class="flex items-center justify-between gap-3 rounded-lg bg-graphite-50 px-3.5 py-2.5 text-sm">
                <span>{{ documentText(d, 'label') }}</span>
                <span v-if="filesFor(d.key).length" class="font-medium text-emerald-700">{{ filesFor(d.key).length }} {{ t('common.files') }}</span>
                <span v-else :class="d.required ? 'font-medium text-seal-700' : 'text-graphite-500'">{{ d.required ? t('app.notUploaded') : t('app.none') }}</span>
              </li>
            </ul>
          </div>

          <AlertBox v-if="missingDocs.length && !isSubmitted" type="info">
            {{ t('app.missingDocs', { documents: missingDocs.map((d) => documentText(d, 'label')).join(', ') }) }}
          </AlertBox>

          <div class="flex flex-wrap items-center justify-between gap-3">
            <button type="button" class="btn btn-secondary" @click="goTo(step - 1)">{{ t('common.back') }}</button>
            <button type="button" class="btn btn-primary btn-lg" :disabled="submitting || isSubmitted && submitted" @click="submit">
              <span v-if="submitting" class="spinner" /> {{ isSubmitted ? t('app.resubmit') : t('app.submit') }}
            </button>
          </div>
        </section>
      </template>
    </main>

    <SiteFooter />
  </div>
</template>
