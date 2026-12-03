<template>
  <AppLayout>
    <section class="bg-[rgba(2,48,128,1)]">
      <div class="max-w-7xl mx-auto px-4 pt-12 pb-24 md:pt-16 md:pb-28">
        <p class="text-blue-200 text-xs font-black uppercase tracking-[0.2em] mb-3">CONTACT</p>
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-black text-white leading-tight tracking-tight">
          {{ locale === 'ja' ? 'お問い合わせ' : 'Contact Us' }}
        </h1>
        <p class="text-blue-100 mt-4 max-w-xl text-base font-medium leading-relaxed">
          {{ locale === 'ja'
            ? '在庫・お見積り・ご来店のご相談を受け付けています。お電話、または下のフォームからご連絡ください。'
            : 'Ask about stock, a price, or a visit. Call us, or send a message with the form below.' }}
        </p>
      </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 -mt-14 pb-16">
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-8">
        <a v-if="phone" :href="`tel:${phone}`"
          class="bg-white border border-gray-200 rounded-2xl p-5 shadow-lg hover:border-blue-300 transition-colors">
          <div class="text-[10px] font-black text-blue-600 uppercase tracking-[0.18em] mb-2">{{ locale === 'ja' ? '電話' : 'Call' }}</div>
          <div class="text-xl font-black text-gray-900 tracking-tight">{{ phone }}</div>
          <div class="text-xs text-gray-500 mt-1 font-medium whitespace-pre-line">{{ businessHours || (locale === 'ja' ? '月〜土 9:00–18:00' : 'Mon–Sat 9:00–18:00') }}</div>
        </a>
        <div v-else class="bg-white border border-gray-200 rounded-2xl p-5 shadow-lg">
          <div class="text-[10px] font-black text-blue-600 uppercase tracking-[0.18em] mb-2">{{ locale === 'ja' ? '営業時間' : 'Hours' }}</div>
          <div class="text-xl font-black text-gray-900 tracking-tight">9:00 – 18:00</div>
          <div class="text-xs text-gray-500 mt-1 font-medium">{{ locale === 'ja' ? '月〜土 / 日・祝定休' : 'Mon–Sat / Closed Sun & holidays' }}</div>
        </div>

        <a v-if="lineId" :href="`https://line.me/ti/p/~${lineId}`" target="_blank" rel="noopener noreferrer"
          class="bg-white border border-gray-200 rounded-2xl p-5 shadow-lg hover:border-green-300 transition-colors">
          <div class="text-[10px] font-black text-green-600 uppercase tracking-[0.18em] mb-2">LINE</div>
          <div class="text-xl font-black text-gray-900 tracking-tight truncate">{{ lineId }}</div>
          <div class="text-xs text-gray-500 mt-1 font-medium">{{ locale === 'ja' ? '24時間メッセージ受付' : 'Messages anytime' }}</div>
        </a>
        <Link v-else :href="`/${locale}/cars`"
          class="bg-white border border-gray-200 rounded-2xl p-5 shadow-lg hover:border-blue-300 transition-colors">
          <div class="text-[10px] font-black text-blue-600 uppercase tracking-[0.18em] mb-2">{{ locale === 'ja' ? '在庫' : 'Stock' }}</div>
          <div class="text-xl font-black text-gray-900 tracking-tight">{{ locale === 'ja' ? '在庫を見る' : 'Browse cars' }}</div>
          <div class="text-xs text-gray-500 mt-1 font-medium">{{ locale === 'ja' ? '掲載中の車両一覧へ' : 'See what is available' }}</div>
        </Link>

        <a :href="mapsLink" target="_blank" rel="noopener noreferrer"
          class="bg-[rgba(2,48,128,1)] border border-blue-900 rounded-2xl p-5 shadow-lg text-white hover:bg-[rgba(3,64,164,1)] transition-colors">
          <div class="text-[10px] font-black text-blue-200 uppercase tracking-[0.18em] mb-2">{{ locale === 'ja' ? '来店' : 'Visit' }}</div>
          <div class="text-sm font-black leading-snug break-words">{{ address || (locale === 'ja' ? '地図を開く' : 'Open the map') }}</div>
          <div class="text-xs text-blue-200 mt-2 font-medium">{{ locale === 'ja' ? 'Googleマップで経路を見る →' : 'Get directions →' }}</div>
        </a>
      </div>

      <div v-if="$page.props.flash?.success" class="bg-green-50 border border-green-200 rounded-2xl p-5 mb-6 flex items-start gap-3">
        <div class="w-8 h-8 rounded-full bg-green-600 text-white flex items-center justify-center shrink-0 font-black">✓</div>
        <div>
          <div class="font-black text-green-800">{{ locale === 'ja' ? 'お問い合わせを受け付けました' : 'Message received' }}</div>
          <p class="text-sm text-green-700 mt-0.5">{{ locale === 'ja' ? '担当者より折り返しご連絡いたします。' : 'We will get back to you shortly.' }}</p>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
        <form @submit.prevent="submit" class="bg-white border border-gray-200 rounded-2xl p-6 md:p-8 shadow-sm">
          <h2 class="text-2xl font-black text-gray-900 tracking-tight">{{ locale === 'ja' ? 'メッセージを送る' : 'Send a message' }}</h2>
          <p class="text-sm text-gray-500 mt-1 mb-6 font-medium">{{ locale === 'ja' ? '通常、営業時間内にご返信します。' : 'We reply during business hours.' }}</p>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <label class="block">
              <span class="block text-xs font-black text-gray-500 mb-1.5">{{ locale === 'ja' ? 'お名前' : 'Name' }} *</span>
              <input v-model="form.name" required :placeholder="locale === 'ja' ? '山田 太郎' : 'Your name'"
                class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-3 text-sm font-medium focus:outline-none focus:border-blue-500 focus:bg-white transition-colors" />
            </label>
            <label class="block">
              <span class="block text-xs font-black text-gray-500 mb-1.5">{{ locale === 'ja' ? '電話番号' : 'Phone' }}</span>
              <input v-model="form.phone" type="tel" placeholder="090-0000-0000"
                class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-3 text-sm font-medium focus:outline-none focus:border-blue-500 focus:bg-white transition-colors" />
            </label>
          </div>

          <label class="block mt-4">
            <span class="block text-xs font-black text-gray-500 mb-1.5">{{ locale === 'ja' ? 'メールアドレス' : 'Email' }} *</span>
            <input v-model="form.email" required type="email" placeholder="email@example.com"
              class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-3 text-sm font-medium focus:outline-none focus:border-blue-500 focus:bg-white transition-colors" />
          </label>

          <label class="block mt-4">
            <span class="block text-xs font-black text-gray-500 mb-1.5">{{ locale === 'ja' ? 'ご用件' : 'Topic' }} *</span>
            <select v-model="form.subject" required
              class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-3 text-sm font-medium focus:outline-none focus:border-blue-500 focus:bg-white transition-colors">
              <option value="">{{ locale === 'ja' ? '選択してください' : 'Select a topic' }}</option>
              <option :value="locale === 'ja' ? '車両の在庫について' : 'Vehicle availability'">{{ locale === 'ja' ? '車両の在庫について' : 'Vehicle availability' }}</option>
              <option :value="locale === 'ja' ? '見積もり依頼' : 'Price estimate'">{{ locale === 'ja' ? '見積もり依頼' : 'Price estimate' }}</option>
              <option :value="locale === 'ja' ? 'ローン・お支払いについて' : 'Financing / payment'">{{ locale === 'ja' ? 'ローン・お支払いについて' : 'Financing / payment' }}</option>
              <option :value="locale === 'ja' ? 'ご来店予約' : 'Visit booking'">{{ locale === 'ja' ? 'ご来店予約' : 'Visit booking' }}</option>
              <option :value="locale === 'ja' ? 'その他' : 'Other'">{{ locale === 'ja' ? 'その他' : 'Other' }}</option>
            </select>
          </label>

          <label class="block mt-4">
            <span class="block text-xs font-black text-gray-500 mb-1.5">{{ locale === 'ja' ? 'メッセージ' : 'Message' }} *</span>
            <textarea v-model="form.message" required rows="6"
              :placeholder="locale === 'ja' ? '気になる車両やご希望の条件を書いてください' : 'Tell us the car or the question'"
              class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-3 text-sm font-medium focus:outline-none focus:border-blue-500 focus:bg-white transition-colors resize-none" />
          </label>

          <button type="submit" :disabled="submitting"
            class="mt-5 w-full bg-blue-700 hover:bg-blue-800 disabled:opacity-60 text-white font-black py-3.5 rounded-xl text-sm transition-colors">
            {{ submitting ? (locale === 'ja' ? '送信中…' : 'Sending…') : (locale === 'ja' ? '送信する' : 'Send message') }}
          </button>
        </form>

        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm min-h-[420px] flex flex-col">
          <iframe
            :src="mapSrc"
            :title="locale === 'ja' ? '店舗の地図' : 'Store map'"
            class="w-full flex-1 min-h-[320px]"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen>
          </iframe>
          <div class="p-5 border-t border-gray-100 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div>
              <div class="text-[10px] font-black text-gray-400 uppercase tracking-[0.18em]">{{ locale === 'ja' ? '店舗' : 'Shop' }}</div>
              <div class="font-black text-gray-900 mt-1">バクリモーター</div>
              <div v-if="address" class="text-sm text-gray-600 mt-1 font-medium">{{ address }}</div>
              <div class="text-xs text-gray-500 mt-2 font-medium whitespace-pre-line">{{ businessHours || (locale === 'ja' ? '月〜土 9:00–18:00　日・祝定休' : 'Mon–Sat 9:00–18:00 · Closed Sun & holidays') }}</div>
            </div>
            <a :href="mapsLink" target="_blank" rel="noopener noreferrer"
              class="shrink-0 inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-black px-4 py-2.5 rounded-xl shadow-sm transition-colors">
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 11l18-8-8 18-2-8-8-2z" />
              </svg>
              {{ locale === 'ja' ? '経路を見る' : 'Get directions' }}
            </a>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { reactive, ref, computed } from 'vue'
import { Link, usePage, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const page = usePage()
const locale = computed(() => page.props.locale ?? 'ja')
const submitting = ref(false)
const phone = computed(() => page.props.phone || '')
const lineId = computed(() => page.props.line_id || '')
const address = computed(() => page.props.address || '')
const businessHours = computed(() => (page.props.business_hours || '').trim())
const mapUrl = computed(() => (page.props.map_url || '').trim())

const mapQuery = computed(() => address.value || 'バクリモーター')

function mapPin(url) {
  const pins = [...url.matchAll(/!3d(-?\d+(?:\.\d+)?)!4d(-?\d+(?:\.\d+)?)/g)]
  const pin = pins.at(-1)
  if (pin) return { lat: pin[1], lng: pin[2] }
  const camera = url.match(/@(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)/)
  if (camera) return { lat: camera[1], lng: camera[2] }
  return null
}

const mapSrc = computed(() => {
  if (mapUrl.value.includes('/maps/embed')) return mapUrl.value
  const pin = mapUrl.value ? mapPin(mapUrl.value) : null
  const query = pin ? `${pin.lat},${pin.lng}` : mapQuery.value
  return `https://maps.google.com/maps?q=${encodeURIComponent(query)}&hl=${locale.value}&z=17&output=embed`
})

const mapsLink = computed(() => {
  if (mapUrl.value && !mapUrl.value.includes('/maps/embed')) return mapUrl.value
  const pin = mapUrl.value ? mapPin(mapUrl.value) : null
  const query = pin ? `${pin.lat},${pin.lng}` : mapQuery.value
  return `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(query)}`
})

const form = reactive({ name: '', email: '', phone: '', subject: '', message: '' })

function submit() {
  submitting.value = true
  router.post(`/${locale.value}/contact`, form, {
    onFinish: () => (submitting.value = false),
    onSuccess: () => { form.name = ''; form.email = ''; form.phone = ''; form.subject = ''; form.message = '' },
  })
}
</script>
