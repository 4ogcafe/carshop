<template>
  <AppLayout>
    <section class="bg-[rgba(2,48,128,1)]">
      <div class="max-w-7xl mx-auto px-4 py-12 md:py-16">
        <p class="text-blue-200 text-xs font-black uppercase tracking-[0.2em] mb-3">BLOG</p>
        <h1 class="text-3xl md:text-5xl font-black text-white tracking-tight">
          {{ locale === 'ja' ? 'ブログ' : 'Blog' }}
        </h1>
        <p class="text-blue-100 mt-4 max-w-xl font-medium">
          {{ locale === 'ja' ? '中古車の選び方、点検、納車までの読みもの。' : 'Notes on choosing, checking, and taking delivery of a used car.' }}
        </p>
      </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 py-10">
      <div v-if="posts.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <Link v-for="post in posts" :key="post.slug" :href="`/${locale}/blog/${post.slug}`"
          class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:border-blue-300 hover:shadow-md transition-all">
          <div class="bg-gray-100 aspect-[16/9]">
            <img v-if="post.cover" :src="mediaUrl(post.cover)" :alt="post.title" class="w-full h-full object-cover" />
            <div v-else class="w-full h-full flex items-center justify-center text-xs font-black tracking-[0.2em] text-gray-400">BAKURI</div>
          </div>
          <div class="p-5">
            <div class="text-xs font-bold text-gray-400">{{ post.published_at }}</div>
            <h2 class="mt-2 text-lg font-black text-gray-900 leading-snug">{{ post.title }}</h2>
            <p v-if="post.excerpt" class="mt-2 text-sm text-gray-600 font-medium line-clamp-3">{{ post.excerpt }}</p>
          </div>
        </Link>
      </div>
      <div v-else class="text-center py-20 text-gray-400 font-medium border-2 border-dashed border-gray-200 rounded-2xl">
        {{ locale === 'ja' ? '記事はまだありません。' : 'No articles yet.' }}
      </div>

      <!-- Pagination -->
      <div v-if="pagination && pagination.last_page > 1" class="mt-10 flex justify-center gap-1 flex-wrap">
        <Link
          v-for="link in pagination.links"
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
  </AppLayout>
</template>

<script setup>
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { mediaUrl } from '@/media'

defineProps({
  posts: { type: Array, default: () => [] },
  pagination: { type: Object, default: null },
})

const locale = computed(() => usePage().props.locale ?? 'ja')
</script>
