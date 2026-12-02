<template>
  <AppLayout>
    <div class="bg-gray-50 border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 py-5">
        <p class="text-xs font-black text-blue-600 uppercase tracking-[0.2em] mb-1">COMPARE</p>
        <h1 class="text-2xl font-black text-gray-900">{{ locale === 'ja' ? '車両比較' : 'Compare Cars' }}</h1>
        <p class="text-sm text-gray-600 mt-1 font-medium">{{ cars.length }}{{ locale === 'ja' ? '台を比較中' : ' cars selected' }}</p>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-8">

      <!-- Empty -->
      <div v-if="!cars.length" class="text-center py-24">
        <div class="text-gray-200 mb-6">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-20 h-20 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
          </svg>
        </div>
        <h2 class="text-xl font-black text-gray-700 mb-2">{{ locale === 'ja' ? '比較する車両が選択されていません' : 'No cars selected' }}</h2>
        <p class="text-gray-500 text-sm mb-6 font-medium">{{ locale === 'ja' ? '在庫一覧でグラフアイコンをタップして比較に追加できます。' : 'Tap the chart icon on any car to add it here.' }}</p>
        <Link :href="`/${locale}/cars`"
          class="bg-blue-700 hover:bg-blue-800 text-white font-black px-6 py-3 rounded-xl text-sm transition-colors">
          {{ locale === 'ja' ? '在庫一覧を見る' : 'Browse Inventory' }}
        </Link>
      </div>

      <!-- Comparison table -->
      <div v-else class="overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0">
        <table class="w-full text-sm border-collapse">
          <thead>
            <tr>
              <td class="sticky left-0 z-10 w-24 sm:w-36 p-2.5 sm:p-3 bg-gray-50 border border-gray-200 font-black text-gray-500 text-xs uppercase tracking-wider"></td>
              <th v-for="car in cars" :key="car.id"
                class="p-4 bg-white border border-gray-200 text-left min-w-[200px]">
                <Link :href="`/${locale}/cars/${car.id}`"
                  class="block font-black text-gray-900 hover:text-blue-700 transition-colors">
                  {{ makeLabel(car.make, locale) }} {{ car.model }}
                </Link>
                <div class="text-xs text-gray-500 font-medium mt-0.5">{{ car.year }}年式</div>
                <button @click="removeCar(car.id)"
                  class="mt-2 text-xs text-red-500 hover:text-red-700 font-semibold">
                  {{ locale === 'ja' ? '削除' : 'Remove' }}
                </button>
              </th>
            </tr>
          </thead>
          <tbody>
            <!-- Photo row -->
            <tr>
              <td class="sticky left-0 z-10 p-2.5 sm:p-3 bg-gray-50 border border-gray-200 font-black text-xs text-gray-500 uppercase tracking-wider">
                {{ locale === 'ja' ? '写真' : 'Photo' }}
              </td>
              <td v-for="car in cars" :key="car.id" class="p-3 border border-gray-200 bg-white">
                <Link :href="`/${locale}/cars/${car.id}`" class="relative block h-28 rounded-lg overflow-hidden">
                  <img v-if="car.photos && car.photos.length"
                    :src="mediaUrl(car.photos[0])" :alt="`${car.make} ${car.model}`"
                    class="w-full h-28 object-cover" />
                  <div v-else class="w-full h-28 bg-gray-100 flex items-center justify-center text-gray-300 text-xs">
                    {{ locale === 'ja' ? '写真なし' : 'No photo' }}
                  </div>
                  <SoldWatermark v-if="car.status === 'sold'" />
                </Link>
              </td>
            </tr>

            <!-- Price -->
            <tr class="bg-blue-50/30">
              <td class="sticky left-0 z-10 p-2.5 sm:p-3 bg-gray-50 border border-gray-200 font-black text-xs text-gray-500 uppercase tracking-wider">
                {{ locale === 'ja' ? '価格' : 'Price' }}
              </td>
              <td v-for="car in cars" :key="car.id" class="p-4 border border-gray-200 bg-white">
                <span class="text-xl font-black text-blue-700">¥{{ car.price.toLocaleString() }}</span>
                <span class="text-xs text-gray-400 ml-1">{{ locale === 'ja' ? '(税込)' : '(incl. tax)' }}</span>
              </td>
            </tr>

            <!-- Mileage -->
            <tr>
              <td class="sticky left-0 z-10 p-2.5 sm:p-3 bg-gray-50 border border-gray-200 font-black text-xs text-gray-500 uppercase tracking-wider">
                {{ locale === 'ja' ? '走行距離' : 'Mileage' }}
              </td>
              <td v-for="car in cars" :key="car.id" class="p-4 border border-gray-200 bg-white font-semibold text-gray-900">
                <span :class="isBest(car, 'mileage', 'low') ? 'text-green-700 font-black' : ''">
                  {{ car.mileage.toLocaleString() }} km
                </span>
              </td>
            </tr>

            <!-- Year -->
            <tr>
              <td class="sticky left-0 z-10 p-2.5 sm:p-3 bg-gray-50 border border-gray-200 font-black text-xs text-gray-500 uppercase tracking-wider">
                {{ locale === 'ja' ? '年式' : 'Year' }}
              </td>
              <td v-for="car in cars" :key="car.id" class="p-4 border border-gray-200 bg-white font-semibold text-gray-900">
                <span :class="isBest(car, 'year', 'high') ? 'text-green-700 font-black' : ''">
                  {{ car.year }}{{ locale === 'ja' ? '年' : '' }}
                </span>
              </td>
            </tr>

            <!-- Fuel -->
            <tr>
              <td class="sticky left-0 z-10 p-2.5 sm:p-3 bg-gray-50 border border-gray-200 font-black text-xs text-gray-500 uppercase tracking-wider">
                {{ locale === 'ja' ? '燃料' : 'Fuel' }}
              </td>
              <td v-for="car in cars" :key="car.id" class="p-4 border border-gray-200 bg-white font-semibold text-gray-900">
                {{ fuelLabel(car.fuel_type) }}
              </td>
            </tr>

            <!-- Transmission -->
            <tr>
              <td class="sticky left-0 z-10 p-2.5 sm:p-3 bg-gray-50 border border-gray-200 font-black text-xs text-gray-500 uppercase tracking-wider">
                {{ locale === 'ja' ? 'ミッション' : 'Trans.' }}
              </td>
              <td v-for="car in cars" :key="car.id" class="p-4 border border-gray-200 bg-white font-semibold text-gray-900">
                {{ car.transmission?.toUpperCase() }}
              </td>
            </tr>

            <!-- Body type -->
            <tr>
              <td class="sticky left-0 z-10 p-2.5 sm:p-3 bg-gray-50 border border-gray-200 font-black text-xs text-gray-500 uppercase tracking-wider">
                {{ locale === 'ja' ? 'ボディ' : 'Body' }}
              </td>
              <td v-for="car in cars" :key="car.id" class="p-4 border border-gray-200 bg-white font-semibold text-gray-900">
                {{ car.body_type }}
              </td>
            </tr>

            <!-- Grade -->
            <tr v-if="cars.some(c => c.condition_grade)">
              <td class="sticky left-0 z-10 p-2.5 sm:p-3 bg-gray-50 border border-gray-200 font-black text-xs text-gray-500 uppercase tracking-wider">
                {{ locale === 'ja' ? '評価点' : 'Grade' }}
              </td>
              <td v-for="car in cars" :key="car.id" class="p-4 border border-gray-200 bg-white font-semibold text-gray-900">
                <span v-if="car.condition_grade" :class="isBest(car, 'condition_grade', 'high') ? 'text-green-700 font-black' : ''">
                  {{ car.condition_grade }}
                </span>
                <span v-else class="text-gray-300">—</span>
              </td>
            </tr>

            <!-- Inspection -->
            <tr v-if="cars.some(c => c.inspection_expiry)">
              <td class="sticky left-0 z-10 p-2.5 sm:p-3 bg-gray-50 border border-gray-200 font-black text-xs text-gray-500 uppercase tracking-wider">
                {{ locale === 'ja' ? '車検' : 'Inspection' }}
              </td>
              <td v-for="car in cars" :key="car.id" class="p-4 border border-gray-200 bg-white font-semibold text-gray-900">
                <span v-if="car.inspection_expiry">{{ car.inspection_expiry.slice(0, 10) }}</span>
                <span v-else class="text-gray-300">—</span>
              </td>
            </tr>

            <!-- CTA row -->
            <tr>
              <td class="sticky left-0 z-10 p-2.5 sm:p-3 bg-gray-50 border border-gray-200"></td>
              <td v-for="car in cars" :key="car.id" class="p-4 border border-gray-200 bg-white">
                <Link :href="`/${locale}/cars/${car.id}`"
                  class="block w-full text-center bg-blue-700 hover:bg-blue-800 text-white font-black py-3 rounded-xl text-sm transition-colors">
                  {{ locale === 'ja' ? '詳細を見る' : 'View Details' }}
                </Link>
              </td>
            </tr>
          </tbody>
        </table>

        <!-- Best value legend -->
        <p class="mt-4 text-xs text-green-700 font-semibold flex items-center gap-1.5">
          <span class="w-3 h-3 bg-green-700 rounded-full inline-block"></span>
          {{ locale === 'ja' ? '緑色 = この項目で最良の値' : 'Green = best value in that category' }}
        </p>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { computed } from 'vue'
import { Link, usePage, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import SoldWatermark from '@/Components/SoldWatermark.vue'
import { makeLabel } from '@/labels'
import { mediaUrl } from '@/media'

const page   = usePage()
const locale = computed(() => page.props.locale ?? 'ja')

const props = defineProps({ cars: { type: Array, default: () => [] } })

function fuelLabel(type) {
  const map = locale.value === 'ja'
    ? { gasoline: 'ガソリン', hybrid: 'ハイブリッド', ev: 'EV', diesel: 'ディーゼル', other: 'その他' }
    : { gasoline: 'Gasoline', hybrid: 'Hybrid', ev: 'EV', diesel: 'Diesel', other: 'Other' }
  return map[type] ?? type
}

function isBest(car, field, direction) {
  if (props.cars.length < 2) return false
  const vals = props.cars.map(c => parseFloat(c[field])).filter(v => !isNaN(v))
  const best = direction === 'low' ? Math.min(...vals) : Math.max(...vals)
  return parseFloat(car[field]) === best
}

function removeCar(id) {
  try {
    const ids = JSON.parse(localStorage.getItem('bakuri_compare') ?? '[]').filter(i => i !== id)
    localStorage.setItem('bakuri_compare', JSON.stringify(ids))
    window.dispatchEvent(new Event('bakuri:compare-changed'))
    const remaining = props.cars.filter(c => c.id !== id).map(c => c.id)
    router.get(`/${locale.value}/compare`, remaining.length ? { ids: remaining.join(',') } : {}, { replace: true })
  } catch {}
}
</script>
