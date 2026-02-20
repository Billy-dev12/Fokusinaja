<template>
  <div class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-black text-white overflow-hidden">
    <!-- Background Ambient -->
    <div class="absolute inset-0 transition-opacity duration-1000" :class="bgClass"></div>
    
    <!-- Pulse Circle -->
    <div class="absolute w-[600px] h-[600px] rounded-full blur-[150px] animate-pulse-slow" :class="glowClass"></div>

    <!-- Content -->
    <div class="relative z-10 text-center px-6">
      <div class="text-6xl mb-6 animate-bounce-slow">
        {{ icon }}
      </div>
      <h2 class="text-3xl md:text-4xl font-bold mb-4 tracking-tight animate-fade-in-up">
        {{ title }}
      </h2>
      <p class="text-zinc-400 text-lg md:text-xl font-light animate-fade-in-up delay-100">
        {{ subtitle }}
      </p>

      <!-- Loading Bar -->
      <div class="mt-12 w-64 h-1.5 bg-zinc-800 rounded-full overflow-hidden mx-auto relative">
        <div 
          class="h-full rounded-full transition-all duration-300 ease-out" 
          :class="barClass"
          :style="{ width: progress + '%' }"
        ></div>
      </div>
      <p class="text-zinc-500 text-xs mt-3 h-4 transition-all duration-300">{{ loadingText }}</p>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref, watch, onUnmounted } from 'vue';

const props = defineProps({
  mode: { type: String, required: true }, // 'chill', 'focus', 'beast'
  loading: { type: Boolean, default: false }
});

const emit = defineEmits(['finished']);

const config = computed(() => {
  switch (props.mode) {
    case 'chill':
      return {
        icon: '🌿',
        title: 'Mode Santai Diaktifkan',
        subtitle: 'Ambil nafas... kerjakan dengan tenang.',
        bg: 'bg-gradient-to-br from-emerald-950 via-black to-black',
        glow: 'bg-emerald-600/20',
        bar: 'bg-emerald-500'
      };
    case 'beast':
      return {
        icon: '🔥',
        title: 'Beast Mode: ON',
        subtitle: 'Fokus penuh. Saatnya menghancurkan target!',
        bg: 'bg-gradient-to-br from-red-950 via-black to-black',
        glow: 'bg-red-600/20',
        bar: 'bg-red-500'
      };
    case 'custom':
      return {
        icon: '🎨',
        title: 'Custom Mode Aktif',
        subtitle: 'Ruang kreativitasmu. Warna dan gaya pilihanmu sendiri.',
        bg: 'bg-gradient-to-br from-purple-950 via-black to-black',
        glow: 'bg-purple-600/20',
        bar: 'bg-purple-500'
      };
    case 'focus':
    default:
      return {
        icon: '⚡',
        title: 'Masuk Zona Fokus',
        subtitle: 'Singkirkan gangguan. Mari produktif.',
        bg: 'bg-gradient-to-br from-blue-950 via-black to-black',
        glow: 'bg-blue-600/20',
        bar: 'bg-blue-500'
      };
  }
});

const icon = computed(() => config.value.icon);
const title = computed(() => config.value.title);
const subtitle = computed(() => config.value.subtitle);
const bgClass = computed(() => config.value.bg);
const glowClass = computed(() => config.value.glow);
const barClass = computed(() => config.value.bar);

const loadingText = ref('Menyiapkan ruang kerja...');
const progress = ref(0);
let progressInterval = null;

const startProgress = () => {
    progress.value = 0;
    const startTime = Date.now();
    const duration = 2000; // Time to reach 90%

    progressInterval = setInterval(() => {
        if (!props.loading && progress.value >= 90) {
            clearInterval(progressInterval);
            progress.value = 100;
            loadingText.value = 'Siap!';
            setTimeout(() => { emit('finished'); }, 500);
            return;
        }

        if (progress.value < 90) {
            const elapsed = Date.now() - startTime;
            const target = Math.min(90, (elapsed / duration) * 90);
            progress.value = target + (Math.sin(elapsed / 200) * 0.5); // Organic jitter
        } else if (props.loading) {
            // Wait at 90-95%
            if (progress.value < 95) progress.value += 0.05;
        }
    }, 30);
};

onMounted(() => {
  startProgress();
  setTimeout(() => { loadingText.value = 'Mengoptimalkan fokus...'; }, 600);
  setTimeout(() => { loadingText.value = 'Menyinkronkan data...'; }, 1200);
});

onUnmounted(() => {
    if (progressInterval) clearInterval(progressInterval);
});

watch(() => props.loading, (newVal) => {
    if (!newVal && progress.value >= 90) {
        // Force finish if loading ends late
        progress.value = 100;
        loadingText.value = 'Siap!';
        setTimeout(() => { emit('finished'); }, 500);
    }
});
</script>

<style scoped>
.animate-pulse-slow {
  animation: pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}
.animate-bounce-slow {
  animation: bounce 3s infinite;
}
.animate-fade-in-up {
  animation: fadeInUp 0.8s ease-out both;
}
.delay-100 {
  animation-delay: 0.2s;
}

@keyframes pulse {
  0%, 100% { opacity: 1; transform: scale(1); }
  50% { opacity: .7; transform: scale(1.1); }
}
@keyframes bounce {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-15px); }
}
@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
