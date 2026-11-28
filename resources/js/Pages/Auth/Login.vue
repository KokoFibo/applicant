<script setup>
import { computed, ref } from 'vue'
import { Head, Link, useForm, usePage } from '@inertiajs/vue3'
import Button from 'primevue/button'
import InputText from 'primevue/inputtext'
import Password from 'primevue/password'
import Checkbox from 'primevue/checkbox'
import Message from 'primevue/message'
import GuestLayout from '@/layouts/GuestLayout.vue'
import FieldShell from '@/components/FieldShell.vue'
import { t } from '@/i18n'

const props = defineProps({
    redirect: { type: String, default: '/application' },
    expired: { type: Boolean, default: false },
})

const page = usePage()
const rememberedEmail = typeof localStorage !== 'undefined' ? localStorage.getItem('applicant_email') || '' : ''
const form = useForm({
    email: rememberedEmail,
    password: '',
    redirect: props.redirect || '/application',
})
const remember = ref(Boolean(rememberedEmail))
const unverifiedEmail = computed(() => page.props.flash?.unverified_email || '')
const resend = useForm({ email: '' })
const resendSent = ref(false)

function submit() {
    if (remember.value) localStorage.setItem('applicant_email', form.email)
    else localStorage.removeItem('applicant_email')

    form.post('/login', {
        onError: () => {
            form.password = ''
        },
    })
}

function resendVerification() {
    resend.email = unverifiedEmail || form.email
    resend.post('/email/resend', {
        preserveScroll: true,
        onSuccess: () => {
            resendSent.value = true
        },
    })
}
</script>

<template>
    <Head :title="t('nav.login')" />
    <GuestLayout
        :eyebrow="t('auth.welcomeBack')"
        :title="t('auth.loginTitle')"
        :subtitle="t('auth.loginSubtitle')"
    >
        <div class="auth-stack">
            <Message v-if="expired" severity="info" :closable="false">
                Sesi Anda berakhir. Silakan masuk kembali.
            </Message>
            <Message v-if="unverifiedEmail" severity="warn" :closable="false">
                <div class="message-action">
                    <span>{{ t('auth.emailUnverified') || 'Email belum dikonfirmasi. Periksa kotak masuk Anda.' }}</span>
                    <Button :label="t('auth.resend') || 'Kirim ulang'" size="small" text @click="resendVerification" />
                </div>
            </Message>
            <Message v-if="resendSent" severity="success" :closable="false">
                {{ t('auth.resendSent') || 'Tautan konfirmasi baru sudah dikirim. Periksa juga folder spam.' }}
            </Message>

            <form class="form-stack" @submit.prevent="submit">
                <FieldShell id="email" :label="t('auth.email')" :error="form.errors.email" required>
                    <InputText
                        id="email"
                        v-model="form.email"
                        type="email"
                        autocomplete="username"
                        placeholder="nama@email.com"
                        :invalid="!!form.errors.email"
                        fluid
                        autofocus
                    />
                </FieldShell>

                <FieldShell id="password" :label="t('auth.password')" :error="form.errors.password" required>
                    <Password
                        id="password"
                        v-model="form.password"
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        toggleMask
                        :feedback="false"
                        :invalid="!!form.errors.password"
                        fluid
                    />
                </FieldShell>

                <div class="form-row form-row--between">
                    <label class="check-label">
                        <Checkbox v-model="remember" binary />
                        <span>{{ t('auth.rememberEmail') }}</span>
                    </label>
                    <Link href="/forgot-password" class="text-link">{{ t('auth.forgot') }}</Link>
                </div>

                <Button
                    type="submit"
                    :label="form.processing ? t('common.loading') : t('common.login')"
                    icon="pi pi-arrow-right"
                    iconPos="right"
                    :loading="form.processing"
                    class="button-large"
                />
            </form>

            <p class="auth-switch">
                {{ t('auth.noAccount') }}
                <Link href="/register" class="text-link text-link--strong">{{ t('auth.registerNow') }}</Link>
            </p>

            <div class="auth-note">
                <i class="pi pi-info-circle" />
                <p>{{ t('auth.oldSystem') }}</p>
            </div>
        </div>
    </GuestLayout>
</template>
