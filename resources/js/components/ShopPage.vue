<template>
  <div class="min-h-screen bg-black text-white relative overflow-hidden">
    <!-- Background (Similar to TasksPage) -->
    <div class="fixed top-0 left-1/2 -translate-x-1/2 w-[600px] h-[300px] rounded-full blur-[140px] opacity-15 pointer-events-none" :style="{ backgroundColor: 'var(--primary-clr)' }"></div>

    <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 py-8 sm:py-12">
      
      <!-- Header -->
      <header class="mb-8 sm:mb-12 flex flex-col sm:flex-row items-center justify-between gap-6 animate-fade-up">
        <div class="flex items-center gap-4 w-full sm:w-auto">
          <button 
            @click="$emit('go-back')"
            class="text-zinc-500 hover:text-white transition-colors p-3 rounded-xl hover:bg-zinc-800/50 group"
          >
            <svg class="w-6 h-6 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
          </button>
          <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Toko Item 🛍️</h1>
        </div>

      <!-- Coin Balance -->
      <div class="flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border w-full sm:w-auto overflow-hidden relative" :style="{ backgroundColor: 'rgba(var(--primary-clr-rgb), 0.1)', borderColor: 'rgba(var(--primary-clr-rgb), 0.2)' }">
        <div class="absolute inset-0 opacity-10 animate-pulse" :style="{ background: 'radial-gradient(circle at center, var(--primary-clr), transparent)' }"></div>
        <span class="text-xl relative z-10">🪙</span>
        <span class="text-lg font-bold relative z-10" :style="{ color: 'var(--primary-clr)' }">{{ (userCoins || 0).toLocaleString() }} F-Coins</span>
      </div>
      </header>

      <!-- Loading -->
      <div v-if="loading" class="text-center py-20">
        <span class="text-4xl animate-spin inline-block">⏳</span>
        <p class="text-zinc-500 mt-4">Memuat toko...</p>
      </div>

      <!-- Items Grid / Single Item Layout -->
      <div 
        v-else 
        class="animate-fade-up" 
        :class="items.length === 1 ? 'max-w-md mx-auto' : 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6'"
        style="animation-delay: 0.1s;"
      >
        <div 
          v-for="item in items" 
          :key="item.id"
          class="group relative bg-zinc-900/30 border border-zinc-800/50 rounded-3xl p-8 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl flex flex-col items-center text-center overflow-hidden"
          :style="{ '--hover-border': 'var(--primary-clr)', '--hover-shadow': 'rgba(var(--primary-clr-rgb), 0.15)' }"
        >
          <div class="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-transparent group-hover:to-[rgba(var(--primary-clr-rgb),0.05)] transition-all duration-500"></div>
          <!-- Icon/Image Placeholder -->
          <div class="w-20 h-20 rounded-2xl bg-zinc-800/50 flex items-center justify-center text-4xl mb-6 group-hover:scale-110 transition-transform duration-300 shadow-inner">
             {{ getItemIcon(item.type) }}
          </div>

          <h3 class="text-2xl font-bold mb-3">{{ item.name }}</h3>
          <p class="text-sm text-zinc-400 mb-8 min-h-[40px] leading-relaxed">{{ item.description }}</p>

          <div class="w-full flex flex-col items-center gap-4 mt-auto relative z-10">
            <div class="flex items-center gap-2 font-bold text-xl px-4 py-2 bg-zinc-800/50 rounded-xl border border-white/5" :style="{ color: 'var(--primary-clr)' }">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                    <circle cx="12" cy="12" r="10" fill="currentColor" opacity="0.2"/>
                    <circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="2"/>
                    <text x="12" y="16" text-anchor="middle" font-size="11" font-weight="bold" fill="currentColor">$</text>
                </svg>
                {{ item.price }}
            </div>

            <button 
              @click="buyItem(item)"
              :disabled="userCoins < item.price || processing"
              class="w-full py-3.5 rounded-xl text-sm font-bold transition-all disabled:opacity-50 disabled:cursor-not-allowed uppercase tracking-widest hover:scale-[1.02] active:scale-95"
              :class="userCoins >= item.price ? 'text-black shadow-lg' : 'bg-zinc-800 text-zinc-500'"
              :style="userCoins >= item.price ? { 
                background: 'linear-gradient(135deg, var(--primary-clr), rgba(var(--primary-clr-rgb), 0.8))',
                boxShadow: '0 8px 25px -5px rgba(var(--primary-clr-rgb), 0.4)'
              } : {}"
            >
              {{ processing ? 'Memproses...' : (userCoins >= item.price ? 'Beli Sekarang' : 'Koin Tidak Cukup') }}
            </button>
          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
// import { useToast } from 'vue-toastification'; // Not installed, using alert

const props = defineProps({
  token: String,
});

const emit = defineEmits(['go-back', 'update-user']); // Update user balance

const items = ref([]);
const userCoins = ref(0);
const loading = ref(true);
const processing = ref(false);

const getItemIcon = (type) => {
  if (type.includes('theme')) return '🎨';
  if (type.includes('chat') || type.includes('ai')) return '🤖';
  if (type.includes('freeze')) return '❄️';
  return '📦';
};

const fetchShop = async () => {
  loading.value = true;
  try {
    const res = await axios.get('/api/shop', {
      headers: { Authorization: `Bearer ${props.token}` }
    });
    items.value = res.data.items;
    userCoins.value = res.data.user_coins;
  } catch (e) {
    console.error(e);
  } finally {
    loading.value = false;
  }
};

const buyItem = async (item) => {
  if (!confirm(`Beli ${item.name} seharga ${item.price} koin?`)) return;

  processing.value = true;
  try {
    const res = await axios.post('/api/shop/buy', 
      { item_id: item.id }, 
      { headers: { Authorization: `Bearer ${props.token}` } }
    );
    
    // Update local state
    userCoins.value = res.data.remaining_coins;
    emit('update-user'); // Trigger parent to reload user data
    
    alert(res.data.message); // Simple alert for now
  } catch (e) {
    alert(e.response?.data?.message || 'Gagal membeli item.');
  } finally {
    processing.value = false;
  }
};

onMounted(fetchShop);
</script>
