<script setup>
defineProps({
    id: { type: String, required: true },
    label: { type: String, required: true },
    error: { type: String, default: '' },
    hint: { type: String, default: '' },
    required: { type: Boolean, default: false },
})
</script>

<template>
    <div class="field-shell">
        <label :for="id" class="field-label">
            {{ label }}<span v-if="required" class="required-mark" aria-hidden="true">*</span>
        </label>
        <slot />
        <small v-if="error" class="field-error">{{ error }}</small>
        <small v-else-if="hint" class="field-hint">{{ hint }}</small>
    </div>
</template>
