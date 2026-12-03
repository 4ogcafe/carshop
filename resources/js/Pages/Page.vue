<template>
  <AppLayout>
    <div class="bg-white border-b border-gray-200">
      <div class="max-w-6xl mx-auto px-4 py-8 md:py-10">
        <div class="flex items-center gap-2 text-xs text-gray-500 font-semibold">
          <Link :href="`/${locale}`" class="hover:text-blue-700">{{ locale === 'ja' ? 'トップ' : 'Home' }}</Link>
          <span class="text-gray-300">/</span>
          <span>{{ locale === 'ja' ? 'ご案内' : 'Information' }}</span>
        </div>
        <h1 class="mt-4 text-3xl md:text-4xl font-black text-gray-900 tracking-tight">{{ page.title }}</h1>
        <p class="mt-2 text-sm text-gray-500 font-medium">
          {{ locale === 'ja' ? '最終更新' : 'Updated' }} {{ updatedLabel }}
        </p>
      </div>
    </div>

    <div class="bg-gray-50">
      <div class="max-w-6xl mx-auto px-4 py-8 md:py-12 grid grid-cols-1 lg:grid-cols-12 gap-8">
        <aside class="lg:col-span-3">
          <div class="lg:sticky lg:top-24 bg-white border border-gray-200 rounded-2xl p-4">
            <p class="px-3 pb-2 text-[11px] font-black tracking-[0.16em] text-gray-400">
              {{ locale === 'ja' ? 'ご案内' : 'INFORMATION' }}
            </p>
            <nav class="flex flex-row lg:flex-col gap-1 overflow-x-auto lg:overflow-visible pb-1 lg:pb-0">
              <Link v-for="item in pages" :key="item.slug" :href="`/${locale}/pages/${item.slug}`"
                :class="[
                  'px-3 py-2.5 rounded-xl text-sm font-bold leading-snug whitespace-nowrap lg:whitespace-normal shrink-0',
                  item.slug === page.slug ? 'bg-[rgba(2,48,128,1)] text-white' : 'text-gray-700 hover:bg-gray-50'
                ]">
                {{ locale === 'ja' ? item.title_ja : item.title_en }}
              </Link>
            </nav>
          </div>
        </aside>

        <article class="lg:col-span-9 bg-white border border-gray-200 rounded-2xl px-5 py-7 md:px-10 md:py-10">
          <RichText :html="page.body" />
          <div class="mt-10 pt-6 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <p class="text-sm text-gray-600 font-medium">
              {{ locale === 'ja' ? '内容についてご不明な点は、店舗までお問い合わせください。' : 'If something here is unclear, ask us at the shop.' }}
            </p>
            <Link :href="`/${locale}/contact`"
              class="shrink-0 inline-flex items-center justify-center bg-[rgba(2,48,128,1)] hover:bg-[rgba(3,64,164,1)] text-white font-black text-sm px-5 py-3 rounded-xl transition-colors">
              {{ locale === 'ja' ? 'お問い合わせ' : 'Contact us' }}
            </Link>
          </div>
        </article>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import RichText from '@/Components/RichText.vue'

const props = defineProps({
  page: { type: Object, required: true },
})

const inertia = usePage()
const locale = computed(() => inertia.props.locale ?? 'ja')
const pages = computed(() => inertia.props.footerPages ?? [])

const updatedLabel = computed(() => {
  const value = props.page.updated
  if (!value) return ''
  const [year, month, day] = value.split('-')
  if (locale.value === 'ja') return `${year}年${Number(month)}月${Number(day)}日`
  const date = new Date(`${value}T00:00:00`)
  return date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })
})
</script>
