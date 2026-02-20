<template>
  <div class="rounded-3xl p-5 border relative overflow-hidden transition-all duration-300 card-hover" :class="cardClass">
    <!-- Background Glow -->
    <div class="absolute -top-10 -right-10 w-32 h-32 rounded-full blur-[80px] opacity-15 pointer-events-none" :style="{ backgroundColor: moodColor }"></div>
    
    <h3 class="text-[10px] font-bold text-zinc-500 uppercase tracking-[0.2em] mb-4 flex items-center gap-2 relative z-10">
       <span class="w-1.5 h-1.5 rounded-full animate-pulse" :style="{ backgroundColor: moodColor }"></span>
       Profil Psikologis (AI)
    </h3>

    <div v-if="loading" class="animate-pulse space-y-3">
       <div class="h-4 bg-white/5 rounded w-3/4"></div>
       <div class="h-4 bg-white/5 rounded w-1/2"></div>
    </div>

    <div v-else-if="!memory" class="text-zinc-500 text-sm italic py-2">
       Belum ada cukup data. Chat terus dengan AI untuk membuka profilmu!
    </div>

    <div v-else class="space-y-5 relative z-10">
       <!-- Personality Type -->
       <div>
          <span class="text-[10px] text-zinc-500 uppercase tracking-wider font-semibold block mb-1.5">Tipe Kepribadian</span>
          <div class="font-bold text-white text-lg tracking-tight flex flex-wrap items-center gap-2 leading-tight">
             {{ memory.personality_type || 'Misterius' }}
             <span class="text-[10px] px-1.5 py-0.5 rounded bg-white/10 text-zinc-400 border border-white/5 tabular-nums font-mono">AI</span>
          </div>
       </div>

       <!-- Weakness -->
       <div v-if="memory.weakness">
          <span class="text-[10px] text-zinc-500 uppercase tracking-wider font-semibold block mb-1.5">Kelemahan Utama</span>
          <div class="p-3 rounded-xl bg-red-500/10 border border-red-500/20 text-red-200 text-xs font-medium flex items-start gap-2 leading-relaxed">
             <svg class="w-3.5 h-3.5 mt-0.5 shrink-0 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
             {{ memory.weakness }}
          </div>
       </div>
       
        <!-- Interests -->
       <div v-if="memory.interests">
          <span class="text-[10px] text-zinc-500 uppercase tracking-wider font-semibold block mb-1.5">Minat & Fakta</span>
          <div class="flex flex-wrap gap-1.5">
             <span v-for="tag in interestTags" :key="tag" class="px-2.5 py-1 rounded-lg text-xs font-medium border bg-white/5 border-white/10 text-zinc-300 hover:bg-white/10 transition-colors cursor-default">
                #{{ tag }}
             </span>
          </div>
       </div>

       <!-- Strongest Time & Distraction -->
       <div class="grid grid-cols-2 gap-2 pt-2 border-t border-white/5">
          <div v-if="memory.strongest_time">
            <span class="text-[9px] text-zinc-500 uppercase block mb-0.5">Jam Fokus</span>
            <span class="text-white text-xs font-bold">{{ memory.strongest_time }}</span>
          </div>
          <div v-if="memory.distraction_pattern">
            <span class="text-[9px] text-zinc-500 uppercase block mb-0.5">Gangguan</span>
            <span class="text-zinc-300 text-xs truncate block" :title="memory.distraction_pattern">{{ memory.distraction_pattern }}</span>
          </div>
       </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  memory: Object,
  moodColor: { type: String, default: '#a855f7' },
  loading: Boolean
});

const cardClass = 'bg-zinc-900/70 backdrop-blur-2xl border-white/8 hover:border-white/15';

const interestTags = computed(() => {
    if (!props.memory?.interests) return [];
    // Split by comma or newline
    return props.memory.interests.split(/,|\n/).map(s => s.trim()).filter(s => s);
});
</script>

<style scoped>
.card-hover {
  transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
}
.card-hover:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(255,255,255,0.06);
}
</style>
