<template>
  <div class="min-h-screen w-full flex items-center justify-center p-6 bg-black text-white relative overflow-hidden">
    <!-- Background Ambient -->
    <div class="absolute inset-0 bg-gradient-to-br from-zinc-950 via-zinc-900 to-black z-0"></div>
    <div 
      class="absolute top-[-150px] left-1/2 -translate-x-1/2 w-[600px] h-[400px] rounded-full blur-[150px] opacity-20 transition-colors duration-1000"
      :style="{ backgroundColor: modeColor }"
    ></div>

    <div class="relative z-10 w-full max-w-md">
      
      <!-- STATE 1: Input Tugas -->
      <div v-if="!isProcessing" class="text-center animate-zoom-in">
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight mb-3">
          Apa target kamu?
        </h1>
        <p class="text-zinc-400 text-base mb-10 font-light">
          Tulis satu tugas yang ingin kamu fokuskan sekarang.
        </p>

        <div class="space-y-4">
          <input 
            ref="inputRef"
            v-model="taskInput"
            @keydown.enter.prevent="submitTask"
            class="w-full px-6 py-5 bg-zinc-900/60 border border-zinc-800/60 rounded-2xl text-zinc-100 placeholder-zinc-600 focus:outline-none focus:ring-2 text-lg text-center backdrop-blur-sm"
            :style="{ '--tw-ring-color': modeColor + '50' }"
            placeholder="contoh: Belajar Vue.js 2 jam"
            autofocus
          />
          <button 
            @click="submitTask"
            :disabled="!taskInput.trim()"
            class="w-full py-4 rounded-2xl font-bold text-lg transition-all active:scale-95 hover:scale-[1.02] disabled:opacity-30 disabled:hover:scale-100"
            :style="{ 
              background: `linear-gradient(135deg, ${modeColor}, ${modeColorDark})`, 
              color: '#000',
              boxShadow: `0 8px 30px ${modeColor}25`
            }"
          >
            Mulai Fokus
          </button>
        </div>

        <!-- Back to Welcome -->
        <button 
          @click="$emit('go-back')"
          class="mt-6 text-sm text-zinc-600 hover:text-zinc-400 transition-colors"
        >
          ← Kembali
        </button>
      </div>

      <!-- STATE 2: AI Processing Transition (Style like ModeTransition) -->
      <div v-if="isProcessing" class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-black text-white overflow-hidden">
         <!-- Background Ambient -->
        <div 
          class="absolute inset-0 transition-opacity duration-1000" 
          :class="getModeBgClass(mode)"
        ></div>
        
        <!-- Pulse Circle -->
        <div 
          class="absolute w-[600px] h-[600px] rounded-full blur-[150px] animate-pulse-slow" 
          :class="getModeGlowClass(mode)"
        ></div>

        <!-- Content -->
        <div class="relative z-10 text-center px-6">
          <div class="text-6xl mb-6 animate-bounce-slow">
             🤖
          </div>

          <h2 class="text-3xl md:text-4xl font-bold mb-4 tracking-tight animate-fade-in-up">
            {{ processingMessages[currentMsgIndex] }}
          </h2>
          <p class="text-zinc-400 text-lg md:text-xl font-light animate-fade-in-up delay-100">
            Mohon tunggu sebentar...
          </p>
          
          <!-- Loading Bar (Sync with progress) -->
           <div class="mt-12 w-64 h-1.5 bg-zinc-800 rounded-full overflow-hidden mx-auto">
             <div 
               class="h-full rounded-full transition-all duration-300 ease-out" 
               :class="getModeBarClass(mode)"
               :style="{ width: progress + '%' }"
             ></div>
           </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import axios from 'axios';

const props = defineProps({
  token: { type: String, default: '' },
  mode: { type: String, default: 'focus' }, // 'chill' | 'focus' | 'beast'
});

const emit = defineEmits(['task-created', 'go-back']);

const inputRef = ref(null);
const taskInput = ref('');
const isProcessing = ref(false);
const currentMsgIndex = ref(0);
let msgInterval = null;

const processingMessages = [
  'Sedang menyiapkan tugas kamu...',
  'AI memecah langkah-langkah...',
  'Menyusun strategi fokus...',
  'Hampir siap...',
];

// Mode colors
const modeColors = { chill: '#10b981', focus: '#3b82f6', beast: '#ef4444' };
const modeColorsDark = { chill: '#059669', focus: '#2563eb', beast: '#dc2626' };
const modeColor = computed(() => modeColors[props.mode] || '#3b82f6');
const modeColorDark = computed(() => modeColorsDark[props.mode] || '#2563eb');

const getModeBgClass = (m) => {
  if (m === 'chill') return 'bg-gradient-to-br from-emerald-950 via-black to-black';
  if (m === 'beast') return 'bg-gradient-to-br from-red-950 via-black to-black';
  return 'bg-gradient-to-br from-blue-950 via-black to-black';
};
const getModeGlowClass = (m) => {
  if (m === 'chill') return 'bg-emerald-600/20';
  if (m === 'beast') return 'bg-red-600/20';
  return 'bg-blue-600/20';
};
const getModeBarClass = (m) => {
  if (m === 'chill') return 'bg-emerald-500';
  if (m === 'beast') return 'bg-red-500';
  return 'bg-blue-500';
};

const progress = ref(0);
let progressInterval = null;

const submitTask = async () => {
  const title = taskInput.value.trim();
  if (!title) return;

  isProcessing.value = true;
  currentMsgIndex.value = 0;
  progress.value = 0;

  // Cycle through messages
  msgInterval = setInterval(() => {
    currentMsgIndex.value = (currentMsgIndex.value + 1) % processingMessages.length;
  }, 2000);

  // Organic Progress Interval
  const startTime = Date.now();
  const progressDuration = 3000; // Reach 90% in 3s
  progressInterval = setInterval(() => {
    if (progress.value < 90) {
      const elapsed = Date.now() - startTime;
      progress.value = Math.min(90, (elapsed / progressDuration) * 90);
    } else {
      // Slow jitter between 90-95 while waiting
      if (progress.value < 95) progress.value += 0.02;
    }
  }, 30);

  try {
    // 1. Create the task
    const res = await axios.post('/api/tasks', { title }, {
      headers: { Authorization: `Bearer ${props.token}` }
    });
    const newTask = res.data.data;

    // 2. Try AI breakdown
    let finalTask = newTask;
    try {
      const breakdownRes = await axios.post(`/api/tasks/${newTask.id}/breakdown`, {}, {
        headers: { Authorization: `Bearer ${props.token}` }
      });
      finalTask = breakdownRes.data.data;
    } catch (e) {
      console.warn('AI breakdown skipped:', e);
    }

    // 3. Finalize Progress
    clearInterval(progressInterval);
    progress.value = 100;

    // 4. Small delay for UX smoothness (wait for bar to hit 100%)
    await new Promise(resolve => setTimeout(resolve, 600));

    // 5. Emit task-created
    emit('task-created', finalTask);
  } catch (e) {
    console.error('Failed to create task:', e);
    isProcessing.value = false;
    clearInterval(progressInterval);
  } finally {
    clearInterval(msgInterval);
  }
};

onMounted(() => {
  if (inputRef.value) inputRef.value.focus();
});

onUnmounted(() => {
  clearInterval(msgInterval);
  if (progressInterval) clearInterval(progressInterval);
});
</script>

<style scoped>
/* Infinity Spinner */
.infinity-spinner {
  width: 80px;
  height: 40px;
  position: relative;
}
.infinity-spinner::before,
.infinity-spinner::after {
  content: '';
  position: absolute;
  top: 0;
  width: 40px;
  height: 40px;
  border: 4px solid transparent;
  border-top-color: var(--spinner-color, #3b82f6);
  border-radius: 50%;
  animation: infinitySpin 1.5s linear infinite;
}
.infinity-spinner::before {
  left: 0;
  animation-delay: 0s;
}
.infinity-spinner::after {
  right: 0;
  animation-delay: -0.75s;
  animation-direction: reverse;
}

@keyframes infinitySpin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* Animations from ModeTransition */
.animate-pulse-slow {
  animation: pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}
.animate-bounce-slow {
  animation: bounce 3s infinite;
}
@keyframes pulse {
  0%, 100% { opacity: 1; transform: scale(1); }
  50% { opacity: .7; transform: scale(1.1); }
}
@keyframes bounce {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-15px); }
}

/* Zoom In */
@keyframes zoomIn {
  from { opacity: 0; transform: scale(0.92); }
  to { opacity: 1; transform: scale(1); }
}
.animate-zoom-in {
  animation: zoomIn 0.5s cubic-bezier(0.16, 1, 0.3, 1);
}

/* Fade In Up */
@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in-up {
  animation: fadeInUp 0.8s ease-out both;
}
.delay-100 {
  animation-delay: 0.2s;
}


</style>
