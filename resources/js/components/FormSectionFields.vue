<script setup>
import { computed } from 'vue'
import InputText from 'primevue/inputtext'
import Select from 'primevue/select'
import Textarea from 'primevue/textarea'
import RadioButton from 'primevue/radiobutton'
import DatePicker from 'primevue/datepicker'
import FieldShell from './FieldShell.vue'
import { t, translateField, translateFieldHint, translateOption } from '@/i18n'

const props = defineProps({
    fields: { type: Array, required: true },
    form: { type: Object, required: true },
    errors: { type: Object, default: () => ({}) },
    options: { type: Object, default: () => ({}) },
    schoolDetailFrom: { type: String, default: 'SMA/SMK' },
    ptkpLocked: { type: Boolean, default: false },
})

const educationOrder = computed(() => (props.options.pendidikan || []).map((option) => option.value))
const hasSchoolDetail = computed(() => {
    const from = educationOrder.value.indexOf(props.schoolDetailFrom)
    const current = educationOrder.value.indexOf(props.form.pendidikan)
    return from >= 0 && current >= from
})

const visibleFields = computed(() => props.fields.filter((field) => !field.schoolDetail || hasSchoolDetail.value))

function label(field) {
    return translateField(field.name, field.label)
}

function optionLabel(field, option) {
    return translateOption(field.options, option.value, option.label)
}

function hint(field) {
    return field.lockIf && ptkpLocked
        ? translateFieldHint('ptkpLocked', field.lockIf.note)
        : translateFieldHint(field.name, field.hint || '')
}
</script>

<template>
    <div class="form-grid">
        <div
            v-for="field in visibleFields"
            :key="field.name"
            :class="{ 'form-grid__full': field.span === 2 }"
        >
            <FieldShell
                :id="`field-${field.name}`"
                :label="label(field)"
                :error="errors[field.name] || ''"
                :hint="hint(field)"
                :required="!field.optional"
            >
                <div v-if="field.type === 'radio'" class="radio-cards">
                    <label
                        v-for="option in options[field.options] || []"
                        :key="option.value"
                        class="radio-card"
                        :class="{ 'radio-card--selected': form[field.name] === option.value }"
                    >
                        <RadioButton
                            v-model="form[field.name]"
                            :inputId="`${field.name}-${option.value}`"
                            :value="option.value"
                            name="gender"
                        />
                        <span>{{ optionLabel(field, option) }}</span>
                    </label>
                </div>

                <Select
                    v-else-if="field.type === 'select'"
                    :id="`field-${field.name}`"
                    v-model="form[field.name]"
                    :options="options[field.options] || []"
                    optionLabel="label"
                    optionValue="value"
                    :placeholder="`${t('common.choose')} ${label(field)}`"
                    :invalid="!!errors[field.name]"
                    :disabled="field.name === 'ptkp' && ptkpLocked"
                    filter
                    fluid
                />

                <DatePicker
                    v-else-if="field.type === 'date'"
                    :id="`field-${field.name}`"
                    v-model="form[field.name]"
                    dateFormat="dd/mm/yy"
                    :maxDate="new Date()"
                    :manualInput="false"
                    showIcon
                    :invalid="!!errors[field.name]"
                    fluid
                />

                <Textarea
                    v-else-if="field.type === 'textarea'"
                    :id="`field-${field.name}`"
                    v-model="form[field.name]"
                    rows="3"
                    maxlength="255"
                    autoResize
                    :invalid="!!errors[field.name]"
                    fluid
                />

                <InputText
                    v-else
                    :id="`field-${field.name}`"
                    v-model="form[field.name]"
                    :type="field.type"
                    :autocomplete="field.autocomplete"
                    :placeholder="field.placeholder || ''"
                    :invalid="!!errors[field.name]"
                    fluid
                />
            </FieldShell>
        </div>
    </div>
</template>
