<template>
  <Head>
    <title>{{ seo.title }}</title>
    <meta head-key="description" name="description" :content="seo.description" />
    <link head-key="canonical" rel="canonical" :href="seo.canonical" />
    <meta head-key="robots" name="robots" :content="seo.robots" />
    <link head-key="alt-ja" rel="alternate" hreflang="ja" :href="seo.alternates.ja" />
    <link head-key="alt-en" rel="alternate" hreflang="en" :href="seo.alternates.en" />
    <link head-key="alt-x" rel="alternate" hreflang="x-default" :href="seo.alternates.ja" />
    <meta head-key="og:site_name" property="og:site_name" :content="seo.site_name || 'バクリモーター'" />
    <meta head-key="og:locale" property="og:locale" :content="seo.og_locale || 'ja_JP'" />
    <meta head-key="og:type" property="og:type" :content="seo.og_type || 'website'" />
    <meta head-key="og:title" property="og:title" :content="seo.title" />
    <meta head-key="og:description" property="og:description" :content="seo.description" />
    <meta head-key="og:url" property="og:url" :content="seo.canonical" />
    <meta head-key="og:image" property="og:image" :content="seo.image" />
    <meta head-key="og:image:width" property="og:image:width" content="1200" />
    <meta head-key="og:image:height" property="og:image:height" content="630" />
    <meta head-key="og:image:alt" property="og:image:alt" :content="seo.title" />
    <meta head-key="twitter:card" name="twitter:card" content="summary_large_image" />
    <meta head-key="twitter:title" name="twitter:title" :content="seo.title" />
    <meta head-key="twitter:description" name="twitter:description" :content="seo.description" />
    <meta head-key="twitter:image" name="twitter:image" :content="seo.image" />
  </Head>
  <div class="min-h-screen w-full max-w-full overflow-x-clip flex flex-col bg-white text-gray-900">

    <!-- Top contact bar -->
    <div class="bg-[rgba(2,48,128,1)] text-blue-100 text-xs">
      <div class="max-w-7xl mx-auto px-4 h-9 flex items-center justify-between gap-4">
        <div class="flex items-center gap-5">
          <span v-if="$page.props.phone" class="flex items-center gap-1.5">
            <span class="text-blue-200 font-bold tracking-widest">TEL</span>
            <a :href="`tel:${$page.props.phone}`" class="text-white hover:text-blue-200 transition-colors font-semibold tracking-wide">{{ $page.props.phone }}</a>
          </span>
          <span v-if="$page.props.line_id" class="hidden sm:flex items-center gap-1.5">
            <span class="text-green-300 font-bold">LINE</span>
            <span class="font-medium text-blue-100">{{ $page.props.line_id }}</span>
          </span>
        </div>
        <span class="hidden sm:block text-blue-200 font-medium">
          {{ businessHoursShort }}
        </span>
      </div>
    </div>

    <!-- Main header -->
    <header class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
      <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between gap-4">

        <!-- Logo -->
        <Link :href="`/${locale}`" class="flex items-center gap-3 shrink-0">
          <img src="/images/logo.webp" alt="Bakuri Motor" class="h-11 w-auto" />
          <div class="hidden sm:block">
            <div class="font-black text-gray-900 text-[11px] leading-tight tracking-widest uppercase">BAKURI MOTOR</div>
            <div class="text-blue-700 text-base font-black tracking-tight leading-tight">バクリモーター</div>
          </div>
        </Link>

        <!-- Desktop nav -->
        <nav class="hidden md:flex items-center gap-5">
          <Link :href="`/${locale}/cars`"
            class="text-gray-600 hover:text-blue-700 font-semibold text-sm transition-colors border-b-2 border-transparent hover:border-blue-700 pb-0.5">
            {{ locale === 'ja' ? '在庫一覧' : 'Inventory' }}
          </Link>
          <Link :href="`/${locale}/contact`"
            class="text-gray-600 hover:text-blue-700 font-semibold text-sm transition-colors border-b-2 border-transparent hover:border-blue-700 pb-0.5">
            {{ locale === 'ja' ? 'お問い合わせ' : 'Contact' }}
          </Link>

          <!-- Favorites link with count -->
          <Link :href="`/${locale}/favorites`"
            class="relative text-gray-500 hover:text-red-500 transition-colors" :title="locale === 'ja' ? 'お気に入り' : 'Favourites'">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" :class="favoriteCount > 0 ? 'text-red-500 fill-red-500' : ''" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
            <span v-if="favoriteCount > 0"
              class="absolute -top-1.5 -right-1.5 bg-red-500 text-white text-[9px] font-black w-4 h-4 rounded-full flex items-center justify-center leading-none">
              {{ favoriteCount > 9 ? '9+' : favoriteCount }}
            </span>
          </Link>

          <!-- Compare link with count -->
          <Link v-if="compareCount > 0" :href="`/${locale}/compare`"
            class="relative text-gray-500 hover:text-blue-700 transition-colors" :title="locale === 'ja' ? '比較' : 'Compare'">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            <span class="absolute -top-1.5 -right-1.5 bg-blue-600 text-white text-[9px] font-black w-4 h-4 rounded-full flex items-center justify-center leading-none">
              {{ compareCount }}
            </span>
          </Link>

          <!-- Language -->
          <div class="flex items-center gap-0.5 text-xs font-bold border border-gray-200 rounded-lg px-2.5 py-1.5 bg-gray-50">
            <Link :href="seo.alternates.ja" :class="locale === 'ja' ? 'text-blue-700' : 'text-gray-400 hover:text-gray-700 transition-colors'">JA</Link>
            <span class="text-gray-300 mx-1.5">|</span>
            <Link :href="seo.alternates.en" :class="locale === 'en' ? 'text-blue-700' : 'text-gray-400 hover:text-gray-700 transition-colors'">EN</Link>
          </div>

          <!-- Primary CTA -->
          <Link :href="`/${locale}/cars`"
            class="bg-blue-700 hover:bg-blue-800 text-white text-sm font-black px-5 py-2.5 rounded-lg transition-colors shadow-sm">
            {{ locale === 'ja' ? '車両を探す' : 'Find a Car' }}
          </Link>
        </nav>

        <!-- Mobile -->
        <div class="flex md:hidden items-center gap-1.5 sm:gap-2">
          <!-- Favorites -->
          <Link :href="`/${locale}/favorites`" class="relative p-1.5 text-gray-500" :aria-label="locale === 'ja' ? 'お気に入り' : 'Favourites'">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" :class="favoriteCount > 0 ? 'text-red-500 fill-red-500' : ''" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
            <span v-if="favoriteCount > 0" class="absolute top-0 right-0 bg-red-500 text-white text-[8px] font-black w-3.5 h-3.5 rounded-full flex items-center justify-center">{{ favoriteCount > 9 ? '9+' : favoriteCount }}</span>
          </Link>

          <div class="flex items-center gap-0.5 text-xs font-bold border border-gray-200 rounded-lg px-2 py-1.5 bg-gray-50">
            <Link :href="seo.alternates.ja" :class="locale === 'ja' ? 'text-blue-700' : 'text-gray-400'">JA</Link>
            <span class="text-gray-300 mx-1">|</span>
            <Link :href="seo.alternates.en" :class="locale === 'en' ? 'text-blue-700' : 'text-gray-400'">EN</Link>
          </div>

          <Link :href="`/${locale}/cars`"
            class="bg-blue-700 hover:bg-blue-800 text-white text-xs sm:text-sm font-black px-3 sm:px-4 py-2 rounded-lg transition-colors whitespace-nowrap">
            {{ locale === 'ja' ? '在庫を見る' : 'Inventory' }}
          </Link>

          <button
            type="button"
            @click="mobileMenuOpen = !mobileMenuOpen"
            class="p-2 rounded-lg border border-gray-200 text-gray-700 hover:bg-gray-50 transition-colors"
            :aria-expanded="mobileMenuOpen"
            :aria-label="locale === 'ja' ? 'メニューを開く' : 'Toggle menu'"
          >
            <svg v-if="!mobileMenuOpen" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg v-else xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>

      <!-- Mobile drawer -->
      <div v-if="mobileMenuOpen" class="md:hidden border-t border-gray-100 bg-white shadow-lg">
        <nav class="max-w-7xl mx-auto px-4 py-3 flex flex-col gap-1">
          <Link :href="`/${locale}`" @click="mobileMenuOpen = false"
            class="px-3 py-2.5 rounded-xl text-sm font-bold text-gray-800 hover:bg-gray-50">
            {{ locale === 'ja' ? 'トップ' : 'Home' }}
          </Link>
          <Link :href="`/${locale}/cars`" @click="mobileMenuOpen = false"
            class="px-3 py-2.5 rounded-xl text-sm font-bold text-gray-800 hover:bg-gray-50">
            {{ locale === 'ja' ? '在庫一覧' : 'Inventory' }}
          </Link>
          <Link :href="`/${locale}/blog`" @click="mobileMenuOpen = false"
            class="px-3 py-2.5 rounded-xl text-sm font-bold text-gray-800 hover:bg-gray-50">
            {{ locale === 'ja' ? 'ブログ' : 'Blog' }}
          </Link>
          <Link :href="`/${locale}/favorites`" @click="mobileMenuOpen = false"
            class="px-3 py-2.5 rounded-xl text-sm font-bold text-gray-800 hover:bg-gray-50 flex items-center justify-between">
            <span>{{ locale === 'ja' ? 'お気に入り' : 'Favourites' }}</span>
            <span v-if="favoriteCount > 0" class="bg-red-500 text-white text-xs font-black px-2 py-0.5 rounded-full">{{ favoriteCount }}</span>
          </Link>
          <Link v-if="compareCount > 0" :href="`/${locale}/compare?ids=${compareIds.join(',')}`" @click="mobileMenuOpen = false"
            class="px-3 py-2.5 rounded-xl text-sm font-bold text-gray-800 hover:bg-gray-50 flex items-center justify-between">
            <span>{{ locale === 'ja' ? '車両比較' : 'Compare' }}</span>
            <span class="bg-blue-600 text-white text-xs font-black px-2 py-0.5 rounded-full">{{ compareCount }}</span>
          </Link>
          <Link :href="`/${locale}/contact`" @click="mobileMenuOpen = false"
            class="px-3 py-2.5 rounded-xl text-sm font-bold text-gray-800 hover:bg-gray-50">
            {{ locale === 'ja' ? 'お問い合わせ' : 'Contact' }}
          </Link>
        </nav>
      </div>
    </header>

    <!-- Page content -->
    <main class="flex-1 bg-white">
      <slot />
    </main>

    <!-- Scroll to top button -->
    <Teleport to="body">
      <Transition name="fade-up">
        <button
          v-if="showScrollTop"
          type="button"
          @click="scrollToTop"
          :aria-label="locale === 'ja' ? 'トップへ戻る' : 'Back to top'"
          :title="locale === 'ja' ? 'トップへ戻る' : 'Back to top'"
          :class="[
            'fixed right-4 sm:right-6 z-40 w-11 h-11 rounded-full bg-blue-700 hover:bg-blue-800 text-white shadow-lg shadow-blue-900/25 flex items-center justify-center transition-all hover:-translate-y-0.5 cursor-pointer',
            compareIds.length > 0 ? 'bottom-24 sm:bottom-20' : 'bottom-5 sm:bottom-6',
          ]"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
          </svg>
        </button>
      </Transition>
    </Teleport>

    <!-- Compare bar (floating) -->
    <Teleport to="body">
      <Transition name="slide-up">
        <div v-if="compareIds.length > 0"
          class="fixed bottom-0 left-0 right-0 z-40 bg-[rgba(2,48,128,1)] border-t-2 border-blue-400 px-4 pt-3 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
          <div class="max-w-7xl mx-auto flex flex-wrap sm:flex-nowrap items-center justify-between gap-2 sm:gap-4">
            <div class="flex items-center gap-2 sm:gap-3 overflow-x-auto min-w-0">
              <span class="text-xs font-black text-blue-200 uppercase tracking-wider shrink-0">{{ locale === 'ja' ? '比較中' : 'Comparing' }}</span>
              <div class="flex gap-1.5 sm:gap-2">
                <div v-for="id in compareIds" :key="id"
                  class="bg-white/15 border border-white/25 rounded-lg px-2.5 py-1 text-xs text-white font-semibold flex items-center gap-2 shrink-0">
                  #{{ id }}
                  <button @click="removeCompare(id)" class="text-blue-200 hover:text-white leading-none">×</button>
                </div>
              </div>
            </div>
            <div class="flex items-center gap-2 shrink-0 ml-auto">
              <button @click="clearCompare" class="text-xs text-blue-200 hover:text-white font-semibold">{{ locale === 'ja' ? 'クリア' : 'Clear' }}</button>
              <Link v-if="compareIds.length >= 2" :href="`/${locale}/compare?ids=${compareIds.join(',')}`"
                class="bg-white hover:bg-blue-50 text-[rgba(2,48,128,1)] font-black text-xs px-4 py-2 rounded-lg transition-colors whitespace-nowrap">
                {{ locale === 'ja' ? '比較する' : 'Compare' }} ({{ compareIds.length }})
              </Link>
              <span v-else class="text-xs text-blue-200 whitespace-nowrap">{{ locale === 'ja' ? 'もう1台選んでください' : 'Select 1 more' }}</span>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>

    <footer class="bg-[rgba(2,48,128,1)] text-blue-50" :class="compareIds.length > 0 ? 'pb-20 sm:pb-14' : ''">
      <div class="max-w-7xl mx-auto px-4 pt-10 pb-6">
        <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between border-b border-white/20 pb-8">
          <div>
            <Link :href="`/${locale}`" class="inline-flex items-center gap-3">
              <img src="/images/logo.webp" alt="Bakuri Motor" class="h-10 w-auto" />
              <span class="text-white text-2xl font-black tracking-tight">バクリモーター</span>
            </Link>
            <p class="mt-3 text-sm text-blue-100 max-w-md leading-relaxed">
              {{ locale === 'ja' ? '栃木市の中古車店。在庫の確認から納車まで、店頭でご案内します。' : 'A used-car shop in Tochigi. We help from the first look through to delivery.' }}
            </p>
          </div>
          <div class="text-sm lg:text-right space-y-1">
            <div class="text-white font-black whitespace-pre-line">{{ businessHours || (locale === 'ja' ? '月〜土 9:00–18:00' : 'Mon–Sat 9:00–18:00') }}</div>
            <div v-if="!businessHours" class="text-blue-100/90">{{ locale === 'ja' ? '日曜・祝日は定休' : 'Closed Sundays and holidays' }}</div>
            <div v-if="address" class="text-white/95 pt-1">{{ address }}</div>
            <a v-if="$page.props.phone" :href="`tel:${$page.props.phone}`" class="block text-white font-black hover:text-blue-100">{{ $page.props.phone }}</a>
            <a v-if="$page.props.line_id" :href="`https://line.me/ti/p/~${$page.props.line_id}`" target="_blank" rel="noopener noreferrer" class="block text-blue-100 hover:text-white">LINE {{ $page.props.line_id }}</a>
          </div>
        </div>

        <nav class="flex flex-wrap gap-x-6 gap-y-3 py-6 text-sm font-bold">
          <Link :href="`/${locale}/cars`" class="text-white hover:text-blue-100">{{ locale === 'ja' ? '在庫一覧' : 'Inventory' }}</Link>
          <Link :href="`/${locale}/blog`" class="text-white hover:text-blue-100">{{ locale === 'ja' ? 'ブログ' : 'Blog' }}</Link>
          <Link :href="`/${locale}/favorites`" class="text-white hover:text-blue-100">{{ locale === 'ja' ? 'お気に入り' : 'Favourites' }}</Link>
          <Link :href="`/${locale}/contact`" class="text-white hover:text-blue-100">{{ locale === 'ja' ? 'お問い合わせ' : 'Contact' }}</Link>
          <span class="hidden sm:inline text-white/30">|</span>
          <Link v-for="item in footerPages" :key="item.slug" :href="`/${locale}/pages/${item.slug}`" class="text-blue-100 hover:text-white">
            {{ locale === 'ja' ? item.title_ja : item.title_en }}
          </Link>
        </nav>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs text-blue-100/90 border-t border-white/20 pt-4">
          <span>&copy; {{ new Date().getFullYear() }} Bakuri Motor</span>
          <div class="flex flex-wrap items-center gap-3">
            <span>bakurimotor.jp</span>
            <a
              href="/admin"
              rel="nofollow"
              class="inline-flex items-center gap-1.5 rounded-lg border border-white/25 bg-white/10 hover:bg-white/20 px-3 py-1.5 text-xs font-bold text-white transition-colors"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
              </svg>
              <span>{{ locale === 'ja' ? '管理者ログイン' : 'Admin Login' }}</span>
            </a>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { Head, Link, usePage } from '@inertiajs/vue3'

const page = usePage()
const locale = computed(() => page.props.locale ?? 'ja')
const footerPages = computed(() => page.props.footerPages ?? [])
const seo = computed(() => page.props.seo ?? { title: 'バクリモーター', description: '', canonical: '', robots: 'index, follow', image: '', alternates: { ja: '', en: '' } })
const address = computed(() => page.props.address || '')
const businessHours = computed(() => (page.props.business_hours || '').trim())
const businessHoursShort = computed(() => {
  if (businessHours.value) return businessHours.value.split(/\r?\n/)[0]
  return locale.value === 'ja' ? '月〜土 9:00〜18:00' : 'Mon–Sat 9:00–18:00'
})

// Favorites count from localStorage
const favoriteCount  = ref(0)
const compareIds     = ref([])
const mobileMenuOpen = ref(false)
const showScrollTop  = ref(false)

function onScroll() {
  showScrollTop.value = window.scrollY > 300
}

function scrollToTop() {
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

function loadCounts() {
  try { favoriteCount.value = JSON.parse(localStorage.getItem('bakuri_favorites') ?? '[]').length } catch {}
  try { compareIds.value    = JSON.parse(localStorage.getItem('bakuri_compare')   ?? '[]') }       catch {}
}

onMounted(() => {
  loadCounts()
  onScroll()
  window.addEventListener('storage', loadCounts)
  window.addEventListener('bakuri:favorites-changed', loadCounts)
  window.addEventListener('bakuri:compare-changed',   loadCounts)
  window.addEventListener('scroll', onScroll, { passive: true })
})

onUnmounted(() => {
  window.removeEventListener('storage', loadCounts)
  window.removeEventListener('bakuri:favorites-changed', loadCounts)
  window.removeEventListener('bakuri:compare-changed',   loadCounts)
  window.removeEventListener('scroll', onScroll)
})

const compareCount = computed(() => compareIds.value.length)

function removeCompare(id) {
  try {
    const ids = JSON.parse(localStorage.getItem('bakuri_compare') ?? '[]').filter(i => i !== id)
    localStorage.setItem('bakuri_compare', JSON.stringify(ids))
    compareIds.value = ids
    window.dispatchEvent(new Event('bakuri:compare-changed'))
  } catch {}
}

function clearCompare() {
  try { localStorage.removeItem('bakuri_compare') } catch {}
  compareIds.value = []
  window.dispatchEvent(new Event('bakuri:compare-changed'))
}
</script>

<style scoped>
.slide-up-enter-active, .slide-up-leave-active { transition: transform 0.3s ease; }
.slide-up-enter-from, .slide-up-leave-to { transform: translateY(100%); }
.fade-up-enter-active, .fade-up-leave-active { transition: opacity 0.2s ease, transform 0.2s ease; }
.fade-up-enter-from, .fade-up-leave-to { opacity: 0; transform: translateY(12px); }
</style>
