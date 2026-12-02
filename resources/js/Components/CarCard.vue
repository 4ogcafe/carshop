<template>
  <div class="relative group">
    <!-- Favorite button (outside the link) -->
    <!-- Favorite button -->
    <button
      @click.stop="toggleFavorite"
      class="absolute top-2 right-2 z-10 w-8 h-8 rounded-full bg-white/90 hover:bg-white shadow flex items-center justify-center transition-all"
      :title="isFavorite ? (locale === 'ja' ? 'お気に入り解除' : 'Remove from favorites') : (locale === 'ja' ? 'お気に入りに追加' : 'Add to favorites')">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-colors"
        :class="isFavorite ? 'text-red-500 fill-red-500' : 'text-gray-400'"
        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
      </svg>
    </button>

    <!-- Compare button -->
    <button
      @click.stop="toggleCompare"
      class="absolute top-2 right-11 z-10 w-8 h-8 rounded-full bg-white/90 hover:bg-white shadow flex items-center justify-center transition-all"
      :class="isComparing ? 'ring-2 ring-blue-500' : ''"
      :title="isComparing ? (locale === 'ja' ? '比較から外す' : 'Remove from compare') : (locale === 'ja' ? '比較に追加' : 'Compare')">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-colors" :class="isComparing ? 'text-blue-600' : 'text-gray-400'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
      </svg>
    </button>

    <Link :href="`/${locale}/cars/${car.id}`"
      class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm hover:border-blue-300 hover:shadow-lg transition-all duration-200 block">

      <!-- Photo -->
      <div class="relative bg-gray-100 overflow-hidden" style="aspect-ratio: 4/3">
        <img
          v-if="car.photos && car.photos.length"
          :src="mediaUrl(car.photos[0])"
          :alt="`${car.make} ${car.model}`"
          loading="lazy"
          decoding="async"
          class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300"
        />
        <div v-else class="w-full h-full flex flex-col items-center justify-center gap-2 bg-gradient-to-br from-gray-50 to-gray-100">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 6H8l-3 6h14l-1-3.5" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 6l2 6" />
          </svg>
          <span class="text-xs font-medium text-gray-400">{{ locale === 'ja' ? '写真準備中' : 'No photo' }}</span>
        </div>

        <!-- NEW badge -->
        <div v-if="isNew && car.status === 'available'" class="absolute top-2 left-2">
          <span class="bg-blue-600 text-white text-xs font-black px-2 py-0.5 rounded">NEW</span>
        </div>

        <SoldWatermark v-if="car.status === 'sold'" />

        <!-- Status badge -->
        <div v-else-if="car.status === 'reserved'" class="absolute top-2 left-2 z-10">
          <span class="text-xs font-bold px-2.5 py-1 rounded bg-amber-500 text-white">
            {{ statusLabel }}
          </span>
        </div>

        <!-- Fuel tag -->
        <div class="absolute bottom-2 left-2">
          <span class="bg-black/60 text-white text-xs font-semibold px-2 py-0.5 rounded">{{ fuelLabel }}</span>
        </div>

        <!-- Logo watermark + photo count -->
        <div class="absolute bottom-2 right-2 flex items-center gap-1.5 bg-white/85 backdrop-blur-sm rounded px-1.5 py-0.5 pointer-events-none">
          <img src="/images/logo.webp" alt="Bakuri Motor" class="h-4 w-auto" />
          <span class="text-[8px] font-black text-gray-700 tracking-tight leading-none">バクリモーター</span>
          <span v-if="car.photos && car.photos.length > 1" class="text-[8px] font-bold text-gray-500 leading-none ml-0.5">📷{{ car.photos.length }}</span>
        </div>
      </div>

      <!-- Info -->
      <div class="p-4">
        <div class="flex items-start justify-between gap-2 mb-2">
          <div class="min-w-0">
            <div class="font-black text-gray-900 text-base leading-snug truncate">{{ makeLabel(car.make, locale) }} {{ car.model }}</div>
            <div class="text-xs text-gray-600 mt-0.5 font-medium">
              {{ car.year }}年式 &nbsp;·&nbsp; {{ car.transmission?.toUpperCase() }}
            </div>
          </div>
          <div v-if="car.condition_grade" class="shrink-0 bg-blue-50 text-blue-700 text-xs font-black px-2 py-0.5 rounded border border-blue-100">
            {{ car.condition_grade }}
          </div>
        </div>

        <!-- Mileage bar -->
        <div class="flex items-center gap-2 mb-3">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
          </svg>
          <span class="text-xs font-bold text-gray-700">{{ car.mileage.toLocaleString() }} km</span>
          <span v-if="car.inspection_expiry" class="ml-auto text-xs text-gray-500 font-medium shrink-0">
            {{ locale === 'ja' ? '車検' : 'Insp.' }} {{ formatInspiry(car.inspection_expiry) }}
          </span>
        </div>

        <div class="pt-2.5 border-t border-gray-100 flex flex-wrap items-end justify-between gap-x-2 gap-y-1">
          <div>
            <span class="text-xs text-gray-500 font-medium">{{ locale === 'ja' ? '本体価格' : 'Price' }}</span>
            <div class="text-xl font-black text-blue-700 leading-tight">
              ¥{{ car.price.toLocaleString() }}
              <span class="text-xs font-semibold text-gray-400 ml-0.5">{{ locale === 'ja' ? '(税込)' : '(incl. tax)' }}</span>
            </div>
          </div>
          <span class="text-xs font-bold text-blue-700 group-hover:underline shrink-0 pb-0.5">
            {{ locale === 'ja' ? '詳細を見る →' : 'Details →' }}
          </span>
        </div>
      </div>
    </Link>
  </div>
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

// Favorites (localStorage)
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

// Compare (localStorage, max 3)
const getCompare = () => {
  try { return JSON.parse(localStorage.getItem('bakuri_compare') ?? '[]') } catch { return [] }
}
const comparing = ref(getCompare())
const isComparing = computed(() => comparing.value.includes(props.car.id))
function toggleCompare() {
  const ids = getCompare()
  const idx = ids.indexOf(props.car.id)
  if (idx === -1) {
    if (ids.length >= 3) return
    ids.push(props.car.id)
  } else {
    ids.splice(idx, 1)
  }
  comparing.value = ids
  try {
    localStorage.setItem('bakuri_compare', JSON.stringify(ids))
    window.dispatchEvent(new Event('bakuri:compare-changed'))
  } catch {}
}

// NEW badge: created within last 21 days
const isNew = computed(() => {
  if (!props.car.created_at) return false
  return (Date.now() - new Date(props.car.created_at)) / 86400000 < 21
})

const statusLabel = computed(() => {
  if (props.locale === 'en') return { reserved: 'Reserved', sold: 'Sold' }[props.car.status] ?? ''
  return { reserved: '商談中', sold: '売約済' }[props.car.status] ?? ''
})

const fuelLabel = computed(() => {
  const map = props.locale === 'en'
    ? { gasoline: 'Gasoline', hybrid: 'Hybrid', ev: 'EV', diesel: 'Diesel', other: 'Other' }
    : { gasoline: 'ガソリン', hybrid: 'ハイブリッド', ev: 'EV', diesel: 'ディーゼル', other: 'その他' }
  return map[props.car.fuel_type] ?? props.car.fuel_type
})

function formatInspiry(d) {
  if (!d) return ''
  const date = new Date(d)
  return `${date.getFullYear()}年${date.getMonth() + 1}月`
}
</script>
