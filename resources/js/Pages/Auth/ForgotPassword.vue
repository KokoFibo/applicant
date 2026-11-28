<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import Button from 'primevue/button'
import InputText from 'primevue/inputtext'
import GuestLayout from '@/layouts/GuestLayout.vue'
import FieldShell from '@/components/FieldShell.vue'
import { t } from '@/i18n'

const form = useForm({ email: '' })

function submit() {
    form.post('/forgot-password')
}
</script>

<template>
    <Head :title="t('auth.forgotTitle')" />
    <GuestLayout
        :eyebrow="t('auth.recovery')"
        :title="t('auth.forgotTitle')"
        :subtitle="t('auth.forgotSubtitle')"
    >
        <form class="form-stack" @submit.prevent="submit">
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

            <Button
                type="submit"
                :label="form.processing ? t('auth.sending') : t('auth.sendReset')"
                icon="pi pi-send"
                :loading="form.processing"
                :disabled="!form.email"
                class="button-large"
            />

            <p class="auth-switch">
                {{ t('auth.rememberPassword') }}
                <Link href="/login" class="text-link text-link--strong">{{ t('auth.backLogin') }}</Link>
            </p>
        </form>
    </GuestLayout>
</template>
