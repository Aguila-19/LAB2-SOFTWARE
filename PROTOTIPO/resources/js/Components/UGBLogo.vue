<template>
  <div class="ugb-logo-container" :class="direction">
    <!-- SVG Shield -->
    <svg class="ugb-shield" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
      <circle cx="50" cy="50" r="48" fill="#002147" stroke="#FFC72C" stroke-width="4"/>
      <!-- Book -->
      <path d="M25 65C35 65 45 60 50 55C55 60 65 65 75 65V35C65 35 55 30 50 35C45 30 35 35 25 35V65Z" fill="#FFFFFF" stroke="#003B73" stroke-width="2"/>
      <path d="M50 35V55" stroke="#003B73" stroke-width="2"/>
      <!-- Torch/Flame -->
      <path d="M50 20C52 23 55 25 50 30C45 25 48 23 50 20Z" fill="#FFC72C"/>
      <!-- Stars -->
      <path d="M50 12 L51.5 15 L55 15 L52 17 L53.5 20 L50 18 L46.5 20 L48 17 L45 15 L48.5 15 Z" fill="#FFC72C" />
      <path d="M30 22 L31.5 24 L34 24 L32 25.5 L33 28 L30 26.5 L27 28 L28 25.5 L26 24 L28.5 24 Z" fill="#FFC72C" />
      <path d="M70 22 L71.5 24 L74 24 L72 25.5 L73 28 L70 26.5 L67 28 L68 25.5 L66 24 L68.5 24 Z" fill="#FFC72C" />
      <!-- Arch lines -->
      <path d="M15 50 A 35 35 0 0 1 85 50" stroke="#FFC72C" stroke-width="1.5" stroke-dasharray="4 2"/>
    </svg>
    <div v-if="showText" class="ugb-logo-text-group">
      <span class="ugb-title">UNIVERSIDAD</span>
      <span class="ugb-subtitle">GERARDO BARRIOS</span>
    </div>
  </div>
</template>

<script setup>
defineProps({
  direction: {
    type: String,
    default: 'row' // 'row' or 'col'
  },
  showText: {
    type: Boolean,
    default: true
  }
});
</script>

<style scoped>
.ugb-logo-container {
  display: flex;
  align-items: center;
  gap: 12px;
}
.ugb-logo-container.col {
  flex-direction: column;
  text-align: center;
  gap: 8px;
}
.ugb-shield {
  width: 45px;
  height: 45px;
  flex-shrink: 0;
}
.ugb-logo-text-group {
  display: flex;
  flex-direction: column;
  line-height: 1.1;
  text-align: left;
}
.ugb-title {
  font-size: 0.9rem;
  font-weight: 800;
  color: #FFFFFF;
  letter-spacing: 1px;
}
.ugb-subtitle {
  font-size: 0.75rem;
  font-weight: 600;
  color: #FFC72C;
  letter-spacing: 0.5px;
}
</style>
