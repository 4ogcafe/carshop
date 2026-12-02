<template>
  <article class="group bg-white border border-gray-200 rounded-xl overflow-hidden hover:bg-blue-50 hover:border-blue-500 hover:shadow-md transition-colors">
    <Link :href="`/${locale}/cars/${car.id}`" class="flex flex-col sm:flex-row">
      <div class="relative bg-gray-100 shrink-0 overflow-hidden sm:w-48" style="aspect-ratio: 4/3">
        <img
          v-if="car.photos && car.photos.length"
          :src="mediaUrl(car.photos[0])"
          :alt="`${car.make} ${car.model}`"
          loading="lazy"
          decoding="async"
          class="w-full h-full object-cover"
        />
        <div v-else class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-50 to-gray-100">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 6H8l-3 6h14l-1-3.5" />
          </svg>
        </div>
        <SoldWatermark v-if="car.status === 'sold'" />
        <div v-else-if="car.status === 'reserved'" class="absolute inset-0 bg-black/30 flex items-center justify-center z-[6]">
          <span class="text-xs font-bold px-2 py-0.5 rounded bg-amber-500 text-white">{{ statusLabel }}</span>
        </div>
        <div v-else-if="isNew" class="absolute top-2 left-2">
          <span class="bg-blue-600 text-white text-xs font-black px-2 py-0.5 rounded">NEW</span>
        </div>
        <div class="absolute bottom-2 left-2 flex items-center gap-1 bg-white/90 rounded px-1.5 py-0.5 pointer-events-none">
          <img src="/images/logo.webp" alt="Bakuri Motor" class="h-4 w-auto" />
          <span class="text-[8px] font-black text-gray-700 leading-none">バクリモーター</span>
        </div>
      </div>

      <div class="flex-1 min-w-0 p-4">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
          <div class="min-w-0">
            <p class="text-xs text-gray-500">{{ makeLabel(car.make, locale) }}</p>
            <h3 class="text-lg font-black text-blue-700 leading-snug group-hover:text-blue-800">{{ car.model }}</h3>
            <p class="text-xs text-gray-600 mt-1">
              <span>{{ bodyLabel }}</span>
              <span class="mx-1.5 text-gray-300">|</span>
              <span>{{ transmissionLabel }}</span>
              <span v-if="car.body_color" class="mx-1.5 text-gray-300">|</span>
              <span v-if="car.body_color">{{ car.body_color }}</span>
              <template v-if="car.condition_grade">
                <span class="mx-1.5 text-gray-300">|</span>
                <span>{{ locale === 'ja' ? '評価' : 'Grade' }} {{ car.condition_grade }}</span>
              </template>
            </p>
          </div>

          <dl class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3 shrink-0 text-center">
            <div>
              <dt class="text-[11px] text-gray-400">{{ locale === 'ja' ? '年式' : 'Year' }}</dt>
              <dd class="text-sm font-black text-gray-900 leading-tight">{{ car.year }}</dd>
              <dd v-if="era" class="text-[10px] text-gray-400">({{ era }})</dd>
            </div>
            <div>
              <dt class="text-[11px] text-gray-400">{{ locale === 'ja' ? '走行距離' : 'Mileage' }}</dt>
              <dd class="text-sm font-black text-gray-900 leading-tight">{{ mileageValue }}</dd>
              <dd class="text-[10px] text-gray-400">{{ mileageUnit }}</dd>
            </div>
            <div>
              <dt class="text-[11px] text-gray-400">{{ locale === 'ja' ? '燃料' : 'Fuel' }}</dt>
              <dd class="text-sm font-black text-gray-900 leading-tight">{{ fuelLabel }}</dd>
            </div>
            <div>
              <dt class="text-[11px] text-gray-400">{{ locale === 'ja' ? '車検' : 'Inspection' }}</dt>
              <dd class="text-sm font-black leading-tight" :class="inspectionActive ? 'text-gray-900' : 'text-gray-400'">{{ inspectionValue }}</dd>
            </div>
          </dl>
        </div>

        <div class="mt-4 pt-3 border-t border-gray-100">
          <div class="text-xs text-gray-500">{{ locale === 'ja' ? '本体価格' : 'Price' }}</div>
          <div class="text-2xl font-black text-gray-900 leading-none">
            ¥{{ car.price.toLocaleString() }}
            <span class="text-xs font-semibold text-gray-400">{{ locale === 'ja' ? '(税込)' : '(incl. tax)' }}</span>
          </div>
        </div>
      </div>
    </Link>

    <div class="px-4 pb-4 sm:pl-52 flex flex-wrap items-center justify-between gap-3">
      <div class="flex items-center gap-2 text-xs text-gray-500">
        <span>{{ locale === 'ja' ? '栃木県' : 'Tochigi' }}</span>
        <span class="text-gray-300">|</span>
        <span class="font-bold text-blue-700">{{ locale === 'ja' ? 'バクリモーター' : 'Bakuri Motor' }}</span>
      </div>
      <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
        <button
          type="button"
          @click="toggleFavorite"
          class="flex-1 sm:flex-initial justify-center inline-flex items-center gap-1.5 border bg-white text-xs sm:text-sm font-bold px-3 py-2 rounded-lg transition-colors"
          :class="isFavorite ? 'border-red-300 text-red-600' : 'border-gray-300 text-gray-700 hover:border-blue-400 hover:text-blue-700'"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" :class="isFavorite ? 'fill-red-500 text-red-500' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
          </svg>
          {{ isFavorite ? (locale === 'ja' ? 'お気に入り済み' : 'Saved') : (locale === 'ja' ? 'お気に入りに追加' : 'Save') }}
        </button>
        <Link :href="`/${locale}/cars/${car.id}`" class="flex-1 sm:flex-initial text-center bg-blue-700 hover:bg-blue-800 text-white text-xs sm:text-sm font-black px-4 py-2.5 rounded-lg">
          {{ locale === 'ja' ? '在庫確認・見積依頼' : 'Check stock / quote' }}
        </Link>
      </div>
    </div>
  </article>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import SoldWatermark from '@/Components/SoldWatermark.vue'
import { makeLabel } from '@/labels'
import { mediaUrl } from '@/media'

const props = defineProps({
  car:    { type: Object, required: true },
  locale: { type: String, default: 'ja' },
})

const bodies = {
  Sedan: ['セダン', 'Sedan'],
  SUV: ['SUV', 'SUV'],
  Kei: ['軽自動車', 'Kei'],
  Minivan: ['ミニバン', 'Minivan'],
  Hatchback: ['ハッチバック', 'Hatchback'],
  Coupe: ['クーペ', 'Coupe'],
  'Truck/Van': ['トラック / バン', 'Truck'],
  Truck: ['トラック', 'Truck'],
  Van: ['バン', 'Van'],
  Convertible: ['オープン', 'Convertible'],
  Other: ['その他', 'Other'],
}

const getFavorites = () => {
  try { return JSON.parse(localStorage.getItem('bakuri_favorites') ?? '[]') } catch { return [] }
}
const favorites = ref(getFavorites())
const isFavorite = computed(() => favorites.value.includes(props.car.id))

function toggleFavorite() {
  const idx = favorites.value.indexOf(props.car.id)
  if (idx === -1) favorites.value.push(props.car.id)
  else favorites.value.splice(idx, 1)
  try {
    localStorage.setItem('bakuri_favorites', JSON.stringify(favorites.value))
    window.dispatchEvent(new Event('bakuri:favorites-changed'))
  } catch {}
}

const isNew = computed(() => {
  if (!props.car.created_at) return false
  return (Date.now() - new Date(props.car.created_at)) / 86400000 < 21
})

const statusLabel = computed(() => {
  if (props.locale === 'en') return { reserved: 'Reserved', sold: 'Sold' }[props.car.status] ?? ''
  return { reserved: '商談中', sold: '売約済' }[props.car.status] ?? ''
})

const bodyLabel = computed(() => {
  const pair = bodies[props.car.body_type]
  if (!pair) return props.car.body_type
  return props.locale === 'ja' ? pair[0] : pair[1]
})

const transmissionLabel = computed(() => {
  const value = props.car.transmission
  if (props.locale === 'ja') return value === 'mt' ? 'MT（マニュアル）' : value === 'at' ? 'AT（オートマ）' : value
  return value === 'mt' ? 'Manual' : value === 'at' ? 'Automatic' : value
})

const fuelLabel = computed(() => {
  const map = props.locale === 'en'
    ? { gasoline: 'Gasoline', hybrid: 'Hybrid', ev: 'EV', diesel: 'Diesel', other: 'Other' }
    : { gasoline: 'ガソリン', hybrid: 'ハイブリッド', ev: 'EV', diesel: 'ディーゼル', other: 'その他' }
  return map[props.car.fuel_type] ?? props.car.fuel_type
})

const era = computed(() => {
  if (props.locale !== 'ja' || !props.car.year) return ''
  const year = props.car.year
  if (year >= 2019) return `R${year - 2018}`
  if (year >= 1989) return `H${year - 1988}`
  return ''
})

const mileageValue = computed(() => {
  const km = Number(props.car.mileage) || 0
  if (props.locale === 'ja' && km >= 1000) return (km / 10000).toFixed(1)
  return km.toLocaleString()
})

const mileageUnit = computed(() => {
  const km = Number(props.car.mileage) || 0
  if (props.locale === 'ja' && km >= 1000) return '万km'
  return 'km'
})

const inspectionActive = computed(() => {
  if (!props.car.inspection_expiry) return false
  return new Date(props.car.inspection_expiry) >= new Date(new Date().toDateString())
})

const inspectionValue = computed(() => {
  if (!inspectionActive.value) return props.locale === 'ja' ? 'なし' : 'None'
  const date = new Date(props.car.inspection_expiry)
  if (props.locale === 'ja') return `${date.getFullYear()}年${date.getMonth() + 1}月`
  return `${date.getFullYear()}/${date.getMonth() + 1}`
})
</script>
