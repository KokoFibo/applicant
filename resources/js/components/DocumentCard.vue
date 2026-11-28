<script setup>
import { computed, ref } from 'vue'
import Button from 'primevue/button'
import Tag from 'primevue/tag'
import ProgressBar from 'primevue/progressbar'
import { t } from '@/i18n'

const props = defineProps({
    doc: { type: Object, required: true },
    files: { type: Array, default: () => [] },
    maxMb: { type: Number, default: 10 },
    uploading: { type: Boolean, default: false },
    progress: { type: Number, default: 0 },
})

const emit = defineEmits(['upload', 'replace', 'remove'])
const picker = ref(null)
const camera = ref(null)
const failedImages = ref(new Set())

const slotsLeft = computed(() => Math.max(0, props.doc.max_files - props.files.length))
const canAdd = computed(() => slotsLeft.value > 0 && !props.uploading)
const cameraCapture = computed(() => props.doc.key === 'pasfoto' ? 'user' : 'environment')
const isTouch = typeof window !== 'undefined' && window.matchMedia?.('(pointer: coarse)').matches

function pick(event) {
    const [file] = event.target.files || []
    event.target.value = ''
    if (file) emit('upload', file)
}

function replace(event, file) {
    const [next] = event.target.files || []
    event.target.value = ''
    if (next) emit('replace', { next, existing: file })
}

function markFailed(id) {
    failedImages.value = new Set([...failedImages.value, id])
}
</script>

<template>
    <article class="document-card">
        <div class="document-card__heading">
            <div class="document-card__icon">
                <i class="pi pi-file" />
            </div>
            <div class="document-card__title">
                <div>
                    <h3>{{ doc.label }}</h3>
                    <Tag :value="doc.required ? t('common.required') : t('common.optional')" :severity="doc.required ? 'danger' : 'secondary'" rounded />
                </div>
                <p>{{ doc.hint }}</p>
            </div>
            <span class="document-card__count">{{ files.length }}/{{ doc.max_files }}</span>
        </div>

        <div v-if="files.length || uploading" class="document-files">
            <div v-for="file in files" :key="file.id" class="document-file">
                <a :href="file.url || undefined" target="_blank" rel="noopener noreferrer" class="document-file__preview">
                    <img
                        v-if="file.url && !failedImages.has(file.id)"
                        :src="file.url"
                        :alt="`${doc.label}: ${file.original_name}`"
                        loading="lazy"
                        @error="markFailed(file.id)"
                    >
                    <span v-else><i class="pi pi-image" /></span>
                    <b class="document-file__overlay"><i class="pi pi-search-plus" /></b>
                </a>
                <div class="document-file__body">
                    <strong :title="file.original_name">{{ file.original_name }}</strong>
                    <div class="document-file__actions">
                        <label class="document-replace">
                            <Button
                                :label="t('common.replace')"
                                icon="pi pi-refresh"
                                size="small"
                                severity="secondary"
                                text
                            />
                            <input
                                type="file"
                                accept="image/jpeg,image/png,image/webp"
                                class="visually-hidden"
                                @change="replace($event, file)"
                            >
                        </label>
                        <Button
                            :label="t('common.remove')"
                            icon="pi pi-trash"
                            size="small"
                            severity="danger"
                            text
                            @click="emit('remove', file)"
                        />
                    </div>
                </div>
            </div>

            <div v-if="uploading" class="document-uploading">
                <span><i class="pi pi-cloud-upload" /></span>
                <ProgressBar :value="progress" :showValue="false" />
                <small>{{ progress < 100 ? `Mengunggah ${progress}%` : 'Mengoptimalkan gambar...' }}</small>
            </div>
        </div>

        <div class="document-card__empty" v-if="!files.length && !uploading">
            <i class="pi pi-images" />
            <span>{{ t('common.empty') }}</span>
        </div>

        <div v-if="canAdd" class="document-card__actions">
            <Button
                :label="files.length ? t('common.addFile') : t('common.chooseGallery')"
                icon="pi pi-upload"
                severity="secondary"
                size="small"
                outlined
                @click="picker.click()"
            />
            <Button
                v-if="isTouch"
                :label="t('common.takePhoto')"
                icon="pi pi-camera"
                severity="secondary"
                size="small"
                text
                @click="camera.click()"
            />
            <input
                ref="picker"
                type="file"
                accept="image/jpeg,image/png,image/webp"
                class="visually-hidden"
                @change="pick"
            >
            <input
                ref="camera"
                type="file"
                accept="image/*"
                :capture="cameraCapture"
                class="visually-hidden"
                @change="pick"
            >
            <span>{{ t('common.maxSize', { size: maxMb }) }}</span>
        </div>
    </article>
</template>
