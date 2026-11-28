<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import Button from 'primevue/button'
import InputText from 'primevue/inputtext'
import Password from 'primevue/password'
import Message from 'primevue/message'
import GuestLayout from '@/layouts/GuestLayout.vue'
import FieldShell from '@/components/FieldShell.vue'
import { t } from '@/i18n'

const props = defineProps({
    token: { type: String, default: '' },
    email: { type: String, default: '' },
})

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
})

function submit() {
    form.post('/reset-password', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    })
}
</script>

<template>
    <Head :title="t('auth.newPasswordTitle')" />
    <GuestLayout
        :eyebrow="t('auth.security')"
        :title="t('auth.newPasswordTitle')"
        :subtitle="email ? t('auth.newPasswordSubtitle', { email }) : ''"
        compact
    >
        <Message v-if="!token || !email" severity="warn" :closable="false">
            {{ t('auth.incompleteLink') }}
            <Link href="/forgot-password" class="text-link">{{ t('auth.requestNew') }}</Link>.
        </Message>

        <form v-else class="form-stack" @submit.prevent="submit">
            <FieldShell id="email" :label="t('auth.email')">
                <InputText id="email" :modelValue="email" disabled fluid />
            </FieldShell>
            <FieldShell
                id="password"
                :label="t('auth.newPassword')"
                :error="form.errors.password"
                :hint="t('auth.passwordHint')"
                required
            >
                <Password
                    id="password"
                    v-model="form.password"
                    autocomplete="new-password"
                    placeholder="Masukkan password baru"
                    toggleMask
                    :feedback="false"
                    :invalid="!!form.errors.password"
                    fluid
                />
            </FieldShell>
            <FieldShell
                id="password_confirmation"
                :label="t('auth.repeatNewPassword')"
                :error="form.errors.password_confirmation"
                required
            >
                <Password
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    autocomplete="new-password"
                    placeholder="Masukkan password sekali lagi"
                    toggleMask
                    :feedback="false"
                    :invalid="!!form.errors.password_confirmation"
                    fluid
                />
            </FieldShell>

            <Message v-if="form.errors.email" severity="error" :closable="false">
                {{ form.errors.email }} <Link href="/forgot-password" class="text-link">Minta tautan baru</Link>
            </Message>

            <Button
                type="submit"
                :label="form.processing ? t('common.loading') : t('auth.savePassword')"
                icon="pi pi-lock"
                :loading="form.processing"
                class="button-large"
            />
        </form>
    </GuestLayout>
</template>
