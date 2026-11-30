<script setup>
import { computed, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useMetaStore } from '@/stores/meta'
import { useTenantStore } from '@/stores/tenant'
import SiteHeader from '@/components/SiteHeader.vue'
import SiteFooter from '@/components/SiteFooter.vue'
import { documentText, t } from '@/i18n'

const auth = useAuthStore()

const meta = useMetaStore()
const tenant = useTenantStore()
onMounted(() => meta.load().catch(() => {}))

// Daftar dokumen mengikuti pengaturan perusahaan di database
const required = computed(() => meta.documents.filter((d) => d.required))
const optional = computed(() => meta.documents.filter((d) => !d.required))
const steps = computed(() => [
  { title: t('home.step1Title'), text: t('home.step1Text') },
  { title: t('home.step2Title'), text: t('home.step2Text') },
  { title: t('home.step3Title'), text: t('home.step3Text') },
])
</script>

<template>
  <div class="flex min-h-screen flex-col">
    <SiteHeader :logo-size="48" />

    <main class="flex-1">
      <section class="relative overflow-hidden bg-white">
        <svg class="pointer-events-none absolute -right-32 -top-32 h-[28rem] w-[28rem] text-seal-600 opacity-[0.07]" viewBox="0 0 200 200" fill="none" aria-hidden="true">
          <circle cx="100" cy="100" r="92" stroke="currentColor" stroke-width="14" />
          <circle cx="100" cy="100" r="60" stroke="currentColor" stroke-width="6" />
        </svg>

        <div class="relative mx-auto grid max-w-6xl gap-12 px-4 py-14 sm:px-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,26rem)] lg:py-20">
          <div class="max-w-2xl">
            <h1 class="text-4xl font-semibold leading-[1.1] sm:text-5xl">
              {{ t('home.headline', { company: tenant.name }) }}
            </h1>
            <p class="mt-5 max-w-xl text-lg text-graphite-600">
              {{ t('home.description') }}
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
              <template v-if="auth.user">
                <RouterLink :to="{ name: 'application' }" class="btn btn-primary btn-lg">{{ t('home.continue') }}</RouterLink>
              </template>
              <template v-else>
                <RouterLink :to="{ name: 'register' }" class="btn btn-primary btn-lg">{{ t('home.register') }}</RouterLink>
                <RouterLink :to="{ name: 'login' }" class="btn btn-secondary btn-lg">{{ t('home.haveAccount') }}</RouterLink>
              </template>
            </div>
            <p v-if="!auth.user" class="mt-4 text-sm text-graphite-500">
              {{ t('home.previousAccount') }}
            </p>
          </div>

          <aside class="card self-start p-6 shadow-sm" aria-labelledby="docs-title">
            <h2 id="docs-title" class="text-lg font-semibold">{{ t('home.documentsTitle') }}</h2>
            <p class="mt-1 text-sm text-graphite-500">{{ t('home.documentsHint') }}</p>

            <h3 v-if="required.length" class="mt-5 text-sm font-semibold text-seal-700">{{ t('home.requiredDocuments') }}</h3>
            <ul class="mt-2 space-y-1.5 text-graphite-700">
              <li v-for="d in required" :key="d.key" class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-seal-600" />{{ documentText(d, 'label') }}</li>
            </ul>

            <h3 v-if="optional.length" class="mt-5 text-sm font-semibold text-graphite-600">{{ t('home.optionalDocuments') }}</h3>
            <ul class="mt-2 space-y-1.5 text-graphite-700">
              <li v-for="d in optional" :key="d.key" class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-graphite-300" />{{ documentText(d, 'label') }}</li>
            </ul>
          </aside>
        </div>
      </section>

      <section class="mx-auto max-w-6xl px-4 py-14 sm:px-6">
        <h2 class="text-2xl font-semibold">{{ t('home.howToTitle') }}</h2>
        <ol class="mt-8 grid gap-6 md:grid-cols-3">
          <li v-for="(s, i) in steps" :key="s.title" class="flex gap-4">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-seal-600 font-display text-base font-semibold text-white">{{ i + 1 }}</span>
            <div>
              <h3 class="text-base font-semibold">{{ s.title }}</h3>
              <p class="mt-1 text-graphite-600">{{ s.text }}</p>
            </div>
          </li>
        </ol>
      </section>
    </main>

    <SiteFooter />
  </div>
</template>
