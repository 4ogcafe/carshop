<template>
  <AppLayout>
    <!-- Hero: Stock List showcase -->
    <section
      class="relative isolate grid w-full grid-cols-1 overflow-hidden bg-[rgba(2,48,128,1)] lg:flex lg:min-h-[max(calc(100svh-5rem),760px)] lg:flex-col xl:min-h-[max(calc(100svh-5rem),820px)]"
    >
      <img
        v-if="hasHeroBg"
        :src="heroBackgroundUrl"
        alt=""
        draggable="false"
        class="pointer-events-none col-start-1 row-start-1 z-0 block h-auto w-full min-w-0 max-w-full self-start object-contain object-top select-none lg:absolute lg:inset-0 lg:h-full lg:self-auto lg:object-cover lg:object-center"
        @error="heroBgFailed = true"
      />

      <div class="relative z-10 col-start-1 row-start-1 flex w-full max-w-[1480px] flex-1 flex-col mx-auto px-4 sm:px-6 lg:px-8 pt-6 sm:pt-8 lg:pt-10 pb-[50px]">
        <!-- Top corners: Left brand image (below navbar logo) + Right dynamic corner image -->
        <div class="flex items-center justify-between gap-3 mb-4 lg:mb-0">
          <div class="min-w-0 lg:absolute lg:top-6 lg:left-4">
            <img
              :src="heroBrandLogoUrl"
              alt="Bakuri Motor - Used Cars in Japan"
              @error="heroBrandLogoFailed = true"
              class="max-h-12 sm:max-h-16 md:max-h-20 lg:max-h-24 w-auto object-contain [filter:drop-shadow(0_0_6px_rgba(255,255,255,0.95))_drop-shadow(0_2px_12px_rgba(255,255,255,0.75))]"
            />
          </div>

          <div
            v-if="heroCornerUrl && !heroCornerFailed"
            class="min-w-0 lg:absolute lg:top-6 lg:right-4"
          >
            <img
              :src="heroCornerUrl"
              :alt="locale === 'ja' ? 'バクリモーター' : 'Bakuri Motor'"
              @error="heroCornerFailed = true"
              class="max-h-12 sm:max-h-16 md:max-h-20 lg:max-h-24 w-auto object-contain drop-shadow-md"
            />
          </div>
        </div>

        <!-- Shifted-down hero content: headline, slider & CTA -->
        <div class="pt-4 sm:pt-6 md:pt-8 lg:mt-auto lg:pt-48 xl:pt-56">
          <!-- Centered headline & subtitle -->
          <div class="text-center max-w-5xl mx-auto lg:px-52">
            <div
              :class="[
                'inline-block max-w-full',
                hasHeroBg
                  ? 'px-8 sm:px-14 py-3 sm:py-4 [background:radial-gradient(ellipse_at_center,rgba(255,255,255,0.92)_0%,rgba(255,255,255,0.68)_42%,rgba(255,255,255,0)_74%)]'
                  : '',
              ]"
            >
              <h1
                :class="[
                  'text-2xl sm:text-3xl md:text-4xl font-black tracking-tight leading-snug text-balance',
                  hasHeroBg
                    ? 'text-[#0b1f4d] [text-shadow:0_0_18px_rgba(255,255,255,1),0_0_8px_rgba(255,255,255,1),0_1px_2px_rgba(255,255,255,1)]'
                    : 'text-white',
                ]"
              >
                {{ locale === 'ja' ? heroHeadlineJa : heroHeadlineEn }}
              </h1>
              <p
                :class="[
                  'text-sm sm:text-base font-bold mt-2 text-balance',
                  hasHeroBg
                    ? 'text-slate-900 [text-shadow:0_0_14px_rgba(255,255,255,1),0_0_6px_rgba(255,255,255,1)]'
                    : 'text-blue-100',
                ]"
              >
                {{ locale === 'ja' ? heroSubtitleJa : heroSubtitleEn }}
              </p>
            </div>
          </div>

        <!-- Dynamic newly listed cars slider -->
        <div
          v-if="heroCars.length"
          class="mt-8 sm:mt-10 relative"
          @mouseenter="pauseHeroSlider"
          @mouseleave="resumeHeroSlider"
          @touchstart.passive="onHeroTouchStart"
          @touchend="onHeroTouchEnd"
        >
          <!-- Prev / Next arrows -->
          <button
            v-if="heroMaxIndex > 0"
            type="button"
            @click="heroPrev"
            :aria-label="locale === 'ja' ? '前の車両' : 'Previous car'"
            class="absolute left-0 sm:-left-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/95 hover:bg-blue-700 text-slate-800 hover:text-white shadow-lg border border-slate-200/80 flex items-center justify-center transition-colors cursor-pointer"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
          </button>
          <button
            v-if="heroMaxIndex > 0"
            type="button"
            @click="heroNext"
            :aria-label="locale === 'ja' ? '次の車両' : 'Next car'"
            class="absolute right-0 sm:-right-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/95 hover:bg-blue-700 text-slate-800 hover:text-white shadow-lg border border-slate-200/80 flex items-center justify-center transition-colors cursor-pointer"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
          </button>

          <!-- Slider viewport -->
          <div class="overflow-hidden -mx-2 sm:-mx-2.5">
            <div
              class="flex transition-transform duration-500 ease-out will-change-transform"
              :style="{ transform: `translateX(-${heroSlideIndex * (100 / heroVisibleCount)}%)` }"
            >
              <div
                v-for="car in heroCars"
                :key="car.id"
                class="w-full sm:w-1/2 lg:w-1/3 shrink-0 grow-0 px-2.5 sm:px-3"
              >
                <Link
                  :href="`/${locale}/cars/${car.id}`"
                  class="group bg-white rounded-xl overflow-hidden shadow-xl hover:shadow-2xl hover:-translate-y-0.5 transition-all duration-200 flex flex-col border border-white/80"
                >
                  <div class="relative h-52 sm:h-56 lg:h-60 w-full overflow-hidden bg-gray-100">
                    <img
                      v-if="car.photos && car.photos.length"
                      :src="mediaUrl(car.photos[0])"
                      :alt="`${makeLabel(car.make, locale)} ${car.model}`"
                      class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300"
                    />
                    <div
                      v-else
                      class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200 flex flex-col items-center justify-center gap-1.5"
                    >
                      <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.25">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 6H8l-3 6h14l-1-3.5" />
                      </svg>
                      <span class="text-gray-500 text-xs font-medium">{{ locale === 'ja' ? '写真準備中' : 'Photo coming soon' }}</span>
                    </div>
                    <span class="absolute top-2 left-2 bg-blue-600 text-white text-[11px] font-black px-2 py-0.5 rounded shadow">
                      NEW
                    </span>
                    <SoldWatermark v-if="car.status === 'sold'" />
                  </div>

                  <div class="px-3 py-2">
                    <h2 class="text-gray-900 text-sm sm:text-base font-extrabold leading-tight line-clamp-1 group-hover:text-blue-700 transition-colors">
                      {{ makeLabel(car.make, locale) }} {{ car.model }}
                    </h2>
                    <div class="flex items-baseline justify-between gap-2 mt-1">
                      <p class="text-gray-500 text-xs font-medium truncate">
                        {{ car.year }}{{ locale === 'ja' ? '年' : '' }} • {{ car.mileage.toLocaleString() }} km
                      </p>
                      <div class="text-red-600 text-lg sm:text-xl font-black tracking-tight leading-none shrink-0">
                        ¥{{ car.price.toLocaleString() }}
                      </div>
                    </div>
                  </div>
                </Link>
              </div>
            </div>
          </div>

          <!-- Dot indicators -->
          <div v-if="heroMaxIndex > 0" class="mt-4 flex justify-center gap-1.5">
            <button
              v-for="idx in heroMaxIndex + 1"
              :key="idx"
              type="button"
              @click="goHeroSlide(idx - 1)"
              :aria-label="`Slide ${idx}`"
              :class="[
                'h-2 rounded-full transition-all duration-300 cursor-pointer',
                heroSlideIndex === idx - 1
                  ? 'w-6 bg-blue-700 shadow-sm'
                  : 'w-2 bg-white/80 hover:bg-white shadow-sm',
              ]"
            />
          </div>
        </div>

        <!-- Centered CTA button -->
        <div class="mt-6 sm:mt-8 flex justify-center">
          <Link
            :href="`/${locale}/cars`"
            class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white font-extrabold px-8 py-3 rounded-full text-sm sm:text-base shadow-lg hover:shadow-xl transition-all"
          >
            <span>{{ locale === 'ja' ? '在庫車両をもっと見る' : 'View More Cars' }}</span>
            <span aria-hidden="true">→</span>
          </Link>
        </div>
        </div>
      </div>
    </section>

    <!-- Quick Search -->
    <section class="bg-gradient-to-b from-slate-50 to-white border-b border-slate-200/70 py-8 sm:py-10">
      <div class="max-w-7xl mx-auto px-4">
        <div class="w-full bg-white rounded-2xl p-5 sm:p-7 shadow-[0_8px_30px_rgb(15,23,42,0.07)] border border-slate-200/80">
          <!-- Header -->
          <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <div class="flex items-center gap-2.5">
              <span class="w-9 h-9 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
              </span>
              <div>
                <h2 class="text-base sm:text-lg font-black text-slate-900 leading-tight">
                  {{ locale === 'ja' ? '理想の1台をかんたん検索' : 'Find Your Next Car' }}
                </h2>
                <p class="text-xs text-slate-500 font-medium mt-0.5">
                  {{ locale === 'ja' ? 'メーカー・タイプ・ご予算からすぐに探せます' : 'Filter by make, body type, or budget in seconds' }}
                </p>
              </div>
            </div>

            <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 border border-blue-100 rounded-full px-3.5 py-1 text-xs font-extrabold">
              <span class="w-2 h-2 rounded-full bg-blue-600" />
              {{ locale === 'ja' ? `現在 ${totalAvailable} 台掲載中` : `${totalAvailable} cars in stock` }}
            </span>
          </div>

          <!-- Primary Search Row -->
          <form @submit.prevent="doSearch" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">
            <!-- Make -->
            <div class="lg:col-span-3">
              <label class="block text-xs font-bold text-slate-600 mb-1.5">
                {{ locale === 'ja' ? 'メーカー' : 'Make' }}
              </label>
              <div class="relative">
                <select
                  v-model="search.make"
                  class="w-full appearance-none bg-slate-50 hover:bg-slate-100/80 focus:bg-white border border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/15 rounded-xl pl-3.5 pr-9 py-3 text-sm font-semibold text-slate-900 focus:outline-none transition-all cursor-pointer"
                >
                  <option value="">{{ locale === 'ja' ? 'すべてのメーカー' : 'All Makes' }}</option>
                  <option v-for="m in makes" :key="m.value" :value="m.value">
                    {{ locale === 'ja' ? m.label : m.value }} ({{ m.count }})
                  </option>
                </select>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400 pointer-events-none absolute right-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
              </div>
            </div>

            <!-- Body Type -->
            <div class="lg:col-span-3">
              <label class="block text-xs font-bold text-slate-600 mb-1.5">
                {{ locale === 'ja' ? 'ボディタイプ' : 'Body Type' }}
              </label>
              <div class="relative">
                <select
                  v-model="search.body_type"
                  class="w-full appearance-none bg-slate-50 hover:bg-slate-100/80 focus:bg-white border border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/15 rounded-xl pl-3.5 pr-9 py-3 text-sm font-semibold text-slate-900 focus:outline-none transition-all cursor-pointer"
                >
                  <option value="">{{ locale === 'ja' ? 'すべてのタイプ' : 'All Types' }}</option>
                  <option v-for="b in bodyTypes" :key="b.value" :value="b.value">
                    {{ locale === 'ja' ? b.label : b.value }} ({{ b.count }})
                  </option>
                </select>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400 pointer-events-none absolute right-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
              </div>
            </div>

            <!-- Max Budget -->
            <div class="lg:col-span-3">
              <label class="block text-xs font-bold text-slate-600 mb-1.5">
                {{ locale === 'ja' ? 'ご予算上限' : 'Max Budget' }}
              </label>
              <div class="relative">
                <select
                  v-model="search.price_max"
                  class="w-full appearance-none bg-slate-50 hover:bg-slate-100/80 focus:bg-white border border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/15 rounded-xl pl-3.5 pr-9 py-3 text-sm font-semibold text-slate-900 focus:outline-none transition-all cursor-pointer"
                >
                  <option value="">{{ locale === 'ja' ? '上限なし' : 'Any Budget' }}</option>
                  <option value="500000">{{ locale === 'ja' ? '50万円以下' : 'Under ¥500K' }}</option>
                  <option value="1000000">{{ locale === 'ja' ? '100万円以下' : 'Under ¥1M' }}</option>
                  <option value="1500000">{{ locale === 'ja' ? '150万円以下' : 'Under ¥1.5M' }}</option>
                  <option value="2000000">{{ locale === 'ja' ? '200万円以下' : 'Under ¥2M' }}</option>
                  <option value="3000000">{{ locale === 'ja' ? '300万円以下' : 'Under ¥3M' }}</option>
                  <option value="5000000">{{ locale === 'ja' ? '500万円以下' : 'Under ¥5M' }}</option>
                </select>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400 pointer-events-none absolute right-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
              </div>
            </div>

            <!-- Submit CTA -->
            <div class="lg:col-span-3">
              <button
                type="submit"
                class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-black py-3 px-5 rounded-xl text-sm shadow-md shadow-blue-600/20 hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer"
              >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <span>{{ locale === 'ja' ? 'この条件で検索' : 'Search Cars' }}</span>
              </button>
            </div>
          </form>

          <!-- Popular Quick Chips + More Filters Toggle -->
          <div class="mt-4 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
              <span class="text-xs font-bold text-slate-400 mr-1">
                {{ locale === 'ja' ? '人気の条件:' : 'Quick pick:' }}
              </span>
              <button
                v-for="chip in quickSearchChips"
                :key="chip.label"
                type="button"
                @click="quickSearch(chip.params)"
                class="px-3 py-1.5 rounded-full text-xs font-bold bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-transparent hover:border-blue-200 transition-colors cursor-pointer"
              >
                {{ chip.label }}
              </button>
            </div>

            <div class="flex items-center gap-3">
              <button
                v-if="activeFilterCount > 0"
                type="button"
                @click="resetSearch"
                class="text-xs font-bold text-slate-500 hover:text-slate-800 transition-colors cursor-pointer"
              >
                {{ locale === 'ja' ? '条件をクリア' : 'Reset' }}
              </button>
              <button
                type="button"
                @click="showAdvancedSearch = !showAdvancedSearch"
                class="inline-flex items-center gap-1.5 text-xs font-extrabold text-blue-700 hover:text-blue-900 bg-blue-50/80 hover:bg-blue-100/80 px-3.5 py-1.5 rounded-full transition-colors cursor-pointer"
              >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                <span>{{ locale === 'ja' ? '詳細条件' : 'More Filters' }}</span>
                <span
                  v-if="advancedFilterCount > 0"
                  class="bg-blue-700 text-white text-[10px] font-black rounded-full w-4 h-4 inline-flex items-center justify-center"
                >
                  {{ advancedFilterCount }}
                </span>
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  :class="['w-3.5 h-3.5 transition-transform duration-200', showAdvancedSearch ? 'rotate-180' : '']"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                  stroke-width="2.5"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
            </div>
          </div>

          <!-- Expandable Advanced Filters -->
          <div
            v-if="showAdvancedSearch"
            class="mt-4 pt-5 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5 items-end"
          >
            <!-- Keyword -->
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1.5">
                {{ locale === 'ja' ? 'キーワード' : 'Keyword' }}
              </label>
              <input
                v-model="search.keyword"
                type="text"
                @keyup.enter="doSearch"
                :placeholder="locale === 'ja' ? '例: N-BOX, プリウス' : 'e.g. N-BOX, Prius'"
                class="w-full bg-slate-50 focus:bg-white border border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/15 rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-900 placeholder:text-slate-400 focus:outline-none transition-all"
              />
            </div>

            <!-- Year Range -->
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1.5">
                {{ locale === 'ja' ? '年式' : 'Year' }}
              </label>
              <div class="flex bg-slate-50 border border-slate-200 focus-within:border-blue-600 focus-within:bg-white focus-within:ring-2 focus-within:ring-blue-600/15 rounded-xl overflow-hidden transition-all">
                <select
                  v-model="search.year_min"
                  class="flex-1 bg-transparent px-2.5 py-2.5 text-sm font-semibold text-slate-900 focus:outline-none border-r border-slate-200 cursor-pointer"
                >
                  <option value="">{{ locale === 'ja' ? '指定なし' : 'From' }}</option>
                  <option v-for="y in yearOptions" :key="y" :value="y">{{ y }}{{ locale === 'ja' ? '年' : '' }}</option>
                </select>
                <select
                  v-model="search.year_max"
                  class="flex-1 bg-transparent px-2.5 py-2.5 text-sm font-semibold text-slate-900 focus:outline-none cursor-pointer"
                >
                  <option value="">{{ locale === 'ja' ? '指定なし' : 'To' }}</option>
                  <option v-for="y in yearOptions" :key="y" :value="y">{{ y }}{{ locale === 'ja' ? '年' : '' }}</option>
                </select>
              </div>
            </div>

            <!-- Mileage -->
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1.5">
                {{ locale === 'ja' ? '走行距離' : 'Max Mileage' }}
              </label>
              <div class="relative">
                <select
                  v-model="search.mileage_max"
                  class="w-full appearance-none bg-slate-50 hover:bg-slate-100/80 focus:bg-white border border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/15 rounded-xl pl-3.5 pr-9 py-2.5 text-sm font-semibold text-slate-900 focus:outline-none transition-all cursor-pointer"
                >
                  <option value="">{{ locale === 'ja' ? '指定なし' : 'Any' }}</option>
                  <option value="30000">{{ locale === 'ja' ? '3万km以下' : 'Under 30,000 km' }}</option>
                  <option value="50000">{{ locale === 'ja' ? '5万km以下' : 'Under 50,000 km' }}</option>
                  <option value="80000">{{ locale === 'ja' ? '8万km以下' : 'Under 80,000 km' }}</option>
                  <option value="100000">{{ locale === 'ja' ? '10万km以下' : 'Under 100,000 km' }}</option>
                  <option value="150000">{{ locale === 'ja' ? '15万km以下' : 'Under 150,000 km' }}</option>
                </select>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400 pointer-events-none absolute right-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
              </div>
            </div>

            <!-- Fuel Type -->
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1.5">
                {{ locale === 'ja' ? '燃料タイプ' : 'Fuel Type' }}
              </label>
              <div class="relative">
                <select
                  v-model="search.fuel_type"
                  class="w-full appearance-none bg-slate-50 hover:bg-slate-100/80 focus:bg-white border border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/15 rounded-xl pl-3.5 pr-9 py-2.5 text-sm font-semibold text-slate-900 focus:outline-none transition-all cursor-pointer"
                >
                  <option value="">{{ locale === 'ja' ? 'すべて' : 'All' }}</option>
                  <option value="gasoline">{{ locale === 'ja' ? 'ガソリン' : 'Gasoline' }}</option>
                  <option value="hybrid">{{ locale === 'ja' ? 'ハイブリッド' : 'Hybrid' }}</option>
                  <option value="ev">EV</option>
                  <option value="diesel">{{ locale === 'ja' ? 'ディーゼル' : 'Diesel' }}</option>
                </select>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400 pointer-events-none absolute right-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
              </div>
            </div>

            <!-- Transmission -->
            <div>
              <label class="block text-xs font-bold text-slate-600 mb-1.5">
                {{ locale === 'ja' ? 'ミッション' : 'Transmission' }}
              </label>
              <div class="grid grid-cols-3 gap-1 bg-slate-100 p-1 rounded-xl">
                <button
                  v-for="t in [{ val: '', label: locale === 'ja' ? '全て' : 'All' }, { val: 'at', label: 'AT' }, { val: 'mt', label: 'MT' }]"
                  :key="t.val"
                  type="button"
                  @click="search.transmission = t.val"
                  :class="[
                    'py-2 text-xs font-extrabold rounded-lg transition-all cursor-pointer',
                    search.transmission === t.val
                      ? 'bg-white text-blue-700 shadow-sm'
                      : 'text-slate-600 hover:text-slate-900',
                  ]"
                >
                  {{ t.label }}
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Stats strip -->
    <div class="bg-white border-b-2 border-gray-100">
      <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-3 divide-x-2 divide-gray-100">
          <div class="py-4 px-2 sm:py-5 sm:px-4 text-center">
            <div class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">{{ totalAvailable }}</div>
            <div class="text-[11px] sm:text-xs text-gray-500 mt-1 font-bold uppercase tracking-wider">{{ locale === 'ja' ? '在庫台数' : 'Cars in Stock' }}</div>
          </div>
          <div class="py-4 px-2 sm:py-5 sm:px-4 text-center">
            <div class="text-lg sm:text-2xl font-black text-gray-900">{{ locale === 'ja' ? '全車' : 'All Cars' }}</div>
            <div class="text-[11px] sm:text-xs text-gray-500 mt-1 font-bold uppercase tracking-wider">{{ locale === 'ja' ? '品質チェック済み' : 'Quality Checked' }}</div>
          </div>
          <div class="py-4 px-2 sm:py-5 sm:px-4 text-center">
            <div class="text-lg sm:text-2xl font-black text-gray-900">{{ locale === 'ja' ? '即日' : 'Same Day' }}</div>
            <div class="text-[11px] sm:text-xs text-gray-500 mt-1 font-bold uppercase tracking-wider">{{ locale === 'ja' ? 'お問い合わせ対応' : 'Response' }}</div>
          </div>
        </div>
      </div>
    </div>

    <!-- メーカーから探す -->
    <section class="bg-white py-10 sm:py-12 border-b border-gray-100">
      <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-wrap items-end justify-between gap-2 mb-6">
          <div>
            <p class="text-xs font-black text-blue-600 uppercase tracking-[0.2em] mb-1">MAKER</p>
            <h2 class="text-xl sm:text-2xl font-black text-gray-900 tracking-tight">{{ locale === 'ja' ? 'メーカーから探す' : 'Search by Make' }}</h2>
          </div>
          <Link :href="`/${locale}/cars`" class="text-sm font-bold text-blue-700 hover:text-blue-900">
            {{ locale === 'ja' ? 'すべての在庫 →' : 'All inventory →' }}
          </Link>
        </div>
        <div class="grid grid-cols-2 min-[380px]:grid-cols-3 sm:grid-cols-4 lg:grid-cols-6 gap-2.5 sm:gap-3">
          <Link
            v-for="make in makes"
            :key="make.value"
            :href="`/${locale}/cars?make=${encodeURIComponent(make.value)}`"
            class="group flex flex-col items-center bg-gray-50 border-2 border-gray-200 rounded-2xl p-3 sm:p-4 hover:border-blue-500 hover:bg-white hover:shadow-md transition-all min-w-0">
            <CatalogIcon kind="make" :name="make.value" class="mb-1.5" />
            <span class="text-xs sm:text-sm font-black text-gray-800 group-hover:text-blue-700 text-center leading-tight">{{ locale === 'ja' ? make.label : make.value }}</span>
            <span class="text-xs text-gray-400 mt-1 font-semibold">{{ make.count }}{{ locale === 'ja' ? '台' : '' }}</span>
          </Link>
        </div>
      </div>
    </section>

    <!-- ボディタイプから検索 -->
    <section class="bg-gray-50 py-10 sm:py-12 border-b border-gray-100">
      <div class="max-w-7xl mx-auto px-4">
        <div class="mb-6">
          <p class="text-xs font-black text-blue-600 uppercase tracking-[0.2em] mb-1">BODY TYPE</p>
          <h2 class="text-xl sm:text-2xl font-black text-gray-900 tracking-tight">{{ locale === 'ja' ? 'ボディタイプから検索' : 'Search by Body Type' }}</h2>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5 sm:gap-3">
          <Link
            v-for="body in bodyTypes"
            :key="body.value"
            :href="`/${locale}/cars?body_type=${encodeURIComponent(body.value)}`"
            class="group flex items-center gap-2.5 sm:gap-3 bg-white border-2 border-gray-200 rounded-2xl px-3 py-3 sm:px-4 sm:py-4 hover:border-blue-500 hover:shadow-md transition-all min-w-0">
            <CatalogIcon kind="body" :name="body.value" class="shrink-0" />
            <span class="min-w-0">
              <span class="block text-xs sm:text-sm font-black text-gray-800 group-hover:text-blue-700 leading-tight truncate">{{ locale === 'ja' ? body.label : body.value }}</span>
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
            <div v-if="idx < 3" class="absolute -top-2 left-2 sm:-left-2 z-20">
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
      <div class="grid grid-cols-1 min-[420px]:grid-cols-2 md:grid-cols-4 gap-4">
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
    <section class="bg-[rgba(2,48,128,1)] py-16">
      <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-10">
          <p class="text-xs font-black text-blue-200 uppercase tracking-[0.2em] mb-2">WHY CHOOSE US</p>
          <h2 class="text-2xl font-black text-white tracking-tight">{{ locale === 'ja' ? 'バクリモーターが選ばれる理由' : 'Why Choose Bakuri Motor' }}</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
          <div v-for="item in whyUs" :key="item.title" class="bg-white/10 border border-white/15 rounded-2xl p-6">
            <div class="text-3xl mb-4">{{ item.icon }}</div>
            <h3 class="font-black text-white text-base mb-2 tracking-tight">{{ item.title }}</h3>
            <p class="text-sm text-blue-100 leading-relaxed font-medium">{{ item.desc }}</p>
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
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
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
import { reactive, ref, computed, onMounted, onUnmounted, watch } from 'vue'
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

const props = defineProps({
  featured:            { type: Array, default: () => [] },
  recent:              { type: Array, default: () => [] },
  heroRecent:          { type: Array, default: () => [] },
  popular:             { type: Array, default: () => [] },
  recentlySold:        { type: Array, default: () => [] },
  totalAvailable:      { type: Number, default: 0 },
  makes:               { type: Array, default: () => [] },
  bodyTypes:           { type: Array, default: () => [] },
  heroHeadlineJa:      { type: String, default: '在庫車両一覧' },
  heroHeadlineEn:      { type: String, default: 'Our Stock List' },
  heroSubtitleJa:      { type: String, default: '厳選した優良中古車を豊富に取り揃えています。' },
  heroSubtitleEn:      { type: String, default: 'Choose from a wide range of quality used cars.' },
  heroBackgroundImage: { type: String, default: null },
  heroCornerImage:     { type: String, default: null },
  heroBrandLogo:       { type: String, default: null },
})

const heroBgFailed = ref(false)
const heroBrandLogoFailed = ref(false)
const heroCornerFailed = ref(false)

const heroBackgroundUrl = computed(() => (
  props.heroBackgroundImage ? mediaUrl(props.heroBackgroundImage) : ''
))

const hasHeroBg = computed(() => Boolean(heroBackgroundUrl.value) && !heroBgFailed.value)

watch(heroBackgroundUrl, () => {
  heroBgFailed.value = false
})

const heroCornerUrl = computed(() => (
  props.heroCornerImage ? mediaUrl(props.heroCornerImage) : ''
))

const heroBrandLogoUrl = computed(() => (
  props.heroBrandLogo && !heroBrandLogoFailed.value
    ? mediaUrl(props.heroBrandLogo)
    : '/images/hero-brand-logo.png?v=3'
))

const heroCars = computed(() => (
  props.heroRecent?.length ? props.heroRecent : (props.recent?.length ? props.recent : props.featured)
))

// Hero newly-listed slider
const heroSlideIndex = ref(0)
const heroVisibleCount = ref(3)
const heroPaused = ref(false)
let heroSliderTimer = null
let heroTouchStartX = 0

const heroMaxIndex = computed(() => Math.max(0, heroCars.value.length - heroVisibleCount.value))

function syncHeroVisibleCount() {
  if (typeof window === 'undefined') return
  const width = window.innerWidth
  heroVisibleCount.value = width >= 1024 ? 3 : width >= 640 ? 2 : 1
  if (heroSlideIndex.value > heroMaxIndex.value) {
    heroSlideIndex.value = heroMaxIndex.value
  }
}

function restartHeroTimer() {
  if (heroSliderTimer) clearInterval(heroSliderTimer)
  if (!heroPaused.value && heroMaxIndex.value > 0) {
    heroSliderTimer = setInterval(() => {
      heroSlideIndex.value = heroSlideIndex.value >= heroMaxIndex.value ? 0 : heroSlideIndex.value + 1
    }, 4000)
  }
}

function heroNext() {
  if (heroMaxIndex.value <= 0) return
  heroSlideIndex.value = heroSlideIndex.value >= heroMaxIndex.value ? 0 : heroSlideIndex.value + 1
  restartHeroTimer()
}

function heroPrev() {
  if (heroMaxIndex.value <= 0) return
  heroSlideIndex.value = heroSlideIndex.value <= 0 ? heroMaxIndex.value : heroSlideIndex.value - 1
  restartHeroTimer()
}

function goHeroSlide(idx) {
  heroSlideIndex.value = Math.min(Math.max(0, idx), heroMaxIndex.value)
  restartHeroTimer()
}

function pauseHeroSlider() {
  heroPaused.value = true
  if (heroSliderTimer) clearInterval(heroSliderTimer)
}

function resumeHeroSlider() {
  heroPaused.value = false
  restartHeroTimer()
}

function onHeroTouchStart(event) {
  heroTouchStartX = event.changedTouches[0]?.clientX ?? 0
  pauseHeroSlider()
}

function onHeroTouchEnd(event) {
  const endX = event.changedTouches[0]?.clientX ?? heroTouchStartX
  const delta = endX - heroTouchStartX
  if (delta <= -40) heroNext()
  else if (delta >= 40) heroPrev()
  resumeHeroSlider()
}

onMounted(() => {
  syncHeroVisibleCount()
  window.addEventListener('resize', syncHeroVisibleCount)
  restartHeroTimer()
})

onUnmounted(() => {
  if (heroSliderTimer) clearInterval(heroSliderTimer)
  if (typeof window !== 'undefined') {
    window.removeEventListener('resize', syncHeroVisibleCount)
  }
})

// Year options: current year down to 2000
const currentYear = new Date().getFullYear()
const yearOptions = Array.from({ length: currentYear - 1999 }, (_, i) => currentYear - i)

const showAdvancedSearch = ref(false)

const search = reactive({
  keyword: '',
  make: '',
  body_type: '',
  price_max: '',
  year_min: '',
  year_max: '',
  mileage_max: '',
  fuel_type: '',
  transmission: '',
})

const quickSearchChips = computed(() => (
  locale.value === 'ja'
    ? [
        { label: '50万円以下', params: { price_max: '500000' } },
        { label: '100万円以下', params: { price_max: '1000000' } },
        { label: '軽自動車', params: { body_type: 'Kei' } },
        { label: 'SUV', params: { body_type: 'SUV' } },
        { label: 'ハイブリッド', params: { fuel_type: 'hybrid' } },
      ]
    : [
        { label: 'Under ¥500K', params: { price_max: '500000' } },
        { label: 'Under ¥1M', params: { price_max: '1000000' } },
        { label: 'Kei Cars', params: { body_type: 'Kei' } },
        { label: 'SUV', params: { body_type: 'SUV' } },
        { label: 'Hybrid', params: { fuel_type: 'hybrid' } },
      ]
))

const advancedFilterCount = computed(() => (
  [search.keyword.trim(), search.year_min, search.year_max, search.mileage_max, search.fuel_type, search.transmission]
    .filter(Boolean).length
))

const activeFilterCount = computed(() => (
  [search.make, search.body_type, search.price_max].filter(Boolean).length + advancedFilterCount.value
))

function resetSearch() {
  search.keyword = ''
  search.make = ''
  search.body_type = ''
  search.price_max = ''
  search.year_min = ''
  search.year_max = ''
  search.mileage_max = ''
  search.fuel_type = ''
  search.transmission = ''
}

function quickSearch(params) {
  router.get(`/${locale.value}/cars`, params)
}

function doSearch() {
  const params = {}
  if (search.keyword.trim()) params.keyword      = search.keyword.trim()
  if (search.make)           params.make         = search.make
  if (search.body_type)      params.body_type    = search.body_type
  if (search.price_max)      params.price_max    = search.price_max
  if (search.year_min)       params.year_min     = search.year_min
  if (search.year_max)       params.year_max     = search.year_max
  if (search.mileage_max)    params.mileage_max  = search.mileage_max
  if (search.fuel_type)      params.fuel_type    = search.fuel_type
  if (search.transmission)   params.transmission = search.transmission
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

