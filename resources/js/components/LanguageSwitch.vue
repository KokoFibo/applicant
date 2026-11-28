<script setup>
import { computed } from 'vue'
import Button from 'primevue/button'
import SelectButton from 'primevue/selectbutton'
import { locale, localeOptions, setLocale } from '@/i18n'

const mobileLabel = computed(() => locale.value === 'id' ? '中' : 'ID')

function change(event) {
    if (event.value) setLocale(event.value)
}

function toggle() {
    setLocale(locale.value === 'id' ? 'zh-CN' : 'id')
}
</script>

<template>
    <SelectButton
        :modelValue="locale"
        :options="localeOptions"
        optionLabel="label"
        optionValue="value"
        :allowEmpty="false"
        size="small"
        class="language-switch language-switch--desktop"
        aria-label="Pilih bahasa / 选择语言"
        @change="change"
    />
    <Button
        :label="mobileLabel"
        icon="pi pi-globe"
        severity="secondary"
        text
        size="small"
        class="language-switch language-switch--mobile"
        aria-label="Ganti bahasa / 切换语言"
        @click="toggle"
    />
</template>
