<script setup>
import { computed, watchEffect } from 'vue'
import { useMetaStore } from '@/stores/meta'
import FormField from './FormField.vue'
import { fieldText, optionText, t } from '@/i18n'

const props = defineProps({
  fields: { type: Array, required: true },
  form: { type: Object, required: true },
  errors: { type: Object, default: () => ({}) },
})
const meta = useMetaStore()

// Jurusan dan sekolah/kampus hanya tampil untuk pendidikan SMA/SMK ke atas
const visibleFields = computed(() =>
  props.fields.filter((f) => !f.schoolDetail || meta.hasSchoolDetail(props.form.pendidikan))
)

// Field yang dikunci berdasarkan field lain (mis. PTKP untuk pelamar perempuan)
const isLocked = (f) => !!f.lockIf && props.form[f.lockIf.field] === f.lockIf.value
const digitOnlyRule = (f) => (
  f.digitsWhen && props.form[f.digitsWhen.field] === f.digitsWhen.value ? f.digitsWhen : null
)
const inputModeFor = (f) => (
  f.type === 'tel' ? 'tel' : digitOnlyRule(f) ? 'numeric' : f.inputmode
)
const maxLengthFor = (f) => digitOnlyRule(f)?.length ?? f.maxlength
const normalizeInputValue = (f) => {
  const digitRule = digitOnlyRule(f)
  if (f.inputmode !== 'numeric' && !digitRule) return

  props.form[f.name] = String(props.form[f.name] ?? '')
    .replace(/\D/g, '')
    .slice(0, digitRule?.length ?? f.maxlength ?? 16)
}
watchEffect(() => {
  for (const f of props.fields) {
    if (isLocked(f)) props.form[f.name] = f.lockIf.set
  }
})
</script>

<template>
  <div class="grid gap-x-5 gap-y-5 sm:grid-cols-2">
    <template v-for="f in visibleFields" :key="f.name">
      <div v-if="f.type === 'radio'" :class="f.span === 2 ? 'sm:col-span-2' : ''">
        <FormField :id="'f-' + f.name" :label="fieldText(f, 'label')" :error="errors[f.name]" required>
          <div class="flex flex-wrap gap-3" role="radiogroup" :aria-label="fieldText(f, 'label')">
            <label
              v-for="o in meta.options[f.options] || []"
              :key="o.value"
              class="flex cursor-pointer items-center gap-2 rounded-lg border px-4 py-2.5 text-sm"
              :class="form[f.name] === o.value ? 'border-seal-600 bg-seal-50 text-seal-800' : 'border-graphite-300 bg-white hover:bg-graphite-50'"
            >
              <input v-model="form[f.name]" type="radio" :name="f.name" :value="o.value" class="accent-seal-600" />
              {{ optionText(f.options, o) }}
            </label>
          </div>
        </FormField>
      </div>

      <div v-else :class="f.span === 2 ? 'sm:col-span-2' : ''">
        <FormField
          :id="'f-' + f.name"
          :label="fieldText(f, 'label')"
          :error="errors[f.name]"
          :hint="isLocked(f) ? fieldText(f, 'locked') : fieldText(f, 'hint')"
          :required="!f.optional"
        >
          <select
            v-if="f.type === 'select'"
            :id="'f-' + f.name"
            v-model="form[f.name]"
            class="input"
            :class="{ 'input-error': errors[f.name] }"
            :disabled="isLocked(f)"
          >
            <option value="" disabled>{{ t('common.select') }} {{ fieldText(f, 'label') }}</option>
            <option v-for="o in meta.options[f.options] || []" :key="o.value" :value="o.value">{{ optionText(f.options, o) }}</option>
          </select>

          <textarea
            v-else-if="f.type === 'textarea'"
            :id="'f-' + f.name"
            v-model="form[f.name]"
            rows="3"
            maxlength="255"
            class="input"
            :class="{ 'input-error': errors[f.name] }"
          />

          <input
            v-else
            :id="'f-' + f.name"
            v-model="form[f.name]"
            :type="f.type"
            :autocomplete="f.autocomplete"
            :placeholder="fieldText(f, 'placeholder')"
            :inputmode="inputModeFor(f)"
            :maxlength="maxLengthFor(f)"
            :max="f.type === 'date' ? new Date().toISOString().slice(0, 10) : undefined"
            class="input"
            :class="{ 'input-error': errors[f.name] }"
            @input="normalizeInputValue(f)"
          />
        </FormField>
      </div>
    </template>
  </div>
</template>
