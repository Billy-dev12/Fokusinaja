<template>
  <div class="min-h-screen w-full flex items-center justify-center p-6 bg-black text-white relative overflow-hidden">
    <!-- Background - always dark -->
    <div class="absolute inset-0 bg-gradient-to-br from-zinc-950 via-zinc-900 to-black z-0"></div>
    <!-- Mode-colored subtle ambient glow -->
    <div 
      class="absolute top-[-150px] left-1/2 -translate-x-1/2 w-[600px] h-[400px] rounded-full blur-[150px] opacity-20 transition-colors duration-1000"
      :style="{ backgroundColor: modeColor }"
    ></div>

    <div class="relative z-10 w-full max-w-md text-center">
      
      <!-- Loading State -->
      <div v-if="loading" class="animate-pulse space-y-6">
        <div class="w-16 h-16 bg-zinc-800 rounded-2xl mx-auto"></div>
        <div class="h-8 bg-zinc-800 rounded-xl w-3/4 mx-auto"></div>
        <div class="h-4 bg-zinc-800 rounded w-1/2 mx-auto"></div>
        <div class="h-14 bg-zinc-800 rounded-2xl mt-8"></div>
      </div>

      <!-- Empty State: No Tasks -->
      <div v-else-if="!task" class="animate-zoom-in">
        <div class="mb-8">
          <div class="w-24 h-24 mx-auto mb-6 rounded-3xl bg-zinc-900/80 border border-zinc-800/60 flex items-center justify-center">
            <span class="text-5xl">🎉</span>
          </div>
          <h2 class="text-2xl sm:text-3xl font-bold mb-3 text-white">Semua Beres!</h2>
          <p class="text-zinc-400 text-base leading-relaxed max-w-xs mx-auto">
            Kamu sudah menyelesaikan semua tugas. Istirahat sebentar atau buat tantangan baru!
          </p>
        </div>

        <div class="space-y-3">
          <!-- Primary: Create New Task -->
          <button 
            @click="$emit('create-task')"
            class="w-full py-4 rounded-2xl font-bold text-base bg-white text-black hover:bg-zinc-200 transition-all active:scale-95 shadow-lg shadow-white/5 flex items-center justify-center gap-2"
          >
            <span>✨</span> Buat Tugas Baru
          </button>

          <!-- Secondary: View All -->
          <button 
            @click="$emit('skip')"
            class="w-full py-3 rounded-xl text-sm text-zinc-500 hover:text-white hover:bg-zinc-800/50 transition-all border border-zinc-800/40 hover:border-zinc-700/60"
          >
            Lihat semua tugas
          </button>
        </div>
      </div>

      <!-- Task Found: Show Recommendation -->
      <div v-else class="animate-zoom-in">
        <!-- Mode Badge -->
        <div 
          class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest mb-6 border"
          :style="{ 
            backgroundColor: modeColor + '15', 
            color: modeColor, 
            borderColor: modeColor + '25' 
          }"
        >
          <span>{{ modeIcon }}</span> {{ modeLabel }}
        </div>

        <!-- Task Card -->
        <div class="bg-zinc-900/60 backdrop-blur-sm border border-zinc-800/50 rounded-3xl p-8 mb-8 relative overflow-hidden group hover:border-zinc-700/60 transition-all duration-500">
          <!-- Top accent line -->
          <div 
            class="absolute top-0 left-0 right-0 h-[2px] opacity-60"
            :style="{ background: `linear-gradient(90deg, transparent, ${modeColor}, transparent)` }"
          ></div>
          
          <!-- Priority + XP -->
          <div class="flex items-center justify-center gap-2 mb-5">
            <span 
              v-if="task.priority"
              class="px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider"
              :class="{
                'bg-red-500/15 text-red-400': task.priority === 'urgent',
                'bg-orange-500/15 text-orange-400': task.priority === 'high',
                'bg-blue-500/15 text-blue-400': task.priority === 'medium',
                'bg-zinc-700/40 text-zinc-400': task.priority === 'low'
              }"
            >
              {{ task.priority }}
            </span>
            <span v-if="task.xp_reward" class="px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider bg-amber-500/15 text-amber-400">
              ⚡ {{ task.xp_reward }} XP
            </span>
          </div>

          <!-- Title -->
          <h1 class="text-2xl sm:text-3xl font-extrabold leading-tight mb-4 text-white">
            {{ task.title }}
          </h1>

          <!-- Description -->
          <p v-if="task.description" class="text-zinc-400 text-base leading-relaxed line-clamp-3 italic">
            "{{ task.description }}"
          </p>
        </div>

        <!-- Actions -->
        <div class="space-y-3">
          <button 
            @click="$emit('start-focus', task)"
            class="w-full py-4 rounded-2xl font-bold text-lg transition-all duration-300 active:scale-95 hover:shadow-xl flex items-center justify-center gap-2 hover:scale-[1.02]"
            :style="{ 
              background: `linear-gradient(135deg, ${modeColor}, ${modeColorDark})`, 
              color: mode === 'beast' ? '#fff' : '#000',
              boxShadow: `0 8px 30px ${modeColor}25`
            }"
          >
            🚀 Mulai Fokus
          </button>
          
          <button 
            @click="$emit('skip')"
            class="w-full py-3 rounded-xl text-sm text-zinc-500 hover:text-white hover:bg-zinc-800/50 transition-all border border-zinc-800/40 hover:border-zinc-700/60"
          >
            Lewati, pilih yang lain →
          </button>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  task: Object,
  mode: String, // 'chill' | 'focus' | 'beast'
  loading: Boolean
});

defineEmits(['start-focus', 'skip', 'create-task']);

const modeLabel = computed(() => {
  if (props.mode === 'chill') return 'Chill Start';
  if (props.mode === 'beast') return 'Beast Mode';
  return 'Focus Mode';
});

const modeIcon = computed(() => {
  if (props.mode === 'chill') return '🌿';
  if (props.mode === 'beast') return '🔥';
  return '⚡';
});

const modeColor = computed(() => {
  if (props.mode === 'chill') return '#10b981'; // Emerald
  if (props.mode === 'beast') return '#ef4444'; // Red
  return '#3b82f6'; // Blue
});

const modeColorDark = computed(() => {
  if (props.mode === 'chill') return '#059669';
  if (props.mode === 'beast') return '#dc2626';
  return '#2563eb';
});
</script>

<style scoped>
@keyframes zoomIn {
  from { opacity: 0; transform: scale(0.92); }
  to { opacity: 1; transform: scale(1); }
}
.animate-zoom-in {
  animation: zoomIn 0.5s cubic-bezier(0.16, 1, 0.3, 1);
}
</style>
