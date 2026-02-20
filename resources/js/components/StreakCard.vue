<template>
  <div class="relative overflow-hidden rounded-3xl p-6 border border-white/5 transition-all duration-300 group"
       :style="{ backgroundColor: moodColor + '10' }">
    <!-- Glow Effect -->
    <div class="absolute -right-10 -top-10 w-40 h-40 blur-[60px] rounded-full opacity-30 transition-all duration-500 group-hover:opacity-60 animate-glow"
         :style="{ backgroundColor: moodColor }"></div>
    <!-- Secondary Glow -->
    <div class="absolute -left-10 -bottom-10 w-32 h-32 blur-[50px] rounded-full opacity-10 transition-all duration-700 group-hover:opacity-25"
         :style="{ backgroundColor: moodColor }"></div>

    <div class="relative z-10 flex items-center justify-between">
        <div>
            <div class="text-[10px] font-semibold tracking-widest text-zinc-500 uppercase mb-1.5 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full animate-pulse" :style="{ backgroundColor: moodColor }"></span>
                Current Streak
            </div>
            <div class="flex items-baseline gap-2">
                <span 
                  class="text-5xl font-black text-white tabular-nums transition-all duration-500"
                  :style="{ textShadow: streak > 0 ? `0 0 20px ${moodColor}50` : 'none' }"
                >{{ streak }}</span>
                <span class="text-sm font-medium text-zinc-500">hari</span>
            </div>
            <div class="mt-2 text-sm text-zinc-300 font-medium leading-relaxed">
                {{ message }}
            </div>
            
            <!-- Warning -->
            <div v-if="warning" class="mt-3 flex items-center gap-2 text-xs text-red-400 font-bold bg-red-500/10 px-3 py-1.5 rounded-lg border border-red-500/20 w-fit animate-pulse">
                <span>⚠️</span> Streak mau putus!
            </div>
        </div>

        <!-- Character -->
        <div class="text-[5rem] leading-none select-none filter drop-shadow-lg transform transition-all duration-500 group-hover:rotate-12 group-hover:scale-110 animate-float">
            {{ character }}
        </div>
    </div>

    <!-- Progress Bar -->
    <div class="mt-5">
      <div class="flex items-center justify-between mb-1">
        <span class="text-[10px] text-zinc-600 uppercase tracking-wider">Menuju 14 hari</span>
        <span class="text-[10px] font-bold tabular-nums" :style="{ color: moodColor }">{{ Math.min(Math.round((streak / 14) * 100), 100) }}%</span>
      </div>
      <div class="w-full bg-zinc-800/50 rounded-full h-2 overflow-hidden">
        <div class="h-full rounded-full transition-all duration-1000 ease-out relative overflow-hidden"
             :style="{ width: Math.min((streak / 14) * 100, 100) + '%', background: `linear-gradient(90deg, ${moodColor}, ${moodColor}cc)` }">
             <div class="absolute inset-0 bg-white/20 animate-[shimmer_2s_infinite]"></div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  streak: { type: Number, default: 0 },
  character: { type: String, default: '😴' },
  message: { type: String, default: 'Ayo mulai!' },
  warning: { type: Boolean, default: false },
  moodColor: { type: String, default: '#a855f7' }
});
</script>

<style scoped>
@keyframes shimmer {
  0% { transform: translateX(-100%); }
  100% { transform: translateX(200%); }
}
@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-6px); }
}
@keyframes glow {
  0%, 100% { opacity: 0.3; transform: scale(1); }
  50% { opacity: 0.45; transform: scale(1.1); }
}
.animate-float {
  animation: float 3s ease-in-out infinite;
}
.animate-glow {
  animation: glow 4s ease-in-out infinite;
}
</style>
