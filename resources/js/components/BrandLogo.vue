<script setup>
import { computed, ref, watch } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { t, translateCompanyName } from '@/i18n'

defineProps({
    size: { type: Number, default: 42 },
    inverse: { type: Boolean, default: false },
    compact: { type: Boolean, default: false },
})

const page = usePage()
const imageFailed = ref(false)
const tenant = computed(() => page.props.tenant)
const companyName = computed(() => translateCompanyName(tenant.value?.name || 'Portal Karier'))
const initials = computed(() => {
    const words = companyName.value.split(/\s+/).filter(Boolean)
    return words.slice(0, 2).map((word) => word[0]).join('').toUpperCase()
})
const logo = computed(() => tenant.value?.logo_url)

watch(logo, () => {
    imageFailed.value = false
})
</script>

<template>
    <span class="brand-logo" :class="{ 'brand-logo--inverse': inverse }">
        <span class="brand-logo__mark" :style="{ width: `${size}px`, height: `${size}px` }">
            <img v-if="logo && !imageFailed" :src="logo" alt="" @error="imageFailed = true">
            <span v-else>{{ initials }}</span>
        </span>
        <span v-if="!compact" class="brand-logo__copy">
            <strong>{{ companyName }}</strong>
            <small>{{ t('common.careersPortal') }}</small>
        </span>
    </span>
</template>
