<template>
  <div class="h-full flex flex-col justify-center relative overflow-hidden group">
    <!-- Background Gradient -->
    <div 
      class="absolute inset-0 opacity-15 transition-all duration-700 group-hover:opacity-25"
      :style="{ background: `linear-gradient(135deg, ${moodColor} 0%, transparent 60%)` }"
    ></div>
    <!-- Moving gradient accent -->
    <div 
      class="absolute -top-20 -right-20 w-40 h-40 rounded-full blur-[60px] opacity-10 transition-all duration-700 group-hover:opacity-20 animate-drift"
      :style="{ backgroundColor: moodColor }"
    ></div>

    <div class="relative z-10 w-full">
      <!-- Loading skeleton -->
      <div v-if="loading" class="flex flex-col gap-3">
        <div class="h-4 bg-white/5 rounded-lg w-4/5 animate-pulse"></div>
        <div class="h-4 bg-white/5 rounded-lg w-3/5 animate-pulse" style="animation-delay: 0.15s"></div>
        <div class="h-3 bg-white/5 rounded-lg w-2/5 animate-pulse" style="animation-delay: 0.3s"></div>
      </div>
      
      <!-- Quote content -->
      <div v-else class="text-left w-full animate-quote-in">
        <div class="text-3xl mb-3 opacity-30 animate-wiggle" :style="{ color: moodColor }">❝</div>
        <h3 class="text-base font-semibold text-white mb-3 leading-relaxed">
          {{ quote }}
        </h3>
        <div class="flex items-center gap-2">
          <div class="w-6 h-[2px] rounded-full" :style="{ backgroundColor: moodColor + '60' }"></div>
          <span class="text-[10px] px-2.5 py-1 rounded-full uppercase tracking-widest font-bold border" 
                :style="{ borderColor: moodColor + '20', color: moodColor + 'cc', backgroundColor: moodColor + '08' }">
            AI Motivator
          </span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';

const props = defineProps({
  moodColor: { type: String, default: '#a855f7' },
  token: { type: String, required: true }
});

const quote = ref('');
const loading = ref(true);

onMounted(async () => {
  try {
    const res = await axios.get('/api/quotes/daily', {
      headers: { Authorization: `Bearer ${props.token}` }
    });
    quote.value = res.data.data.quote;
  } catch (e) {
    console.error('Quote fetch failed:', e);
    quote.value = "Tetap fokus, kamu pasti bisa! 🚀";
  } finally {
    loading.value = false;
  }
});
</script>

<style scoped>
@keyframes quoteIn {
  from { opacity: 0; transform: translateY(8px); }
  to { opacity: 1; transform: translateY(0); }
}
@keyframes drift {
  0%, 100% { transform: translate(0, 0); }
  50% { transform: translate(-10px, 10px); }
}
@keyframes wiggle {
  0%, 100% { transform: rotate(0deg); }
  25% { transform: rotate(-3deg); }
  75% { transform: rotate(3deg); }
}
.animate-quote-in {
  animation: quoteIn 0.6s ease-out both;
}
.animate-drift {
  animation: drift 6s ease-in-out infinite;
}
.animate-wiggle {
  animation: wiggle 3s ease-in-out infinite;
}
</style>
