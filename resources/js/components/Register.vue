<template>
  <div class="min-h-screen flex items-center justify-center bg-black p-4 relative overflow-hidden">
    <!-- Ambient Background Effects -->
    <ParticlesBg :color="themeColor" />
    <div 
        class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-3xl h-[500px] blur-[120px] rounded-full opacity-50 pointer-events-none transition-colors duration-1000"
        :style="{ backgroundColor: themeColor + '30' }"
    ></div>
    <div 
        class="absolute bottom-0 right-0 w-96 h-96 blur-[100px] rounded-full opacity-30 pointer-events-none transition-colors duration-1000"
        :style="{ backgroundColor: secondaryColor + '20' }"
    ></div>

    <div class="w-full max-w-md z-10 text-center animate-fade-in">
      <div class="mb-8">
        <div class="w-20 h-20 bg-amber-500/10 border border-amber-500/20 rounded-full flex items-center justify-center mx-auto mb-6 text-4xl shadow-2xl shadow-amber-500/20 animate-bounce-slow">
           🚧
        </div>
        <h1 class="text-3xl font-bold text-white mb-3 tracking-tight">Sesi Demo Aktif</h1>
        <p class="text-zinc-400 leading-relaxed px-4">
          Maaf bos! Fitur registrasi sedang ditutup sementara karena aplikasi sedang dalam Masa Demo Media Sosial.
        </p>
      </div>

      <div class="bg-zinc-900/50 backdrop-blur-xl border border-white/5 rounded-2xl p-8 shadow-2xl ring-1 ring-white/5 space-y-6">
        <div class="py-4 px-6 bg-amber-500/5 border border-amber-500/10 rounded-xl">
           <p class="text-sm text-amber-500 font-medium leading-relaxed">Registrasi akan segera dibuka untuk publik setelah masa demo berakhir! Nantikan rilis resminya ya. ✨</p>
        </div>

        <button 
          @click="$emit('go-login')"
          class="w-full py-3.5 px-4 bg-white text-black font-bold rounded-xl hover:bg-zinc-200 transition-all duration-300 flex items-center justify-center gap-2 active:scale-95 shadow-lg shadow-white/5"
        >
          ← Kembali ke Login
        </button>
      </div>
      
      <p class="mt-8 text-zinc-600 text-[10px] uppercase tracking-[0.2em]">FokusinAja — Productive Excellence</p>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref, computed } from 'vue';
import axios from 'axios';
import ParticlesBg from './ParticlesBg.vue';

const props = defineProps({
    themeColor: { type: String, default: '#a855f7' },
    secondaryColor: { type: String, default: '#3b82f6' },
    currentMoodId: { type: Number, default: null }
});

const emit = defineEmits(['register-success', 'go-login']);

const form = reactive({
  name: '',
  email: '',
  password: '',
  password_confirmation: ''
});

const showPassword = ref(false);
const isLoading = ref(false);
const registerError = ref('');

const isFormValid = computed(() => {
  return form.name.trim() && form.email.trim() && form.password.length >= 8 && form.password === form.password_confirmation;
});

const handleRegister = async () => {
    if (!isFormValid.value) return;
    isLoading.value = true;
    registerError.value = '';
    try {
        const response = await axios.post('/api/register', {
            name: form.name,
            email: form.email,
            password: form.password,
            mood_id: props.currentMoodId
        });
        
        // Emit success — same structure as login
        emit('register-success', response.data);
    } catch (error) {
        console.error('Register failed:', error);
        if (error.response?.data?.errors) {
            // Laravel validation errors
            const errors = error.response.data.errors;
            registerError.value = Object.values(errors).flat().join('. ');
        } else {
            registerError.value = error.response?.data?.message || 'Registrasi gagal. Silakan coba lagi.';
        }
    } finally {
        isLoading.value = false;
    }
};
</script>

<style scoped>
@keyframes pulse-slow {
  0%, 100% { opacity: 0.5; }
  50% { opacity: 0.8; }
}
</style>
