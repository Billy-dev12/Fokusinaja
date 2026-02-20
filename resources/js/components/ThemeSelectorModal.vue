<template>
  <transition name="fade">
    <div v-if="show" class="fixed inset-0 z-[100] flex items-center justify-center p-4">
      <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="$emit('close')"></div>

      <div class="relative w-full max-w-md bg-zinc-900 border border-zinc-700/50 rounded-2xl shadow-2xl p-6 animate-scale-up">
        <div class="flex items-center justify-between mb-5">
          <h2 class="text-xl font-bold text-white flex items-center gap-2">🎨 Pilih Tema</h2>
          <button @click="$emit('close')" class="text-zinc-400 hover:text-white transition-colors">✕</button>
        </div>

        <!-- Color Picker (Only in Custom Mode) -->
        <div v-if="isCustomMode" class="mb-5">
          <p class="text-sm text-zinc-300 mb-3 font-medium">Pilih warna bebas:</p>
          
          <!-- Custom Color Picker Component -->
          <ColorPicker v-model="pickedColor" />

          <!-- Dark Color Warning -->
          <div v-if="isTooBlack" class="mt-3 flex items-center gap-2 text-xs text-amber-400 bg-amber-400/10 border border-amber-400/20 rounded-xl px-3 py-2">
            <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
              <path d="M12 9v4M12 17h.01"/>
              <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>
            <span>Warna terlalu gelap! Pilih yang lebih terang biar keliatan di background hitam.</span>
          </div>

          <!-- Quick Presets -->
          <div class="flex gap-2.5 mt-4 flex-wrap">
            <button 
              v-for="c in quickColors" :key="c"
              @click="pickedColor = c"
              class="w-7 h-7 rounded-full border-2 transition-all hover:scale-110"
              :class="pickedColor === c ? 'border-white scale-110' : 'border-transparent'"
              :style="{ backgroundColor: c }"
            ></button>
          </div>

          <button 
            @click="applyCustomColor"
            :disabled="isTooBlack"
            class="mt-5 w-full py-3 rounded-xl font-bold text-white transition-all hover:opacity-90 disabled:opacity-40 disabled:cursor-not-allowed"
            :style="{ backgroundColor: isTooBlack ? '#52525b' : pickedColor }"
          >
            ✨ Terapkan Warna Ini
          </button>
        </div>

        <!-- Locked State (Not in Custom Mode) -->
        <div v-else class="text-center py-6">
          <div class="text-5xl mb-4">🔒</div>
          <h3 class="text-lg font-bold text-white mb-2">Custom Mode Diperlukan</h3>
          <p class="text-sm text-zinc-400 mb-4">
            Untuk menggunakan Color Picker, aktifkan <strong class="text-amber-400">Custom Mode</strong> terlebih dahulu dari navbar.
          </p>
          <p v-if="isCustomLocked" class="text-xs text-zinc-500 mb-4">
            Belum punya Custom Mode? <strong class="text-amber-400">Beli di Toko</strong> (500 Koin).
          </p>
          <button 
            @click="$emit('go-shop')"
            class="w-full py-3 rounded-xl bg-zinc-800 hover:bg-zinc-700 text-white font-medium transition-all flex items-center justify-center gap-2"
          >
            🛍️ Buka Toko
          </button>
        </div>
      </div>
    </div>
  </transition>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import ColorPicker from './ColorPicker.vue';

const props = defineProps({
  show: Boolean,
  currentTheme: String,
  userItems: { type: Array, default: () => [] },
  currentMode: { type: String, default: '' },
});

const emit = defineEmits(['close', 'select-theme', 'go-shop']);

const pickedColor = ref(props.currentTheme || '#a855f7');

// Sync when modal opens or theme changes from outside
watch(() => props.currentTheme, (newVal) => {
  if (newVal) {
    pickedColor.value = newVal;
  }
}, { immediate: true });

watch(() => props.show, (val) => {
  if (val && props.currentTheme) {
    pickedColor.value = props.currentTheme;
  }
});

const isCustomMode = computed(() => props.currentMode === 'custom');

const isCustomLocked = computed(() => {
    return !props.userItems.some(ui => ui.item?.type === 'theme_unlock');
});

// Dark color validation: reject colors with luminance < 15%
const isTooBlack = computed(() => {
  const hex = pickedColor.value.replace('#', '');
  if (hex.length !== 6) return false;
  const r = parseInt(hex.substring(0, 2), 16);
  const g = parseInt(hex.substring(2, 4), 16);
  const b = parseInt(hex.substring(4, 6), 16);
  // Relative luminance (simplified)
  const luminance = (0.299 * r + 0.587 * g + 0.114 * b);
  return luminance < 40; // ~15% brightness
});

const quickColors = [
  '#ef4444', '#f97316', '#f59e0b', '#eab308',
  '#22c55e', '#10b981', '#14b8a6', '#06b6d4',
  '#3b82f6', '#6366f1', '#8b5cf6', '#a855f7',
  '#d946ef', '#ec4899', '#f43f5e'
];

const applyCustomColor = () => {
  if (isTooBlack.value) return;
  emit('select-theme', pickedColor.value);
};
</script>

<style scoped>
.animate-scale-up { animation: scaleUp 0.3s cubic-bezier(0.16, 1, 0.3, 1); }
@keyframes scaleUp {
  from { opacity: 0; transform: scale(0.95); }
  to { opacity: 1; transform: scale(1); }
}
</style>
