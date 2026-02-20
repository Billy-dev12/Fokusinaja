<template>
  <div class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50 flex flex-col items-end gap-3 font-sans">
    
    <!-- Chat Window -->
    <transition name="slide-up">
      <div 
        v-if="isOpen"
        class="w-[calc(100vw-2rem)] sm:w-[380px] max-h-[70vh] sm:max-h-[600px] h-full bg-zinc-900/95 border border-zinc-700/50 rounded-2xl shadow-2xl flex flex-col overflow-hidden backdrop-blur-xl fixed bottom-24 right-4 sm:relative sm:bottom-0 sm:right-0"
        :style="{ borderColor: moodColor + '40' }"
      >
        <!-- Header -->
        <div class="flex items-center justify-between px-4 py-3 border-b border-zinc-800/50 bg-zinc-900/50">
          <div class="flex items-center gap-3">
            <div class="relative">
                <div class="absolute inset-0 rounded-full blur opacity-50" :style="{ backgroundColor: moodColor }"></div>
                <div class="relative w-8 h-8 rounded-full flex items-center justify-center bg-black border border-white/10">🤖</div>
            </div>
            <div>
              <h3 class="font-bold text-sm text-white">AI Companion</h3>
              <p class="text-[10px] text-zinc-400 flex items-center gap-1">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                Online
              </p>
            </div>
          </div>
          <button @click="isOpen = false" class="text-zinc-500 hover:text-white transition-colors p-1">
            ✕
          </button>
        </div>

        <!-- Messages Area -->
        <div class="flex-1 overflow-y-auto p-4 space-y-4 scrollbar-thin" ref="messagesContainer">
            <div v-if="messages.length === 0" class="text-center py-8 opacity-60">
                <div class="w-16 h-16 rounded-full bg-zinc-800/50 flex items-center justify-center mx-auto mb-4 text-3xl">👋</div>
                <p class="text-sm text-zinc-400">Bingung mulai dari mana?</p>
                <p class="text-xs text-zinc-500 mt-1">Tanya aku apa saja! (2 Koin/chat)</p>
            </div>

            <div 
                v-for="(msg, idx) in messages" 
                :key="idx"
                class="flex items-start gap-3 max-w-[90%]"
                :class="msg.role === 'user' ? 'ml-auto flex-row-reverse' : ''"
            >
                <!-- Avatar -->
                <div 
                    v-if="msg.role === 'assistant'"
                    class="w-6 h-6 rounded-full flex items-center justify-center bg-zinc-800 border border-zinc-700 text-xs flex-shrink-0"
                >🤖</div>
                
                <!-- Bubble -->
                <div 
                    class="px-4 py-2.5 rounded-2xl text-sm leading-relaxed"
                    :class="[
                        msg.role === 'user' 
                            ? 'bg-zinc-100 text-black rounded-tr-sm' 
                            : 'bg-zinc-800/80 text-zinc-200 border border-zinc-700/50 rounded-tl-sm'
                    ]"
                >
                    <div v-if="msg.role === 'assistant'" v-html="renderMarkdown(msg.content)" class="markdown-body text-sm"></div>
                    <p v-else>{{ msg.content }}</p>
                    <p v-if="msg.error" class="text-xs text-red-400 mt-1">⚠️ Gagal mengirim</p>
                </div>
            </div>

            <div v-if="isTyping" class="flex items-center gap-2">
                 <div class="w-6 h-6 rounded-full bg-zinc-800 flex items-center justify-center text-xs">🤖</div>
                 <div class="px-3 py-2 bg-zinc-800/50 rounded-2xl rounded-tl-sm flex items-center gap-1">
                    <span class="w-1.5 h-1.5 bg-zinc-500 rounded-full animate-bounce"></span>
                    <span class="w-1.5 h-1.5 bg-zinc-500 rounded-full animate-bounce delay-75"></span>
                    <span class="w-1.5 h-1.5 bg-zinc-500 rounded-full animate-bounce delay-150"></span>
                 </div>
            </div>
        </div>

        <!-- Input Area -->
        <div class="p-4 border-t border-zinc-800/50 bg-zinc-900/80 backdrop-blur-md">
            <!-- Balance & Daily Limit Check -->
           <div class="flex items-center justify-between mb-2 text-[10px] uppercase tracking-wider font-bold">
                <div class="flex items-center gap-2">
                    <span class="text-zinc-500">Saldo:</span>
                    <span class="text-amber-400 flex items-center gap-1">
                        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="currentColor">
                            <circle cx="12" cy="12" r="10" fill="currentColor" opacity="0.2"/>
                            <circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="2"/>
                            <text x="12" y="16" text-anchor="middle" font-size="11" font-weight="bold" fill="currentColor">$</text>
                        </svg>
                        {{ user?.f_coins || 0 }}
                    </span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-zinc-500">Limit:</span>
                    <span :class="user?.is_ai_unlimited ? 'text-emerald-400' : (user?.daily_ai_chats >= 10 ? 'text-red-400' : 'text-zinc-300')">
                        {{ user?.is_ai_unlimited ? '∞' : `${user?.daily_ai_chats || 0}/10` }}
                    </span>
                </div>
           </div>

           <div class="relative">
               <textarea 
                v-model="inputMessage"
                @keydown.enter.prevent="sendMessage"
                placeholder="Tanya sesuatu..."
                maxlength="500"
                class="w-full bg-zinc-800/50 border border-zinc-700/50 rounded-xl px-4 py-3 pr-12 text-sm text-white placeholder-zinc-500 focus:outline-none focus:border-zinc-600 focus:ring-1 focus:ring-zinc-600 resize-none h-[60px]"
               ></textarea>
               
               <!-- Character Counter -->
               <div class="absolute right-3 -top-2 px-1.5 py-0.5 bg-zinc-800 border border-zinc-700 rounded text-[9px] text-zinc-500 font-mono">
                  {{ inputMessage.length }}/500
               </div>

               <button 
                @click="sendMessage"
                :disabled="!inputMessage.trim() || isTyping || (!user?.is_ai_unlimited && (user?.f_coins < 2 || user?.daily_ai_chats >= 10))"
                class="absolute right-2 top-1/2 -translate-y-1/2 p-1.5 rounded-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                :class="inputMessage.trim() ? 'text-amber-400 hover:bg-amber-400/10' : 'text-zinc-600'"
                title="Kirim (2 Koin)"
               >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                </svg>
               </button>
           </div>
           
           <p v-if="!user?.is_ai_unlimited && user?.daily_ai_chats >= 10" class="text-[10px] text-red-500 mt-2 text-center">
                Limit harian habis. Tunggu besok ya!
           </p>
           <p v-else-if="!user?.is_ai_unlimited && user?.f_coins < 2" class="text-[10px] text-red-500 mt-2 text-center">
                Saldo tidak cukup. <a href="#" @click.prevent="$emit('go-shop')" class="underline hover:text-red-400">Top up di toko?</a>
           </p>
        </div>
      </div>
    </transition>

    <!-- Trigger Bubble -->
    <div class="relative group cursor-pointer" @click="toggleChat">
        <!-- Message Teaser (if closed) -->
        <transition name="fade">
            <div 
                v-if="!isOpen && teaserMessage"
                class="absolute bottom-full mb-4 right-0 w-60 bg-zinc-900 border border-zinc-700 rounded-xl p-3 shadow-xl mb-2 pointer-events-none"
            >
                <p class="text-xs text-zinc-300">{{ teaserMessage }}</p>
                <div class="absolute -bottom-1 right-6 w-2 h-2 bg-zinc-900 border-b border-r border-zinc-700 transform rotate-45"></div>
            </div>
        </transition>

        <!-- Avatar -->
        <div 
            class="relative w-14 h-14 rounded-full flex items-center justify-center text-2xl border-2 shadow-2xl transition-transform group-hover:scale-110 active:scale-95 bg-black"
            :style="{ borderColor: moodColor }"
        >
            <span v-if="isOpen">✕</span>
            <span v-else>🤖</span>
            
            <!-- Notification Dot -->
            <span v-if="!isOpen && teaserMessage" class="absolute -top-1 -right-1 flex h-3 w-3">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75 bg-amber-400"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-amber-500"></span>
            </span>
        </div>
    </div>

  </div>
</template>

<script setup>
import { ref, nextTick, watch } from 'vue';
import axios from 'axios';
import { marked } from 'marked'; 

// Configure marked for safety/simplicity if needed
marked.use({ 
  breaks: true, 
  gfm: true 
});

const props = defineProps({
  user: Object,
  token: String,
  moodColor: { type: String, default: '#a855f7' },
  mutateUserStats: { type: Function, default: () => {} }
});

const emit = defineEmits(['update-user', 'go-shop']);

const isOpen = ref(false);
const inputMessage = ref('');
const messages = ref([]);
const isTyping = ref(false);
const teaserMessage = ref("Stuck tugas? Chat aku yuk! (2 Koin)");

const toggleChat = () => {
    isOpen.value = !isOpen.value;
    if (isOpen.value) {
        teaserMessage.value = null;
        scrollToBottom();
    }
};

const scrollToBottom = () => {
    nextTick(() => {
        const container = document.querySelector('.scrollbar-thin'); // quick hack, use ref
        if (container) container.scrollTop = container.scrollHeight;
    });
};

const sendMessage = async () => {
    const text = inputMessage.value.trim();
    if (!text || isTyping.value) return;

    // Is AI free/unlimited?
    const isFree = props.user?.is_ai_unlimited;

    // Check balance before sending (redundant with disabled button but safe)
    if (!isFree && props.user && props.user.f_coins < 2) {
        messages.value.push({ role: 'assistant', content: "Saldo tidak cukup. Top up dulu yuk?" });
        return;
    }

    // Optimistic UI
    messages.value.push({ role: 'user', content: text });
    inputMessage.value = '';
    isTyping.value = true;
    scrollToBottom();

    // Deduct locally (Optimistic)
    if (!isFree) {
        props.mutateUserStats(0, -2, 1);
    }

    try {
        const res = await axios.post('/api/ai/chat', {
            message: text
        }, {
            headers: { Authorization: `Bearer ${props.token}` }
        });

        messages.value.push({ role: 'assistant', content: res.data.message });
        
        // Emit update to refresh coins (Real sync)
        emit('update-user');

    } catch (e) {
        console.error(e);
        const errorMsg = e.response?.data?.message || "Gagal terhubung ke AI.";
        messages.value.push({ role: 'assistant', content: errorMsg });
        
        // Revert coins if failed
        if (!isFree) {
            props.mutateUserStats(0, 2);
        }

        // If 402 (Payment Required), prompt shop
        if (e.response?.status === 402) {
             messages.value.push({ role: 'assistant', content: "Saldo habis nih! Top up dulu yuk?" });
        }
    } finally {
        isTyping.value = false;
        scrollToBottom();
    }
};

// Show teaser only ONCE after mount, no interval spam
const showInitialTeaser = () => {
    if (!isOpen.value) {
        teaserMessage.value = "Ada yang perlu dibantu? (2 Koin) 🪙";
    }
};
setTimeout(showInitialTeaser, 5000);

// Expose method for parent components (Dashboard) to add messages
const addMessage = (text, type = 'assistant', xp = 0) => {
    messages.value.push({ 
        role: type === 'assistant' || type === 'celebration' ? 'assistant' : 'user', 
        content: text,
        xp // Optional: for celebration styling
    });
    isOpen.value = true;
    scrollToBottom();
};

const showNotification = (text) => {
    if (isOpen.value) {
        // If already open, just add message
        messages.value.push({ role: 'assistant', content: text });
        scrollToBottom();
    } else {
        // If closed, show as teaser with typing effect
        teaserMessage.value = "";
        let i = 0;
        const speed = 30;
        const typeEffect = setInterval(() => {
            teaserMessage.value += text.charAt(i);
            i++;
            if (i >= text.length) clearInterval(typeEffect);
        }, speed);
    }
};

const renderMarkdown = (text) => {
    return marked.parse(text);
};

defineExpose({ addMessage, showNotification });

</script>

<style scoped>
.slide-up-enter-active, .slide-up-leave-active {
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}
.slide-up-enter-from, .slide-up-leave-to {
  opacity: 0;
  transform: translateY(20px) scale(0.95);
}
</style>
