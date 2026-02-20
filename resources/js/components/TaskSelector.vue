<template>
  <div class="min-h-screen bg-black text-white relative overflow-hidden">
    <!-- Background Effects -->
    <ParticlesBg :color="moodColor" :count="20" />
    <div 
      class="fixed top-0 left-1/2 -translate-x-1/2 w-[800px] h-[400px] rounded-full blur-[160px] opacity-20 pointer-events-none transition-colors duration-1000 animate-ambient"
      :style="{ backgroundColor: moodColor }"
    ></div>
    <div 
      class="fixed bottom-0 right-0 w-[500px] h-[300px] rounded-full blur-[120px] opacity-10 pointer-events-none transition-colors duration-1000 animate-ambient-alt"
      :style="{ backgroundColor: moodColor }"
    ></div>

    <div class="relative z-10 max-w-2xl mx-auto px-4 py-8 sm:py-12">

      <!-- Header (compact) -->
      <div class="text-center mb-6 animate-slide-down">
        <div class="text-4xl mb-2 animate-bounce-slow">{{ moodIcon }}</div>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mb-1">
          Mau ngerjain apa?
        </h1>
        <p class="text-zinc-500 text-sm">Pilih tugas atau buat yang baru.</p>
      </div>

      <!-- Create New Task -->
      <div class="mb-5 bg-zinc-900/50 backdrop-blur-xl border border-white/5 rounded-2xl p-4 animate-fade-up card-hover" style="animation-delay: 0.1s;">
        <div class="relative">
          <input
            v-model="newTaskInput"
            @keydown.enter="createTask"
            type="text"
            class="w-full px-4 py-3.5 bg-zinc-950/60 border border-zinc-800 rounded-xl text-zinc-100 placeholder-zinc-600 focus:outline-none focus:ring-2 transition-all duration-300 focus:border-transparent"
            :style="{ '--tw-ring-color': moodColor + '50' }"
            placeholder="Contoh: &quot;Belajar Matematika 2 jam&quot;"
          />
          <button 
            @click="createTask"
            :disabled="!newTaskInput.trim() || isCreating"
            class="absolute right-2 top-1/2 -translate-y-1/2 px-4 py-2 rounded-xl font-semibold text-sm transition-all duration-300 disabled:opacity-30 active:scale-95 hover:shadow-lg"
            :style="{ background: `linear-gradient(135deg, ${moodColor}30, ${moodColor}15)`, color: moodColor, border: `1px solid ${moodColor}20` }"
          >
            <span v-if="isCreating" class="animate-spin inline-block">⏳</span>
            <span v-else>✨ Buat</span>
          </button>
        </div>
      </div>

      <!-- Search & Filters -->
      <div v-if="tasks.length > 0" class="mb-4 space-y-3 animate-fade-up" style="animation-delay: 0.15s;">
        <!-- Search -->
        <div class="relative group/search">
          <span class="absolute left-3 top-1/2 -translate-y-1/2 text-zinc-600 transition-all group-focus-within/search:text-zinc-400">🔍</span>
          <input
            v-model="searchQuery"
            type="text"
            class="w-full pl-9 pr-4 py-2.5 bg-zinc-900/50 border border-zinc-800/50 rounded-xl text-zinc-200 placeholder-zinc-600 focus:outline-none focus:ring-1 transition-all text-sm focus:border-transparent"
            :style="{ '--tw-ring-color': moodColor + '30' }"
            placeholder="Cari tugas..."
          />
          <button 
            v-if="searchQuery"
            @click="searchQuery = ''"
            class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-600 hover:text-zinc-400 text-xs transition-all hover:scale-125 active:scale-90"
          >✕</button>
        </div>

        <!-- Filter Chips -->
        <div class="flex items-center gap-2 flex-wrap">
          <button
            v-for="filter in filterOptions"
            :key="filter.key"
            @click="activeFilter = filter.key"
            class="px-3 py-1.5 rounded-lg text-xs font-medium transition-all duration-200 border active:scale-95"
            :class="activeFilter === filter.key 
              ? 'border-transparent text-black shadow-lg' 
              : 'border-zinc-800 text-zinc-500 hover:text-zinc-300 hover:border-zinc-700 bg-zinc-900/50'"
            :style="activeFilter === filter.key ? { background: `linear-gradient(135deg, ${moodColor}, ${moodColor}cc)`, boxShadow: `0 2px 12px ${moodColor}25` } : {}"
          >
            {{ filter.label }}
          </button>
          <span class="text-xs text-zinc-700 ml-auto tabular-nums">{{ filteredTasks.length }} tugas</span>
        </div>
      </div>

      <!-- Task List -->
      <div v-if="isLoading" class="text-center py-12">
        <div class="text-3xl mb-2 animate-bounce">⏳</div>
        <p class="text-zinc-500 text-sm">Memuat...</p>
      </div>

      <div v-else-if="tasks.length === 0" class="text-center py-12 animate-fade-up" style="animation-delay: 0.2s;">
        <div class="text-5xl mb-3 animate-bounce-slow">📝</div>
        <p class="text-zinc-400 font-medium">Belum ada tugas.</p>
        <p class="text-zinc-600 text-xs mt-1">Ketik di atas untuk mulai!</p>
      </div>

      <!-- Compact Scrollable Task List -->
      <div v-else class="max-h-[360px] overflow-y-auto pr-1 space-y-2 custom-scroll">
        <button
          v-for="(task, idx) in filteredTasks"
          :key="task.id"
          @click="selectTask(task)"
          class="w-full text-left group animate-fade-up"
          :style="{ animationDelay: `${0.2 + idx * 0.05}s` }"
        >
          <div 
            class="relative overflow-hidden rounded-xl p-4 border border-zinc-800/50 bg-zinc-900/40 backdrop-blur-sm hover:bg-zinc-800/50 hover:border-zinc-700/50 transition-all duration-300 hover:translate-x-1 active:scale-[0.995] card-hover"
          >
            <!-- Priority Line with glow -->
            <div 
              class="absolute top-0 left-0 w-1 h-full transition-all duration-300"
              :class="{
                'bg-red-500 shadow-red-500/50 shadow-lg': task.priority === 'urgent',
                'bg-orange-400 shadow-orange-400/50 shadow-lg': task.priority === 'high',
                'bg-blue-400': task.priority === 'medium',
                'bg-zinc-700': task.priority === 'low'
              }"
            ></div>

            <div class="flex items-center justify-between pl-3 gap-3">
              <div class="flex-1 min-w-0">
                <h3 class="text-sm font-semibold text-white truncate transition-colors" :style="{ color: 'white' }">
                  <span class="group-hover:bg-gradient-to-r group-hover:bg-clip-text group-hover:text-transparent transition-all" :style="{ '--tw-gradient-from': '#fff', '--tw-gradient-to': moodColor }">
                    {{ task.title }}
                  </span>
                </h3>
                <div class="flex items-center gap-2 mt-1">
                  <span 
                    class="text-[10px] uppercase tracking-wider px-1.5 py-0.5 rounded font-bold"
                    :class="{
                      'bg-red-500/15 text-red-400': task.priority === 'urgent',
                      'bg-orange-500/15 text-orange-400': task.priority === 'high',
                      'bg-blue-500/15 text-blue-400': task.priority === 'medium',
                      'bg-zinc-700/40 text-zinc-500': task.priority === 'low'
                    }"
                  >{{ task.priority }}</span>
                  <span v-if="task.subtasks && task.subtasks.length > 0" class="text-[10px] text-zinc-600">
                    {{ completedSubtasks(task) }}/{{ task.subtasks.length }} langkah
                  </span>
                  <span v-if="task.created_at" class="text-[10px] text-zinc-700">
                    {{ formatDate(task.created_at) }}
                  </span>
                </div>
              </div>

              <!-- Mini Progress Ring -->
              <div class="flex items-center gap-2 flex-shrink-0">
                <div v-if="task.subtasks && task.subtasks.length > 0" class="relative w-9 h-9">
                  <svg class="w-9 h-9 transform -rotate-90">
                    <circle cx="18" cy="18" r="14" stroke="currentColor" stroke-width="2.5" fill="transparent" class="text-zinc-800" />
                    <circle cx="18" cy="18" r="14" stroke="currentColor" stroke-width="2.5" fill="transparent" 
                            :style="{ color: getProgressColor(task) }"
                            :stroke-dasharray="87.96" 
                            :stroke-dashoffset="87.96 - (completedSubtasks(task) / task.subtasks.length) * 87.96" 
                            class="transition-all duration-500"
                            stroke-linecap="round" />
                  </svg>
                  <span class="absolute inset-0 flex items-center justify-center text-[8px] font-bold" :style="{ color: getProgressColor(task) }">
                    {{ Math.round((completedSubtasks(task) / task.subtasks.length) * 100) }}%
                  </span>
                </div>
                <span class="text-zinc-700 group-hover:translate-x-1 transition-transform duration-300" :style="{ color: moodColor + '60' }">→</span>
              </div>
            </div>
          </div>
        </button>

        <!-- No results from search/filter -->
        <div v-if="filteredTasks.length === 0" class="text-center py-8">
          <p class="text-zinc-600 text-sm">Tidak ada tugas yang cocok.</p>
        </div>
      </div>

      <!-- Footer Actions -->
      <div class="flex items-center justify-center gap-4 mt-6 animate-fade-up" style="animation-delay: 0.5s;">
        <button 
          @click="$emit('change-mood')"
          class="text-zinc-600 hover:text-zinc-400 text-xs transition-all hover:scale-105 active:scale-95"
        >
          Ganti Mood
        </button>
        <span class="text-zinc-800">•</span>
        <button 
          @click="$emit('logout')"
          class="text-zinc-600 hover:text-red-400 text-xs transition-all hover:scale-105 active:scale-95"
        >
          Keluar
        </button>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';
import ParticlesBg from './ParticlesBg.vue';

const props = defineProps({
  user:  { type: Object, default: () => ({}) },
  mood:  { type: Object, default: null },
  token: { type: String, default: '' }
});

const emit = defineEmits(['select-task', 'change-mood', 'logout']);

const moodColor = computed(() => props.mood?.color_hex || '#a855f7');
const moodIcon  = computed(() => props.mood?.icon || '✨');

// Filter options
const filterOptions = [
  { key: 'all', label: 'Semua' },
  { key: 'newest', label: 'Terbaru' },
  { key: 'priority', label: 'Prioritas' },
  { key: 'in-progress', label: 'Dikerjakan' },
];

// State
const tasks = ref([]);
const newTaskInput = ref('');
const isLoading = ref(true);
const isCreating = ref(false);
const searchQuery = ref('');
const activeFilter = ref('all');

// Filtered & sorted tasks
const filteredTasks = computed(() => {
  let result = [...tasks.value];

  // Search
  if (searchQuery.value.trim()) {
    const q = searchQuery.value.toLowerCase().trim();
    result = result.filter(t => t.title.toLowerCase().includes(q));
  }

  // Filter
  if (activeFilter.value === 'newest') {
    result.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
  } else if (activeFilter.value === 'priority') {
    const priorityOrder = { urgent: 0, high: 1, medium: 2, low: 3 };
    result.sort((a, b) => (priorityOrder[a.priority] || 3) - (priorityOrder[b.priority] || 3));
  } else if (activeFilter.value === 'in-progress') {
    result = result.filter(t => {
      if (!t.subtasks || t.subtasks.length === 0) return true; // No subtasks = not started
      const done = t.subtasks.filter(s => s.status === 'completed').length;
      return done > 0 && done < t.subtasks.length; // Partially done
    });
  }

  return result;
});

const completedSubtasks = (task) => {
  if (!task.subtasks) return 0;
  return task.subtasks.filter(s => s.status === 'completed').length;
};

const getProgressColor = (task) => {
  const pct = task.subtasks ? (completedSubtasks(task) / task.subtasks.length) * 100 : 0;
  if (pct >= 100) return '#4ade80';
  return moodColor.value;
};

const formatDate = (dateStr) => {
  if (!dateStr) return '';
  const d = new Date(dateStr);
  const now = new Date();
  const diffMs = now - d;
  const diffH = Math.floor(diffMs / (1000 * 60 * 60));
  if (diffH < 1) return 'Baru saja';
  if (diffH < 24) return `${diffH}h`;
  const diffD = Math.floor(diffH / 24);
  if (diffD < 7) return `${diffD}d`;
  return d.toLocaleDateString();
};

const fetchTasks = async () => {
  isLoading.value = true;
  try {
    const res = await axios.get('/api/tasks', {
      headers: { Authorization: `Bearer ${props.token}` }
    });
    tasks.value = res.data.data || [];
  } catch (e) {
    console.error('Failed to fetch tasks:', e);
  } finally {
    isLoading.value = false;
  }
};

const createTask = async () => {
  const input = newTaskInput.value.trim();
  if (!input || isCreating.value) return;
  
  isCreating.value = true;
  newTaskInput.value = '';

  try {
    const createRes = await axios.post('/api/tasks', { title: input }, {
      headers: { Authorization: `Bearer ${props.token}` }
    });
    const parentTask = createRes.data.data;

    // AI Breakdown
    try {
      const breakdownRes = await axios.post(`/api/tasks/${parentTask.id}/breakdown`, {}, {
        headers: { Authorization: `Bearer ${props.token}` }
      });
      emit('select-task', breakdownRes.data.data);
    } catch (breakdownErr) {
      console.error('Breakdown failed:', breakdownErr);
      emit('select-task', parentTask);
    }
  } catch (e) {
    console.error('Failed to create task:', e);
  } finally {
    isCreating.value = false;
  }
};

const selectTask = (task) => {
  emit('select-task', task);
};

onMounted(() => {
  fetchTasks();
});
</script>

<style scoped>
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(16px); }
  to { opacity: 1; transform: translateY(0); }
}
@keyframes slideDown {
  from { opacity: 0; transform: translateY(-12px); }
  to { opacity: 1; transform: translateY(0); }
}
@keyframes ambient {
  0%, 100% { transform: translateX(-50%) scale(1); opacity: 0.2; }
  50% { transform: translateX(-50%) scale(1.1); opacity: 0.3; }
}
@keyframes ambientAlt {
  0%, 100% { transform: scale(1); opacity: 0.1; }
  50% { transform: scale(1.15); opacity: 0.15; }
}
@keyframes bounceSlow {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-6px); }
}

.animate-fade-up { animation: fadeUp 0.5s ease-out both; }
.animate-slide-down { animation: slideDown 0.4s ease-out both; }
.animate-ambient { animation: ambient 8s ease-in-out infinite; }
.animate-ambient-alt { animation: ambientAlt 10s ease-in-out infinite; }
.animate-bounce-slow { animation: bounceSlow 2s ease-in-out infinite; }

.card-hover {
  transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
}
.card-hover:hover {
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25), 0 0 0 1px rgba(255,255,255,0.05);
}

.custom-scroll::-webkit-scrollbar {
  width: 3px;
}
.custom-scroll::-webkit-scrollbar-track {
  background: transparent;
}
.custom-scroll::-webkit-scrollbar-thumb {
  background: #3f3f46;
  border-radius: 3px;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}
.animate-spin {
  animation: spin 1s linear infinite;
}
</style>
