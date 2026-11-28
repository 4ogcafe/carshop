export function mediaUrl(path) {
  if (!path) return ''
  if (/^(https?:)?\/\//i.test(path) || path.startsWith('/')) return path
  return `/media/${String(path).replace(/^\/+/, '')}`
}
