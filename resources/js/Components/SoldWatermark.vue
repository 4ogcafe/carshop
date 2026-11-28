<template>
  <div class="sold-watermark absolute inset-0 z-[6] pointer-events-none overflow-hidden" aria-hidden="true">
    <div class="absolute inset-0 bg-black/30"></div>
    <div class="sold-stamp">SOLD OUT</div>
  </div>
</template>

<style scoped>
.sold-watermark { container-type: inline-size; }

.sold-stamp {
  position: absolute;
  left: 50%;
  top: 50%;
  transform: translate(-50%, -50%) rotate(-16deg);
  width: 118%;
  text-align: center;
  font-weight: 900;
  font-size: clamp(0.7rem, 15cqi, 4.6rem);
  letter-spacing: 0.12em;
  line-height: 1;
  color: rgba(255, 140, 140, 0.95);
  text-shadow: 0 2px 10px rgba(80, 0, 0, 0.35);
  border-top: clamp(1px, 0.7cqi, 4px) solid rgba(255, 140, 140, 0.9);
  border-bottom: clamp(1px, 0.7cqi, 4px) solid rgba(255, 140, 140, 0.9);
  padding: 0.08em 0;
  white-space: nowrap;
}
</style>
