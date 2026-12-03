<template>
  <AppLayout>
    <!-- Page heading -->
    <div class="bg-gray-50 border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 py-5 flex items-center justify-between gap-4">
        <div>
          <h1 class="text-2xl font-black text-gray-900">{{ locale === 'ja' ? '在庫一覧' : 'Car Inventory' }}</h1>
          <p class="text-sm text-gray-600 mt-0.5 font-medium">
            {{ cars.total }}{{ locale === 'ja' ? '台の車両が見つかりました' : ' vehicles found' }}
          </p>
        </div>
        <!-- Mobile filter toggle -->
        <button @click="filterOpen = !filterOpen"
          class="lg:hidden flex items-center gap-2 border border-gray-300 rounded-lg px-3 py-2 text-sm font-semibold text-gray-700 bg-white shadow-sm">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
          </svg>
          {{ locale === 'ja' ? '絞り込み' : 'Filter' }}
          <span v-if="hasActiveFilters" class="bg-blue-700 text-white text-xs font-black w-5 h-5 rounded-full flex items-center justify-center">
            {{ activeFilterCount }}
          </span>
        </button>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-8">
      <div class="flex flex-col lg:flex-row gap-7">

        <!-- Sidebar -->
        <aside :class="['w-full lg:w-64 shrink-0', filterOpen ? 'block' : 'hidden lg:block']">
          <div class="border border-gray-200 rounded-xl overflow-hidden lg:sticky lg:top-20">

            <div class="bg-[rgba(2,48,128,1)] px-4 py-3 flex items-center justify-between">
              <h2 class="text-white text-sm font-bold">{{ locale === 'ja' ? '絞り込み条件' : 'Filters' }}</h2>
              <button @click="clearFilters" class="text-blue-200 hover:text-white text-xs font-semibold transition-colors">
                {{ locale === 'ja' ? 'リセット' : 'Clear all' }}
              </button>
            </div>

            <form @submit.prevent="applyFilters" class="divide-y divide-gray-100">

              <!-- Keyword -->
              <div class="p-4">
                <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-2">
                  {{ locale === 'ja' ? 'キーワード' : 'Keyword' }}
                </label>
                <input v-model="form.keyword" type="text"
                  :placeholder="locale === 'ja' ? 'メーカー・車種名など' : 'Make, model…'"
                  class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
              </div>

              <!-- Make -->
              <div class="p-4">
                <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-2">
                  {{ locale === 'ja' ? 'メーカー' : 'Make' }}
                </label>
                <select v-model="form.make"
                  class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 bg-white">
                  <option value="">{{ locale === 'ja' ? '全メーカー' : 'All Makes' }}</option>
                  <option v-for="m in makes" :key="m" :value="m">{{ makeLabel(m, locale) }}</option>
                </select>
              </div>

              <!-- Body type -->
              <div class="p-4">
                <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-2">
                  {{ locale === 'ja' ? 'ボディタイプ' : 'Body Type' }}
                </label>
                <div class="flex flex-wrap gap-1.5">
                  <button v-for="b in bodyTypes" :key="b" type="button"
                    @click="form.body_type = form.body_type === b ? '' : b"
                    :class="[
                      'px-2.5 py-1 text-xs font-semibold rounded-lg border transition-colors',
                      form.body_type === b
                        ? 'bg-blue-700 border-blue-700 text-white'
                        : 'bg-white border-gray-300 text-gray-600 hover:border-gray-400'
                    ]">{{ bodyLabel(b, locale) }}</button>
                </div>
              </div>

              <!-- Fuel -->
              <div class="p-4">
                <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-2">
                  {{ locale === 'ja' ? '燃料タイプ' : 'Fuel Type' }}
                </label>
                <div class="flex flex-wrap gap-1.5">
                  <button v-for="f in fuelTypes" :key="f" type="button"
                    @click="form.fuel_type = form.fuel_type === f ? '' : f"
                    :class="[
                      'px-2.5 py-1 text-xs font-semibold rounded-lg border transition-colors',
                      form.fuel_type === f
                        ? 'bg-blue-700 border-blue-700 text-white'
                        : 'bg-white border-gray-300 text-gray-600 hover:border-gray-400'
                    ]">{{ fuelLabel(f) }}</button>
                </div>
              </div>

              <!-- Transmission -->
              <div class="p-4">
                <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-2">
                  {{ locale === 'ja' ? 'トランスミッション' : 'Transmission' }}
                </label>
                <div class="grid grid-cols-2 gap-1.5">
                  <button v-for="t in ['at', 'mt']" :key="t" type="button"
                    @click="form.transmission = form.transmission === t ? '' : t"
                    :class="[
                      'py-1.5 text-xs font-bold rounded-lg border transition-colors',
                      form.transmission === t
                        ? 'bg-blue-700 border-blue-700 text-white'
                        : 'bg-white border-gray-300 text-gray-600 hover:border-gray-400'
                    ]">{{ t.toUpperCase() }}</button>
                </div>
              </div>

              <!-- Year -->
              <div class="p-4">
                <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-2">
                  {{ locale === 'ja' ? '年式' : 'Year Range' }}
                </label>
                <div class="grid grid-cols-2 gap-2">
                  <input v-model="form.year_min" type="number" min="1990" :max="currentYear"
                    :placeholder="locale === 'ja' ? '最小' : 'From'"
                    class="border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
                  <input v-model="form.year_max" type="number" min="1990" :max="currentYear"
                    :placeholder="locale === 'ja' ? '最大' : 'To'"
                    class="border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
                </div>
              </div>

              <!-- Price -->
              <div class="p-4">
                <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-2">
                  {{ locale === 'ja' ? '価格 (円)' : 'Price Range (¥)' }}
                </label>
                <div class="grid grid-cols-2 gap-2">
                  <input v-model="form.price_min" type="number"
                    :placeholder="locale === 'ja' ? '下限' : 'Min'"
                    class="border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
                  <input v-model="form.price_max" type="number"
                    :placeholder="locale === 'ja' ? '上限' : 'Max'"
                    class="border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
                </div>
              </div>

              <!-- Mileage -->
              <div class="p-4">
                <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-2">
                  {{ locale === 'ja' ? '走行距離 (km以下)' : 'Max Mileage (km)' }}
                </label>
                <input v-model="form.mileage_max" type="number" placeholder="e.g. 50000"
                  class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
              </div>

            </form>
          </div>
        </aside>

        <!-- Results -->
        <div class="flex-1 min-w-0">

          <!-- Results header: active filters + sort + view toggle -->
          <div class="flex flex-col sm:flex-row sm:items-center gap-3 mb-5">

            <!-- Active filter chips -->
            <div v-if="hasActiveFilters" class="flex flex-wrap gap-1.5 flex-1">
              <template v-if="form.make">
                <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold px-2.5 py-1 rounded-full">
                  {{ makeLabel(form.make, locale) }}
                  <button @click="form.make = ''" class="text-blue-400 hover:text-blue-700 ml-0.5 leading-none">×</button>
                </span>
              </template>
              <template v-if="form.body_type">
                <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold px-2.5 py-1 rounded-full">
                  {{ bodyLabel(form.body_type, locale) }}
                  <button @click="form.body_type = ''" class="text-blue-400 hover:text-blue-700 ml-0.5 leading-none">×</button>
                </span>
              </template>
              <template v-if="form.fuel_type">
                <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold px-2.5 py-1 rounded-full">
                  {{ fuelLabel(form.fuel_type) }}
                  <button @click="form.fuel_type = ''" class="text-blue-400 hover:text-blue-700 ml-0.5 leading-none">×</button>
                </span>
              </template>
              <template v-if="form.price_max">
                <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold px-2.5 py-1 rounded-full">
                  {{ locale === 'ja' ? '〜¥' : '¥' }}{{ Number(form.price_max).toLocaleString() }}
                  <button @click="form.price_max = ''" class="text-blue-400 hover:text-blue-700 ml-0.5 leading-none">×</button>
                </span>
              </template>
            </div>
            <div v-else class="flex-1 hidden sm:block" />

            <!-- Sort + View controls -->
            <div class="flex items-center justify-between sm:justify-end gap-2 w-full sm:w-auto shrink-0">
              <select v-model="form.sort"
                class="text-xs border border-gray-300 rounded-lg px-2.5 py-1.5 bg-white text-gray-700 focus:outline-none focus:border-blue-500 font-semibold">
                <option value="newest">{{ locale === 'ja' ? '新着順' : 'Newest' }}</option>
                <option value="price_asc">{{ locale === 'ja' ? '価格が低い順' : 'Price: Low' }}</option>
                <option value="price_desc">{{ locale === 'ja' ? '価格が高い順' : 'Price: High' }}</option>
                <option value="year_desc">{{ locale === 'ja' ? '年式が新しい順' : 'Year: New' }}</option>
                <option value="mileage_asc">{{ locale === 'ja' ? '走行距離が少ない順' : 'Mileage: Low' }}</option>
              </select>

              <!-- View toggle -->
              <div class="flex border border-gray-300 rounded-lg overflow-hidden">
                <button @click="setView('grid')"
                  :class="['px-2.5 py-1.5 transition-colors', viewMode === 'grid' ? 'bg-[rgba(2,48,128,1)] text-white' : 'bg-white text-gray-500 hover:bg-gray-50']"
                  :title="locale === 'ja' ? 'グリッド表示' : 'Grid view'">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M3 3h7v7H3zm11 0h7v7h-7zM3 14h7v7H3zm11 0h7v7h-7z"/>
                  </svg>
                </button>
                <button @click="setView('list')"
                  :class="['px-2.5 py-1.5 border-l border-gray-300 transition-colors', viewMode === 'list' ? 'bg-[rgba(2,48,128,1)] text-white' : 'bg-white text-gray-500 hover:bg-gray-50']"
                  :title="locale === 'ja' ? 'リスト表示' : 'List view'">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <div :class="searching ? 'opacity-60' : ''" class="transition-opacity">
          <!-- Grid view -->
          <div v-if="cars.data.length && viewMode === 'grid'"
            class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
            <CarCard v-for="car in cars.data" :key="car.id" :car="car" :locale="locale" />
          </div>

          <!-- List view -->
          <div v-else-if="cars.data.length && viewMode === 'list'" class="flex flex-col gap-3">
            <CarListItem v-for="car in cars.data" :key="car.id" :car="car" :locale="locale" />
          </div>

          <!-- Empty -->
          <div v-else class="border border-gray-200 rounded-xl py-20 text-center bg-gray-50">
            <div class="text-gray-300 mb-3">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="font-bold text-gray-700 mb-1">{{ locale === 'ja' ? '該当する車両が見つかりませんでした' : 'No vehicles matched your search' }}</div>
            <p class="text-sm text-gray-400 mb-5">{{ locale === 'ja' ? '条件を変えて再度お試しください' : 'Try adjusting your filter settings' }}</p>
            <button @click="clearFilters"
              class="border border-blue-700 text-blue-700 hover:bg-blue-700 hover:text-white font-semibold text-sm px-5 py-2 rounded-lg transition-colors">
              {{ locale === 'ja' ? '絞り込みをリセット' : 'Clear Filters' }}
            </button>
          </div>
          </div>

          <!-- Pagination -->
          <div v-if="cars.last_page > 1" class="mt-10 flex justify-center gap-1 flex-wrap">
            <Link
              v-for="link in cars.links"
              :key="link.label"
              :href="link.url ?? '#'"
              :class="[
                'px-3 py-1.5 rounded-lg text-sm font-semibold border transition-colors',
                link.active
                  ? 'bg-blue-700 border-blue-700 text-white'
                  : 'bg-white border-gray-200 text-gray-600 hover:border-gray-400',
                !link.url ? 'opacity-40 pointer-events-none' : ''
              ]"
              v-html="link.label"
            />
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { reactive, computed, ref, watch, onUnmounted } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import CarCard from '@/Components/CarCard.vue'
import CarListItem from '@/Components/CarListItem.vue'
import { makeLabel, bodyLabel } from '@/labels'

const page = usePage()
const locale = computed(() => page.props.locale ?? 'ja')
const currentYear = new Date().getFullYear()

const props = defineProps({
  cars:          Object,
  filters:       Object,
  makes:         Array,
  bodyTypes:     Array,
  fuelTypes:     Array,
  transmissions: Array,
})

const form = reactive({ ...props.filters, sort: props.filters.sort ?? 'newest' })
const filterOpen = ref(false)
const searching = ref(false)
let filterTimer = null

const stopStart = router.on('start', () => { searching.value = true })
const stopFinish = router.on('finish', () => { searching.value = false })

watch(form, () => {
  clearTimeout(filterTimer)
  filterTimer = setTimeout(() => applyFilters(), 250)
})

onUnmounted(() => {
  clearTimeout(filterTimer)
  stopStart()
  stopFinish()
})

// View mode (localStorage)
const getViewMode = () => {
  try { return localStorage.getItem('bakuri_view') ?? 'grid' } catch { return 'grid' }
}
const viewMode = ref(getViewMode())
function setView(v) {
  viewMode.value = v
  try { localStorage.setItem('bakuri_view', v) } catch {}
}

const hasActiveFilters = computed(() =>
  form.make || form.body_type || form.fuel_type || form.transmission ||
  form.year_min || form.year_max || form.price_min || form.price_max ||
  form.mileage_max || form.keyword
)

const activeFilterCount = computed(() =>
  [form.make, form.body_type, form.fuel_type, form.transmission,
   form.year_min, form.year_max, form.price_min, form.price_max,
   form.mileage_max, form.keyword].filter(Boolean).length
)

function applyFilters() {
  clearTimeout(filterTimer)
  router.get(`/${locale.value}/cars`, form, {
    preserveState: true,
    preserveScroll: true,
    replace: true,
  })
}

function clearFilters() {
  Object.keys(form).forEach(k => (form[k] = k === 'sort' ? 'newest' : ''))
}

function fuelLabel(f) {
  const map = locale.value === 'en'
    ? { gasoline: 'Gasoline', hybrid: 'Hybrid', ev: 'EV', diesel: 'Diesel', other: 'Other' }
    : { gasoline: 'ガソリン', hybrid: 'ハイブリッド', ev: 'EV', diesel: 'ディーゼル', other: 'その他' }
  return map[f] ?? f
}
</script>
