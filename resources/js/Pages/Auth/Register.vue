<script setup>
import { computed } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import Button from 'primevue/button'
import InputText from 'primevue/inputtext'
import Password from 'primevue/password'
import GuestLayout from '@/layouts/GuestLayout.vue'
import FieldShell from '@/components/FieldShell.vue'
import { t } from '@/i18n'

const form = useForm({
    email: '',
    password: '',
    password_confirmation: '',
})

const passwordStrength = computed(() => {
    const value = form.password
    if (!value) return 0
    return Math.min(4, Number(value.length >= 8) + Number(/[A-Za-z]/.test(value)) + Number(/\d/.test(value)) + Number(/[^A-Za-z0-9]/.test(value)))
})

function submit() {
    form.post('/register', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    })
}
</script>

<template>
    <Head :title="t('auth.createAccount')" />
    <GuestLayout
        :eyebrow="t('auth.accountTitle')"
        :title="t('auth.registerTitle')"
        :subtitle="t('auth.registerSubtitle')"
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

            <FieldShell
                id="password"
                :label="t('auth.password')"
                :error="form.errors.password"
                :hint="t('auth.passwordHint')"
                required
            >
                <Password
                    id="password"
                    v-model="form.password"
                    autocomplete="new-password"
                    placeholder="Buat password yang kuat"
                    toggleMask
                    :feedback="false"
                    :invalid="!!form.errors.password"
                    fluid
                />
                <div v-if="form.password" class="password-strength" :data-strength="passwordStrength">
                    <span v-for="index in 4" :key="index" :class="{ active: index <= passwordStrength }" />
                </div>
            </FieldShell>

            <FieldShell
                id="password_confirmation"
                :label="t('auth.repeatPassword')"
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

            <Button
                type="submit"
                :label="form.processing ? t('auth.creating') : t('auth.createAccount')"
                icon="pi pi-arrow-right"
                iconPos="right"
                :loading="form.processing"
                class="button-large"
            />

            <p class="auth-switch">
                {{ t('auth.hasAccount') }}
                <Link href="/login" class="text-link text-link--strong">{{ t('auth.loginHere') }}</Link>
            </p>

            <div class="auth-note">
                <i class="pi pi-envelope" />
                <p>{{ t('auth.emailNote') }}</p>
            </div>
        </form>
    </GuestLayout>
</template>
