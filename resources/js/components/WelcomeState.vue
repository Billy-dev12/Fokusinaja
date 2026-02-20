<template>
  <div class="min-h-screen w-full flex items-center justify-center p-4 bg-black text-white relative overflow-hidden">
    <!-- Background Ambient -->
    <div class="absolute inset-0 bg-gradient-to-br from-zinc-950 via-zinc-900 to-black z-0"></div>
    <div class="absolute top-[-100px] right-[-50px] w-[500px] h-[500px] bg-violet-600/8 rounded-full blur-[120px] animate-pulse-slow"></div>
    <div class="absolute bottom-[-100px] left-[-50px] w-[400px] h-[400px] bg-blue-500/8 rounded-full blur-[120px] animate-pulse-slow illustration-delay"></div>

    <div class="relative z-10 w-full max-w-md text-center">
      
      <!-- Greeting Section -->
      <div class="mb-12 animate-fade-in-down">
        <p class="text-zinc-500 text-sm uppercase tracking-[0.2em] font-medium mb-3">{{ timeGreeting }}</p>
        <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight mb-4 leading-tight">
          {{ displayName }} <span class="inline-block animate-wave">👋</span>
        </h1>
        <p class="text-zinc-400 text-lg font-light">
          Energi kamu hari ini level berapa?
        </p>
      </div>

      <!-- Mode Cards -->
      <div class="space-y-3 animate-fade-in-up">
        
        <!-- Chill Mode -->
        <button 
          @click="selectMode('chill')"
          class="mode-card w-full group relative p-5 rounded-2xl border border-zinc-800/60 bg-zinc-900/40 backdrop-blur-sm hover:bg-zinc-800/60 transition-all duration-300 hover:scale-[1.02] hover:border-emerald-500/30 text-left flex items-center gap-5 overflow-hidden"
        >
          <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500/20 to-emerald-600/10 flex items-center justify-center text-2xl group-hover:scale-110 transition-all duration-300 border border-emerald-500/10">
            🌿
          </div>
          <div class="flex-1">
            <h3 class="font-bold text-[17px] text-emerald-400 group-hover:text-emerald-300 transition-colors">Chill Start</h3>
            <p class="text-zinc-500 text-sm group-hover:text-zinc-400 transition-colors mt-0.5">Santai aja, tugas ringan dulu</p>
          </div>
          <div class="text-zinc-600 group-hover:text-zinc-400 transition-colors text-xl">→</div>
        </button>

        <!-- Focus Mode -->
        <button 
          @click="selectMode('focus')"
          class="mode-card w-full group relative p-5 rounded-2xl border border-zinc-800/60 bg-zinc-900/40 backdrop-blur-sm hover:bg-zinc-800/60 transition-all duration-300 hover:scale-[1.02] hover:border-blue-500/30 text-left flex items-center gap-5 overflow-hidden"
        >
          <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500/20 to-blue-600/10 flex items-center justify-center text-2xl group-hover:scale-110 transition-all duration-300 border border-blue-500/10">
            ⚡
          </div>
          <div class="flex-1">
            <h3 class="font-bold text-[17px] text-blue-400 group-hover:text-blue-300 transition-colors">Focus Mode</h3>
            <p class="text-zinc-500 text-sm group-hover:text-zinc-400 transition-colors mt-0.5">Produktif, gas serius!</p>
          </div>
          <div class="text-zinc-600 group-hover:text-zinc-400 transition-colors text-xl">→</div>
        </button>

        <!-- Beast Mode -->
        <button 
          @click="selectMode('beast')"
          class="mode-card w-full group relative p-5 rounded-2xl border border-zinc-800/60 bg-zinc-900/40 backdrop-blur-sm hover:bg-zinc-800/60 transition-all duration-300 hover:scale-[1.02] hover:border-red-500/30 text-left flex items-center gap-5 overflow-hidden"
        >
          <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-red-500/20 to-orange-600/10 flex items-center justify-center text-2xl group-hover:scale-110 transition-all duration-300 border border-red-500/10 group-hover:animate-shake">
            🔥
          </div>
          <div class="flex-1">
            <h3 class="font-bold text-[17px] text-red-400 group-hover:text-red-300 transition-colors">Beast Mode</h3>
            <p class="text-zinc-500 text-sm group-hover:text-zinc-400 transition-colors mt-0.5">High stakes, all in! 💀</p>
          </div>
          <div class="text-zinc-600 group-hover:text-zinc-400 transition-colors text-xl">→</div>
        </button>

      </div>

      <!-- Mode Memory Notification -->
      <transition enter-active-class="transition duration-500 ease-out" enter-from-class="opacity-0 translate-y-4" enter-to-class="opacity-100 translate-y-0">
        <div v-if="lastMode && !hasSelected" class="mt-8 py-3 px-5 rounded-xl bg-zinc-900/60 border border-zinc-800/40 inline-block">
          <span class="text-sm text-zinc-500">Terakhir kamu </span>
          <span class="text-sm font-semibold" :class="lastModeColor">{{ lastModeName }}</span>
          <span class="text-sm text-zinc-500">. Mau lanjut?</span>
        </div>
      </transition>

      <!-- Footer -->
      <div class="mt-10 text-zinc-700 text-xs animate-fade-in-up" style="animation-delay: 0.6s">
        FokusinAja — Tetap fokus, tetap keren ✨
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  user: { type: Object, default: () => ({ name: 'Teman' }) }
});

const emit = defineEmits(['mode-selected']);

const hasSelected = ref(false);
const lastMode = ref(localStorage.getItem('last_mode'));

// Extract first name and capitalize properly
const displayName = computed(() => {
  const raw = props.user?.name || 'Teman';
  // Get first name only, capitalize first letter
  const firstName = raw.split(' ')[0];
  return firstName.charAt(0).toUpperCase() + firstName.slice(1);
});

// Time-based greeting
const timeGreeting = computed(() => {
  const hour = new Date().getHours();
  if (hour < 11) return 'Selamat Pagi';
  if (hour < 15) return 'Selamat Siang';
  if (hour < 18) return 'Selamat Sore';
  return 'Selamat Malam';
});

const lastModeName = computed(() => {
  if (lastMode.value === 'chill') return 'Chill Start';
  if (lastMode.value === 'focus') return 'Focus Mode';
  if (lastMode.value === 'beast') return 'Beast Mode';
  return '';
});

const lastModeColor = computed(() => {
  if (lastMode.value === 'chill') return 'text-emerald-400';
  if (lastMode.value === 'focus') return 'text-blue-400';
  if (lastMode.value === 'beast') return 'text-red-400';
  return 'text-white';
});

const selectMode = (mode) => {
  hasSelected.value = true;
  localStorage.setItem('last_mode', mode);
  emit('mode-selected', mode);
};
</script>

<style scoped>
.animate-pulse-slow {
  animation: pulse 8s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}
.illustration-delay {
  animation-delay: 4s;
}
.animate-fade-in-down {
  animation: fadeInDown 0.8s ease-out both;
}
.animate-fade-in-up {
  animation: fadeInUp 0.8s ease-out both;
}
.animate-wave {
  animation: wave 2.5s ease-in-out infinite;
  transform-origin: 70% 70%;
}
.mode-card {
  animation: fadeInUp 0.6s ease-out both;
}
.mode-card:nth-child(1) { animation-delay: 0.1s; }
.mode-card:nth-child(2) { animation-delay: 0.2s; }
.mode-card:nth-child(3) { animation-delay: 0.3s; }

@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: .5; }
}
@keyframes fadeInDown {
  from { opacity: 0; transform: translateY(-20px); }
  to { opacity: 1; transform: translateY(0); }
}
@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
@keyframes wave {
  0% { transform: rotate(0deg); }
  10% { transform: rotate(14deg); }
  20% { transform: rotate(-8deg); }
  30% { transform: rotate(14deg); }
  40% { transform: rotate(-4deg); }
  50% { transform: rotate(10deg); }
  60% { transform: rotate(0deg); }
  100% { transform: rotate(0deg); }
}
@keyframes shake {
  0%, 100% { transform: scale(1.1) rotate(0deg); }
  25% { transform: scale(1.1) rotate(-8deg); }
  75% { transform: scale(1.1) rotate(8deg); }
}
.group:hover .group-hover\:animate-shake {
  animation: shake 0.4s ease-in-out infinite;
}
</style>
