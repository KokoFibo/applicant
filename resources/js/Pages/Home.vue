<script setup>
import { computed } from 'vue'
import { Head, Link, usePage } from '@inertiajs/vue3'
import Button from 'primevue/button'
import Tag from 'primevue/tag'
import PublicLayout from '@/layouts/PublicLayout.vue'
import { localizeDocument, t, translateCompanyName } from '@/i18n'

const props = defineProps({
    documents: { type: Array, default: () => [] },
    maxUploadMb: { type: Number, default: 10 },
})

const page = usePage()
const tenant = computed(() => page.props.tenant)
const companyName = computed(() => translateCompanyName(tenant.value?.name || 'Portal Karier'))
const heroCompanyName = computed(() => {
    const name = tenant.value?.name || ''
    return name.toLowerCase().startsWith('yifang')
        ? translateCompanyName('Yifang')
        : companyName.value
})
const user = computed(() => page.props.auth?.user)
const localDocuments = computed(() => props.documents.map(localizeDocument))
const requiredDocuments = computed(() => localDocuments.value.filter((document) => document.required))
const optionalDocuments = computed(() => localDocuments.value.filter((document) => !document.required))

const steps = computed(() => [
    {
        icon: 'pi pi-user-plus',
        title: t('home.step1'),
        text: t('home.step1Text'),
    },
    {
        icon: 'pi pi-envelope',
        title: t('home.step2'),
        text: t('home.step2Text'),
    },
    {
        icon: 'pi pi-send',
        title: t('home.step3'),
        text: t('home.step3Text'),
    },
])
</script>

<template>
    <Head :title="t('nav.home')" />
    <PublicLayout>
        <section class="hero-section">
            <div class="hero-glow hero-glow--one" />
            <div class="hero-glow hero-glow--two" />
            <div class="page-container hero-grid">
                <div class="hero-copy">
                    <div class="hero-meta">
                        <Tag :value="t('home.badge')" severity="contrast" rounded />
                        <span><i class="pi pi-verified" /> {{ t('home.secure') }}</span>
                    </div>
                    <h1 class="hero-title">
                        <span class="hero-title__lead">{{ t('home.titleLead') }}</span>
                        <span class="hero-title__brand">
                            {{ t('home.titleBrand', { company: heroCompanyName }) }}
                        </span>
                    </h1>
                    <p>{{ t('home.description') }}</p>

                    <div class="hero-actions">
                        <Link :href="user ? '/application' : '/register'">
                            <Button
                                :label="user ? t('home.continue') : t('home.start')"
                                icon="pi pi-arrow-right"
                                iconPos="right"
                                size="large"
                            />
                        </Link>
                        <Link :href="user ? '/application' : '/login'">
                            <Button
                                :label="user ? t('home.progress') : t('home.existing')"
                                severity="secondary"
                                size="large"
                            />
                        </Link>
                    </div>

                    <div class="trust-row">
                        <span><i class="pi pi-check-circle" /> {{ t('home.trustData') }}</span>
                        <span><i class="pi pi-clock" /> {{ t('home.trustProgress') }}</span>
                        <span><i class="pi pi-mobile" /> {{ t('home.trustMobile') }}</span>
                    </div>
                </div>

                <div class="hero-card-wrap">
                    <div class="hero-card">
                        <div class="hero-card__top">
                            <div>
                                <span class="mini-label">{{ t('home.applicantForm') }}</span>
                                <h2>{{ t('home.profile') }}</h2>
                            </div>
                            <span class="hero-card__status">{{ t('home.draft') }}</span>
                        </div>

                        <div class="profile-progress">
                            <div class="profile-progress__ring"><strong>72%</strong><small>{{ t('home.complete') }}</small></div>
                            <div>
                                <strong>{{ t('home.ready') }}</strong>
                                <p>{{ t('home.savedEachStep') }}</p>
                            </div>
                        </div>

                        <div class="preview-list">
                            <div class="preview-list__item preview-list__item--done">
                                <span><i class="pi pi-check" /></span>
                                <div><strong>{{ t('home.personal') }}</strong><small>{{ t('home.completeStatus') }}</small></div>
                            </div>
                            <div class="preview-list__item preview-list__item--done">
                                <span><i class="pi pi-check" /></span>
                                <div><strong>{{ t('home.identity') }}</strong><small>{{ t('home.completeStatus') }}</small></div>
                            </div>
                            <div class="preview-list__item">
                                <span><i class="pi pi-file" /></span>
                                <div><strong>{{ t('home.supportDocs') }}</strong><small>{{ t('home.requiredProgress', { count: requiredDocuments.length }) }}</small></div>
                            </div>
                        </div>

                        <div class="hero-card__footer">
                            <span><i class="pi pi-lock" /> {{ t('home.privacySafe') }}</span>
                            <span>{{ t('home.lastSaved') }}</span>
                        </div>
                    </div>
                    <div class="hero-floating-card">
                        <span><i class="pi pi-shield" /></span>
                        <div><strong>{{ t('home.secureVerification') }}</strong><small>{{ t('home.protectedEmail') }}</small></div>
                    </div>
                </div>
            </div>
        </section>

        <section id="alur" class="section-block">
            <div class="page-container">
                <div class="section-heading section-heading--center">
                    <span class="eyebrow">{{ t('home.simpleFlow') }}</span>
                    <h2>{{ t('home.stepsTitle') }}</h2>
                    <p>{{ t('home.stepsDescription') }}</p>
                </div>

                <div class="step-grid">
                    <article v-for="(step, index) in steps" :key="step.title" class="step-card">
                        <span class="step-card__number">0{{ index + 1 }}</span>
                        <span class="step-card__icon"><i :class="step.icon" /></span>
                        <h3>{{ step.title }}</h3>
                        <p>{{ step.text }}</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="dokumen" class="section-block section-block--tinted">
            <div class="page-container document-grid">
                <div class="document-copy">
                    <span class="eyebrow">{{ t('home.documentPrep') }}</span>
                    <h2>{{ t('home.documentTitle') }}</h2>
                    <p>{{ t('home.documentDescription', { size: maxUploadMb }) }}</p>
                    <div class="feature-list">
                        <span><i class="pi pi-camera" /> {{ t('home.camera') }}</span>
                        <span><i class="pi pi-image" /> {{ t('home.gallery') }}</span>
                        <span><i class="pi pi-refresh" /> {{ t('home.replaceAnytime') }}</span>
                    </div>
                    <Link :href="user ? '/application' : '/register'">
                        <Button
                            :label="user ? t('home.openDocuments') : t('home.prepareAccount')"
                            icon="pi pi-arrow-right"
                            iconPos="right"
                            severity="secondary"
                        />
                    </Link>
                </div>

                <div class="documents-panel">
                    <div class="documents-panel__header">
                        <div>
                            <span class="mini-label">{{ t('home.needed') }}</span>
                            <h3>{{ t('home.requiredDocuments') }}</h3>
                        </div>
                        <span>{{ t('home.items', { count: requiredDocuments.length }) }}</span>
                    </div>
                    <ul>
                        <li v-for="document in requiredDocuments" :key="document.key">
                            <span><i class="pi pi-file-check" /></span>
                            <div>
                                <strong>{{ document.label }}</strong>
                                <small>{{ document.hint }}</small>
                            </div>
                        </li>
                    </ul>
                    <div v-if="optionalDocuments.length" class="optional-note">
                        <i class="pi pi-plus-circle" />
                        {{ t('home.optionalDocuments', { count: optionalDocuments.length }) }}
                    </div>
                </div>
            </div>
        </section>

        <section class="section-block">
            <div class="page-container">
                <div class="cta-panel">
                    <div>
                        <span class="eyebrow eyebrow--light">{{ t('home.nextTitle') }}</span>
                        <h2>{{ t('home.ctaTitle') }}</h2>
                        <p>{{ t('home.ctaDescription') }}</p>
                    </div>
                    <Link :href="user ? '/application' : '/register'">
                        <Button
                            :label="user ? t('home.continueNow') : t('home.createAccount')"
                            icon="pi pi-arrow-up-right"
                            size="large"
                            severity="contrast"
                        />
                    </Link>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
