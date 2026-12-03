<template>
  <AppLayout>
    <article>
      <section class="bg-[rgba(2,48,128,1)]">
        <div class="max-w-3xl mx-auto px-4 py-12 md:py-16">
          <Link :href="`/${locale}/blog`" class="text-blue-200 hover:text-white text-xs font-black uppercase tracking-[0.2em]">
            {{ locale === 'ja' ? '← ブログ' : '← Blog' }}
          </Link>
          <div class="text-blue-100 text-sm font-bold mt-4">{{ post.published_at }}</div>
          <h1 class="text-3xl md:text-4xl font-black text-white tracking-tight mt-2">{{ post.title }}</h1>
        </div>
      </section>

      <div class="max-w-3xl mx-auto px-4 py-10">
        <img v-if="post.cover" :src="mediaUrl(post.cover)" :alt="post.title" class="w-full rounded-2xl mb-8 object-cover max-h-[420px]" />
        <RichText :html="post.body" />
      </div>
    </article>

    <section v-if="related.length" class="max-w-7xl mx-auto px-4 pb-14">
      <h2 class="text-xl font-black text-gray-900 mb-4">{{ locale === 'ja' ? 'ほかの記事' : 'More articles' }}</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <Link v-for="item in related" :key="item.slug" :href="`/${locale}/blog/${item.slug}`"
          class="border border-gray-200 rounded-2xl p-4 hover:border-blue-300 transition-colors">
          <div class="text-xs font-bold text-gray-400">{{ item.published_at }}</div>
          <div class="font-black text-gray-900 mt-1">{{ item.title }}</div>
        </Link>
      </div>
    </section>
  </AppLayout>
</template>

<script setup>
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { mediaUrl } from '@/media'
import RichText from '@/Components/RichText.vue'

defineProps({
  post: { type: Object, required: true },
  related: { type: Array, default: () => [] },
})

const locale = computed(() => usePage().props.locale ?? 'ja')
</script>
