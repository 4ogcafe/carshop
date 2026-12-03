<template>
  <AppLayout>
    <!-- Breadcrumb -->
    <div class="bg-gray-50 border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-gray-600 font-semibold">
        <Link :href="`/${locale}`" class="hover:text-blue-700 transition-colors shrink-0">{{ locale === 'ja' ? 'トップ' : 'Home' }}</Link>
        <span class="text-gray-300">›</span>
        <Link :href="`/${locale}/cars`" class="hover:text-blue-700 transition-colors shrink-0">{{ locale === 'ja' ? '在庫一覧' : 'Inventory' }}</Link>
        <span class="text-gray-300">›</span>
        <span class="text-gray-700 truncate max-w-full">{{ makeLabel(car.make, locale) }} {{ car.model }}</span>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-8">
      <!-- Main 2-col layout: content (left) + sticky sidebar (right) -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- LEFT: Photos + specs + description -->
        <div class="lg:col-span-2 space-y-6">

          <!-- Photos -->
          <div>
            <div class="relative bg-gray-100 rounded-xl overflow-hidden border border-gray-200 cursor-pointer"
              style="aspect-ratio: 4/3" @click="lightboxOpen = true">
              <img
                v-if="car.photos && car.photos.length"
                :src="mediaUrl(car.photos[activePhoto])"
                :alt="`${car.make} ${car.model}`"
                class="w-full h-full object-cover"
              />
              <div v-else class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-gray-50 to-gray-100 text-gray-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M13 6H8l-3 6h14l-1-3.5" />
                </svg>
                <span class="text-sm">{{ locale === 'ja' ? '写真準備中' : 'Photos coming soon' }}</span>
              </div>

              <SoldWatermark v-if="car.status === 'sold'" />

              <!-- Arrow nav -->
              <template v-if="car.photos && car.photos.length > 1">
                <button @click.stop="prevPhoto" class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/90 hover:bg-white rounded-full shadow-md flex items-center justify-center text-gray-700 font-bold text-lg transition-colors">‹</button>
                <button @click.stop="nextPhoto" class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/90 hover:bg-white rounded-full shadow-md flex items-center justify-center text-gray-700 font-bold text-lg transition-colors">›</button>
                <div class="absolute bottom-3 right-3 bg-black/50 text-white text-xs font-medium px-2.5 py-1 rounded-full">
                  {{ activePhoto + 1 }} / {{ car.photos.length }}
                </div>
              </template>

              <!-- Logo watermark -->
              <div class="absolute bottom-3 left-3 flex items-center gap-1 bg-white/85 backdrop-blur-sm rounded-lg px-2 py-1 pointer-events-none">
                <img src="/images/logo.webp" alt="Bakuri Motor" class="h-5 w-auto" />
                <span class="text-[9px] font-black text-gray-700 tracking-tight leading-none">バクリモーター</span>
              </div>

              <!-- Expand icon -->
              <div v-if="car.photos && car.photos.length" class="absolute top-3 right-3 bg-black/40 hover:bg-black/60 text-white p-2 rounded-lg transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                </svg>
              </div>
            </div>

            <!-- Thumbnails -->
            <div v-if="car.photos && car.photos.length > 1" class="flex gap-2 mt-2 overflow-x-auto pb-1">
              <button v-for="(p, i) in car.photos" :key="i"
                @click="activePhoto = i"
                :class="['relative shrink-0 w-16 h-14 rounded-lg overflow-hidden border-2 transition-all',
                  i === activePhoto ? 'border-blue-700 shadow' : 'border-transparent opacity-60 hover:opacity-90']">
                <img :src="mediaUrl(p)" class="w-full h-full object-cover" />
                <SoldWatermark v-if="car.status === 'sold'" />
              </button>
            </div>
          </div>

          <!-- Title + meta -->
          <div>
            <div v-if="car.status === 'reserved'" class="inline-flex items-center gap-1.5 bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold px-3 py-1.5 rounded-full mb-3">
              <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span>
              {{ locale === 'ja' ? '現在商談中です' : 'Currently Reserved' }}
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-gray-900 leading-tight break-words">{{ makeLabel(car.make, locale) }} {{ car.model }}</h1>
            <p class="text-gray-600 text-sm mt-1 font-semibold">{{ car.year }}年式 &nbsp;·&nbsp; {{ car.body_type }} &nbsp;·&nbsp; {{ transmissionLabel }}</p>

            <!-- Feature highlight tags -->
            <div v-if="featureTags.length" class="flex flex-wrap gap-2 mt-4">
              <span v-for="tag in featureTags" :key="tag.label"
                :class="['inline-flex items-center gap-1 text-xs font-bold px-3 py-1.5 rounded-full border', tag.class]">
                {{ tag.icon }} {{ tag.label }}
              </span>
            </div>
          </div>

          <!-- Mobile-only: price + quick contacts (shows before specs on mobile) -->
          <div class="lg:hidden space-y-3">
            <div class="bg-blue-700 rounded-xl p-4 text-white">
              <div class="text-blue-200 text-xs font-bold uppercase tracking-wider mb-0.5">{{ locale === 'ja' ? '車両本体価格' : 'Vehicle Price' }}</div>
              <div class="text-3xl font-black leading-none">¥{{ car.price.toLocaleString() }}</div>
              <div class="text-blue-300 text-xs mt-1">{{ locale === 'ja' ? '※ 消費税込・別途諸費用' : '* incl. tax, excl. fees' }}</div>
            </div>
            <div v-if="$page.props.phone || $page.props.line_id" class="grid gap-2" :class="$page.props.phone && $page.props.line_id ? 'grid-cols-2' : 'grid-cols-1'">
              <a v-if="$page.props.phone" :href="`tel:${$page.props.phone}`"
                class="flex flex-col items-center justify-center gap-1 bg-[rgba(2,48,128,1)] hover:bg-[rgba(3,64,164,1)] text-white py-3 rounded-xl text-center transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                <span class="text-xs font-bold">{{ locale === 'ja' ? '電話で問い合わせ' : 'Call Us' }}</span>
              </a>
              <a v-if="$page.props.line_id" :href="`https://line.me/ti/p/~${$page.props.line_id}`" target="_blank"
                class="flex flex-col items-center justify-center gap-1 bg-green-500 hover:bg-green-600 text-white py-3 rounded-xl text-center transition-colors">
                <span class="text-xl font-black leading-none">L</span>
                <span class="text-xs font-bold">LINE</span>
              </a>
            </div>
          </div>

          <!-- Specs table -->
          <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
              <h2 class="text-sm font-black text-gray-800">{{ locale === 'ja' ? '車両スペック' : 'Specifications' }}</h2>
            </div>
            <table class="w-full text-sm">
              <tbody class="divide-y divide-gray-100">
                <tr v-for="spec in specs" :key="spec.label">
                  <td class="px-3 sm:px-4 py-3 text-gray-600 font-black text-xs uppercase tracking-wide w-28 sm:w-36 bg-gray-50">{{ spec.label }}</td>
                  <td class="px-3 sm:px-4 py-3 font-semibold text-gray-900 break-words">{{ spec.value }}</td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Description -->
          <div v-if="car.description_ja || car.description_en" class="bg-white border border-gray-200 rounded-xl p-5">
            <h2 class="text-sm font-black text-gray-800 mb-3">{{ locale === 'ja' ? '車両説明' : 'Description' }}</h2>
            <p class="text-sm text-gray-800 leading-relaxed whitespace-pre-wrap font-medium">
              {{ locale === 'en' && car.description_en ? car.description_en : car.description_ja }}
            </p>
          </div>

          <!-- PDF + Share -->
          <div class="flex flex-wrap gap-3">
            <a v-if="car.vehicle_history_pdf" :href="`/${locale}/cars/${car.id}/history`" target="_blank" rel="noopener"
              class="inline-flex items-center gap-2 text-sm text-blue-700 hover:text-blue-900 font-semibold border border-blue-200 hover:border-blue-400 px-4 py-2 rounded-lg transition-colors bg-blue-50">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              {{ locale === 'ja' ? '車両履歴レポート' : 'Vehicle History PDF' }}
            </a>
            <button @click="copyLink"
              class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-gray-900 font-semibold border border-gray-200 hover:border-gray-400 px-4 py-2 rounded-lg transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
              </svg>
              {{ linkCopied ? (locale === 'ja' ? 'コピーしました！' : 'Copied!') : (locale === 'ja' ? 'URLをコピー' : 'Copy Link') }}
            </button>
          </div>

          <!-- Social share -->
          <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
            <p class="text-xs font-black text-gray-500 uppercase tracking-wider mb-3">{{ locale === 'ja' ? 'シェアする' : 'Share This Car' }}</p>
            <div class="flex flex-wrap gap-2">
              <a :href="lineShareUrl" target="_blank" rel="noopener"
                class="inline-flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white text-xs font-bold px-4 py-2 rounded-lg transition-colors">
                <span class="font-black">L</span> LINE
              </a>
              <a :href="whatsappShareUrl" target="_blank" rel="noopener"
                class="inline-flex items-center gap-2 bg-[#25D366] hover:bg-[#1ebe57] text-white text-xs font-bold px-4 py-2 rounded-lg transition-colors">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                WhatsApp
              </a>
              <a :href="twitterShareUrl" target="_blank" rel="noopener"
                class="inline-flex items-center gap-2 bg-gray-900 hover:bg-black text-white text-xs font-bold px-4 py-2 rounded-lg transition-colors">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.746l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                X (Twitter)
              </a>
              <a v-if="$page.props.carsensor_url" :href="$page.props.carsensor_url" target="_blank" rel="noopener noreferrer"
                class="inline-flex items-center gap-2 bg-[#f26522] hover:bg-[#d95518] text-white text-xs font-bold px-4 py-2 rounded-lg transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M8 17a2 2 0 11-4 0 2 2 0 014 0zM20 17a2 2 0 11-4 0 2 2 0 014 0zM3 13l2-5a2 2 0 011.86-1.26h10.28A2 2 0 0119 8l2 5m-18 0h18v4h-2m-14 0H3v-4z" />
                </svg>
                {{ locale === 'ja' ? 'カーセンサー' : 'CarSensor' }}
              </a>
            </div>
          </div>

          <!-- Video -->
          <div v-if="youtubeEmbed(car.video_url)" class="rounded-xl overflow-hidden border border-gray-200" style="aspect-ratio: 16/9">
            <iframe :src="youtubeEmbed(car.video_url)" class="w-full h-full" frameborder="0" allowfullscreen />
          </div>
        </div>

        <!-- RIGHT: Sticky sidebar -->
        <div class="lg:sticky lg:top-20 lg:self-start space-y-4">

          <!-- Success message -->
          <div v-if="$page.props.flash?.success" class="bg-green-50 border border-green-200 rounded-xl p-4 flex items-start gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
              <div class="font-bold text-green-800 text-sm">{{ locale === 'ja' ? 'お問い合わせを受け付けました' : 'Inquiry Received' }}</div>
              <div class="text-xs text-green-700 mt-0.5">{{ locale === 'ja' ? '担当者よりご連絡いたします。' : 'We will contact you shortly.' }}</div>
            </div>
          </div>

          <!-- Price box -->
          <div class="bg-blue-700 rounded-xl p-5 text-white">
            <div class="text-blue-200 text-xs font-bold uppercase tracking-wider mb-1">{{ locale === 'ja' ? '車両本体価格' : 'Vehicle Price' }}</div>
            <div class="text-4xl font-black leading-none mb-1">¥{{ car.price.toLocaleString() }}</div>
            <div class="text-blue-300 text-xs">{{ locale === 'ja' ? '※ 消費税込・別途諸費用' : '* incl. tax, excl. registration fees' }}</div>
          </div>

          <!-- Quick contacts -->
          <div v-if="$page.props.phone || $page.props.line_id" class="grid gap-2" :class="$page.props.phone && $page.props.line_id ? 'grid-cols-2' : 'grid-cols-1'">
            <a v-if="$page.props.phone" :href="`tel:${$page.props.phone}`"
              class="flex flex-col items-center justify-center gap-1 bg-[rgba(2,48,128,1)] hover:bg-[rgba(3,64,164,1)] text-white py-4 rounded-xl text-center transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
              </svg>
              <span class="text-xs font-bold">{{ locale === 'ja' ? '電話で問い合わせ' : 'Call Us' }}</span>
              <span class="text-xs text-gray-400">{{ $page.props.phone }}</span>
            </a>
            <a v-if="$page.props.line_id" :href="`https://line.me/ti/p/~${$page.props.line_id}`" target="_blank"
              class="flex flex-col items-center justify-center gap-1 bg-green-500 hover:bg-green-600 text-white py-4 rounded-xl text-center transition-colors">
              <span class="text-2xl font-black leading-none">L</span>
              <span class="text-xs font-bold">LINE</span>
              <span class="text-xs text-green-100">{{ locale === 'ja' ? 'トークで問い合わせ' : 'Chat on LINE' }}</span>
            </a>
          </div>

          <!-- Inquiry form -->
          <div class="border border-gray-200 rounded-xl overflow-hidden">
            <div class="bg-[rgba(2,48,128,1)] px-4 py-3 flex items-center justify-between cursor-pointer"
              @click="formOpen = !formOpen">
              <h3 class="text-white text-sm font-bold">{{ locale === 'ja' ? 'お問い合わせフォーム' : 'Inquiry Form' }}</h3>
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-200 transition-transform"
                :class="formOpen ? 'rotate-180' : ''"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </div>
            <div v-show="formOpen">
              <form @submit.prevent="submitInquiry" class="p-4 space-y-3">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">{{ locale === 'ja' ? 'お名前 *' : 'Name *' }}</label>
                    <input v-model="inquiry.full_name" required
                      :placeholder="locale === 'ja' ? '山田 太郎' : 'Your Name'"
                      class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">{{ locale === 'ja' ? '電話 *' : 'Phone *' }}</label>
                    <input v-model="inquiry.phone" required type="tel" placeholder="090-0000-0000"
                      class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
                  </div>
                </div>
                <div>
                  <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">{{ locale === 'ja' ? 'メールアドレス *' : 'Email *' }}</label>
                  <input v-model="inquiry.email" required type="email" placeholder="email@example.com"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
                </div>
                <div>
                  <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">{{ locale === 'ja' ? '連絡方法 *' : 'Preferred Contact *' }}</label>
                  <select v-model="inquiry.preferred_contact" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 bg-white">
                    <option value="phone">{{ locale === 'ja' ? '電話' : 'Phone' }}</option>
                    <option value="email">{{ locale === 'ja' ? 'メール' : 'Email' }}</option>
                    <option value="line">LINE</option>
                  </select>
                </div>
                <div>
                  <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">{{ locale === 'ja' ? 'ご希望来店日' : 'Visit Date' }}</label>
                  <input v-model="inquiry.preferred_viewing_date" type="text"
                    :placeholder="locale === 'ja' ? '例: 12月15日（日）午後' : 'e.g. Dec 15 afternoon'"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
                </div>
                <div>
                  <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">{{ locale === 'ja' ? 'メッセージ' : 'Message' }}</label>
                  <textarea v-model="inquiry.message" rows="3"
                    :placeholder="locale === 'ja' ? 'ご質問・ご要望などお気軽に' : 'Any questions or requests'"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
                </div>
                <button type="submit" :disabled="submitting"
                  class="w-full bg-blue-700 hover:bg-blue-800 disabled:opacity-60 text-white font-bold py-3 rounded-lg text-sm transition-colors">
                  {{ submitting ? (locale === 'ja' ? '送信中...' : 'Sending…') : (locale === 'ja' ? '送信する' : 'Send Inquiry') }}
                </button>
              </form>
            </div>
          </div>

          <!-- Stock alert (shown when car is not available) -->
          <div v-if="car.status !== 'available'" class="border border-amber-200 bg-amber-50 rounded-xl overflow-hidden">
            <div class="bg-amber-500 px-4 py-3 flex items-center justify-between cursor-pointer"
              @click="alertOpen = !alertOpen">
              <h3 class="text-white text-sm font-black">{{ locale === 'ja' ? '入荷通知を受け取る' : 'Get Stock Alert' }}</h3>
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white/80 transition-transform"
                :class="alertOpen ? 'rotate-180' : ''"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </div>
            <div v-show="alertOpen">
              <div v-if="$page.props.flash?.alert_success" class="p-4 text-sm text-amber-800 font-semibold">
                {{ locale === 'ja' ? '登録しました！入荷次第お知らせします。' : 'Registered! We will notify you when in stock.' }}
              </div>
              <form v-else @submit.prevent="submitAlert" class="p-4 space-y-3">
                <p class="text-xs text-amber-800 font-medium">{{ locale === 'ja' ? '類似車両の入荷時にメールでお知らせします。' : 'We will email you when a similar car arrives.' }}</p>
                <div>
                  <label class="block text-xs font-black text-amber-800 uppercase tracking-wider mb-1">{{ locale === 'ja' ? 'お名前' : 'Name' }}</label>
                  <input v-model="alert.name" :placeholder="locale === 'ja' ? '山田 太郎' : 'Your name'"
                    class="w-full border border-amber-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-amber-500 bg-white" />
                </div>
                <div>
                  <label class="block text-xs font-black text-amber-800 uppercase tracking-wider mb-1">{{ locale === 'ja' ? 'メールアドレス *' : 'Email *' }}</label>
                  <input v-model="alert.email" required type="email" placeholder="email@example.com"
                    class="w-full border border-amber-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-amber-500 bg-white" />
                </div>
                <button type="submit" :disabled="alertSubmitting"
                  class="w-full bg-amber-500 hover:bg-amber-600 disabled:opacity-60 text-white font-bold py-2.5 rounded-lg text-sm transition-colors">
                  {{ alertSubmitting ? (locale === 'ja' ? '登録中…' : 'Registering…') : (locale === 'ja' ? '通知を登録' : 'Register Alert') }}
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Recently viewed -->
      <div v-if="recentlyViewed.length" class="mt-12 sm:mt-14 pt-8 sm:pt-10 border-t border-gray-200">
        <h2 class="text-xl font-black text-gray-900 mb-6">{{ locale === 'ja' ? '最近見た車両' : 'Recently Viewed' }}</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
          <CarCard v-for="r in recentlyViewed" :key="r.id" :car="r" :locale="locale" />
        </div>
      </div>

      <!-- Related cars -->
      <div v-if="related && related.length" class="mt-12 sm:mt-14 pt-8 sm:pt-10 border-t border-gray-200">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
          <h2 class="text-xl font-black text-gray-900">
            {{ locale === 'ja' ? `同じ ${makeLabel(car.make, locale)} の車両` : `More ${car.make} Vehicles` }}
          </h2>
          <Link :href="`/${locale}/cars?make=${encodeURIComponent(car.make)}`"
            class="text-sm font-semibold text-blue-700 hover:text-blue-900 transition-colors">
            {{ locale === 'ja' ? `${makeLabel(car.make, locale)}を全て見る →` : `All ${car.make} →` }}
          </Link>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
          <CarCard v-for="r in related" :key="r.id" :car="r" :locale="locale" />
        </div>
      </div>
    </div>

    <!-- Lightbox -->
    <Teleport to="body">
      <div v-if="lightboxOpen && car.photos && car.photos.length"
        class="fixed inset-0 z-50 bg-black/95 flex items-center justify-center"
        @click.self="lightboxOpen = false">
        <button @click="lightboxOpen = false"
          class="absolute top-4 right-4 text-white/70 hover:text-white p-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
        <button @click="prevPhoto" class="absolute left-4 top-1/2 -translate-y-1/2 text-white/70 hover:text-white p-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-9 h-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
          </svg>
        </button>
        <div class="relative max-h-[90vh] max-w-[90vw]">
          <img :src="mediaUrl(car.photos[activePhoto])" :alt="`${car.make} ${car.model}`"
            class="max-h-[90vh] max-w-[90vw] object-contain" />
          <SoldWatermark v-if="car.status === 'sold'" />
        </div>
        <button @click="nextPhoto" class="absolute right-4 top-1/2 -translate-y-1/2 text-white/70 hover:text-white p-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-9 h-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
          </svg>
        </button>
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 text-white/60 text-sm font-medium">
          {{ activePhoto + 1 }} / {{ car.photos.length }}
        </div>
      </div>
    </Teleport>
  </AppLayout>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import { makeLabel } from '@/labels'
import { mediaUrl } from '@/media'
import AppLayout from '@/Layouts/AppLayout.vue'
import CarCard from '@/Components/CarCard.vue'
import SoldWatermark from '@/Components/SoldWatermark.vue'

const page = usePage()
const locale = computed(() => page.props.locale ?? 'ja')

const props = defineProps({
  car:     { type: Object, required: true },
  related: { type: Array, default: () => [] },
})

const activePhoto    = ref(0)
const submitting     = ref(false)
const lightboxOpen   = ref(false)
const formOpen       = ref(true)
const alertOpen      = ref(false)
const alertSubmitting = ref(false)
const linkCopied     = ref(false)
const recentlyViewed = ref([])

const inquiry = reactive({
  full_name: '', phone: '', email: '', message: '',
  preferred_contact: 'phone', preferred_viewing_date: '',
})

const alert = reactive({ name: '', email: '', make: props.car.make })

// Track recently viewed + load it
onMounted(() => {
  try {
    const key = 'bakuri_recently_viewed'
    const list = JSON.parse(localStorage.getItem(key) ?? '[]')
    // Add this car's minimal data to front, dedupe, limit 8
    const updated = [
      { id: props.car.id, make: props.car.make, model: props.car.model,
        year: props.car.year, price: props.car.price, mileage: props.car.mileage,
        fuel_type: props.car.fuel_type, transmission: props.car.transmission,
        body_type: props.car.body_type, status: props.car.status,
        photos: props.car.photos?.slice(0, 1) ?? [],
        created_at: props.car.created_at },
      ...list.filter(c => c.id !== props.car.id),
    ].slice(0, 8)
    localStorage.setItem(key, JSON.stringify(updated))
    // Populate the recently viewed display (exclude current car)
    recentlyViewed.value = updated.filter(c => c.id !== props.car.id).slice(0, 4)
  } catch {}
})

function submitInquiry() {
  submitting.value = true
  router.post(`/${locale.value}/cars/${props.car.id}/inquire`, inquiry, {
    onFinish: () => (submitting.value = false),
    onSuccess: () => Object.keys(inquiry).forEach(k => (inquiry[k] = '')),
  })
}

function submitAlert() {
  alertSubmitting.value = true
  router.post(`/${locale.value}/stock-alert`, {
    ...alert,
    make: props.car.make,
    body_type: props.car.body_type,
    fuel_type: props.car.fuel_type,
    max_price: props.car.price,
    notes: `Similar to: ${props.car.make} ${props.car.model} ${props.car.year}`,
  }, {
    onFinish: () => (alertSubmitting.value = false),
    onSuccess: () => { alert.name = ''; alert.email = '' },
  })
}

function prevPhoto() {
  if (!props.car.photos) return
  activePhoto.value = (activePhoto.value - 1 + props.car.photos.length) % props.car.photos.length
}
function nextPhoto() {
  if (!props.car.photos) return
  activePhoto.value = (activePhoto.value + 1) % props.car.photos.length
}
function youtubeEmbed(url) {
  const id = String(url || '').match(/(?:v=|youtu\.be\/|embed\/)([A-Za-z0-9_-]{6,})/)?.[1]
  return id ? `https://www.youtube.com/embed/${id}` : ''
}
async function copyLink() {
  try {
    await navigator.clipboard.writeText(window.location.href)
    linkCopied.value = true
    setTimeout(() => (linkCopied.value = false), 2000)
  } catch {}
}

const transmissionLabel = computed(() => props.car.transmission === 'at' ? 'AT' : 'MT')

const bodyLabels = {
  Sedan: ['セダン', 'Sedan'],
  SUV: ['SUV', 'SUV'],
  Kei: ['軽自動車', 'Kei'],
  Minivan: ['ミニバン', 'Minivan'],
  Hatchback: ['ハッチバック', 'Hatchback'],
  Coupe: ['クーペ', 'Coupe'],
  'Truck/Van': ['トラック / バン', 'Truck / Van'],
  Convertible: ['オープン', 'Convertible'],
  Other: ['その他', 'Other'],
}

function bodyLabel(value, isJa) {
  const labels = bodyLabels[value]
  if (!labels) return value
  return isJa ? labels[0] : labels[1]
}

const currentUrl = computed(() => typeof window !== 'undefined' ? window.location.href : '')

const shareText = computed(() => {
  const c = props.car
  return encodeURIComponent(`${c.make} ${c.model} ${c.year}年式 ¥${c.price.toLocaleString()} | Bakuri Motor`)
})
const shareUrl = computed(() => encodeURIComponent(currentUrl.value))

const lineShareUrl    = computed(() => `https://line.me/R/msg/text/?${shareText.value}%0A${shareUrl.value}`)
const whatsappShareUrl = computed(() => `https://wa.me/?text=${shareText.value}%0A${shareUrl.value}`)
const twitterShareUrl  = computed(() => `https://twitter.com/intent/tweet?text=${shareText.value}&url=${shareUrl.value}`)

// Feature highlight tags
const featureTags = computed(() => {
  const isJa = locale.value === 'ja'
  const tags = []
  if (props.car.mileage < 30000) tags.push({ label: isJa ? '低走行' : 'Low Mileage', icon: '⚡', class: 'bg-green-50 text-green-700 border-green-200' })
  if (props.car.fuel_type === 'hybrid') tags.push({ label: isJa ? 'ハイブリッド' : 'Hybrid', icon: '🌿', class: 'bg-emerald-50 text-emerald-700 border-emerald-200' })
  if (props.car.fuel_type === 'ev') tags.push({ label: 'EV', icon: '⚡', class: 'bg-sky-50 text-sky-700 border-sky-200' })
  if (props.car.year >= new Date().getFullYear() - 2) tags.push({ label: isJa ? '最新モデル' : 'Recent Model', icon: '✨', class: 'bg-blue-50 text-blue-700 border-blue-200' })
  if (props.car.condition_grade && parseFloat(props.car.condition_grade) >= 4) tags.push({ label: isJa ? '高評価' : 'Top Grade', icon: '⭐', class: 'bg-yellow-50 text-yellow-700 border-yellow-200' })
  if (props.car.inspection_expiry) {
    const months = (new Date(props.car.inspection_expiry) - new Date()) / 2592000000
    if (months > 12) tags.push({ label: isJa ? '車検あり' : 'Valid Inspection', icon: '✅', class: 'bg-purple-50 text-purple-700 border-purple-200' })
  }
  return tags
})

const specs = computed(() => {
  const isJa = locale.value === 'ja'
  const fuelMap = isJa
    ? { gasoline: 'ガソリン', hybrid: 'ハイブリッド', ev: 'EV', diesel: 'ディーゼル', other: 'その他' }
    : { gasoline: 'Gasoline', hybrid: 'Hybrid', ev: 'EV', diesel: 'Diesel', other: 'Other' }
  return [
    { label: isJa ? '年式' : 'Year',         value: `${props.car.year}年` },
    { label: isJa ? '走行距離' : 'Mileage',  value: `${props.car.mileage.toLocaleString()} km` },
    { label: isJa ? '燃料' : 'Fuel',         value: fuelMap[props.car.fuel_type] ?? props.car.fuel_type },
    { label: isJa ? 'ミッション' : 'Trans.',  value: transmissionLabel.value },
    { label: isJa ? 'ボディカラー' : 'Color', value: props.car.body_color },
    { label: isJa ? 'ボディタイプ' : 'Body',  value: bodyLabel(props.car.body_type, isJa) },
    props.car.condition_grade && { label: isJa ? '評価点' : 'Grade', value: props.car.condition_grade },
    props.car.inspection_expiry && { label: isJa ? '車検満了' : 'Inspection', value: props.car.inspection_expiry.slice(0, 10) },
  ].filter(Boolean)
})
</script>
