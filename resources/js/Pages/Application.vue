<script setup>
import { computed, onMounted, reactive, ref, watch } from 'vue'
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3'
import Avatar from 'primevue/avatar'
import Badge from 'primevue/badge'
import Button from 'primevue/button'
import ConfirmDialog from 'primevue/confirmdialog'
import Knob from 'primevue/knob'
import Message from 'primevue/message'
import ProgressBar from 'primevue/progressbar'
import Tag from 'primevue/tag'
import Toast from 'primevue/toast'
import { useConfirm } from 'primevue/useconfirm'
import { useToast } from 'primevue/usetoast'
import BrandLogo from '@/components/BrandLogo.vue'
import DocumentCard from '@/components/DocumentCard.vue'
import FlashAlerts from '@/components/FlashAlerts.vue'
import FormSectionFields from '@/components/FormSectionFields.vue'
import LanguageSwitch from '@/components/LanguageSwitch.vue'
import { SECTIONS, profileFromUser } from '@/config/fields'
import { useBrandTheme } from '@/composables/useBrandTheme'
import { compressImage } from '@/utils/image'
import { locale, localizeDocument, t, translateField, translateOption, translateSection } from '@/i18n'

const props = defineProps({
    options: { type: Object, default: () => ({}) },
    documents: { type: Array, default: () => [] },
    files: { type: Array, default: () => [] },
    maxUploadMb: { type: Number, default: 10 },
    schoolDetailFrom: { type: String, default: 'SMA/SMK' },
})

const page = usePage()
const confirm = useConfirm()
const toast = useToast()
const { tenant } = useBrandTheme()
const user = computed(() => page.props.auth?.user || {})
const form = useForm(profileFromUser(user.value))
const submission = useForm({})
const activeStep = ref(0)
const files = ref([...props.files])
const uploading = reactive({})
const uploadProgress = reactive({})
const documentError = ref('')
const submitError = ref('')

const STEPS = [
    ...SECTIONS.map((section) => ({
        key: section.key,
        titleKey: `sections.${section.key}.title`,
        shortKey: `sections.${section.key}.short`,
        icon: section.icon,
    })),
    { key: 'dokumen', titleKey: 'sections.dokumen.title', shortKey: 'sections.dokumen.short', icon: 'pi pi-file-check' },
    { key: 'kirim', titleKey: 'sections.kirim.title', shortKey: 'sections.kirim.short', icon: 'pi pi-send' },
]
const DOCUMENT_STEP = STEPS.length - 2
const REVIEW_STEP = STEPS.length - 1
const currentStep = computed(() => STEPS[activeStep.value])
const currentSection = computed(() => SECTIONS.find((section) => section.key === currentStep.value?.key))
const isSubmitted = computed(() => Number(user.value.status) === 1)
const displayName = computed(() => user.value.nama || user.value.email?.split('@')[0] || 'Pelamar')
const userInitial = computed(() => displayName.value.trim().charAt(0).toUpperCase())
const ptkpLocked = computed(() => form.gender === 'Perempuan')

function sectionDone(section) {
    return section.fields
        .filter((field) => !field.optional)
        .every((field) => String(user.value[field.name] ?? '').trim() !== '')
}

function filesFor(key) {
    return files.value.filter((file) => file.type === key)
}

const localDocuments = computed(() => props.documents.map(localizeDocument))
const requiredDocuments = computed(() => localDocuments.value.filter((document) => document.required))
const optionalDocuments = computed(() => localDocuments.value.filter((document) => !document.required))
const missingDocuments = computed(() =>
    requiredDocuments.value.filter((document) => filesFor(document.key).length === 0),
)
const documentsComplete = computed(() => missingDocuments.value.length === 0)

function stepDone(index) {
    if (index < SECTIONS.length) return sectionDone(SECTIONS[index])
    if (index === DOCUMENT_STEP) return documentsComplete.value
    return isSubmitted.value
}

const completion = computed(() => {
    const sectionsDone = SECTIONS.filter(sectionDone).length
    const finished = sectionsDone + Number(documentsComplete.value) + Number(isSubmitted.value)
    return Math.round((finished / (SECTIONS.length + 2)) * 100)
})

function firstIncompleteStep() {
    const sectionIndex = SECTIONS.findIndex((section) => !sectionDone(section))
    if (sectionIndex >= 0) return sectionIndex
    if (!documentsComplete.value) return DOCUMENT_STEP
    return REVIEW_STEP
}

onMounted(() => {
    activeStep.value = isSubmitted.value ? REVIEW_STEP : firstIncompleteStep()
})

watch(
    () => props.files,
    (value) => {
        files.value = [...value]
    },
    { deep: true },
)

watch(
    () => user.value,
    (value) => {
        form.defaults(profileFromUser(value))
        form.reset()
    },
    { deep: true },
)

watch(
    () => form.gender,
    (gender) => {
        if (gender === 'Perempuan') form.ptkp = 'TK0'
    },
)

function goTo(index) {
    if (index < 0 || index >= STEPS.length) return
    activeStep.value = index
    documentError.value = ''
    submitError.value = ''
    window.scrollTo({ top: 0, behavior: 'smooth' })
}

function formatDate(date) {
    if (!(date instanceof Date) || Number.isNaN(date.getTime())) return date || ''
    const year = date.getFullYear()
    const month = String(date.getMonth() + 1).padStart(2, '0')
    const day = String(date.getDate()).padStart(2, '0')
    return `${year}-${month}-${day}`
}

function saveSection(next = true) {
    form.clearErrors()
    form.transform((data) => ({
        ...data,
        tgl_lahir: formatDate(data.tgl_lahir),
    })).put(`/application/profile/${currentSection.value.key}`, {
        preserveScroll: true,
        onSuccess: () => {
            toast.add({
                severity: 'success',
                summary: t('application.savedTitle'),
                detail: t('application.savedDetail', { section: translateSection(currentSection.value.key, 'title') }),
                life: 2800,
            })
            if (next) {
                activeStep.value = Math.min(activeStep.value + 1, REVIEW_STEP)
                window.scrollTo({ top: 0, behavior: 'smooth' })
            }
        },
    })
}

function labelOf(optionKey, value) {
    const option = props.options[optionKey]?.find((item) => item.value === value)
    return option ? translateOption(optionKey, option.value, option.label) : value || '—'
}

function hasSchoolDetail(pendidikan) {
    const values = (props.options.pendidikan || []).map((option) => option.value)
    const from = values.indexOf(props.schoolDetailFrom)
    const current = values.indexOf(pendidikan)
    return from >= 0 && current >= from
}

function displayField(field) {
    const value = user.value[field.name]
    if (value === null || value === undefined || value === '') return '—'
    if (field.options) return labelOf(field.options, value)
    if (field.type === 'date') {
        const [year, month, day] = String(value).slice(0, 10).split('-').map(Number)
        return new Date(year, month - 1, day).toLocaleDateString(locale.value === 'zh-CN' ? 'zh-CN' : 'id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric',
        })
    }
    return value
}

function validateImage(file) {
    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
        throw new Error(t('application.invalidImage'))
    }
    if (file.size > props.maxUploadMb * 1024 * 1024) {
        throw new Error(t('application.maxSize', { size: props.maxUploadMb }))
    }
}

async function uploadDocument(document, originalFile) {
    documentError.value = ''
    uploading[document.key] = true
    uploadProgress[document.key] = 0

    try {
        validateImage(originalFile)
        const file = await compressImage(originalFile)
        validateImage(file)
        const body = new FormData()
        body.append('type', document.key)
        body.append('file', file)

        router.post('/application/documents', body, {
            forceFormData: true,
            preserveScroll: true,
            onProgress: (event) => {
                uploadProgress[document.key] = event?.percentage ?? 25
            },
            onError: (errors) => {
                documentError.value = errors.file || errors.type || t('application.uploadFailed')
            },
            onFinish: () => {
                uploading[document.key] = false
                uploadProgress[document.key] = 0
            },
        })
    } catch (error) {
        documentError.value = error.message
        uploading[document.key] = false
    }
}

async function replaceDocument(document, originalFile, existingFile) {
    documentError.value = ''
    uploading[document.key] = true
    uploadProgress[document.key] = 0

    try {
        validateImage(originalFile)
        const file = await compressImage(originalFile)
        validateImage(file)
        const body = new FormData()
        body.append('file', file)

        router.post(`/application/documents/${existingFile.id}/replace`, body, {
            forceFormData: true,
            preserveScroll: true,
            onProgress: (event) => {
                uploadProgress[document.key] = event?.percentage ?? 25
            },
            onError: (errors) => {
                documentError.value = errors.file || t('application.replaceFailed')
            },
            onFinish: () => {
                uploading[document.key] = false
                uploadProgress[document.key] = 0
            },
        })
    } catch (error) {
        documentError.value = error.message
        uploading[document.key] = false
    }
}

function removeDocument(file) {
    confirm.require({
        header: t('application.deleteTitle'),
        message: t('application.deleteMessage', { name: file.original_name }),
        icon: 'pi pi-exclamation-triangle',
        rejectProps: { label: t('common.cancel'), severity: 'secondary', outlined: true },
        acceptProps: { label: t('common.remove'), severity: 'danger' },
        accept: () => {
            router.delete(`/application/documents/${file.id}`, {
                preserveScroll: true,
                onError: (errors) => {
                    documentError.value = errors.file || t('application.removeFailed')
                },
            })
        },
    })
}

function submitApplication() {
    submitError.value = ''
    submission.post('/application/submit', {
        preserveScroll: true,
        onSuccess: () => {
            activeStep.value = REVIEW_STEP
            window.scrollTo({ top: 0, behavior: 'smooth' })
        },
        onError: (errors) => {
            submitError.value = errors.submit || Object.values(errors)[0] || t('application.submitFailed')
        },
    })
}

function logout() {
    router.post('/logout')
}
</script>

<template>
    <Head :title="t('home.applicantForm')" />
    <div class="portal-shell">
        <header class="portal-header">
            <div class="portal-header__inner">
                <Link href="/" class="brand-link" aria-label="Beranda">
                    <BrandLogo :size="38" />
                </Link>

                <div class="portal-header__nav">
                    <span class="portal-header__status">
                        <i :class="isSubmitted ? 'pi pi-check-circle' : 'pi pi-pencil'" />
                        {{ isSubmitted ? t('application.sent') : t('application.draftSaved') }}
                    </span>
                    <LanguageSwitch />
                    <div class="portal-user">
                        <Avatar :label="userInitial" shape="circle" class="portal-user__avatar" />
                        <div>
                            <strong>{{ displayName }}</strong>
                            <small>{{ user.email }}</small>
                        </div>
                    </div>
                    <Button icon="pi pi-sign-out" :label="t('common.logout')" severity="secondary" text size="small" @click="logout" />
                </div>
            </div>
        </header>

        <main class="portal-main">
            <FlashAlerts />

            <section class="application-hero">
                <div>
                    <span class="eyebrow">{{ t('application.applicantForm') }}</span>
                    <h1>{{ t('application.greeting', { name: displayName }) }}</h1>
                    <p>{{ t('application.intro') }}</p>
                    <div class="application-hero__meta">
                        <Tag
                            :value="isSubmitted ? t('application.submitted') : t('application.stillDraft')"
                            :severity="isSubmitted ? 'success' : 'warn'"
                            rounded
                        />
                        <span><i class="pi pi-lock" /> {{ t('application.recruitmentOnly') }}</span>
                        <span><i class="pi pi-clock" /> {{ t('application.progressSaved') }}</span>
                    </div>
                </div>

                <div class="application-progress-card">
                    <div class="application-progress-card__knob">
                        <Knob
                            :modelValue="completion"
                            :size="82"
                            :strokeWidth="7"
                            :showValue="false"
                            valueColor="#0f766e"
                            rangeColor="#e5ebe9"
                        />
                        <div class="application-progress-card__value">{{ completion }}%</div>
                    </div>
                    <div>
                        <strong>{{ t('application.completion') }}</strong>
                        <small>{{ isSubmitted ? t('application.completeStatus') : t('application.continue100') }}</small>
                    </div>
                </div>
            </section>

            <div class="workspace-grid">
                <aside class="workspace-rail">
                    <div class="workspace-rail__intro">
                        <span class="mini-label">{{ t('application.stages') }}</span>
                        <strong>{{ t('application.percentDone', { percent: completion }) }}</strong>
                    </div>
                    <ProgressBar :value="completion" :showValue="false" class="workspace-rail__progress" />
                    <nav aria-label="Langkah formulir">
                        <Button
                            v-for="(step, index) in STEPS"
                            :key="step.key"
                            type="button"
                            unstyled
                            class="step-link"
                            :class="{
                                'step-link--active': activeStep === index,
                                'step-link--done': stepDone(index),
                            }"
                            :aria-current="activeStep === index ? 'step' : undefined"
                            @click="goTo(index)"
                        >
                            <span class="step-link__icon">
                                <i :class="stepDone(index) ? 'pi pi-check' : step.icon" />
                            </span>
                            <span class="step-link__copy">
                                <small>{{ t('application.step') }} {{ index + 1 }}</small>
                                <strong>{{ t(step.shortKey) }}</strong>
                            </span>
                            <Badge v-if="stepDone(index)" severity="success" :value="t('home.completeStatus')" />
                        </Button>
                    </nav>
                    <div class="workspace-help">
                        <span><i class="pi pi-question-circle" /></span>
                        <div>
                            <strong>{{ t('application.helpTitle') }}</strong>
                            <p>{{ t('application.helpText') }}</p>
                        </div>
                    </div>
                </aside>

                <section class="workspace-card">
                    <template v-if="currentSection">
                        <div class="workspace-heading">
                            <div>
                                <span class="workspace-heading__step">{{ t('application.step') }} {{ activeStep + 1 }} {{ t('application.of') }} {{ STEPS.length }}</span>
                                <h2>{{ translateSection(currentSection.key, 'title') }}</h2>
                                <p>{{ translateSection(currentSection.key, 'description') }}</p>
                            </div>
                            <span class="workspace-heading__icon"><i :class="currentSection.icon" /></span>
                        </div>

                        <Message v-if="Object.keys(form.errors).length" severity="error" :closable="false">
                            {{ t('application.fixFields') }}
                        </Message>

                        <div v-if="currentSection.key === 'pribadi'" class="locked-email">
                            <i class="pi pi-envelope" />
                            <div>
                                <small>{{ t('application.emailAccount') }}</small>
                                <strong>{{ user.email }}</strong>
                            </div>
                            <Tag :value="t('application.cannotChange')" severity="secondary" rounded />
                        </div>

                        <FormSectionFields
                            :fields="currentSection.fields"
                            :form="form"
                            :errors="form.errors"
                            :options="options"
                            :school-detail-from="schoolDetailFrom"
                            :ptkp-locked="ptkpLocked"
                        />

                        <div class="workspace-actions">
                            <Button
                                :label="t('common.back')"
                                icon="pi pi-arrow-left"
                                severity="secondary"
                                text
                                :disabled="activeStep === 0 || form.processing"
                                @click="goTo(activeStep - 1)"
                            />
                            <div class="workspace-actions__right">
                                <Button
                                    v-if="isSubmitted"
                                    :label="t('common.saveChanges')"
                                    icon="pi pi-save"
                                    severity="secondary"
                                    :loading="form.processing"
                                    @click="saveSection(false)"
                                />
                                <Button
                                    :label="t('common.saveNext')"
                                    icon="pi pi-arrow-right"
                                    iconPos="right"
                                    :loading="form.processing"
                                    @click="saveSection(true)"
                                />
                            </div>
                        </div>
                    </template>

                    <template v-else-if="currentStep.key === 'dokumen'">
                        <div class="workspace-heading">
                            <div>
                                <span class="workspace-heading__step">{{ t('application.step') }} {{ activeStep + 1 }} {{ t('application.of') }} {{ STEPS.length }}</span>
                                <h2>{{ translateSection('dokumen', 'title') }}</h2>
                                <p>{{ translateSection('dokumen', 'description', { size: maxUploadMb }) }}</p>
                            </div>
                            <span class="workspace-heading__icon"><i class="pi pi-file-check" /></span>
                        </div>

                        <div class="document-summary">
                            <div>
                                <i class="pi pi-check-circle" />
                                <span>
                                    <strong>{{ documentsComplete ? t('application.allRequired') : t('application.requiredSummary', { done: requiredDocuments.length - missingDocuments.length, total: requiredDocuments.length }) }}</strong>
                                    <small>{{ t('application.useCameraOrGallery') }}</small>
                                </span>
                            </div>
                            <ProgressBar :value="requiredDocuments.length ? ((requiredDocuments.length - missingDocuments.length) / requiredDocuments.length) * 100 : 100" :showValue="false" />
                        </div>

                        <Message v-if="documentError" severity="error" :closable="false">{{ documentError }}</Message>

                        <div class="document-section-heading">
                            <div><span class="eyebrow">{{ t('application.priority') }}</span><h3>{{ t('home.requiredDocuments') }}</h3></div>
                            <Tag :value="t('home.items', { count: requiredDocuments.length })" severity="danger" rounded />
                        </div>
                        <div class="document-card-grid">
                            <DocumentCard
                                v-for="document in requiredDocuments"
                                :key="document.key"
                                :doc="document"
                                :files="filesFor(document.key)"
                                :max-mb="maxUploadMb"
                                :uploading="uploading[document.key]"
                                :progress="uploadProgress[document.key] || 0"
                                @upload="uploadDocument(document, $event)"
                                @replace="replaceDocument(document, $event.next, $event.existing)"
                                @remove="removeDocument"
                            />
                        </div>

                        <template v-if="optionalDocuments.length">
                            <div class="document-section-heading document-section-heading--secondary">
                                <div><span class="eyebrow">{{ t('application.additional') }}</span><h3>{{ t('application.optionalDocuments') }}</h3></div>
                                <Tag :value="t('home.items', { count: optionalDocuments.length })" severity="secondary" rounded />
                            </div>
                            <div class="document-card-grid">
                                <DocumentCard
                                    v-for="document in optionalDocuments"
                                    :key="document.key"
                                    :doc="document"
                                    :files="filesFor(document.key)"
                                    :max-mb="maxUploadMb"
                                    :uploading="uploading[document.key]"
                                    :progress="uploadProgress[document.key] || 0"
                                    @upload="uploadDocument(document, $event)"
                                    @replace="replaceDocument(document, $event.next, $event.existing)"
                                    @remove="removeDocument"
                                />
                            </div>
                        </template>

                        <div class="workspace-actions">
                            <Button
                                :label="t('common.back')"
                                icon="pi pi-arrow-left"
                                severity="secondary"
                                text
                                @click="goTo(activeStep - 1)"
                            />
                            <Button
                                :label="t('application.reviewNext')"
                                icon="pi pi-arrow-right"
                                iconPos="right"
                                @click="goTo(REVIEW_STEP)"
                            />
                        </div>
                    </template>

                    <template v-else>
                        <div class="workspace-heading">
                            <div>
                                <span class="workspace-heading__step">{{ t('application.step') }} {{ activeStep + 1 }} {{ t('application.of') }} {{ STEPS.length }}</span>
                                <h2>{{ translateSection('kirim', 'title') }}</h2>
                                <p>{{ t('application.reviewHint') }}</p>
                            </div>
                            <span class="workspace-heading__icon"><i class="pi pi-verified" /></span>
                        </div>

                        <Message v-if="isSubmitted" severity="success" :closable="false">
                            {{ t('application.submittedNote') }}
                        </Message>
                        <Message v-if="submitError" severity="error" :closable="false">{{ submitError }}</Message>
                        <Message v-if="missingDocuments.length && !isSubmitted" severity="warn" :closable="false">
                            {{ t('application.missingDocuments', { documents: missingDocuments.map((document) => document.label).join(', ') }) }}
                        </Message>

                        <div class="review-stack">
                            <article v-for="(section, index) in SECTIONS" :key="section.key" class="review-card">
                                <div class="review-card__header">
                                    <div>
                                        <span class="review-card__icon"><i :class="section.icon" /></span>
                                        <h3>{{ translateSection(section.key, 'title') }}</h3>
                                    </div>
                                    <Button :label="t('common.edit')" icon="pi pi-pencil" size="small" text @click="goTo(index)" />
                                </div>
                                <dl>
                                    <div
                                        v-for="field in section.fields.filter((item) => !item.schoolDetail || hasSchoolDetail(user.pendidikan))"
                                        :key="field.name"
                                        :class="{ 'review-field--full': field.span === 2 }"
                                    >
                                        <dt>{{ translateField(field.name, field.label) }}</dt>
                                        <dd>{{ displayField(field) }}</dd>
                                    </div>
                                </dl>
                            </article>
                        </div>

                        <article class="review-card review-card--documents">
                            <div class="review-card__header">
                                <div>
                                    <span class="review-card__icon"><i class="pi pi-folder-open" /></span>
                                    <h3>{{ translateSection('dokumen', 'short') }}</h3>
                                </div>
                                <Button :label="t('common.edit')" icon="pi pi-pencil" size="small" text @click="goTo(DOCUMENT_STEP)" />
                            </div>
                            <div class="review-documents">
                                <div v-for="document in localDocuments" :key="document.key">
                                    <span><i :class="filesFor(document.key).length ? 'pi pi-check' : 'pi pi-minus'" /></span>
                                    <div>
                                        <strong>{{ document.label }}</strong>
                                        <small>{{ filesFor(document.key).length ? t('application.files', { count: filesFor(document.key).length }) : document.required ? t('application.noFile') : t('application.noOptionalFile') }}</small>
                                    </div>
                                </div>
                            </div>
                        </article>

                        <div class="workspace-actions workspace-actions--submit">
                            <Button
                                :label="t('common.back')"
                                icon="pi pi-arrow-left"
                                severity="secondary"
                                text
                                @click="goTo(activeStep - 1)"
                            />
                            <Button
                                :label="isSubmitted ? t('application.submitUpdate') : t('application.submitApplication')"
                                icon="pi pi-send"
                                size="large"
                                :loading="submission.processing"
                                :disabled="!documentsComplete && !isSubmitted"
                                @click="submitApplication"
                            />
                        </div>
                    </template>
                </section>
            </div>
        </main>

        <footer class="portal-footer">
            <span>© {{ page.props.app?.year }} {{ tenant?.name || 'Portal Karier' }}</span>
            <span><i class="pi pi-lock" /> {{ t('common.protectedSession') }} · {{ t('common.protectedData') }}</span>
        </footer>

        <Toast position="top-right" />
        <ConfirmDialog />
    </div>
</template>
