<template>
  <div class="min-h-screen bg-black text-white relative overflow-hidden">
    <!-- Background -->
    <ParticlesBg :color="moodColor" :count="12" />
    <div 
      class="fixed top-0 left-1/2 -translate-x-1/2 w-[600px] h-[300px] rounded-full blur-[140px] opacity-15 pointer-events-none transition-colors duration-1000"
      :style="{ backgroundColor: moodColor }"
    ></div>

    <!-- Main Content -->
    <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 py-8 sm:py-12">

      <!-- ===== 1. HEADER MOTIVASI ===== -->
      <header class="mb-8 animate-fade-up">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
          <div class="flex items-center gap-3 sm:gap-4">
            <button 
              @click="$emit('go-back')"
              class="text-zinc-500 hover:text-white transition-colors p-2.5 sm:p-3 rounded-xl hover:bg-zinc-800/50 group"
              title="Kembali"
            >
              <svg class="w-5 h-5 sm:w-6 sm:h-6 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
              </svg>
            </button>
            <div>
              <h1 class="text-2xl sm:text-3xl font-bold tracking-tight flex items-center gap-2">
                <span class="bg-gradient-to-r bg-clip-text text-transparent" :style="{ backgroundImage: `linear-gradient(135deg, #fff 0%, ${moodColor} 100%)` }">Riwayat</span>
                <span class="hidden sm:inline text-2xl">📜</span>
              </h1>
              <p class="text-zinc-500 text-[11px] sm:text-sm mt-0.5 italic">"Setiap langkah kecil = progress besar."</p>
            </div>
          </div>
          
          <div class="flex items-center justify-between sm:justify-end gap-3">
            <!-- Coin Balance (Mobile friendly) -->
            <button 
              @click="$emit('go-shop')"
              class="text-amber-400 hover:text-amber-300 text-xs sm:text-sm px-3 py-2 rounded-xl hover:bg-zinc-800/50 border border-zinc-800/50 font-bold transition-all flex items-center gap-2"
            >
              <span class="text-base sm:text-lg">🪙</span>
              <span>{{ user.f_coins || 0 }}</span>
            </button>
          </div>
        </div>

        <!-- Search & Filter Bar -->
        <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
          <div class="flex-1 relative">
            <svg class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-zinc-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input 
              v-model="searchQuery"
              class="w-full pl-11 pr-4 py-3 bg-zinc-900/50 border border-zinc-800/50 rounded-xl text-sm text-zinc-200 placeholder-zinc-600 focus:outline-none focus:border-zinc-700 focus:ring-1 transition-all"
              :style="{ '--tw-ring-color': moodColor + '30' }"
              placeholder="Cari misi..."
            />
          </div>
          <div class="w-full sm:w-40">
            <CustomSelect
              v-model="activeFilter"
              :options="statusFilters"
              placeholder="Semua Status"
              :moodColor="moodColor"
            />
          </div>
        </div>
      </header>

      <!-- ===== 2. STATS SNAPSHOT ===== -->
      <div class="mb-8 animate-fade-up" style="animation-delay: 0.1s;">
        <div class="flex items-center gap-2 sm:gap-3 flex-wrap">
          <div class="flex items-center gap-2 px-3 sm:px-4 py-2 sm:py-2.5 rounded-xl bg-orange-500/10 border border-orange-500/20">
            <span class="text-sm sm:text-base">🔥</span>
            <span class="text-[12px] sm:text-sm font-bold text-orange-400">Streak {{ streakDays }} hari</span>
          </div>
          <div class="flex items-center gap-2 px-3 sm:px-4 py-2 sm:py-2.5 rounded-xl border" :style="{ backgroundColor: moodColor + '10', borderColor: moodColor + '20' }">
            <span class="text-sm sm:text-base">⭐</span>
            <span class="text-[12px] sm:text-sm font-bold" :style="{ color: moodColor }">XP +{{ totalXpEarned }}</span>
          </div>
          <div class="flex items-center gap-2 px-3 sm:px-4 py-2 sm:py-2.5 rounded-xl bg-emerald-500/10 border border-emerald-500/20">
            <span class="text-sm sm:text-base">✅</span>
            <span class="text-[12px] sm:text-sm font-bold text-emerald-400">{{ completedTasks.length }} selesai</span>
          </div>
        </div>
      </div>

      <!-- ===== 3. TASKS HISTORY ===== -->
      <div class="animate-fade-up" style="animation-delay: 0.2s;">

        <!-- Filter Actions Row -->
        <div class="mb-6 flex items-center justify-between">
          <div class="text-xs text-zinc-500 font-medium uppercase tracking-wider">
            {{ pendingCount }} aktif · {{ completedTasks.length }} selesai
          </div>
          <div class="flex items-center gap-2">
            <div class="hidden sm:block w-40">
              <CustomSelect
                v-model="priorityFilter"
                :options="filterPriorityOptions"
                :placeholder="'Semua Prioritas'"
                :moodColor="moodColor"
              />
            </div>
          </div>
        </div>

        <!-- Loading -->
        <div v-if="loading" class="text-center py-16">
          <span class="text-4xl animate-spin inline-block">⏳</span>
          <p class="text-zinc-500 text-sm mt-4">Memuat...</p>
        </div>

        <!-- Empty -->
        <div v-else-if="filteredTasks.length === 0" class="text-center py-16">
          <span class="text-5xl mb-4 block">📋</span>
          <p class="text-zinc-400 font-medium text-lg">Belum ada tugas</p>
          <p class="text-zinc-600 mt-2">Tambah tugas pertamamu!</p>
        </div>

        <!-- Timeline Groups -->
        <div v-else class="relative">
          <div class="absolute left-[18px] sm:left-[22px] top-2 bottom-2 w-[2px] sm:w-[3px] rounded-full" :style="{ backgroundColor: moodColor + '15' }"></div>

          <div v-for="(group, gIdx) in timelineGroups" :key="group.label" class="mb-8 last:mb-0">
            <!-- Date Group Header -->
            <div class="flex items-center gap-3 sm:gap-4 mb-4 relative z-10">
              <div 
                class="w-[38px] h-[38px] sm:w-[46px] sm:h-[46px] rounded-full flex items-center justify-center text-sm sm:text-lg font-bold flex-shrink-0 border-2 sm:border-[3px] transition-all"
                :class="group.isToday ? 'animate-node-glow' : ''"
                :style="{ 
                  backgroundColor: group.isToday ? moodColor + '25' : '#18181b', 
                  borderColor: group.isToday ? moodColor : '#3f3f46',
                  color: group.isToday ? moodColor : '#71717a',
                  boxShadow: group.isToday ? `0 0 20px ${moodColor}40, 0 0 40px ${moodColor}15` : 'none'
                }"
              >
                {{ group.isToday ? '◉' : '●' }}
              </div>
              <div>
                <h3 class="text-sm sm:text-base font-bold" :style="{ color: group.isToday ? moodColor : '#d4d4d8' }">{{ group.label }}</h3>
                <p class="text-[10px] sm:text-[11px] text-zinc-500">{{ group.tasks.length }} tugas</p>
              </div>
            </div>

            <!-- Motivational Microcopy (between groups) -->
            <div v-if="gIdx === 0 && completedTasks.length > 1" class="ml-10 sm:ml-12 mb-4">
              <span class="text-[10px] sm:text-xs text-zinc-500 italic inline-flex items-center gap-1.5 px-2.5 sm:py-1.5 rounded-lg bg-zinc-900/30 border border-zinc-800/30">
                ✨ {{ motivationalCopy }}
              </span>
            </div>

            <!-- Task Cards in this group -->
            <transition-group name="list" tag="div" class="space-y-3 ml-10 sm:ml-14">
              <div 
                v-for="(task, tIdx) in group.tasks" 
                :key="task.id"
                class="group rounded-2xl backdrop-blur border transition-all duration-300 relative overflow-hidden"
                :class="[
                  task.completed 
                    ? 'bg-zinc-900/20 border-zinc-800/30' 
                    : isLatestTask(task) 
                      ? 'bg-zinc-900/50 border-zinc-700/60 active-task-card' 
                      : 'bg-zinc-900/30 border-zinc-800/40 hover:border-zinc-700/60'
                ]"
                :style="isLatestTask(task) && !task.completed ? { boxShadow: `0 0 30px ${moodColor}20, 0 0 60px ${moodColor}08, inset 0 0 0 1px ${moodColor}25` } : {}"
              >
                <!-- Glow accent for latest task -->
                <div 
                  v-if="isLatestTask(task) && !task.completed" 
                  class="absolute top-0 left-0 right-0 h-[2px]"
                  :style="{ background: `linear-gradient(90deg, transparent, ${moodColor}, transparent)` }"
                ></div>
                <!-- Active task indicator badge -->
                <div
                  v-if="isLatestTask(task) && !task.completed"
                  class="absolute top-3 right-3 flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest animate-active-pulse"
                  :style="{ backgroundColor: moodColor + '15', color: moodColor, border: `1px solid ${moodColor}30` }"
                >
                  <span class="w-1.5 h-1.5 rounded-full animate-ping-slow" :style="{ backgroundColor: moodColor }"></span>
                  {{ 'Aktif' }}
                </div>

                <!-- Task Row -->
                <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4 px-4 sm:px-5 py-4">
                  <div class="flex items-center gap-3 sm:gap-4 w-full">
                    <!-- Expand -->
                    <button 
                      v-if="task.subtasks && task.subtasks.length > 0"
                      @click="toggleExpand(task)"
                      class="text-zinc-500 hover:text-white transition-all flex-shrink-0 duration-200"
                      :class="{ 'rotate-90': task.expanded }"
                    >
                      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                    </button>
                    <div v-else class="w-5 flex-shrink-0"></div>

                    <!-- State Icon -->
                    <div class="flex-shrink-0 w-7 h-7 rounded-lg flex items-center justify-center text-sm"
                      :class="taskStateClass(task)"
                    >
                      {{ taskStateIcon(task) }}
                    </div>

                    <!-- Checkbox -->
                    <button 
                      @click="toggleTask(task)"
                      class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all flex-shrink-0 hover:scale-110 active:scale-90 check-btn"
                      :style="{ 
                        borderColor: task.completed ? moodColor : '#52525b',
                        backgroundColor: task.completed ? moodColor : 'transparent',
                        boxShadow: task.completed ? `0 0 10px ${moodColor}30` : 'none'
                      }"
                    >
                      <span v-if="task.completed" class="text-black text-xs font-bold check-mark">✓</span>
                    </button>

                    <!-- Title + Progress -->
                    <div class="flex-1 min-w-0">
                      <span 
                        class="text-sm sm:text-base font-medium block transition-all truncate"
                        :class="task.completed ? 'line-through text-zinc-600' : 'text-zinc-200'"
                      >{{ task.title }}</span>
                      <!-- Deadline badge -->
                      <span 
                        v-if="task.deadline && !task.completed"
                        class="text-[10px] text-zinc-500 mr-2 inline-flex items-center gap-1"
                      >
                        📅 {{ formatDeadline(task.deadline) }}
                      </span>
                    </div>

                    <!-- XP Badge (animated) -->
                    <span 
                      v-if="task.xp_reward && task.completed" 
                      class="text-[10px] sm:text-xs px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-lg font-bold inline-flex items-center gap-1 xp-badge"
                      :style="{ backgroundColor: moodColor + '15', color: moodColor }"
                    >
                      <span class="xp-sparkle">✨</span> +{{ task.xp_reward }}
                    </span>
                  </div>

                  <!-- Inline Progress Bar (████░░ style) -->
                  <div v-if="task.subtasks && task.subtasks.length > 0" class="flex items-center gap-2 pl-14 sm:pl-0 sm:mt-1">
                    <div class="flex items-center gap-0.5 text-[9px] sm:text-[11px] font-mono leading-none">
                      <span v-for="i in Math.min(task.subtasks.length, 6)" :key="i" 
                        :style="{ color: i <= completedSubtaskCount(task) ? moodColor : '#3f3f46' }"
                      >█</span>
                    </div>
                    <span class="text-[10px] sm:text-[11px] font-semibold" :style="{ color: subtaskProgress(task) >= 100 ? '#22c55e' : moodColor }">{{ Math.round(subtaskProgress(task)) }}%</span>
                  </div>

                  <!-- Bottom Actions Row for Mobile / Right side for Desktop -->
                  <div class="flex items-center justify-between sm:justify-end gap-2 pl-14 sm:pl-0 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity mt-2 sm:mt-0">
                    <!-- Priority Label (Game Style) -->
                    <span 
                      v-if="task.priority && !task.completed"
                      class="text-[10px] sm:text-[11px] px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-lg font-bold inline-flex items-center gap-1"
                      :class="priorityLabelClass(task.priority)"
                    >
                      {{ priorityLabel(task.priority) }}
                    </span>
                    <div v-else class="flex-1 sm:hidden"></div>

                    <div class="flex items-center gap-2">
                      <button 
                        v-if="!task.completed"
                        @click="$emit('select-task', task)"
                        class="text-[11px] sm:text-xs px-2.5 sm:px-3 py-1.5 rounded-lg font-bold transition-all hover:scale-105 active:scale-95"
                        :style="{ backgroundColor: moodColor, color: '#000' }"
                      >🎯 Fokus</button>
                      <button 
                        @click="deleteTask(task)"
                        class="text-xs p-1.5 sm:p-2 rounded-lg hover:bg-red-500/20 text-zinc-600 hover:text-red-400 transition-all"
                      >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Subtasks (Collapsible) -->
                <transition
                  enter-active-class="transition-all duration-200 ease-out"
                  enter-from-class="max-h-0 opacity-0"
                  enter-to-class="max-h-[400px] opacity-100"
                  leave-active-class="transition-all duration-150 ease-in"
                  leave-from-class="max-h-[400px] opacity-100"
                  leave-to-class="max-h-0 opacity-0"
                >
                  <div v-if="task.expanded && task.subtasks && task.subtasks.length > 0" class="overflow-hidden">
                    <div class="px-4 sm:px-5 pb-5 pt-0">
                      <div class="w-full h-1 bg-zinc-800/50 rounded-full mb-3 overflow-hidden ml-10 sm:ml-14">
                        <div class="h-full rounded-full transition-all duration-500" :style="{ width: subtaskProgress(task) + '%', backgroundColor: moodColor }"></div>
                      </div>
                      <ul class="space-y-3 ml-12 sm:ml-18 border-l-2 border-zinc-800/50 pl-4">
                        <li v-for="sub in task.subtasks" :key="sub.id" class="flex items-center gap-3">
                          <button 
                            @click="toggleSubtask(sub)"
                            class="w-3.5 h-3.5 sm:w-4 sm:h-4 rounded-full border flex items-center justify-center transition-all flex-shrink-0 hover:scale-110"
                            :style="{ borderColor: sub.completed ? moodColor : '#3f3f46', backgroundColor: sub.completed ? moodColor : 'transparent' }"
                          >
                            <span v-if="sub.completed" class="text-black text-[9px] sm:text-[10px] font-bold">✓</span>
                          </button>
                          <span class="text-[13px] sm:text-sm flex-1 transition-all" :class="sub.completed ? 'line-through text-zinc-600' : 'text-zinc-400'">{{ sub.title }}</span>
                        </li>
                      </ul>
                    </div>
                  </div>
                </transition>
              </div>
            </transition-group>
          </div>

          <!-- Show More Button -->
          <button 
            v-if="filteredTasks.length > visibleCount"
            @click="showMore"
            class="w-[calc(100%-40px)] sm:w-[calc(100%-56px)] text-center py-4 text-sm font-medium rounded-xl border border-zinc-800/40 hover:border-zinc-700 text-zinc-500 hover:text-white transition-all bg-zinc-900/20 hover:bg-zinc-900/40 mt-4 ml-10 sm:ml-14"
          >
            Tampilkan lagi ({{ filteredTasks.length - visibleCount }} lagi)
          </button>

          <!-- Dynamic Empty Space / End of List -->
          <div v-if="filteredTasks.length <= visibleCount" class="ml-10 sm:ml-14 mt-6 mb-2">
            <div class="flex items-center gap-3 sm:gap-4 p-4 sm:p-5 rounded-2xl bg-zinc-900/20 border border-dashed border-zinc-800/40">
              <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl flex items-center justify-center text-base sm:text-lg" :style="{ backgroundColor: moodColor + '10' }">
                {{ endOfListEmoji }}
              </div>
              <div class="min-w-0">
                <p class="text-[13px] sm:text-sm text-zinc-400 font-medium truncate">{{ endOfListMessage }}</p>
                <p class="text-[10px] sm:text-[11px] text-zinc-600 mt-0.5 truncate">{{ endOfListSub }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Floating AI Companion -->
      <!-- Floating AI Companion -->
      <AIChatBubble 
        :moodColor="moodColor" 
        :user="user"
        :token="token"
        @go-shop="$emit('go-shop')"
        @update-user="$emit('update-user-stats')"
      />

      <!-- Footer -->
      <footer class="mt-12 text-center text-zinc-700 text-sm">
        FokusinAja ✨
      </footer>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import ParticlesBg from './ParticlesBg.vue';
import AIChatBubble from './AIChatBubble.vue';
import CustomSelect from './CustomSelect.vue';
import { VueDatePicker } from '@vuepic/vue-datepicker';
import '@vuepic/vue-datepicker/dist/main.css';
import axios from 'axios';

const props = defineProps({
  user: { type: Object, default: () => ({}) },
  mood: { type: Object, default: () => ({}) },
  token: { type: String, default: '' },
  mode: { type: String, default: null },
  themeColor: { type: String, default: '#a855f7' },
  themeColorRgb: { type: String, default: '168, 85, 247' },
  mutateUserStats: { type: Function, default: () => {} }
});

const emit = defineEmits(['go-back', 'select-task', 'open-theme-selector', 'go-shop', 'update-user-stats']);

// ---- Translations ----
// ---- Translations (Removed - Indonesian Only) ----
// const t = computed(() => translations[props.lang]);

// ---- Mood Theme (Mode-Based) ----
const modeColors = { chill: '#10b981', focus: '#3b82f6', beast: '#ef4444' };
const moodColor = computed(() => props.themeColor);

// ---- State ----
const tasks = ref([]);
const newTaskInput = ref('');
const aiLoading = ref(false);
const loading = ref(true);
const activeFilter = ref('all');
const priorityFilter = ref('all');
const sortBy = ref('priority');
const breakdownLoading = ref({});
const chatTrigger = ref(0);
const chatType = ref('idle');
const visibleCount = ref(20); // More tasks visible in timeline mode
const searchQuery = ref('');
const streakDays = ref(0);

// Advanced form state
const showAdvanced = ref(false);
const advDeadline = ref(null);
const advDuration = ref('');
const advPriority = ref('auto');

// Options for CustomSelect
const durationOptions = computed(() => [
  { value: '', label: '-' },
  { value: '15', label: '15 Menit' },
  { value: '30', label: '30 Menit' },
  { value: '60', label: '1 Jam' },
  { value: '120', label: '2 Jam' },
  { value: '240', label: '4 Jam' },
  { value: '1440', label: '1 Hari' },
]);

const priorityOptions = computed(() => [
  { value: 'auto', label: '🤖 AI Auto' },
  { value: 'urgent', label: '🔥 High Impact' },
  { value: 'high', label: '⚡ Quick Win' },
  { value: 'medium', label: '🧠 Medium' },
  { value: 'low', label: '🌿 Chill Task' },
]);

// Options for Priority Filter
const filterPriorityOptions = computed(() => [
  { value: 'all', label: 'Semua Prioritas' },
  { value: 'urgent', label: '🔥 High Impact' },
  { value: 'high', label: '⚡ Quick Win' },
  { value: 'medium', label: '🧠 Medium' },
  { value: 'low', label: '🌿 Chill Task' },
]);

// ---- Computed Filters ----
const statusFilters = computed(() => [
  { value: 'all', label: 'Semua' },
  { value: 'pending', label: 'Aktif' },
  { value: 'completed', label: 'Selesai' },
]);

const completedTasks = computed(() => tasks.value.filter(t => t.completed));

const filteredTasks = computed(() => {
  let result = [...tasks.value];

  // Status filter
  if (activeFilter.value === 'pending') {
    result = result.filter(t => !t.completed);
  } else if (activeFilter.value === 'completed') {
    result = result.filter(t => t.completed);
  }

  // Priority filter
  if (priorityFilter.value !== 'all') {
    result = result.filter(t => t.priority === priorityFilter.value);
  }

  // Search filter
  if (searchQuery.value.trim()) {
    const q = searchQuery.value.toLowerCase();
    result = result.filter(t => t.title.toLowerCase().includes(q));
  }

  // Sort by newest first for timeline
  result.sort((a, b) => b.id - a.id);

  return result;
});

const visibleTasks = computed(() => filteredTasks.value.slice(0, visibleCount.value));
const pendingCount = computed(() => tasks.value.filter(t => !t.completed).length);

// Total XP earned from completed tasks
const totalXpEarned = computed(() => {
  return completedTasks.value.reduce((sum, t) => sum + (t.xp_reward || 0), 0);
});

// ---- Timeline Grouping ----
const timelineGroups = computed(() => {
  const groups = {};
  const today = new Date();
  const yesterday = new Date(today);
  yesterday.setDate(yesterday.getDate() - 1);

  const toDateStr = (d) => `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
  const todayStr = toDateStr(today);
  const yesterdayStr = toDateStr(yesterday);

  for (const task of visibleTasks.value) {
    // Use task creation date (id-based approximation or deadline)
    let dateStr = todayStr; // Default to today if no date info
    if (task.created_at) {
      const d = new Date(task.created_at);
      dateStr = toDateStr(d);
    }

    if (!groups[dateStr]) {
      let label = dateStr;
      let isToday = false;
      if (dateStr === todayStr) {
        label = 'Hari Ini';
        isToday = true;
      } else if (dateStr === yesterdayStr) {
        label = 'Kemarin';
      } else {
        const d = new Date(dateStr);
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        label = `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
      }
      groups[dateStr] = { label, isToday, tasks: [], dateStr };
    }
    groups[dateStr].tasks.push(task);
  }

  // Sort groups by date descending
  return Object.values(groups).sort((a, b) => b.dateStr.localeCompare(a.dateStr));
});

// ---- Priority Labels (Game Style) ----
const priorityLabel = (p) => {
  const map = {
    urgent: '🔥 High Impact',
    high: '⚡ Quick Win',
    medium: '🧠 Medium',
    low: '🌿 Chill Task',
  };
  return map[p] || p;
};

const priorityLabelClass = (p) => {
  const map = {
    urgent: 'bg-red-500/15 text-red-400 border border-red-500/20',
    high: 'bg-orange-500/15 text-orange-400 border border-orange-500/20',
    medium: 'bg-blue-500/15 text-blue-400 border border-blue-500/20',
    low: 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/20',
  };
  return map[p] || 'bg-zinc-800 text-zinc-400';
};

// ---- Highlight Latest Task ---- 
const isLatestTask = (task) => {
  if (tasks.value.length === 0) return false;
  const pending = tasks.value.filter(t => !t.completed);
  if (pending.length === 0) return false;
  return task.id === pending[0].id;
};

// ---- State Icons ----
const taskStateIcon = (task) => {
  if (task.completed) return '✔';
  if (task.priority === 'urgent') return '🔥';
  if (task.priority === 'high') return '⚡';
  if (task.subtasks && task.subtasks.length > 0 && completedSubtaskCount(task) > 0) return '⏳';
  return '🎯';
};

const taskStateClass = (task) => {
  if (task.completed) return 'bg-emerald-500/15 text-emerald-400';
  if (task.priority === 'urgent') return 'bg-red-500/15 text-red-400';
  if (task.priority === 'high') return 'bg-orange-500/15 text-orange-400';
  return 'bg-zinc-800/50 text-zinc-400';
};

// ---- Motivational Microcopy ----
const motivationalCopies = [
    'Kamu semakin konsisten! 💪',
    'Progres kecil tetap progres! 🚀',
    'Terus gas, kamu on fire! 🔥',
    'Kerja bagus! Jangan berhenti! ✨',
    'Setiap langkah jadi legacy-mu! 🏆',
];

const motivationalCopy = computed(() => {
  return motivationalCopies[Math.floor(Date.now() / 60000) % motivationalCopies.length];
});

// ---- End of List Messages ----
const endOfListMessages = [
    { emoji: '🌟', msg: 'Belum ada aktivitas lagi hari ini', sub: 'Tambahkan tugas baru untuk melanjutkan perjalananmu' },
    { emoji: '🍃', msg: 'Sudah tenang di sini...', sub: 'Istirahat atau mulai tantangan baru?' },
    { emoji: '🚀', msg: 'Siap untuk misi selanjutnya?', sub: 'Buat tugas baru dan taklukkan hari ini!' },
    { emoji: '☕', msg: 'Waktunya ngopi dulu...', sub: 'Atau langsung gas tugas baru?' },
];

const endOfListIdx = computed(() => Math.floor(Date.now() / 120000) % 4);
const endOfListEmoji = computed(() => endOfListMessages[endOfListIdx.value].emoji);
const endOfListMessage = computed(() => endOfListMessages[endOfListIdx.value].msg);
const endOfListSub = computed(() => endOfListMessages[endOfListIdx.value].sub);

// ---- Floating AI Companion (Moved to AIChatBubble.vue) ----

const showMore = () => {
  visibleCount.value += 10;
};

// Reset visible count when filter changes
const resetVisibleCount = () => { visibleCount.value = 20; };
watch(activeFilter, resetVisibleCount);

// ---- Helpers ----
const completedSubtaskCount = (task) => {
  if (!task.subtasks) return 0;
  return task.subtasks.filter(s => s.completed).length;
};

const subtaskProgress = (task) => {
  if (!task.subtasks || task.subtasks.length === 0) return 0;
  return (completedSubtaskCount(task) / task.subtasks.length) * 100;
};

const formatDeadline = (deadline) => {
  if (!deadline) return '';
  const d = new Date(deadline);
  const now = new Date();
  const tomorrow = new Date(now);
  tomorrow.setDate(tomorrow.getDate() + 1);
  
  const timeStr = d.getHours() !== 23 || d.getMinutes() !== 59
    ? ` ${d.getHours().toString().padStart(2, '0')}:${d.getMinutes().toString().padStart(2, '0')}`
    : '';
  
  if (d.toDateString() === now.toDateString()) return 'Hari ini' + timeStr;
  if (d.toDateString() === tomorrow.toDateString()) return 'Besok' + timeStr;
  
  const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
  return `${d.getDate()} ${months[d.getMonth()]}${timeStr}`;
};

// ---- API Methods ----
const fetchTasks = async () => {
  loading.value = true;
  try {
    const response = await axios.get('/api/tasks', {
      headers: { Authorization: `Bearer ${props.token}` }
    });

    tasks.value = response.data.data.map(task => ({
      id: task.id,
      title: task.title,
      completed: task.status === 'completed',
      priority: task.priority,
      xp_reward: task.xp_reward,
      is_generated: task.is_generated,
      deadline: task.deadline || null,
      created_at: task.created_at || null,
      expanded: false,
      subtasks: (task.subtasks || []).map(sub => ({
        id: sub.id,
        title: sub.title,
        completed: sub.status === 'completed',
        xp_reward: sub.xp_reward,
        isSubtask: true,
        parentId: task.id
      }))
    }));
  } catch (error) {
    console.error('Failed to fetch tasks:', error);
  } finally {
    loading.value = false;
  }
};

const fetchStreak = async () => {
  try {
    const res = await axios.get('/api/streaks', {
      headers: { Authorization: `Bearer ${props.token}` }
    });
    streakDays.value = res.data.data?.streak_days || 0;
  } catch (e) {
    console.error('Failed to fetch streak:', e);
  }
};

const addTask = async () => {
  const title = newTaskInput.value.trim();
  if (!title) return;

  let deadline = null;
  const now = new Date();

  if (advDeadline.value) {
    const d = new Date(advDeadline.value);
    const pad = (n) => n.toString().padStart(2, '0');
    deadline = `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())} 23:59:00`;
  } else if (advDuration.value) {
    const mins = parseInt(advDuration.value);
    const future = new Date(now.getTime() + mins * 60000);
    const pad = (n) => n.toString().padStart(2, '0');
    deadline = `${future.getFullYear()}-${pad(future.getMonth()+1)}-${pad(future.getDate())} ${pad(future.getHours())}:${pad(future.getMinutes())}:00`;
  }

  const priorityOverride = advPriority.value !== 'auto' ? advPriority.value : null;

  const tempId = Date.now();
  tasks.value.unshift({
    id: tempId,
    title,
    completed: false,
    priority: priorityOverride || 'medium',
    xp_reward: 50,
    deadline,
    created_at: new Date().toISOString(),
    expanded: false,
    subtasks: [],
    isTemp: true,
  });
  newTaskInput.value = '';

  advDeadline.value = null;
  advDuration.value = '';
  advPriority.value = 'auto';
  showAdvanced.value = false;

  chatType.value = 'success';
  chatTrigger.value++;

  try {
    const payload = { title };
    if (deadline) payload.deadline = deadline;
    if (priorityOverride) payload.priority = priorityOverride;

    const response = await axios.post('/api/tasks', payload, {
      headers: { Authorization: `Bearer ${props.token}` }
    });
    const index = tasks.value.findIndex(t => t.id === tempId);
    if (index !== -1) {
      tasks.value[index] = {
        id: response.data.data.id,
        title: response.data.data.title,
        completed: response.data.data.status === 'completed',
        priority: response.data.data.priority,
        xp_reward: response.data.data.xp_reward,
        deadline: response.data.data.deadline || null,
        created_at: response.data.data.created_at || new Date().toISOString(),
        expanded: false,
        subtasks: [],
      };
    }
  } catch (error) {
    console.error('Failed to create task:', error);
    tasks.value = tasks.value.filter(t => t.id !== tempId);
    chatType.value = 'error';
    chatTrigger.value++;
  }
};

const handleInputFocus = () => {
  if (Math.random() > 0.7) {
    chatType.value = 'typing';
    chatTrigger.value++;
  }
};

const smartAdd = async () => {
  const input = newTaskInput.value.trim();
  if (!input || aiLoading.value) return;

  aiLoading.value = true;
  newTaskInput.value = '';

  try {
    const createResponse = await axios.post('/api/tasks', { title: input }, {
      headers: { Authorization: `Bearer ${props.token}` }
    });
    const parentTask = createResponse.data.data;

    const breakdownResponse = await axios.post(`/api/tasks/${parentTask.id}/breakdown`, {}, {
      headers: { Authorization: `Bearer ${props.token}` }
    });

    const updatedTask = breakdownResponse.data.data;
    tasks.value.unshift({
      id: updatedTask.id,
      title: updatedTask.title,
      completed: updatedTask.status === 'completed',
      priority: updatedTask.priority,
      xp_reward: updatedTask.xp_reward,
      created_at: updatedTask.created_at || new Date().toISOString(),
      expanded: true,
      subtasks: (updatedTask.subtasks || []).map(sub => ({
        id: sub.id,
        title: sub.title,
        completed: sub.status === 'completed',
        xp_reward: sub.xp_reward,
        isSubtask: true,
        parentId: updatedTask.id
      }))
    });
  } catch (error) {
    console.error('AI breakdown failed:', error);
    fetchTasks();
  } finally {
    aiLoading.value = false;
  }
};

const toggleTask = async (task) => {
  if (task.isTemp) return;
  const newStatus = !task.completed;
  task.completed = newStatus;
  tasks.value = [...tasks.value]; // Force update

  try {
    const res = await axios.patch(`/api/tasks/${task.id}`, {
      status: newStatus ? 'completed' : 'pending'
    }, {
      headers: { Authorization: `Bearer ${props.token}` }
    });

    if (res.data.gamification) {
        emit('update-user-stats');
    }
  } catch (error) {
    console.error('Failed to toggle task:', error);
    task.completed = !newStatus;
  }
};

const toggleSubtask = async (subtaskItem) => {
  const newStatus = !subtaskItem.completed;
  subtaskItem.completed = newStatus;
  
  // Force update
  const taskIndex = tasks.value.findIndex(t => t.id === subtaskItem.parentId);
  if (taskIndex !== -1) {
      tasks.value[taskIndex].subtasks = [...tasks.value[taskIndex].subtasks];
  }

  // OPTIMISTIC stats update
  if (newStatus) {
    props.mutateUserStats(20, 2);
  } else {
    props.mutateUserStats(-20, -2);
  }

  try {
    const res = await axios.patch(`/api/subtasks/${subtaskItem.id}`, {
      status: newStatus ? 'completed' : 'pending'
    }, {
      headers: { Authorization: `Bearer ${props.token}` }
    });

    if (res.data.gamification) {
        emit('update-user-stats');
    }
  } catch (error) {
    console.error('Failed to toggle subtask:', error);
    subtaskItem.completed = !newStatus;
    // Revert stats
    props.mutateUserStats(newStatus ? -20 : 20, newStatus ? -2 : 2);
  }
};

const toggleExpand = (task) => {
  task.expanded = !task.expanded;
};

const breakdownTask = async (task) => {
  if (breakdownLoading.value[task.id]) return;

  breakdownLoading.value[task.id] = true;
  try {
    const response = await axios.post(`/api/tasks/${task.id}/breakdown`, {}, {
      headers: { Authorization: `Bearer ${props.token}` }
    });

    const updatedTask = response.data.data;
    const index = tasks.value.findIndex(t => t.id === task.id);
    if (index !== -1) {
      tasks.value[index].subtasks = (updatedTask.subtasks || []).map(sub => ({
        id: sub.id,
        title: sub.title,
        completed: sub.status === 'completed',
        xp_reward: sub.xp_reward,
        isSubtask: true,
        parentId: updatedTask.id
      }));
      tasks.value[index].expanded = true;
    }
  } catch (error) {
    console.error('Manual breakdown failed:', error);
  } finally {
    delete breakdownLoading.value[task.id];
  }
};

const deleteTask = async (task) => {
  if (task.isTemp) return;

  const index = tasks.value.findIndex(t => t.id === task.id);
  const backup = tasks.value[index];
  tasks.value.splice(index, 1);

  try {
    await axios.delete(`/api/tasks/${task.id}`, {
      headers: { Authorization: `Bearer ${props.token}` }
    });
  } catch (error) {
    console.error('Failed to delete task:', error);
    tasks.value.splice(index, 0, backup);
  }
};

const clearCompleted = async () => {
  const completed = tasks.value.filter(t => t.completed);
  tasks.value = tasks.value.filter(t => !t.completed);

  for (const task of completed) {
    try {
      await axios.delete(`/api/tasks/${task.id}`, {
        headers: { Authorization: `Bearer ${props.token}` }
      });
    } catch (error) {
      console.error('Failed to delete completed task:', error);
    }
  }
};

// ---- Init ----
onMounted(() => {
  if (props.token) {
    fetchTasks();
    fetchStreak();
  }
});
</script>

<style>
/* VueDatePicker Overrides for exact theme match */
.dp__theme_dark {
  --dp-background-color: #000000;
  --dp-text-color: #e4e4e7; /* zinc-200 */
  --dp-hover-color: #27272a; /* zinc-800 */
  --dp-hover-text-color: #fff;
  --dp-hover-icon-color: #fff;
  --dp-primary-color: v-bind(moodColor);
  --dp-primary-text-color: #000;
  --dp-secondary-color: #a1a1aa;
  --dp-border-color: #27272a;
  --dp-menu-border-color: #27272a;
  --dp-border-color-hover: #3f3f46;
  --dp-disabled-color: #737373;
  --dp-scroll-bar-background: #27272a;
  --dp-scroll-bar-color: #52525b;
  --dp-success-color: #10b981;
  --dp-icon-color: #a1a1aa;
  --dp-danger-color: #ef4444;
  --dp-marker-color: #ef4444;
  --dp-tooltip-color: #27272a;
  --dp-font-family: inherit;
  --dp-border-radius: 8px; 
}
.dp__input {
  background-color: rgba(0,0,0,0.4) !important;
  border-color: rgba(39,39,42,0.5) !important;
  color: #e4e4e7 !important;
}
</style>

<style scoped>
/* ===== ANIMATIONS ===== */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fade-up {
  animation: fadeUp 0.6s ease-out both;
}

@keyframes pulseSlow {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.6; }
}
.animate-pulse-slow {
  animation: pulseSlow 2s ease-in-out infinite;
}

/* ===== LIST TRANSITIONS ===== */
.list-enter-active,
.list-leave-active {
  transition: all 0.3s ease;
}
.list-enter-from {
  opacity: 0;
  transform: translateY(-10px);
}
.list-leave-to {
  opacity: 0;
  transform: translateX(30px);
}

/* ===== CHECK ANIMATION ===== */
.check-btn {
  transition: transform 0.2s ease, background-color 0.2s ease, box-shadow 0.3s ease;
}
.check-mark {
  animation: checkPop 0.3s ease-out;
}
@keyframes checkPop {
  0% { transform: scale(0); }
  60% { transform: scale(1.3); }
  100% { transform: scale(1); }
}

/* ===== XP BADGE SPARKLE ===== */
.xp-badge {
  animation: xpAppear 0.5s ease-out;
}
@keyframes xpAppear {
  0% { opacity: 0; transform: scale(0.8); }
  60% { transform: scale(1.1); }
  100% { opacity: 1; transform: scale(1); }
}
.xp-sparkle {
  animation: sparkle 1.5s ease-in-out infinite;
  display: inline-block;
}
@keyframes sparkle {
  0%, 100% { transform: scale(1) rotate(0deg); opacity: 1; }
  50% { transform: scale(1.3) rotate(15deg); opacity: 0.7; }
}

/* ===== SPIN ===== */
@keyframes spin {
  to { transform: rotate(360deg); }
}
.animate-spin {
  animation: spin 1s linear infinite;
}

/* ===== SCROLLBAR ===== */
::-webkit-scrollbar {
  width: 4px;
}
::-webkit-scrollbar-track {
  background: transparent;
}
::-webkit-scrollbar-thumb {
  background: #3f3f46;
  border-radius: 4px;
}

/* ===== ACTIVE TASK GLOW ===== */
.active-task-card {
  animation: activeGlow 3s ease-in-out infinite;
}
@keyframes activeGlow {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.92; }
}

/* ===== NODE GLOW ===== */
.animate-node-glow {
  animation: nodeGlow 2.5s ease-in-out infinite;
}
@keyframes nodeGlow {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.08); }
}

/* ===== ACTIVE PULSE BADGE ===== */
.animate-active-pulse {
  animation: activePulse 2s ease-in-out infinite;
}
@keyframes activePulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.7; }
}

/* ===== PING SLOW ===== */
.animate-ping-slow {
  animation: pingSlow 2s cubic-bezier(0, 0, 0.2, 1) infinite;
}
@keyframes pingSlow {
  0% { transform: scale(1); opacity: 1; }
  75%, 100% { transform: scale(2); opacity: 0; }
}

/* ===== FLOATING ANIMATION ===== */
.animate-float {
  animation: float 3s ease-in-out infinite;
}
@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-6px); }
}
</style>
