<script setup>
import { onBeforeUnmount, ref } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import Button from 'primevue/button'
import InputText from 'primevue/inputtext'
import GuestLayout from '@/layouts/GuestLayout.vue'
import FieldShell from '@/components/FieldShell.vue'
import { t } from '@/i18n'

const props = defineProps({
    email: { type: String, default: '' },
})

const form = useForm({ email: props.email })
const cooldown = ref(props.email ? 30 : 0)
let timer = null

function startCooldown(seconds) {
    cooldown.value = seconds
    clearInterval(timer)
    timer = setInterval(() => {
        cooldown.value -= 1
        if (cooldown.value <= 0) clearInterval(timer)
    }, 1000)
}

if (cooldown.value) startCooldown(cooldown.value)
onBeforeUnmount(() => clearInterval(timer))

function resend() {
    form.post('/email/resend', {
        preserveScroll: true,
        onSuccess: () => startCooldown(60),
    })
}
</script>

<template>
    <Head :title="t('auth.checkTitle')" />
    <GuestLayout
        :eyebrow="t('auth.oneMoreStep')"
        :title="email ? t('auth.checkTitle') : t('auth.resendTitle')"
        :subtitle="email ? t('auth.checkSubtitle', { email }) : t('auth.resendSubtitle')"
    >
        <div class="email-visual">
            <span><i class="pi pi-envelope" /></span>
            <div class="email-visual__line" />
            <strong>{{ t('auth.confirmBeforeLogin') }}</strong>
        </div>

        <form v-if="!email" class="form-stack" @submit.prevent="resend">
            <FieldShell id="email" :label="t('auth.email')" :error="form.errors.email" required>
                <InputText
                    id="email"
                    v-model="form.email"
                    type="email"
                    autocomplete="email"
                    placeholder="nama@email.com"
                    :invalid="!!form.errors.email"
                    fluid
                    autofocus
                />
            </FieldShell>
        </form>

        <div class="auth-stack">
            <p class="muted-copy">
                {{ t('auth.checkInstructions') }}
            </p>
            <Button
                :label="cooldown > 0 ? t('auth.resendIn', { seconds: cooldown }) : t('auth.resendEmail')"
                icon="pi pi-refresh"
                severity="secondary"
                :loading="form.processing"
                :disabled="cooldown > 0 || !form.email"
                class="button-large"
                @click="resend"
            />
            <p class="auth-switch">
                {{ t('auth.alreadyConfirmed') }}
                <Link href="/login" class="text-link text-link--strong">{{ t('auth.loginNow') }}</Link>
            </p>
        </div>
    </GuestLayout>
</template>
