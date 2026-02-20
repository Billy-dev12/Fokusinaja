<template>
  <div class="h-screen w-screen flex flex-col items-center justify-center bg-black relative overflow-hidden">
    <!-- Background Particles -->
    <ParticlesBg :color="selectedMood?.color_hex || '#a855f7'" />



    <div class="z-10 text-center space-y-8 animate-fade-in-up">
        <h1 class="text-4xl md:text-5xl font-bold text-white tracking-tighter">
            Apa kabar hari ini?
        </h1>
        <p class="text-zinc-400 text-lg">Ayo atur suasana buat produktivitasmu.</p>

        <div class="flex flex-wrap justify-center gap-4 mt-8">
            <button 
                v-for="mood in moods" 
                :key="mood.id"
                @click="selectMood(mood)"
                class="group relative flex flex-col items-center justify-center w-32 h-32 rounded-2xl bg-zinc-900/50 border border-white/5 hover:border-white/20 hover:bg-zinc-800/80 transition-all duration-300 transform hover:scale-105"
            >
                <span class="text-4xl mb-2 filter grayscale group-hover:grayscale-0 transition-all duration-300">{{ mood.icon }}</span>
                <span class="text-sm font-medium text-zinc-400 group-hover:text-white transition-colors">{{ getMoodName(mood.name) }}</span>
                
                <!-- Glow Effect -->
                <div 
                    class="absolute inset-0 rounded-2xl opacity-0 group-hover:opacity-20 transition-opacity duration-300 blur-xl"
                    :style="{ backgroundColor: mood.color_hex }"
                ></div>
            </button>
        </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import ParticlesBg from './ParticlesBg.vue';
import axios from 'axios';

const emit = defineEmits(['mood-selected']);

// Mood Name Mapping (English API -> Indonesian UI)
const moodTranslations = {
    'Happy': 'Senang',
    'Productive': 'Produktif',
    'Stressed': 'Stres',
    'Tired': 'Lelah',
    'Anxious': 'Cemas',
    'Chill': 'Santai',
    'Focus': 'Fokus',
    'Beast': 'Semangat'
};

const getMoodName = (name) => {
    return moodTranslations[name] || name;
};

const moods = ref([]);
const selectedMood = ref(null);

const fetchMoods = async () => {
    try {
        const response = await axios.get('/api/public/moods');
        moods.value = response.data.data;
    } catch (error) {
        console.error('Failed to fetch moods:', error);
    }
};

const selectMood = (mood) => {
    selectedMood.value = mood;
    setTimeout(() => {
        emit('mood-selected', mood);
    }, 500); // Small delay for effect
};

onMounted(() => {
    fetchMoods();
});
</script>

<style scoped>
.animate-fade-in-up {
    animation: fadeInUp 0.8s ease-out forwards;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
