<template>
  <AppLayout>
    <!-- Hero with expanded Quick Search -->
    <section class="bg-gray-950">
      <div class="max-w-7xl mx-auto px-4 py-10 md:py-14">
        <div class="flex w-full min-w-0 flex-col-reverse lg:grid lg:grid-cols-2 gap-8 lg:gap-10 items-stretch">

          <!-- LEFT: Headline + Search -->
          <div class="w-full min-w-0">
            <p class="text-blue-400 text-xs font-black uppercase tracking-[0.2em] mb-3">
              {{ locale === 'ja' ? heroHeadlineJa : heroHeadlineEn }}
            </p>
            <h1 class="text-4xl md:text-5xl font-black text-white leading-[1.15] mb-4 tracking-tight">
              {{ locale === 'ja' ? '栃木市の中古車を、正直な価格で。' : 'Used cars in Tochigi, at an honest price.' }}
            </h1>
            <p class="text-gray-300 text-base leading-relaxed mb-6 font-medium">
              {{ locale === 'ja'
                ? 'バクリモーターは厳選した優良中古車を取り揃えています。購入から納車まで丁寧にサポートします。'
                : 'Bakuri Motor offers a hand-picked selection of quality used cars. We support you from purchase to delivery.' }}
            </p>

            <!-- Expanded search box -->
            <div class="w-full bg-white rounded-2xl p-4 sm:p-5 shadow-2xl">
              <p class="text-xs font-black text-gray-500 uppercase tracking-[0.15em] mb-4">
                {{ locale === 'ja' ? '在庫を絞り込む' : 'Search Inventory' }}
              </p>

              <!-- Row 1: Make / Body Type / Price -->
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-3">
                <div class="relative">
                  <label class="absolute -top-2 left-3 bg-white px-1 text-[10px] font-black text-gray-500 uppercase tracking-wider">{{ locale === 'ja' ? 'メーカー' : 'Make' }}</label>
                  <select v-model="search.make"
                    class="w-full border-2 border-gray-200 rounded-xl px-3 py-2.5 text-sm font-semibold text-gray-800 bg-white focus:outline-none focus:border-blue-500 appearance-none">
                    <option value="">{{ locale === 'ja' ? '全メーカー' : 'All Makes' }}</option>
                    <option v-for="m in makes" :key="m.value" :value="m.value">{{ locale === 'ja' ? m.label : m.value }}</option>
                  </select>
                </div>
                <div class="relative">
                  <label class="absolute -top-2 left-3 bg-white px-1 text-[10px] font-black text-gray-500 uppercase tracking-wider">{{ locale === 'ja' ? 'ボディタイプ' : 'Body' }}</label>
                  <select v-model="search.body_type"
                    class="w-full border-2 border-gray-200 rounded-xl px-3 py-2.5 text-sm font-semibold text-gray-800 bg-white focus:outline-none focus:border-blue-500 appearance-none">
                    <option value="">{{ locale === 'ja' ? '全タイプ' : 'All Types' }}</option>
                    <option v-for="b in bodyTypes" :key="b.value" :value="b.value">{{ locale === 'ja' ? b.label : b.value }}</option>
                  </select>
                </div>
                <div class="relative">
                  <label class="absolute -top-2 left-3 bg-white px-1 text-[10px] font-black text-gray-500 uppercase tracking-wider">{{ locale === 'ja' ? '予算上限' : 'Max Budget' }}</label>
                  <select v-model="search.price_max"
                    class="w-full border-2 border-gray-200 rounded-xl px-3 py-2.5 text-sm font-semibold text-gray-800 bg-white focus:outline-none focus:border-blue-500 appearance-none">
                    <option value="">{{ locale === 'ja' ? '上限なし' : 'Any' }}</option>
                    <option value="500000">{{ locale === 'ja' ? '50万円以下' : 'Under ¥500K' }}</option>
                    <option value="1000000">{{ locale === 'ja' ? '100万円以下' : 'Under ¥1M' }}</option>
                    <option value="1500000">{{ locale === 'ja' ? '150万円以下' : 'Under ¥1.5M' }}</option>
                    <option value="2000000">{{ locale === 'ja' ? '200万円以下' : 'Under ¥2M' }}</option>
                    <option value="3000000">{{ locale === 'ja' ? '300万円以下' : 'Under ¥3M' }}</option>
                    <option value="5000000">{{ locale === 'ja' ? '500万円以下' : 'Under ¥5M' }}</option>
                  </select>
                </div>
              </div>

              <!-- Row 2: Year / Mileage / Fuel -->
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-3">
                <div class="relative">
                  <label class="absolute -top-2 left-3 bg-white px-1 text-[10px] font-black text-gray-500 uppercase tracking-wider">{{ locale === 'ja' ? '年式' : 'Year' }}</label>
                  <div class="flex border-2 border-gray-200 rounded-xl overflow-hidden focus-within:border-blue-500 transition-colors">
                    <select v-model="search.year_min"
                      class="flex-1 px-2 py-2.5 text-sm font-semibold text-gray-800 bg-white focus:outline-none appearance-none border-r border-gray-200">
                      <option value="">{{ locale === 'ja' ? '最小' : 'From' }}</option>
                      <option v-for="y in yearOptions" :key="y" :value="y">{{ y }}{{ locale === 'ja' ? '年' : '' }}</option>
                    </select>
                    <select v-model="search.year_max"
                      class="flex-1 px-2 py-2.5 text-sm font-semibold text-gray-800 bg-white focus:outline-none appearance-none">
                      <option value="">{{ locale === 'ja' ? '最大' : 'To' }}</option>
                      <option v-for="y in yearOptions" :key="y" :value="y">{{ y }}{{ locale === 'ja' ? '年' : '' }}</option>
                    </select>
                  </div>
                </div>
                <div class="relative">
                  <label class="absolute -top-2 left-3 bg-white px-1 text-[10px] font-black text-gray-500 uppercase tracking-wider">{{ locale === 'ja' ? '走行距離(km以下)' : 'Max Mileage' }}</label>
                  <select v-model="search.mileage_max"
                    class="w-full border-2 border-gray-200 rounded-xl px-3 py-2.5 text-sm font-semibold text-gray-800 bg-white focus:outline-none focus:border-blue-500 appearance-none">
                    <option value="">{{ locale === 'ja' ? '指定なし' : 'Any' }}</option>
                    <option value="30000">{{ locale === 'ja' ? '3万km以下' : 'Under 30,000 km' }}</option>
                    <option value="50000">{{ locale === 'ja' ? '5万km以下' : 'Under 50,000 km' }}</option>
                    <option value="80000">{{ locale === 'ja' ? '8万km以下' : 'Under 80,000 km' }}</option>
                    <option value="100000">{{ locale === 'ja' ? '10万km以下' : 'Under 100,000 km' }}</option>
                    <option value="150000">{{ locale === 'ja' ? '15万km以下' : 'Under 150,000 km' }}</option>
                  </select>
                </div>
                <div class="relative">
                  <label class="absolute -top-2 left-3 bg-white px-1 text-[10px] font-black text-gray-500 uppercase tracking-wider">{{ locale === 'ja' ? '燃料タイプ' : 'Fuel' }}</label>
                  <select v-model="search.fuel_type"
                    class="w-full border-2 border-gray-200 rounded-xl px-3 py-2.5 text-sm font-semibold text-gray-800 bg-white focus:outline-none focus:border-blue-500 appearance-none">
                    <option value="">{{ locale === 'ja' ? '全タイプ' : 'All' }}</option>
                    <option value="gasoline">{{ locale === 'ja' ? 'ガソリン' : 'Gasoline' }}</option>
                    <option value="hybrid">{{ locale === 'ja' ? 'ハイブリッド' : 'Hybrid' }}</option>
                    <option value="ev">EV</option>
                    <option value="diesel">{{ locale === 'ja' ? 'ディーゼル' : 'Diesel' }}</option>
                  </select>
                </div>
              </div>

              <!-- Row 3: Transmission + Search -->
              <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
                <div class="sm:w-auto">
                  <p class="text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1.5">{{ locale === 'ja' ? 'ミッション' : 'Trans.' }}</p>
                  <div class="flex gap-1.5">
                    <button v-for="t in [{ val: '', label: locale === 'ja' ? '全て' : 'All' }, { val: 'at', label: 'AT' }, { val: 'mt', label: 'MT' }]"
                      :key="t.val" type="button"
                      @click="search.transmission = t.val"
                      :class="['px-3.5 py-2 text-xs font-black rounded-lg border-2 transition-colors',
                        search.transmission === t.val
                          ? 'bg-blue-700 border-blue-700 text-white'
                          : 'bg-white border-gray-200 text-gray-600 hover:border-blue-300']">
                      {{ t.label }}
                    </button>
                  </div>
                </div>
                <button @click="doSearch"
                  class="flex-1 bg-blue-700 hover:bg-blue-800 text-white font-black py-3 rounded-xl text-sm transition-colors flex items-center justify-center gap-2 shadow-sm tracking-wide sm:mt-5">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                  </svg>
                  {{ locale === 'ja' ? '在庫を検索する' : 'Search Inventory' }}
                </button>
              </div>
            </div>
          </div>

          <!-- RIGHT: New arrivals slider -->
          <div v-if="recent && recent.length" class="w-full min-w-0 flex flex-col gap-3 sm:gap-4">
            <div class="flex items-center justify-between gap-3">
              <div class="min-w-0">
                <p class="text-blue-400 text-xs font-black uppercase tracking-[0.2em]">NEW ARRIVAL</p>
                <h2 class="text-white text-lg sm:text-xl font-black tracking-tight mt-0.5">{{ locale === 'ja' ? '新着入荷車両' : 'Latest Stock' }}</h2>
              </div>
              <div class="flex gap-2 shrink-0">
                <button @click="sliderPrev"
                  class="w-9 h-9 rounded-full bg-gray-800 hover:bg-blue-700 text-white flex items-center justify-center transition-colors">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                  </svg>
                </button>
                <button @click="sliderNext"
                  class="w-9 h-9 rounded-full bg-gray-800 hover:bg-blue-700 text-white flex items-center justify-center transition-colors">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                  </svg>
                </button>
              </div>
            </div>

            <!-- Slide card -->
            <div class="relative w-full min-w-0 overflow-hidden rounded-2xl bg-gray-900 border border-gray-800 shadow-2xl"
              @mouseenter="pauseSlider" @mouseleave="resumeSlider"
              @touchstart.passive="onTouchStart" @touchend="onTouchEnd">

              <div class="flex w-full transition-transform duration-500 ease-out"
                :style="{ transform: `translateX(-${sliderIndex * 100}%)` }">
                <div v-for="(car, i) in recent" :key="car.id" class="w-full max-w-full shrink-0 grow-0 basis-full min-w-0">
                  <Link :href="`/${locale}/cars/${car.id}`" class="block min-w-0">
                    <div class="relative aspect-[4/3] sm:aspect-video">
                      <img v-if="car.photos && car.photos.length"
                        :src="mediaUrl(car.photos[0])"
                        :alt="`${car.make} ${car.model}`"
                        class="w-full h-full object-cover" />
                      <div v-else
                        class="w-full h-full bg-gradient-to-br from-gray-800 to-gray-900 flex flex-col items-center justify-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                          <path stroke-linecap="round" stroke-linejoin="round" d="M13 6H8l-3 6h14l-1-3.5" />
                        </svg>
                        <span class="text-gray-500 text-sm font-medium">{{ locale === 'ja' ? '写真準備中' : 'Photo coming soon' }}</span>
                      </div>
                      <SoldWatermark v-if="car.status === 'sold'" />

                      <div class="absolute top-3 left-3">
                        <span class="bg-blue-600 text-white text-xs font-black px-2.5 py-1 rounded-lg shadow">NEW</span>
                      </div>
                      <div class="absolute top-3 right-3 bg-black/50 text-white text-xs font-semibold px-2.5 py-1 rounded-lg">
                        {{ i + 1 }} / {{ recent.length }}
                      </div>
                      <div class="absolute bottom-3 left-3">
                        <span class="bg-black/60 text-white text-xs font-bold px-2.5 py-1 rounded-lg">{{ fuelLabel(car.fuel_type) }}</span>
                      </div>
                      <div class="absolute bottom-3 right-3 flex items-center gap-1 bg-white/85 backdrop-blur-sm rounded-lg px-2 py-1 pointer-events-none max-w-[46%]">
                        <img src="/images/logo.webp" alt="Bakuri Motor" class="h-5 w-auto shrink-0" />
                        <span class="hidden min-[400px]:inline text-[9px] font-black text-gray-700 tracking-tight leading-none truncate">バクリモーター</span>
                      </div>
                    </div>
                  </Link>

                  <div class="p-4 sm:p-5">
                    <div class="flex items-start justify-between gap-3 mb-3">
                      <div class="min-w-0">
                        <h3 class="text-white text-base sm:text-xl font-black leading-snug break-words">{{ makeLabel(car.make, locale) }} {{ car.model }}</h3>
                        <p class="text-gray-400 text-xs sm:text-sm font-medium mt-0.5 break-words">
                          {{ car.year }}{{ locale === 'ja' ? '年式' : '' }} · {{ car.body_type }} · {{ car.transmission?.toUpperCase() }}
                        </p>
                      </div>
                      <div v-if="car.condition_grade"
                        class="shrink-0 bg-blue-900/60 border border-blue-700 text-blue-300 text-xs font-black px-2 py-1 rounded-lg">
                        {{ car.condition_grade }}
                      </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-sm mb-4 pb-4 border-b border-gray-800">
                      <div class="flex items-center gap-1.5 text-gray-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <span class="font-semibold">{{ car.mileage.toLocaleString() }} km</span>
                      </div>
                      <div v-if="car.inspection_expiry" class="flex items-center gap-1.5 text-gray-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="font-semibold">{{ locale === 'ja' ? '車検あり' : 'Inspected' }}</span>
                      </div>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                      <div>
                        <div class="text-gray-400 text-xs font-semibold">{{ locale === 'ja' ? '本体価格' : 'Price' }}</div>
                        <div class="text-blue-400 text-2xl font-black leading-tight">¥{{ car.price.toLocaleString() }}</div>
                        <div class="text-gray-500 text-xs">{{ locale === 'ja' ? '(税込)' : '(incl. tax)' }}</div>
                      </div>
                      <Link :href="`/${locale}/cars/${car.id}`"
                        class="bg-blue-700 hover:bg-blue-600 text-white font-black px-6 py-3 rounded-xl text-sm transition-colors shadow-lg text-center sm:shrink-0">
                        {{ locale === 'ja' ? '詳細を見る →' : 'View Details →' }}
                      </Link>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Progress bar -->
              <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gray-800">
                <div class="h-full bg-blue-600 transition-none"
                  :style="{ width: `${progressPct}%`, transition: paused ? 'none' : 'width linear' }"
                  :class="paused ? '' : 'duration-[4000ms]'" />
              </div>
            </div>

            <!-- Dot navigation -->
            <div class="flex justify-center gap-1.5">
              <button v-for="(_, i) in recent" :key="i"
                @click="goSlide(i)"
                :class="['rounded-full transition-all duration-300',
                  i === sliderIndex ? 'bg-blue-500 w-6 h-2' : 'bg-gray-700 hover:bg-gray-500 w-2 h-2']" />
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Stats strip -->
    <div class="bg-white border-b-2 border-gray-100">
      <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-3 divide-x-2 divide-gray-100">
          <div class="py-5 px-4 text-center">
            <div class="text-3xl font-black text-gray-900 tracking-tight">{{ totalAvailable }}</div>
            <div class="text-xs text-gray-500 mt-1 font-bold uppercase tracking-wider">{{ locale === 'ja' ? '在庫台数' : 'Cars in Stock' }}</div>
          </div>
          <div class="py-5 px-4 text-center">
            <div class="text-2xl font-black text-gray-900">{{ locale === 'ja' ? '全車' : 'All Cars' }}</div>
            <div class="text-xs text-gray-500 mt-1 font-bold uppercase tracking-wider">{{ locale === 'ja' ? '品質チェック済み' : 'Quality Checked' }}</div>
          </div>
          <div class="py-5 px-4 text-center">
            <div class="text-2xl font-black text-gray-900">{{ locale === 'ja' ? '即日' : 'Same Day' }}</div>
            <div class="text-xs text-gray-500 mt-1 font-bold uppercase tracking-wider">{{ locale === 'ja' ? 'お問い合わせ対応' : 'Response' }}</div>
          </div>
        </div>
      </div>
    </div>

    <!-- メーカーから探す -->
    <section class="bg-white py-12 border-b border-gray-100">
      <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-end justify-between mb-6">
          <div>
            <p class="text-xs font-black text-blue-600 uppercase tracking-[0.2em] mb-1">MAKER</p>
            <h2 class="text-2xl font-black text-gray-900 tracking-tight">{{ locale === 'ja' ? 'メーカーから探す' : 'Search by Make' }}</h2>
          </div>
          <Link :href="`/${locale}/cars`" class="text-sm font-bold text-blue-700 hover:text-blue-900">
            {{ locale === 'ja' ? 'すべての在庫 →' : 'All inventory →' }}
          </Link>
        </div>
        <div class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-6 gap-3">
          <Link
            v-for="make in makes"
            :key="make.value"
            :href="`/${locale}/cars?make=${encodeURIComponent(make.value)}`"
            class="group flex flex-col items-center bg-gray-50 border-2 border-gray-200 rounded-2xl p-4 hover:border-blue-500 hover:bg-white hover:shadow-md transition-all">
            <CatalogIcon kind="make" :name="make.value" class="mb-1.5" />
            <span class="text-sm font-black text-gray-800 group-hover:text-blue-700 text-center leading-tight">{{ locale === 'ja' ? make.label : make.value }}</span>
            <span class="text-xs text-gray-400 mt-1 font-semibold">{{ make.count }}{{ locale === 'ja' ? '台' : '' }}</span>
          </Link>
        </div>
      </div>
    </section>

    <!-- ボディタイプから検索 -->
    <section class="bg-gray-50 py-12 border-b border-gray-100">
      <div class="max-w-7xl mx-auto px-4">
        <div class="mb-6">
          <p class="text-xs font-black text-blue-600 uppercase tracking-[0.2em] mb-1">BODY TYPE</p>
          <h2 class="text-2xl font-black text-gray-900 tracking-tight">{{ locale === 'ja' ? 'ボディタイプから検索' : 'Search by Body Type' }}</h2>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
          <Link
            v-for="body in bodyTypes"
            :key="body.value"
            :href="`/${locale}/cars?body_type=${encodeURIComponent(body.value)}`"
            class="group flex items-center gap-3 bg-white border-2 border-gray-200 rounded-2xl px-4 py-4 hover:border-blue-500 hover:shadow-md transition-all">
            <CatalogIcon kind="body" :name="body.value" />
            <span>
              <span class="block text-sm font-black text-gray-800 group-hover:text-blue-700 leading-tight">{{ locale === 'ja' ? body.label : body.value }}</span>
              <span class="block text-xs text-gray-400 font-semibold mt-0.5">{{ body.count }}{{ locale === 'ja' ? '台' : '' }}</span>
            </span>
          </Link>
        </div>
      </div>
    </section>

    <!-- あなたにおすすめの中古車[PR] -->
    <section class="max-w-7xl mx-auto px-4 py-14">
      <div class="flex items-end justify-between mb-8">
        <div>
          <p class="text-xs font-black text-rose-500 uppercase tracking-[0.2em] mb-1">RECOMMENDED</p>
          <h2 class="text-2xl font-black text-gray-900 tracking-tight">
            {{ locale === 'ja' ? 'あなたにおすすめの中古車' : 'Recommended Used Cars' }}
            <span class="ml-2 align-middle text-[11px] font-black text-rose-600 border border-rose-200 bg-rose-50 px-1.5 py-0.5 rounded">PR</span>
          </h2>
          <p class="text-sm text-gray-500 mt-1 font-medium">{{ locale === 'ja' ? '店長おすすめの一台です' : 'Hand-picked by the shop' }}</p>
        </div>
      </div>
      <div v-if="featured.length" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <CarCard v-for="car in featured" :key="car.id" :car="car" :locale="locale" />
      </div>
      <div v-else class="text-center py-16 text-gray-400 text-sm border-2 border-dashed border-gray-200 rounded-2xl font-medium">
        {{ locale === 'ja' ? '現在おすすめ車両を準備中です。' : 'Recommendations coming soon.' }}
      </div>
    </section>

    <!-- 新着中古車両 -->
    <section class="max-w-7xl mx-auto px-4 py-14">
      <div class="flex items-end justify-between mb-8">
        <div>
          <p class="text-xs font-black text-blue-600 uppercase tracking-[0.2em] mb-1">NEW ARRIVAL</p>
          <h2 class="text-2xl font-black text-gray-900 tracking-tight">{{ locale === 'ja' ? '新着中古車両' : 'New Arrival Used Cars' }}</h2>
          <p class="text-sm text-gray-500 mt-1 font-medium">{{ locale === 'ja' ? '最新の入庫車両をご紹介します' : 'Our latest additions' }}</p>
        </div>
        <Link :href="`/${locale}/cars?sort=newest`"
          class="text-sm font-bold text-blue-700 hover:text-blue-900 transition-colors hidden sm:flex items-center gap-1 border border-blue-200 hover:border-blue-400 px-4 py-2 rounded-lg bg-blue-50 hover:bg-blue-100">
          {{ locale === 'ja' ? '新着一覧 →' : 'All New →' }}
        </Link>
      </div>

      <div v-if="recent.length" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <CarCard v-for="car in recent" :key="car.id" :car="car" :locale="locale" />
      </div>
      <div v-else class="text-center py-16 text-gray-400 text-sm border-2 border-dashed border-gray-200 rounded-2xl font-medium">
        {{ locale === 'ja' ? '現在在庫を準備中です。' : 'Inventory coming soon.' }}
      </div>

      <div class="mt-8 sm:hidden">
        <Link :href="`/${locale}/cars?sort=newest`"
          class="flex items-center justify-center gap-2 w-full text-center border-2 border-blue-700 text-blue-700 hover:bg-blue-700 hover:text-white font-black py-3.5 rounded-xl text-sm transition-colors">
          {{ locale === 'ja' ? '新着一覧を見る →' : 'View All New →' }}
        </Link>
      </div>
    </section>

    <!-- Popular Cars (most inquired) -->
    <section class="bg-gray-50 py-14 border-t border-b border-gray-100">
      <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-end justify-between mb-8">
          <div>
            <p class="text-xs font-black text-orange-500 uppercase tracking-[0.2em] mb-1">RANKING</p>
            <h2 class="text-2xl font-black text-gray-900 tracking-tight">{{ locale === 'ja' ? '人気中古車ランキング' : 'Popular Used Car Ranking' }}</h2>
            <p class="text-sm text-gray-500 mt-1 font-medium">{{ locale === 'ja' ? '多くのお客様が注目している車両です' : 'Most viewed and inquired cars' }}</p>
          </div>
          <Link :href="`/${locale}/cars?sort=newest`"
            class="text-sm font-bold text-orange-600 hover:text-orange-800 transition-colors hidden sm:flex items-center gap-1 border border-orange-200 hover:border-orange-400 px-4 py-2 rounded-lg bg-orange-50 hover:bg-orange-100">
            {{ locale === 'ja' ? '在庫一覧 →' : 'View All →' }}
          </Link>
        </div>

        <div v-if="popular.length" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <div v-for="(car, idx) in popular" :key="car.id" class="relative">
            <!-- Rank badge -->
            <div v-if="idx < 3" class="absolute -top-2 -left-2 z-20">
              <span :class="['w-8 h-8 rounded-full flex items-center justify-center text-xs font-black shadow-md',
                idx === 0 ? 'bg-yellow-400 text-yellow-900' :
                idx === 1 ? 'bg-gray-300 text-gray-700' :
                            'bg-orange-400 text-white']">
                {{ idx + 1 }}
              </span>
            </div>
            <CarCard :car="car" :locale="locale" />
          </div>
        </div>
        <div v-else class="text-center py-16 text-gray-400 text-sm border-2 border-dashed border-gray-200 rounded-2xl font-medium">
          {{ locale === 'ja' ? '現在在庫を準備中です。' : 'Inventory coming soon.' }}
        </div>
      </div>
    </section>

    <!-- Recently Sold (social proof) -->
    <section v-if="recentlySold.length" class="max-w-7xl mx-auto px-4 py-14">
      <div class="flex items-end justify-between mb-8">
        <div>
          <p class="text-xs font-black text-green-600 uppercase tracking-[0.2em] mb-1">✅ SOLD</p>
          <h2 class="text-2xl font-black text-gray-900 tracking-tight">{{ locale === 'ja' ? '最近の成約車両' : 'Recently Sold' }}</h2>
          <p class="text-sm text-gray-500 mt-1 font-medium">{{ locale === 'ja' ? '多くのお客様にご成約いただいた車両の一例です' : 'Recently purchased by our happy customers' }}</p>
        </div>
      </div>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div v-for="car in recentlySold" :key="car.id"
          class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm relative">
          <div class="relative bg-gray-100" style="aspect-ratio:4/3">
            <img v-if="car.photos && car.photos.length"
              :src="mediaUrl(car.photos[0])" :alt="`${car.make} ${car.model}`"
              class="w-full h-full object-cover" />
            <div v-else class="w-full h-full bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 6H8l-3 6h14l-1-3.5M17 6l2 6" />
              </svg>
            </div>
            <SoldWatermark />
          </div>
          <div class="p-3">
            <div class="font-black text-gray-800 text-sm truncate">{{ makeLabel(car.make, locale) }} {{ car.model }}</div>
            <div class="text-xs text-gray-500 font-medium mt-0.5">{{ car.year }}年式 &nbsp;·&nbsp; {{ car.mileage.toLocaleString() }}km</div>
          </div>
        </div>
      </div>
    </section>

    <!-- Why us -->
    <section class="bg-gray-950 py-16">
      <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-10">
          <p class="text-xs font-black text-blue-400 uppercase tracking-[0.2em] mb-2">WHY CHOOSE US</p>
          <h2 class="text-2xl font-black text-white tracking-tight">{{ locale === 'ja' ? 'バクリモーターが選ばれる理由' : 'Why Choose Bakuri Motor' }}</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
          <div v-for="item in whyUs" :key="item.title" class="bg-gray-900 border border-gray-800 rounded-2xl p-6">
            <div class="text-3xl mb-4">{{ item.icon }}</div>
            <h3 class="font-black text-white text-base mb-2 tracking-tight">{{ item.title }}</h3>
            <p class="text-sm text-gray-400 leading-relaxed font-medium">{{ item.desc }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Recently Viewed (from localStorage) -->
    <section v-if="localRecentlyViewed.length" class="max-w-7xl mx-auto px-4 py-14 border-t border-gray-100">
      <div class="flex items-end justify-between mb-8">
        <div>
          <p class="text-xs font-black text-gray-500 uppercase tracking-[0.2em] mb-1">🕒 HISTORY</p>
          <h2 class="text-2xl font-black text-gray-900 tracking-tight">{{ locale === 'ja' ? '最近見た車両' : 'Recently Viewed' }}</h2>
        </div>
      </div>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <CarCard v-for="car in localRecentlyViewed" :key="car.id" :car="car" :locale="locale" />
      </div>
    </section>

    <!-- Contact CTA -->
    <section v-if="$page.props.line_id || $page.props.phone" class="max-w-7xl mx-auto px-4 py-14">
      <div class="bg-blue-700 rounded-2xl p-8 md:p-10 flex flex-col md:flex-row md:items-center justify-between gap-8">
        <div>
          <p class="text-blue-200 text-xs font-black uppercase tracking-[0.2em] mb-1">CONTACT</p>
          <h2 class="text-2xl font-black text-white mb-2 tracking-tight">
            {{ locale === 'ja' ? 'ご質問・お見積もりはお気軽に' : 'Questions? Get in touch.' }}
          </h2>
          <p class="text-blue-200 text-sm font-medium">
            {{ locale === 'ja' ? 'お電話・LINEにてお気軽にご相談ください。' : 'Call us or message on LINE anytime.' }}
          </p>
        </div>
        <div class="flex flex-wrap gap-3 shrink-0">
          <a v-if="$page.props.phone" :href="`tel:${$page.props.phone}`"
            class="bg-white text-blue-700 hover:bg-blue-50 font-black px-6 py-3.5 rounded-xl text-sm transition-colors flex items-center gap-2 shadow-sm">
            📞 {{ $page.props.phone }}
          </a>
          <a v-if="$page.props.line_id" :href="`https://line.me/ti/p/~${$page.props.line_id}`" target="_blank"
            class="bg-green-500 hover:bg-green-600 text-white font-black px-6 py-3.5 rounded-xl text-sm transition-colors flex items-center gap-2 shadow-sm">
            LINE {{ locale === 'ja' ? 'で話す' : 'Chat' }}
          </a>
        </div>
      </div>
    </section>
  </AppLayout>
</template>

<script setup>
import { reactive, ref, computed, onMounted, onUnmounted } from 'vue'
import { Link, usePage, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import CarCard from '@/Components/CarCard.vue'
import SoldWatermark from '@/Components/SoldWatermark.vue'
import { makeLabel } from '@/labels'
import { mediaUrl } from '@/media'
import CatalogIcon from '@/Components/CatalogIcon.vue'

const page = usePage()
const locale = computed(() => page.props.locale ?? 'ja')

// Recently viewed from localStorage (populated by car detail pages)
const localRecentlyViewed = ref([])
onMounted(() => {
  try {
    localRecentlyViewed.value = JSON.parse(localStorage.getItem('bakuri_recently_viewed') ?? '[]').slice(0, 4)
  } catch {}
})

// Hero slider
const sliderIndex = ref(0)
const paused      = ref(false)
const progressPct = ref(0)
let   sliderTimer   = null
let   touchStartX  = 0
let   progressTimer = null

function startProgress() {
  progressPct.value = 0
  setTimeout(() => { progressPct.value = 100 }, 50)
}

function sliderNext() {
  if (!props.recent?.length) return
  sliderIndex.value = (sliderIndex.value + 1) % props.recent.length
  restartTimer()
}
function sliderPrev() {
  if (!props.recent?.length) return
  sliderIndex.value = (sliderIndex.value - 1 + props.recent.length) % props.recent.length
  restartTimer()
}
function goSlide(i) {
  sliderIndex.value = i
  restartTimer()
}
function restartTimer() {
  if (sliderTimer) clearInterval(sliderTimer)
  startProgress()
  if (!paused.value) {
    sliderTimer = setInterval(() => {
      sliderIndex.value = (sliderIndex.value + 1) % (props.recent?.length ?? 1)
      startProgress()
    }, 4000)
  }
}
function pauseSlider()  { paused.value = true;  if (sliderTimer) clearInterval(sliderTimer) }

function onTouchStart(event) {
  touchStartX = event.changedTouches[0]?.clientX ?? 0
  pauseSlider()
}

function onTouchEnd(event) {
  const endX = event.changedTouches[0]?.clientX ?? touchStartX
  const delta = endX - touchStartX
  if (delta <= -40) sliderNext()
  else if (delta >= 40) sliderPrev()
  resumeSlider()
}
function resumeSlider() { paused.value = false;  restartTimer() }

function fuelLabel(type) {
  const map = locale.value === 'ja'
    ? { gasoline: 'ガソリン', hybrid: 'ハイブリッド', ev: 'EV', diesel: 'ディーゼル', other: 'その他' }
    : { gasoline: 'Gasoline', hybrid: 'Hybrid', ev: 'EV', diesel: 'Diesel', other: 'Other' }
  return map[type] ?? type
}

onMounted(() => {
  if (props.recent?.length) restartTimer()
})
onUnmounted(() => { if (sliderTimer) clearInterval(sliderTimer) })

const props = defineProps({
  featured:         { type: Array, default: () => [] },
  recent:           { type: Array, default: () => [] },
  popular:          { type: Array, default: () => [] },
  recentlySold:     { type: Array, default: () => [] },
  totalAvailable:   { type: Number, default: 0 },
  makes:            { type: Array, default: () => [] },
  bodyTypes:        { type: Array, default: () => [] },
  heroHeadlineJa:   { type: String, default: '信頼と実績の中古車専門店' },
  heroHeadlineEn:   { type: String, default: 'Your Trusted Used Car Dealer' },
})

// Year options: current year down to 2000
const currentYear = new Date().getFullYear()
const yearOptions = Array.from({ length: currentYear - 1999 }, (_, i) => currentYear - i)

const search = reactive({
  make: '', body_type: '', price_max: '',
  year_min: '', year_max: '', mileage_max: '',
  fuel_type: '', transmission: '',
})

function doSearch() {
  const params = {}
  if (search.make)         params.make         = search.make
  if (search.body_type)    params.body_type    = search.body_type
  if (search.price_max)    params.price_max    = search.price_max
  if (search.year_min)     params.year_min     = search.year_min
  if (search.year_max)     params.year_max     = search.year_max
  if (search.mileage_max)  params.mileage_max  = search.mileage_max
  if (search.fuel_type)    params.fuel_type    = search.fuel_type
  if (search.transmission) params.transmission = search.transmission
  router.get(`/${locale.value}/cars`, params)
}

const whyUs = computed(() => locale.value === 'ja' ? [
  { icon: '🔎', title: '厳選した車両のみ掲載', desc: 'スタッフが一台ずつ確認し、品質基準を満たした車両のみを在庫として掲載しています。' },
  { icon: '💴', title: '明確・正直な価格設定', desc: '隠れた費用は一切なし。諸費用まで事前にご説明し、納得してからご購入いただけます。' },
  { icon: '🤝', title: '購入後もサポート', desc: 'ご納車後もお気軽にご相談ください。長くお付き合いできるお店を目指しています。' },
] : [
  { icon: '🔎', title: 'Hand-Picked Inventory', desc: 'Every vehicle is personally inspected by our staff before listing.' },
  { icon: '💴', title: 'Honest Pricing', desc: 'No surprises. We walk you through every cost before you commit.' },
  { icon: '🤝', title: 'Support After Purchase', desc: "We're here even after the sale. Feel free to reach out anytime." },
])
</script>

