<template>
  <div class="fixed inset-0 z-[60] flex items-center justify-center p-4">
    <!-- Backdrop with blur -->
    <div class="absolute inset-0 bg-black/90 backdrop-blur-md transition-opacity duration-500" @click="$emit('close')"></div>

    <!-- Modal Content -->
    <div class="relative w-full max-w-lg bg-zinc-900 border border-zinc-800 rounded-3xl overflow-hidden shadow-2xl flex flex-col max-h-[90vh] transition-all duration-500 transform scale-100">
      
      <!-- Header: Task Title -->
      <div class="p-6 border-b border-zinc-800 bg-zinc-900/50">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-white leading-tight">{{ task.title }}</h2>
                <div class="flex items-center gap-2 mt-2">
                    <span class="text-xs px-2 py-0.5 rounded bg-zinc-800 text-zinc-400 uppercase tracking-wider">
                        {{ task.priority }}
                    </span>
                    <span v-if="task.deadline" class="text-xs text-zinc-500">
                        ⏰ {{ new Date(task.deadline).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) }}
                    </span>
                </div>
            </div>
            <button @click="$emit('close')" class="text-zinc-500 hover:text-white transition-colors">
                ✕
            </button>
        </div>
      </div>

      <!-- Body: Timer & Subtasks -->
      <div class="p-6 overflow-y-auto custom-scrollbar flex-1 space-y-8">
        
        <!-- Timer Section -->
        <div class="flex flex-col items-center justify-center py-4">
            <div class="relative group cursor-pointer" @click="toggleTimer">
                <!-- Circular Progress (Simple SVG) -->
                <svg class="w-48 h-48 transform -rotate-90">
                    <circle cx="96" cy="96" r="88" stroke="currentColor" stroke-width="8" fill="transparent" class="text-zinc-800" />
                    <circle cx="96" cy="96" r="88" stroke="currentColor" stroke-width="8" fill="transparent" 
                            :class="isActive ? 'text-purple-500 drop-shadow-[0_0_15px_rgba(168,85,247,0.5)]' : 'text-zinc-700'"
                            :stroke-dasharray="circumference" 
                            :stroke-dashoffset="dashOffset" 
                            class="transition-all duration-1000 ease-linear" />
                </svg>
                
                <!-- Time Display -->
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-4xl font-bold font-mono tracking-wider tabular-nums text-white">
                        {{ formattedTime }}
                    </span>
                    <span class="text-sm font-medium mt-2" :class="isActive ? 'text-purple-400 animate-pulse' : 'text-zinc-500'">
                        {{ isActive ? 'FOKUS' : 'PAUSED' }}
                    </span>
                </div>
            </div>

            <!-- Controls -->
            <div class="flex items-center gap-4 mt-6">
                <button @click="toggleTimer" 
                        class="px-8 py-3 rounded-xl font-bold text-white transition-all transform hover:scale-105 active:scale-95 shadow-lg"
                        :class="isActive ? 'bg-zinc-800 hover:bg-zinc-700' : 'bg-purple-600 hover:bg-purple-500'">
                    {{ isActive ? '⏸ Pause' : '▶ Mulai Fokus' }}
                </button>
                <button @click="resetTimer" class="p-3 rounded-xl bg-zinc-800 text-zinc-400 hover:text-white hover:bg-zinc-700 transition-colors">
                    ↺
                </button>
            </div>
            
            <p v-if="isActive" class="text-xs text-zinc-500 mt-4 animate-fade-in">
                Mendapatkan XP setiap menit... ⚡
            </p>
        </div>

        <!-- Smart Subtasks -->
        <div v-if="task.subtasks && task.subtasks.length > 0">
            <h3 class="text-sm font-semibold text-zinc-400 uppercase tracking-wider mb-3">Langkah Kecil</h3>
            <div class="space-y-2">
                <div v-for="sub in task.subtasks" :key="sub.id" 
                     class="flex items-center gap-3 p-3 rounded-xl border border-zinc-800 bg-zinc-900/50 hover:bg-zinc-800/50 transition-colors group">
                     
                     <button @click="toggleSubtask(sub)"
                             class="w-5 h-5 rounded border flex items-center justify-center transition-all"
                             :class="sub.status === 'completed' ? 'bg-green-500 border-green-500' : 'border-zinc-600 group-hover:border-zinc-400'">
                        <span v-if="sub.status === 'completed'" class="text-black text-xs">✓</span>
                     </button>
                     
                     <span class="text-sm text-zinc-300" :class="{ 'line-through text-zinc-600': sub.status === 'completed' }">
                        {{ sub.title }}
                     </span>
                </div>
            </div>
        </div>

        <!-- Description -->
        <div v-if="task.description" class="bg-zinc-800/30 p-4 rounded-xl border border-white/5">
            <p class="text-sm text-zinc-400 italic">"{{ task.description }}"</p>
        </div>

      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue';

const props = defineProps({
  task: { type: Object, required: true },
  moodColor: { type: String, default: '#a855f7' }
});

const emit = defineEmits(['close', 'complete-subtask', 'update-status', 'session-update']);

// Timer Logic
const totalSeconds = ref(props.task.estimated_duration ? props.task.estimated_duration * 60 : 25 * 60);
const remainingSeconds = ref(totalSeconds.value);
const isActive = ref(false);
let interval = null;

// Circle Progress
const radius = 88;
const circumference = 2 * Math.PI * radius;
const dashOffset = computed(() => {
    return circumference - (remainingSeconds.value / totalSeconds.value) * circumference;
});

// Formatted Time
const formattedTime = computed(() => {
    const m = Math.floor(remainingSeconds.value / 60).toString().padStart(2, '0');
    const s = (remainingSeconds.value % 60).toString().padStart(2, '0');
    return `${m}:${s}`;
});

const toggleTimer = () => {
    isActive.value = !isActive.value;
    emit('update-status', isActive.value); // Tell parent working state changed
    
    if (isActive.value) {
        interval = setInterval(() => {
            if (remainingSeconds.value > 0) {
                remainingSeconds.value--;
                
                // Every minute, emit session update for XP
                if (remainingSeconds.value % 60 === 0) {
                    emit('session-update', 1); // 1 minute elapsed
                }
            } else {
                // Done
                isActive.value = false;
                clearInterval(interval);
                emit('update-status', false);
                // Play sound?
            }
        }, 1000);
    } else {
        clearInterval(interval);
    }
};

const resetTimer = () => {
    isActive.value = false;
    clearInterval(interval);
    emit('update-status', false);
    remainingSeconds.value = totalSeconds.value;
};

const toggleSubtask = (sub) => {
    // Optimistic update logic handled by parent usually, but here we emit event
    emit('complete-subtask', sub);
};

onMounted(() => {
    // If task has duration, use it
    if (props.task.estimated_duration) {
        totalSeconds.value = props.task.estimated_duration * 60;
        remainingSeconds.value = totalSeconds.value;
    }
});

onUnmounted(() => {
    clearInterval(interval);
    if(isActive.value) emit('update-status', false);
});
</script>

<style scoped>
/* Custom scrollbar matching dashboard */
.custom-scrollbar::-webkit-scrollbar { width: 6px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #3f3f46; border-radius: 3px; }
</style>
