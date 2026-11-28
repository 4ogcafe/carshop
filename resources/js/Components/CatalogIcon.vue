<template>
  <img v-if="kind === 'make'" :src="src" alt="" class="h-8 w-16 object-contain" />
  <img v-else :src="src" alt="" class="h-14 w-28 shrink-0 object-contain" />
</template>

<script setup>
const props = defineProps({
  kind: { type: String, required: true },
  name: { type: String, required: true },
})

const makes = {
  Toyota: '/images/makes/toyota.svg',
  Honda: '/images/makes/honda.svg',
  Nissan: '/images/makes/nissan.svg',
  Mazda: '/images/makes/mazda.svg',
  Subaru: '/images/makes/subaru.svg',
  Suzuki: '/images/makes/suzuki.svg',
  Daihatsu: '/images/makes/daihatsu.svg',
  Mitsubishi: '/images/makes/mitsubishi.svg',
  Lexus: '/images/makes/lexus.svg',
  Isuzu: '/images/makes/isuzu.svg',
  Hino: '/images/makes/hino.svg',
  Other: '/images/makes/other.svg',
}

const bodies = {
  Sedan: '/images/bodies/sedan.jpg',
  SUV: '/images/bodies/suv.jpg',
  Kei: '/images/bodies/kei.jpg',
  Minivan: '/images/bodies/minivan.jpg',
  Hatchback: '/images/bodies/hatchback.jpg',
  Coupe: '/images/bodies/coupe.jpg',
  'Truck/Van': '/images/bodies/truck.jpg',
  Convertible: '/images/bodies/convertible.jpg',
  Other: '/images/bodies/other.jpg',
}

const src = props.kind === 'make'
  ? (makes[props.name] ?? makes.Other)
  : (bodies[props.name] ?? bodies.Other)
</script>
