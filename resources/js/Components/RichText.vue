<template>
  <div class="rich-text" v-html="html" />
</template>

<script setup>
defineProps({
  html: { type: String, default: '' },
})
</script>

<style scoped>
.rich-text {
  overflow-wrap: anywhere;
  word-break: break-word;
}
.rich-text :deep(img),
.rich-text :deep(iframe),
.rich-text :deep(video) {
  max-width: 100%;
  height: auto;
}
.rich-text :deep(table) {
  display: block;
  max-width: 100%;
  overflow-x: auto;
}
.rich-text :deep(h2) {
  margin-top: 2.25rem;
  margin-bottom: 0.75rem;
  padding-top: 1.25rem;
  border-top: 1px solid #e5e7eb;
  font-size: 1.15rem;
  font-weight: 900;
  color: #111827;
  letter-spacing: -0.02em;
}
.rich-text :deep(h2:first-child) {
  margin-top: 0;
  padding-top: 0;
  border-top: 0;
}
.rich-text :deep(h3) {
  margin-top: 1.25rem;
  margin-bottom: 0.4rem;
  font-size: 1.05rem;
  font-weight: 800;
  color: #1f2937;
}
.rich-text :deep(p) {
  margin: 0.7rem 0;
  line-height: 1.8;
  color: #374151;
  font-weight: 500;
}
.rich-text :deep(ul),
.rich-text :deep(ol) {
  margin: 0.7rem 0 0.7rem 1.25rem;
  color: #374151;
  font-weight: 500;
  line-height: 1.8;
}
.rich-text :deep(ul) { list-style: disc; }
.rich-text :deep(ol) { list-style: decimal; }
.rich-text :deep(a) {
  color: #1d4ed8;
  font-weight: 700;
  text-decoration: underline;
}
.rich-text :deep(blockquote) {
  margin: 1rem 0;
  padding: 0.75rem 1rem;
  border-left: 3px solid #1d4ed8;
  background: #f8fafc;
  color: #374151;
}
.rich-text :deep(strong) { font-weight: 800; color: #111827; }
</style>
