<template>
  <AppLayout>
    <div class="bg-gray-50 border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 py-5 flex flex-wrap items-center justify-between gap-3">
        <div>
          <h1 class="text-2xl font-black text-gray-900">{{ locale === 'ja' ? 'お気に入り車両' : 'Favourite Cars' }}</h1>
          <p class="text-sm text-gray-600 mt-0.5 font-medium">
            {{ loading ? (locale === 'ja' ? '読み込み中…' : 'Loading…') : `${cars.length}${locale === 'ja' ? '台' : ' cars saved'}` }}
          </p>
        </div>
        <button v-if="cars.length" @click="clearAll"
          class="text-xs font-bold text-red-500 hover:text-red-700 border border-red-200 hover:border-red-400 px-3 py-1.5 rounded-lg transition-colors">
          {{ locale === 'ja' ? '全て削除' : 'Clear All' }}
        </button>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-8">
      <!-- Loading -->
      <div v-if="loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div v-for="i in 3" :key="i" class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm animate-pulse">
          <div class="bg-gray-200 w-full" style="aspect-ratio:4/3" />
          <div class="p-4 space-y-2">
            <div class="h-4 bg-gray-200 rounded w-3/4" />
            <div class="h-3 bg-gray-100 rounded w-1/2" />
            <div class="h-5 bg-gray-200 rounded w-1/3 mt-3" />
          </div>
        </div>
      </div>

      <!-- Cars grid -->
      <div v-else-if="cars.length" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div v-for="car in cars" :key="car.id" class="relative">
          <!-- Remove button -->
          <button @click="removeFavorite(car.id)"
            class="absolute top-2 right-2 z-20 bg-red-500 hover:bg-red-600 text-white w-7 h-7 rounded-full flex items-center justify-center shadow transition-colors text-sm font-black">×</button>
          <CarCard :car="car" :locale="locale" />
        </div>
      </div>

      <!-- Empty -->
      <div v-else class="text-center py-24">
        <div class="text-gray-200 mb-6">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-20 h-20 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
          </svg>
        </div>
        <h2 class="text-xl font-black text-gray-700 mb-2">{{ locale === 'ja' ? 'お気に入りはまだありません' : 'No favourites yet' }}</h2>
        <p class="text-gray-500 text-sm mb-6 font-medium">{{ locale === 'ja' ? '車両一覧でハートボタンを押して保存できます。' : 'Tap the heart on any car to save it here.' }}</p>
        <Link :href="`/${locale}/cars`"
          class="bg-blue-700 hover:bg-blue-800 text-white font-black px-6 py-3 rounded-xl text-sm transition-colors">
          {{ locale === 'ja' ? '在庫一覧を見る' : 'Browse Inventory' }}
        </Link>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { Link, usePage, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import CarCard from '@/Components/CarCard.vue'

const page = usePage()
const locale = computed(() => page.props.locale ?? 'ja')

const props = defineProps({ cars: { type: Array, default: () => [] } })

const loading = ref(true)
const cars    = ref([...props.cars])

function getFavoriteIds() {
  try { return JSON.parse(localStorage.getItem('bakuri_favorites') ?? '[]') } catch { return [] }
}

onMounted(() => {
  const ids = getFavoriteIds()
  const serverIds = props.cars.map(c => c.id)
  const same = ids.length === serverIds.length && ids.every(id => serverIds.includes(id))

  if (!same && ids.length > 0) {
    // reload with correct IDs
    router.get(`/${locale.value}/favorites`, { ids: ids.join(',') }, { preserveScroll: true, replace: true })
  } else if (ids.length === 0 && props.cars.length > 0) {
    // localStorage was cleared
    cars.value = []
    loading.value = false
  } else {
    loading.value = false
  }
})

function removeFavorite(id) {
  cars.value = cars.value.filter(c => c.id !== id)
  try {
    const ids = getFavoriteIds().filter(i => i !== id)
    localStorage.setItem('bakuri_favorites', JSON.stringify(ids))
  } catch {}
}

function clearAll() {
  cars.value = []
  try { localStorage.removeItem('bakuri_favorites') } catch {}
}
</script>
