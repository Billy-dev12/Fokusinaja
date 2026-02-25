<template>
  <transition name="fade">
    <div v-if="show" class="fixed inset-0 z-[100] flex items-center justify-center p-4">
      <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="$emit('close')"></div>

      <div class="relative w-full max-w-md max-h-[90vh] flex flex-col bg-zinc-900/95 backdrop-blur-xl border border-white/10 rounded-3xl shadow-2xl p-6 sm:p-8 animate-scale-up overflow-hidden">
        <!-- Glow background -->
        <div class="absolute -top-20 -right-20 w-40 h-40 rounded-full blur-[80px] opacity-20 pointer-events-none" :style="{ backgroundColor: 'var(--primary-clr)' }"></div>
        <div class="absolute -bottom-10 -left-10 w-24 h-24 rounded-full blur-[60px] opacity-10 pointer-events-none" :style="{ backgroundColor: 'var(--primary-clr)' }"></div>

        <div class="flex items-center justify-between mb-6 relative z-10 flex-shrink-0">
          <h2 class="text-xl font-black text-white flex items-center gap-2">🎨 Pilih Tema</h2>
          <button @click="$emit('close')" class="p-2 rounded-xl border border-white/5 bg-white/5 hover:bg-white/10 text-zinc-400 hover:text-white transition-all">✕</button>
        </div>

        <!-- Scrollable Content Container -->
        <div class="overflow-y-auto pr-1 no-scrollbar flex-1 relative z-10">

        <!-- Color Selection (Only in Custom Mode) -->
        <div v-if="isCustomMode" class="relative z-10">
          <p class="text-xs text-zinc-500 uppercase tracking-widest mb-4 font-bold">Warna Identitasmu</p>
          
          <!-- Custom Color Picker Component -->
          <div class="p-4 rounded-2xl bg-black/40 border border-white/5 mb-2">
            <ColorPicker v-model="pickedColor" />
          </div>

          <!-- Dark Color Warning -->
          <transition enter-active-class="transition duration-300" enter-from-class="opacity-0 -translate-y-2" enter-to-class="opacity-100 translate-y-0">
            <div v-if="isTooBlack" class="mb-4 flex items-center gap-2.5 text-xs text-orange-400 bg-orange-400/10 border border-orange-400/20 rounded-xl px-3 py-2.5">
              <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                <path d="M12 9v4M12 17h.01"/><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
              </svg>
              <span class="font-medium">Warna terlalu gelap! Pilih yang lebih cerah ya.</span>
            </div>
          </transition>

          <!-- Quick Presets -->
          <div class="grid grid-cols-5 gap-3 mb-6">
            <button 
              v-for="c in quickColors" :key="c"
              @click="pickedColor = c"
              class="aspect-square rounded-xl border-2 transition-all duration-300 hover:scale-110 active:scale-95 shadow-lg"
              :class="pickedColor === c ? 'border-white ring-4 ring-white/10' : 'border-black/20'"
              :style="{ backgroundColor: c }"
            ></button>
          </div>

          <button 
            @click="applyCustomColor"
            :disabled="isTooBlack"
            class="w-full py-4 rounded-2xl font-black text-sm uppercase tracking-widest transition-all duration-300 active:scale-95 disabled:grayscale disabled:opacity-30 shadow-xl"
            :style="{ 
              background: isTooBlack ? '#3f3f46' : `linear-gradient(135deg, ${pickedColor}, ${pickedColor}dd)`,
              color: '#000',
              boxShadow: isTooBlack ? 'none' : `0 8px 30px -5px ${pickedColor}50`
            }"
          >
            Terapkan Tema ✨
          </button>
        </div>

        <!-- Locked State (Not in Custom Mode) -->
        <div v-else class="text-center py-8 relative z-10">
          <div class="w-24 h-24 mx-auto mb-6 rounded-3xl bg-zinc-800/50 flex items-center justify-center text-4xl shadow-inner relative">
            <div class="absolute -inset-2 rounded-[2rem] border border-white/5 animate-pulse"></div>
            🔒
          </div>
          <h3 class="text-xl font-black text-white mb-2">Tema Terkunci</h3>
          <p class="text-zinc-400 mb-8 leading-relaxed">
            Aktifkan <span class="font-bold text-white">Custom Mode</span> terlebih dahulu untuk mengubah warna sesukamu.
          </p>
          
          <div v-if="isCustomLocked" class="p-4 rounded-2xl bg-amber-500/5 border border-amber-500/10 mb-8">
            <p class="text-xs text-amber-500/80 font-medium">
              Kamu Belum memiliki fitur "Unlock Custom Theme".
            </p>
            <button 
              @click="$emit('go-shop')"
              class="mt-3 w-full py-3 rounded-xl bg-amber-500 text-black font-black text-sm uppercase tracking-widest transition-all hover:scale-105 active:scale-95 shadow-lg shadow-amber-500/20"
            >
              🛒 Beli di Toko (500 🪙)
            </button>
          </div>
          
          <button 
            v-else
            @click="$emit('close')"
            class="w-full py-3.5 rounded-2xl bg-zinc-800 hover:bg-zinc-700 text-zinc-300 hover:text-white font-bold transition-all transition-all duration-300"
          >
            Tutup
          </button>
        </div>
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
