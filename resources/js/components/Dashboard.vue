<template>
  <div class="min-h-screen bg-black text-white relative overflow-hidden">
    <!-- Mood-themed Background Glow -->
    <ParticlesBg :color="moodColor" :count="30" />
    <div 
      class="fixed top-0 left-1/2 -translate-x-1/2 w-full max-w-3xl h-[400px] rounded-full blur-[160px] opacity-30 pointer-events-none transition-all duration-1000 animate-ambient"
      :style="{ backgroundColor: dynamicColor, opacity: intensityOpacity }"
    ></div>
    <div 
      class="fixed bottom-0 right-0 w-full max-w-2xl h-[300px] rounded-full blur-[140px] opacity-15 pointer-events-none transition-all duration-1000 animate-ambient-alt"
      :style="{ backgroundColor: dynamicColor }"
    ></div>

    <!-- ===== NAVBAR ===== -->
    <nav class="fixed top-0 left-0 right-0 z-40 h-16 backdrop-blur-2xl bg-black/60 nav-premium">
      <!-- Animated gradient border bottom -->
      <div class="absolute bottom-0 left-0 right-0 h-[1px]" :style="{ background: `linear-gradient(90deg, transparent 0%, ${moodColor}60 30%, ${moodColor} 50%, ${moodColor}60 70%, transparent 100%)` }"></div>
      
      <div class="h-full max-w-screen-2xl mx-auto px-4 sm:px-6 flex items-center justify-between">
        <!-- Left: Hamburger + Logo -->
        <div class="flex items-center gap-4">
          <button 
            @click="sidebarOpen = !sidebarOpen" 
            class="p-2 rounded-xl hover:bg-white/5 text-zinc-400 hover:text-white transition-all active:scale-90 duration-200"
            :title="sidebarOpen ? 'Tutup sidebar' : 'Buka sidebar'"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
          </button>
          <span class="text-lg font-bold tracking-tight">
            <span class="bg-gradient-to-r bg-clip-text text-transparent animate-gradient-x" :style="{ backgroundImage: `linear-gradient(135deg, ${moodColor}, #fff, ${moodColor})`, backgroundSize: '200% auto' }">FokusinAja</span>
          </span>
        </div>

        <!-- Center: Mode Selector -->
        <div class="flex items-center gap-3">
          <span class="text-[10px] text-zinc-600 hidden sm:inline uppercase tracking-[0.2em] font-semibold">Mode</span>
          <div class="flex items-center gap-1 bg-zinc-900/80 rounded-2xl border border-white/5 p-1 backdrop-blur-md overflow-x-auto no-scrollbar">
            <button 
              v-for="m in ['chill', 'focus', 'beast']" :key="m"
              @click="mode !== m && $emit('change-mode', m)"
              class="px-2 sm:px-3.5 py-2 rounded-xl text-xs font-bold transition-all duration-300 flex-shrink-0"
              :class="mode === m 
                ? 'text-white shadow-lg scale-[1.02]' 
                : 'text-zinc-500 hover:text-white hover:bg-white/5'"
              :style="mode === m ? { background: `linear-gradient(135deg, ${modeColorMap[m]}cc, ${modeColorMap[m]})`, boxShadow: `0 4px 20px ${modeColorMap[m]}35, inset 0 1px 0 rgba(255,255,255,0.15)` } : {}"
            >
              <span class="sm:hidden">{{ m === 'chill' ? '🌿' : m === 'beast' ? '🔥' : '⚡' }}</span>
              <span class="hidden sm:inline">{{ m === 'chill' ? '🌿 Santai' : m === 'beast' ? '🔥 Beast' : '⚡ Fokus' }}</span>
            </button>

            <!-- Custom Mode Button -->
            <button 
              @click="handleCustomModeClick"
              class="flex items-center gap-1.5 px-2 sm:px-3.5 py-2 rounded-xl text-xs font-bold transition-all duration-300 relative custom-mode-btn flex-shrink-0"
              :class="mode === 'custom' 
                ? 'text-white shadow-lg scale-[1.02]' 
                : isCustomUnlocked 
                  ? 'text-zinc-500 hover:text-white hover:bg-white/5'
                  : 'text-zinc-600 cursor-not-allowed opacity-50'"
              :style="{ 
                '--custom-clr': customColor,
                ...(mode === 'custom' 
                  ? { background: `linear-gradient(135deg, ${customColor}cc, ${customColor})`, boxShadow: `0 4px 20px ${customColor}35, inset 0 1px 0 rgba(255,255,255,0.15)` } 
                  : {})
              }"
              :title="isCustomUnlocked ? 'Custom Mode' : 'Beli di Toko untuk membuka!'"
            >
              <span v-if="!isCustomUnlocked">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
              </span>
              <span v-else>
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="13.5" cy="6.5" r="2.5"/><circle cx="17" cy="15.5" r="2.5"/><circle cx="8.5" cy="12.5" r="2.5"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2"/></svg>
              </span>
              <span class="hidden sm:inline">Custom</span>
            </button>
          </div>
        </div>

        <!-- Right: Actions + Avatar -->
        <div class="flex items-center gap-2">
          <!-- Palette Button (next to coins, only visible in Custom mode) -->
          <button 
            v-if="mode === 'custom' && isCustomUnlocked"
            @click="$emit('open-theme-selector')"
            class="hidden sm:flex items-center gap-1.5 text-xs px-2.5 py-2 rounded-xl border font-bold transition-all duration-300 group hover:scale-105 active:scale-95"
            :style="{ 
              color: customColor, 
              borderColor: customColor + '30', 
              backgroundColor: customColor + '10' 
            }"
            title="Ganti Warna Tema"
          >
            <svg class="w-4 h-4 group-hover:rotate-45 transition-transform duration-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
              <circle cx="13.5" cy="6.5" r="2.5"/><circle cx="17" cy="15.5" r="2.5"/><circle cx="8.5" cy="12.5" r="2.5"/>
              <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2"/>
            </svg>
          </button>

          <!-- Coin Balance (Opens Shop) -->
          <button 
            @click="$emit('go-shop')"
            class="hidden sm:flex items-center gap-1.5 mr-1 text-amber-400 hover:text-amber-300 text-xs px-3 py-2 rounded-xl hover:bg-amber-400/10 border border-amber-400/20 font-bold transition-all duration-300 group coin-btn"
            title="Buka Toko"
          >
            <svg class="w-4 h-4 group-hover:rotate-12 transition-transform duration-300" viewBox="0 0 24 24" fill="currentColor">
              <circle cx="12" cy="12" r="10" fill="currentColor" opacity="0.2"/>
              <circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="1.5"/>
              <text x="12" y="16" text-anchor="middle" font-size="11" font-weight="bold" fill="currentColor">$</text>
            </svg>
            <span class="tabular-nums">{{ user.f_coins || 0 }}</span>
          </button>


          <!-- User Menu Dropdown -->
          <div class="relative">
             <button 
                @click="showUserMenu = !showUserMenu"
                class="flex items-center gap-2 pl-3 pr-1.5 py-1 rounded-2xl hover:bg-white/5 transition-all duration-200 border border-transparent hover:border-white/10"
             >
                <span class="text-sm font-bold hidden md:block text-zinc-300">{{ userName }}</span>
                <div 
                   class="w-7 h-7 sm:w-8 sm:h-8 rounded-full flex items-center justify-center text-xs sm:text-sm font-bold transition-all duration-300 ring-2 ring-transparent hover:ring-opacity-50 overflow-hidden"
                   :style="{ backgroundColor: moodColor + '25', color: moodColor, '--tw-ring-color': moodColor }"
                >
                   <img v-if="user.avatar" :src="user.avatar" :alt="userName" class="w-full h-full object-cover" />
                   <template v-else>
                      {{ (userName || 'U').charAt(0).toUpperCase() }}
                   </template>
                </div>
                <svg class="w-3.5 h-3.5 text-zinc-500 transition-transform duration-300" :class="{ 'rotate-180': showUserMenu }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
             </button>

             <!-- Dropdown Menu -->
             <transition
                enter-active-class="transition duration-200 ease-out"
                enter-from-class="opacity-0 scale-95 -translate-y-2"
                enter-to-class="opacity-100 scale-100 translate-y-0"
                leave-active-class="transition duration-150 ease-in"
                leave-from-class="opacity-100 scale-100 translate-y-0"
                leave-to-class="opacity-0 scale-95 -translate-y-2"
             >
                <div 
                   v-if="showUserMenu"
                   class="absolute right-0 top-full mt-2 w-52 bg-zinc-900/95 backdrop-blur-xl border border-white/10 rounded-2xl shadow-2xl overflow-hidden z-50 py-1"
                >
                   <div class="px-4 py-3 border-b border-white/5">
                      <p class="text-[10px] text-zinc-500 uppercase tracking-wider">Masuk sebagai</p>
                      <p class="text-sm font-bold text-white truncate mt-0.5">{{ userName }}</p>
                   </div>
                   <button 
                      @click="handleLogout"
                      class="w-full text-left px-4 py-2.5 text-sm text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-all duration-200 flex items-center gap-2"
                   >
                      <span>🚪</span> Keluar
                   </button>
                </div>
             </transition>
             
             <!-- Overlay to close -->
             <div v-if="showUserMenu" class="fixed inset-0 z-40 bg-transparent" @click="showUserMenu = false"></div>
          </div>
        </div>
      </div>
    </nav>

    <!-- ===== SIDEBAR (Hidden by default) ===== -->
    <transition name="slide-sidebar">
      <aside 
        v-if="sidebarOpen" 
        class="fixed top-0 left-0 bottom-0 w-72 z-50 bg-zinc-950/90 backdrop-blur-2xl border-r border-white/5 flex flex-col pt-8 pb-6 px-5 shadow-2xl sidebar-premium"
      >
        <!-- Sidebar internal glow -->
        <div class="absolute top-0 right-0 w-40 h-40 rounded-full blur-[100px] opacity-15 pointer-events-none" :style="{ backgroundColor: moodColor }"></div>
        <div class="absolute bottom-20 left-0 w-32 h-32 rounded-full blur-[80px] opacity-10 pointer-events-none" :style="{ backgroundColor: moodColor }"></div>

        <!-- Logo Header -->
        <div class="mb-8 px-1 flex items-center justify-between relative z-10">
            <h1 class="text-xl font-bold tracking-tight">
                <span class="bg-gradient-to-r bg-clip-text text-transparent animate-gradient-x" :style="{ backgroundImage: `linear-gradient(135deg, ${moodColor}, #fff, ${moodColor})`, backgroundSize: '200% auto' }">FokusinAja</span>
            </h1>
            <button 
                @click="sidebarOpen = false" 
                class="p-1.5 rounded-xl text-zinc-500 hover:text-white hover:bg-white/5 transition-all duration-200"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>

        <!-- User Profile Card -->
        <div class="mb-8 px-1 flex items-center gap-3.5 relative z-10">
            <div class="relative">
                <!-- Animated ring -->
                <div class="absolute -inset-1 rounded-full opacity-50 animate-pulse-slow" :style="{ background: `conic-gradient(${moodColor}, transparent, ${moodColor})` }"></div>
                <div 
                    class="relative w-11 h-11 rounded-full flex items-center justify-center text-sm font-bold shadow-lg overflow-hidden" 
                    :style="{ backgroundColor: moodColor + '20', color: moodColor, boxShadow: `0 0 20px ${moodColor}25` }"
                >
                     <img v-if="user.avatar" :src="user.avatar" :alt="userName" class="w-full h-full object-cover" />
                     <template v-else>
                        {{ (userName || 'U').charAt(0).toUpperCase() }}
                     </template>
                </div>
            </div>
            <div>
                <div class="font-bold text-sm text-white leading-tight mb-0.5">{{ userName }}</div>
                <div class="text-xs font-medium flex items-center gap-1.5">
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold" :style="{ backgroundColor: moodColor + '15', color: moodColor }">Lv.{{ userLevel }}</span>
                </div>
            </div>
        </div>

        <!-- Menu & Content (Scrollable) -->
        <div class="flex-1 overflow-y-auto no-scrollbar space-y-8 pr-1 relative z-10">
            <!-- Menu -->
            <div class="space-y-1">
                <div class="text-[10px] font-bold text-zinc-600 uppercase tracking-[0.2em] mb-3 px-3">MENU</div>
                <button 
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-bold transition-all duration-300 relative overflow-hidden sidebar-item-active" 
                    :style="{ backgroundColor: moodColor + '12', color: moodColor }"
                >
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-7 rounded-r-full" :style="{ backgroundColor: moodColor, boxShadow: `0 0 12px ${moodColor}60` }"></div>
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    Dashboard
                </button>
                <button 
                    @click="$emit('view-all-tasks'); sidebarOpen = false" 
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium text-zinc-400 hover:text-white hover:bg-white/5 transition-all duration-200 group"
                >
                    <svg class="w-4 h-4 opacity-50 group-hover:opacity-100 transition-all duration-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    Riwayat
                </button>
            </div>

            <!-- Glowing Add Task Button -->
            <div class="px-0">
                 <button 
                    @click="$emit('add-task'); sidebarOpen = false"
                    class="w-full flex items-center justify-center gap-2 py-4 rounded-2xl font-bold text-sm text-white transition-all duration-300 hover:scale-[1.02] active:scale-95 group relative overflow-hidden"
                    :style="{ 
                        background: `linear-gradient(135deg, ${moodColor}, ${moodColor}dd)`, 
                        boxShadow: `0 8px 30px -5px ${moodColor}50, inset 0 1px 0 rgba(255,255,255,0.15)` 
                    }"
                >
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700"></div>
                    <span class="relative z-10 flex items-center gap-2">
                      <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                      Tambah Tugas
                    </span>
                </button>
            </div>

            <!-- Stats Section -->
            <div>
                <div class="text-[10px] font-bold text-zinc-600 uppercase tracking-[0.2em] mb-4 px-3">STATISTIK</div>
                
                <!-- Level Progress -->
                <div class="px-2 mb-6 p-3 rounded-2xl bg-white/[0.02] border border-white/5">
                     <div class="flex items-center justify-between text-xs mb-2.5 font-medium">
                        <span class="text-zinc-400">Progress Level</span>
                        <span class="text-xs font-bold tabular-nums" :style="{ color: moodColor }">{{ Math.floor(xpPercent) }}%</span>
                     </div>
                     <div class="flex-1 bg-zinc-800/60 rounded-full h-2.5 overflow-hidden relative">
                        <div 
                            class="h-full rounded-full transition-all duration-700 relative overflow-hidden" 
                            :style="{ width: xpPercent + '%', background: `linear-gradient(90deg, ${moodColor}cc, ${moodColor})` }"
                        >
                            <div class="absolute inset-0 xp-shimmer"></div>
                        </div>
                     </div>
                     <div class="text-[10px] font-medium text-zinc-500 tracking-wide mt-2">{{ userXp }} / {{ xpToNextLevel }} XP</div>
                </div>

                <!-- Quick Stats -->
                <div class="space-y-2 px-2">
                     <div class="flex items-center gap-3 p-2.5 rounded-xl text-sm text-zinc-400 hover:bg-white/[0.03] transition-all duration-200 group">
                        <svg class="w-4 h-4 text-orange-400 group-hover:scale-125 transition-transform duration-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2c.5 2.5 3 4 5 6-1 2-1 4 0 6-2 1-4 3-5 5-1-2-3-4-5-5 1-2 1-4 0-6 2-2 4.5-3.5 5-6z"/></svg>
                        <span class="font-medium text-zinc-300 group-hover:text-white transition-colors">Streak {{ streakData.streak_days || 0 }} hari</span>
                     </div>
                     <div class="flex items-center gap-3 p-2.5 rounded-xl text-sm text-zinc-400 hover:bg-white/[0.03] transition-all duration-200 group">
                        <svg class="w-4 h-4 text-emerald-400 group-hover:scale-125 transition-transform duration-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 6L9 17l-5-5"/></svg>
                        <span class="font-medium text-zinc-300 group-hover:text-white transition-colors">{{ tasksDoneToday }} tugas selesai</span>
                     </div>
                </div>
            </div>
        </div>

        <!-- Logout (Fixed at bottom but outside scroll for prominence) -->
        <div class="mt-4 pt-4 border-t border-white/5 relative z-10">
            <button 
              @click="handleLogout" 
              class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium text-zinc-500 hover:text-red-400 hover:bg-red-500/8 transition-all duration-200 group"
            >
                <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Keluar
            </button>
        </div>
      </aside>
    </transition>

    <!-- Sidebar overlay (click to close) -->
    <div 
      v-if="sidebarOpen" 
      class="fixed inset-0 z-20 bg-black/40 backdrop-blur-sm"
      @click="sidebarOpen = false"
    ></div>

    <!-- ===== MAIN CONTENT ===== -->
    <main class="relative z-10 pt-20 sm:pt-24 pb-12 px-3 sm:px-6 lg:px-8 max-w-6xl mx-auto">

      <!-- Greeting Header -->
      <div class="mb-10 animate-fade-up">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
          {{ greeting }}, <span class="bg-gradient-to-r bg-clip-text text-transparent animate-gradient-x" :style="{ backgroundImage: `linear-gradient(135deg, #fff 20%, ${dynamicColor} 80%, #fff)`, backgroundSize: '200% auto' }">{{ userName }}</span>
        </h1>
        <p class="text-zinc-500 mt-2 text-sm flex items-center gap-2">
          <span class="w-1.5 h-1.5 rounded-full animate-pulse" :style="{ backgroundColor: moodColor }"></span>
          Mood hari ini: 
          <span class="font-semibold inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg" :style="{ color: moodColor, backgroundColor: moodColor + '10' }">
            {{ moodName }} <span class="animate-bounce-slow inline-block">{{ moodIcon }}</span>
          </span>
        </p>
      </div>

      <!-- Two Column Layout -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- LEFT COLUMN: Active Task (Takes 2/3) -->
        <div class="lg:col-span-2 space-y-6">

          <!-- ACTIVE TASK CARD -->
          <div 
            class="rounded-2xl sm:rounded-3xl p-5 sm:p-8 border relative animate-fade-up task-card-premium"
            :class="cardClass"
          >
            <!-- Holographic gradient accent on top -->
            <div 
              class="absolute top-0 left-0 right-0 h-[2px] rounded-t-3xl"
              :style="{ background: `linear-gradient(90deg, transparent 5%, ${moodColor}80 30%, ${moodColor} 50%, ${moodColor}80 70%, transparent 95%)` }"
            ></div>
            <!-- Inner corner glow -->
            <div class="absolute -top-10 -right-10 w-40 h-40 rounded-full blur-[80px] opacity-15 pointer-events-none" :style="{ backgroundColor: moodColor }"></div>

            <!-- Context Info Badges -->
            <div class="flex flex-wrap items-center gap-2 mb-6 relative z-10">
              <span class="inline-flex items-center gap-1.5 text-xs px-3 py-1.5 rounded-xl bg-orange-500/8 text-orange-400 border border-orange-500/15 backdrop-blur-sm badge-glow">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor" opacity="0.8"><path d="M12 2c.5 2.5 3 4 5 6-1 2-1 4 0 6-2 1-4 3-5 5-1-2-3-4-5-5 1-2 1-4 0-6 2-2 4.5-3.5 5-6z"/></svg>
                {{ streakData.streak_days || 0 }} hari streak
              </span>
              <span class="inline-flex items-center gap-1.5 text-xs px-3 py-1.5 rounded-xl border backdrop-blur-sm badge-glow" :style="{ backgroundColor: moodColor + '08', color: moodColor, borderColor: moodColor + '15' }">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                Level {{ userLevel }} — {{ userXp }}/{{ xpToNextLevel }} XP
              </span>
              <span v-if="activeTask.xp_reward" class="inline-flex items-center gap-1.5 text-xs px-3 py-1.5 rounded-xl bg-emerald-500/8 text-emerald-400 border border-emerald-500/15 backdrop-blur-sm badge-glow">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v8M8 12h8"/></svg>
                +{{ activeTask.xp_reward }} XP hadiah
              </span>
              <span class="inline-flex items-center gap-1.5 text-xs px-3 py-1.5 rounded-xl bg-white/[0.03] text-zinc-400 border border-white/5 backdrop-blur-sm">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 6L9 17l-5-5"/></svg>
                {{ tasksDoneToday }} selesai hari ini
              </span>
            </div>

            <!-- Task Header -->
            <div class="flex items-start justify-between mb-6">
              <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-2">
                  <span 
                    class="text-[10px] px-3 py-1.5 rounded-xl uppercase tracking-[0.15em] font-bold transition-all duration-300"
                    :class="{
                      'bg-red-500/15 text-red-400 ring-1 ring-red-500/20': activeTask.priority === 'urgent',
                      'bg-orange-500/15 text-orange-400 ring-1 ring-orange-500/20': activeTask.priority === 'high',
                      'bg-blue-500/15 text-blue-400 ring-1 ring-blue-500/20': activeTask.priority === 'medium',
                      'bg-white/5 text-zinc-400 ring-1 ring-white/10': activeTask.priority === 'low'
                    }"
                  >
                    <span v-if="activeTask.priority === 'urgent'" class="inline-block animate-pulse mr-1">●</span>
                    {{ activeTask.priority }}
                  </span>
                </div>
                <h2 
  class="text-2xl sm:text-3xl font-extrabold leading-tight tracking-tight bg-gradient-to-br bg-clip-text text-transparent break-words max-w-full"
  :style="{ backgroundImage: `linear-gradient(135deg, #fff 30%, ${moodColor} 100%)` }"
>
  {{ activeTask.title }}
</h2>
                <p v-if="activeTask.description" class="text-sm text-zinc-400 mt-2 italic leading-relaxed">"{{ activeTask.description }}"</p>
              </div>
            </div>

            <!-- Inline Focus Timer (PREMIUM) -->
            <div 
              class="flex flex-col sm:flex-row items-center gap-5 sm:gap-6 mb-8 p-5 sm:p-7 rounded-2xl border transition-all duration-500 relative overflow-hidden"
              :class="focusTimerActive 
                ? 'bg-zinc-950/90 border-white/10 shadow-2xl' 
                : 'bg-zinc-950/50 border-white/5'"
              :style="focusTimerActive ? { boxShadow: `0 0 60px ${moodColor}15, 0 0 20px ${moodColor}08, inset 0 0 0 1px ${moodColor}10` } : {}"
            >
              <!-- Timer Background Glow -->
              <div v-if="focusTimerActive" class="absolute inset-0 pointer-events-none">
                <div class="absolute top-1/2 left-1/4 -translate-y-1/2 w-32 h-32 rounded-full blur-[80px] opacity-20 animate-pulse-slow" :style="{ backgroundColor: moodColor }"></div>
              </div>

              <div class="relative cursor-pointer group/timer" @click="toggleFocusTimer">
                <!-- Outer glow ring -->
                <div 
                  v-if="focusTimerActive"
                  class="absolute -inset-5 rounded-full blur-2xl opacity-20 animate-pulse-slow"
                  :style="{ backgroundColor: moodColor }"
                ></div>
                <svg class="w-28 h-28 sm:w-36 sm:h-36 transform -rotate-90 relative z-10 transition-transform duration-300 group-hover/timer:scale-105" viewBox="0 0 128 128">
                  <!-- Outer decorative ring -->
                  <circle cx="64" cy="64" r="60" stroke="currentColor" stroke-width="1" fill="transparent" class="text-zinc-800/30" />
                  <!-- Track -->
                  <circle cx="64" cy="64" r="54" stroke="currentColor" stroke-width="7" fill="transparent" class="text-zinc-800/40" />
                  <!-- Progress -->
                  <circle cx="64" cy="64" r="54" stroke="currentColor" stroke-width="7" fill="transparent" 
                          :style="{ color: focusTimerActive ? moodColor : '#3f3f46', filter: focusTimerActive ? `drop-shadow(0 0 6px ${moodColor}60)` : 'none' }"
                          :stroke-dasharray="339.3" 
                          :stroke-dashoffset="339.3 - (focusRemaining / focusTotal) * 339.3" 
                          class="transition-all duration-1000 ease-linear"
                          stroke-linecap="round" />
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center z-10">
                  <span class="text-3xl sm:text-4xl font-black text-white tabular-nums tracking-tight" :style="focusTimerActive ? { textShadow: `0 0 20px ${moodColor}40` } : {}">{{ focusFormatted }}</span>
                  <span class="text-[9px] uppercase tracking-[0.2em] mt-1.5 font-semibold" :style="{ color: focusTimerActive ? moodColor : '#71717a' }">{{ focusTimerActive ? 'fokus' : 'siap' }}</span>
                </div>
              </div>
              <div class="flex-1 text-center sm:text-left relative z-10">
                <div class="text-lg font-bold flex items-center justify-center sm:justify-start gap-2" :style="{ color: focusTimerActive ? moodColor : '#d4d4d8' }">
                  <svg v-if="focusTimerActive" class="w-5 h-5 animate-bounce-slow" viewBox="0 0 24 24" :fill="moodColor" :stroke="moodColor" stroke-width="1"><path d="M12 2c.5 2.5 3 4 5 6-1 2-1 4 0 6-2 1-4 3-5 5-1-2-3-4-5-5 1-2 1-4 0-6 2-2 4.5-3.5 5-6z"/></svg>
                  {{ focusTimerActive ? 'Sedang Fokus...' : 'Klik timer untuk mulai' }}
                </div>
                <div class="text-sm text-zinc-500 mt-1.5 font-medium">
                  {{ Math.ceil(focusRemaining / 60) }} menit tersisa
                </div>
                <div v-if="focusTimerActive" class="mt-3 flex items-center gap-2">
                  <div class="flex-1 bg-zinc-800/50 rounded-full h-1.5 overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-1000 ease-linear" :style="{ width: (1 - focusRemaining / focusTotal) * 100 + '%', backgroundColor: moodColor }"></div>
                  </div>
                  <span class="text-[10px] tabular-nums font-bold" :style="{ color: moodColor }">{{ Math.round((1 - focusRemaining / focusTotal) * 100) }}%</span>
                </div>
              </div>
              <button 
                @click="toggleFocusTimer"
                class="px-7 py-3.5 rounded-2xl font-bold text-sm transition-all duration-300 active:scale-95 hover:shadow-lg focus-btn-pulse relative z-10"
                :style="focusTimerActive 
                  ? { backgroundColor: 'rgba(39,39,42,0.8)', color: '#d4d4d8', border: '1px solid rgba(63,63,70,0.5)' } 
                  : { background: `linear-gradient(135deg, ${moodColor}, ${moodColor}dd)`, color: '#000', boxShadow: `0 6px 25px ${moodColor}30, inset 0 1px 0 rgba(255,255,255,0.2)` }"
              >
                {{ focusTimerActive ? '⏸ Pause' : '▶ Fokus' }}
              </button>
            </div>

            <!-- Subtask List -->
            <div>
              <h3 class="text-sm font-semibold text-zinc-400 uppercase tracking-wider mb-3 flex items-center gap-2">
                Langkah
                <span v-if="activeTaskSubtasks.length > 0" class="text-xs font-bold normal-case px-2 py-0.5 rounded-full" :style="{ backgroundColor: moodColor + '20', color: moodColor }">
                  {{ completedCount }}/{{ activeTaskSubtasks.length }}
                </span>
              </h3>

              <div v-if="activeTaskSubtasks.length === 0" class="text-center py-8">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl flex items-center justify-center animate-bounce-slow" :style="{ backgroundColor: moodColor + '10' }">
                  <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" :stroke="moodColor" stroke-width="1.5" stroke-linecap="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1" stroke-dasharray="3 2"/></svg>
                </div>
                <p class="text-zinc-600 text-sm mb-3">Belum ada langkah.</p>
                <button 
                  @click="breakdownActiveTask"
                  :disabled="isBreakingDown"
                  class="text-sm px-5 py-2.5 rounded-xl transition-all duration-300 font-semibold active:scale-95 hover:shadow-lg inline-flex items-center gap-2"
                  :style="{ background: `linear-gradient(135deg, ${moodColor}25, ${moodColor}15)`, color: moodColor, border: `1px solid ${moodColor}30`, boxShadow: `0 2px 12px ${moodColor}10` }"
                >
                  <svg v-if="isBreakingDown" class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>
                  <svg v-else class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                  <span v-if="!isBreakingDown">Pecah dengan AI</span>
                </button>
              </div>

              <div v-else class="space-y-2">
                <div 
                  v-for="(sub, index) in activeTaskSubtasks" 
                  :key="sub.id"
                  @click="toggleSubtaskDone(sub)"
                  class="flex items-center gap-3 p-3.5 rounded-xl border transition-all duration-300 group/subtask subtask-item select-none"
                  :class="sub.completed 
                    ? 'bg-zinc-900/30 border-zinc-800/30 cursor-default' 
                    : 'bg-zinc-900/50 border-zinc-800/50 hover:bg-zinc-800/50 hover:border-zinc-700/60 cursor-pointer'"
                  :style="{ 
                    animationDelay: `${index * 0.05}s`,
                    opacity: sub.completed ? 0.6 : 1,
                    transform: sub.completed ? 'scale(0.98)' : 'scale(1)'
                  }"
                >
                  <span class="text-xs font-bold w-6 h-6 rounded-lg flex items-center justify-center transition-colors" :style="{ backgroundColor: sub.completed ? moodColor + '20' : '#27272a', color: sub.completed ? moodColor : '#71717a' }">{{ index + 1 }}</span>
                  <div 
                    class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all duration-300 flex-shrink-0 check-btn"
                    :style="{ 
                      borderColor: sub.completed ? moodColor : '#52525b',
                      backgroundColor: sub.completed ? moodColor : 'transparent',
                      boxShadow: sub.completed ? `0 0 12px ${moodColor}40` : 'none'
                    }"
                  >
                    <span v-if="sub.completed" class="text-black text-xs font-bold check-mark">✓</span>
                  </div>
                  <span 
                    class="text-sm font-medium flex-1 transition-all duration-300"
                    :class="sub.completed ? 'line-through text-zinc-500' : 'text-zinc-200 group-hover/subtask:text-white'"
                  >
                    {{ sub.title }}
                  </span>
                  <span v-if="!sub.completed" class="text-[10px] font-bold px-2 py-0.5 rounded-md opacity-0 group-hover/subtask:opacity-100 transition-opacity" :style="{ backgroundColor: moodColor + '15', color: moodColor }">
                    +XP
                  </span>
                  <span v-if="sub.completed">
                    <svg class="w-3.5 h-3.5" :style="{ color: moodColor }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M20 6L9 17l-5-5"/></svg>
                  </span>
                </div>
              </div>

              <!-- Progress Bar (PREMIUM) -->
              <div v-if="activeTaskSubtasks.length > 0" class="mt-8">
                <div class="flex items-center justify-between mb-2.5">
                  <span class="text-xs font-semibold text-zinc-400 uppercase tracking-[0.15em]">Progres</span>
                  <span class="text-sm font-black tabular-nums" :style="{ color: progressPercent === 100 ? '#4ade80' : moodColor, textShadow: progressPercent === 100 ? '0 0 12px rgba(74,222,128,0.3)' : `0 0 12px ${moodColor}30` }">{{ progressPercent }}%</span>
                </div>
                <div class="w-full bg-zinc-800/40 rounded-2xl h-4 overflow-hidden relative border border-white/5">
                  <div 
                    class="h-full rounded-2xl transition-all duration-700 ease-out relative overflow-hidden"
                    :style="{ 
                      width: progressPercent + '%', 
                      background: progressPercent === 100 
                        ? 'linear-gradient(90deg, #4ade80, #22c55e)' 
                        : `linear-gradient(90deg, ${moodColor}cc, ${moodColor})` 
                    }"
                  >
                    <div class="absolute inset-0 xp-shimmer"></div>
                    <div class="absolute inset-0 progress-stripes"></div>
                  </div>
                </div>
                <div class="flex items-center justify-between mt-2.5">
                  <span class="text-[11px] text-zinc-500 font-medium">{{ completedCount }} / {{ activeTaskSubtasks.length }} langkah</span>
                  <span v-if="progressPercent === 100" class="text-[11px] font-bold text-emerald-400 flex items-center gap-1 animate-bounce-slow">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>
                    Selesai!
                  </span>
                </div>
              </div>
            </div>
          </div>

          <!-- Quick Add Task -->
          <button
            @click="$emit('add-task')"
            class="w-full flex items-center justify-center gap-2.5 py-4.5 rounded-2xl border border-dashed transition-all duration-300 group hover:border-solid add-task-hover relative overflow-hidden"
            :class="'border-white/5 hover:border-white/10 bg-white/[0.02] hover:bg-white/[0.04]'"
          >
            <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500" :style="{ background: `radial-gradient(circle at center, ${moodColor}08, transparent 70%)` }"></div>
            <svg class="w-5 h-5 group-hover:scale-125 group-hover:rotate-90 transition-all duration-300 relative z-10 text-zinc-500 group-hover:text-zinc-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            <span class="text-sm text-zinc-500 group-hover:text-zinc-300 transition-colors font-medium relative z-10">Tambah Tugas Baru</span>
          </button>

        </div>

        <!-- RIGHT COLUMN: Companion + Stats (Takes 1/3) -->
        <div class="space-y-6 animate-fade-up" style="animation-delay: 0.2s;">

          <!-- AI Companion Widget (Premium) -->
          <div 
            class="rounded-3xl border relative overflow-hidden companion-card"
            :class="cardClass"
          >
            <!-- Background Glow -->
            <div 
              class="absolute -top-16 -right-16 w-48 h-48 rounded-full blur-[100px] opacity-20 pointer-events-none animate-pulse-slow"
              :style="{ backgroundColor: moodColor }"
            ></div>
            <div 
              class="absolute -bottom-10 -left-10 w-28 h-28 rounded-full blur-[70px] opacity-12 pointer-events-none"
              :style="{ backgroundColor: moodColor }"
            ></div>

            <!-- Header -->
            <div class="relative z-10 p-5 pb-0">
              <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                  <!-- Avatar with Glow Ring -->
                  <div class="relative">
                    <div 
                      class="absolute -inset-0.5 rounded-xl blur-md opacity-40 animate-pulse-slow"
                      :style="{ backgroundColor: moodColor }"
                    ></div>
                    <div 
                      class="relative w-12 h-12 rounded-xl flex items-center justify-center border-2 companion-avatar shadow-lg"
                      :style="{ backgroundColor: moodColor + '15', borderColor: moodColor + '40', boxShadow: `0 0 30px ${moodColor}15` }"
                    >
                      <svg v-if="mode === 'beast'" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2c.5 2.5 3 4 5 6-1 2-1 4 0 6-2 1-4 3-5 5-1-2-3-4-5-5 1-2 1-4 0-6 2-2 4.5-3.5 5-6z" :fill="moodColor" :stroke="moodColor"/></svg>
                      <svg v-else-if="mode === 'chill'" class="w-6 h-6" viewBox="0 0 24 24" fill="none" :stroke="moodColor" stroke-width="1.5"><path d="M12 3c-1.5 3-5 5-7 9 2 0 4 1 5 3 1-2 3-3 5-3-2-4-4.5-6-3-9z" :fill="moodColor+'40'"/><path d="M15 14c0 2-1.5 4-3 6-1.5-2-3-4-3-6" :fill="moodColor+'30'"/></svg>
                      <svg v-else class="w-6 h-6" viewBox="0 0 24 24" fill="none" :stroke="moodColor" stroke-width="1.5" stroke-linecap="round"><rect x="4" y="4" width="16" height="16" rx="4"/><circle cx="9" cy="10" r="1" :fill="moodColor"/><circle cx="15" cy="10" r="1" :fill="moodColor"/><path d="M9 15h6"/></svg>
                    </div>
                  </div>
                  <div>
                    <p class="text-sm font-bold text-white flex items-center gap-2">
                      AI Companion
                      <span 
                        class="text-[9px] px-2 py-0.5 rounded-lg font-bold uppercase tracking-wider"
                        :style="{ backgroundColor: moodColor + '15', color: moodColor }"
                      >
                        {{ mode === 'beast' ? 'Beast' : mode === 'chill' ? 'Chill' : 'Focus' }}
                      </span>
                    </p>
                    <p class="text-[10px] text-zinc-500 flex items-center gap-1.5 mt-0.5">
                      <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75" :style="{ backgroundColor: moodColor }"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2" :style="{ backgroundColor: moodColor }"></span>
                      </span>
                      Online · Siap bantu
                    </p>
                  </div>
                </div>
                <!-- Refresh Button -->
                <button 
                  @click="refreshCompanion"
                  class="p-2 rounded-xl hover:bg-white/5 text-zinc-600 hover:text-white transition-all duration-200 active:scale-90"
                  :class="{ 'animate-spin-slow': companionLoading }"
                  title="Refresh pesan"
                >
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                  </svg>
                </button>
              </div>
            </div>

            <!-- Chat Bubble -->
            <div class="relative z-10 px-5 pb-5">
              <div class="relative">
                <!-- Typing Indicator -->
                <div 
                  v-if="companionLoading"
                  class="p-4 rounded-2xl rounded-tl-sm border border-white/5"
                  :style="{ backgroundColor: moodColor + '06' }"
                >
                  <div class="flex items-center gap-1.5">
                    <span class="typing-dot" :style="{ backgroundColor: moodColor }"></span>
                    <span class="typing-dot" style="animation-delay: 0.15s" :style="{ backgroundColor: moodColor }"></span>
                    <span class="typing-dot" style="animation-delay: 0.3s" :style="{ backgroundColor: moodColor }"></span>
                  </div>
                </div>
                <!-- Message Bubble -->
                <div 
                  v-else
                  class="p-4 rounded-2xl rounded-tl-sm text-sm text-zinc-200 leading-relaxed border border-white/5 transition-all duration-300 companion-bubble"
                  :style="{ backgroundColor: moodColor + '06' }"
                >
                  <p>{{ companionMessage }}</p>
                  <p class="text-[10px] text-zinc-600 mt-3 flex items-center justify-between">
                    <span class="uppercase tracking-[0.15em]">{{ companionPersonality }}</span>
                    <span class="opacity-60 tabular-nums">{{ companionTime }}</span>
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Quick Stats Card -->
          <div 
            class="rounded-3xl p-5 border relative overflow-hidden"
            :class="cardClass"
          >
            <div class="absolute -top-8 -right-8 w-24 h-24 rounded-full blur-[60px] opacity-10 pointer-events-none" :style="{ backgroundColor: moodColor }"></div>
            <h3 class="text-[10px] font-bold text-zinc-500 uppercase tracking-[0.2em] mb-4 flex items-center gap-2 relative z-10">
              <span class="w-1.5 h-1.5 rounded-full animate-pulse" :style="{ backgroundColor: moodColor }"></span>
              Statistik Hari Ini
            </h3>
            <div class="space-y-3 relative z-10">
              <!-- XP Progress -->
              <div class="p-3 rounded-2xl bg-white/[0.02] border border-white/5">
                <div class="flex items-center justify-between text-xs mb-2">
                  <span class="text-zinc-400 font-medium">Level {{ userLevel }}</span>
                  <span class="text-zinc-500 tabular-nums font-medium">{{ userXp }}/{{ xpToNextLevel }} XP</span>
                </div>
                <div class="w-full bg-zinc-800/40 rounded-full h-2.5 overflow-hidden relative">
                  <div 
                    class="h-full rounded-full transition-all duration-700 ease-out relative overflow-hidden"
                    :style="{ width: xpPercent + '%', background: `linear-gradient(90deg, ${moodColor}cc, ${moodColor})` }"
                  >
                    <div class="absolute inset-0 xp-shimmer"></div>
                  </div>
                </div>
              </div>
              <!-- Stat Rows -->
              <div class="flex items-center justify-between p-3.5 rounded-2xl bg-white/[0.02] border border-white/5 hover:border-white/10 transition-all duration-200 stat-row">
                <div class="flex items-center gap-2.5">
                  <div class="w-8 h-8 rounded-xl flex items-center justify-center bg-emerald-500/10">
                    <svg class="w-4 h-4 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 6L9 17l-5-5"/></svg>
                  </div>
                  <span class="text-xs text-zinc-400 font-medium">Selesai Hari Ini</span>
                </div>
                <span class="text-sm font-black text-white tabular-nums" :style="{ textShadow: `0 0 12px ${moodColor}30` }">{{ tasksDoneToday }}</span>
              </div>
              <div class="flex items-center justify-between p-3.5 rounded-2xl bg-white/[0.02] border border-white/5 hover:border-white/10 transition-all duration-200 stat-row">
                <div class="flex items-center gap-2.5">
                  <div class="w-8 h-8 rounded-xl flex items-center justify-center bg-orange-500/10">
                    <svg class="w-4 h-4 text-orange-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2c.5 2.5 3 4 5 6-1 2-1 4 0 6-2 1-4 3-5 5-1-2-3-4-5-5 1-2 1-4 0-6 2-2 4.5-3.5 5-6z"/></svg>
                  </div>
                  <span class="text-xs text-zinc-400 font-medium">Streak</span>
                </div>
                <span class="text-sm font-black text-white tabular-nums">{{ streakData.streak_days || 0 }} hari</span>
              </div>
            </div>
          </div>

          <!-- AI Profile Card (Removed as per user request) -->
          <!-- <div class="animate-fade-up" style="animation-delay: 0.25s;">
             <AIProfileCard 
               :memory="user?.ai_memory"
               :moodColor="moodColor"
             />
          </div> -->

          <!-- Character Card (from StreakCard) -->
          <div class="animate-fade-up" style="animation-delay: 0.3s;">
            <StreakCard 
              :streak="streakData.streak_days"
              :character="displayCharacter"
              :message="streakData.message"
              :warning="streakData.warning"
              :moodColor="moodColor"
              class="rounded-3xl transition-all duration-500 card-hover"
              :class="cardClass"
            />
          </div>

          <!-- Quote Widget (Removed as per user request) -->
          <!-- <div class="animate-fade-up" style="animation-delay: 0.4s;">
            <QuoteWidget 
              :token="token"
              :moodColor="moodColor"
              class="rounded-3xl p-5 border transition-all duration-500 card-hover"
              :class="cardClass"
            />
          </div> -->
        </div>

      </div>

      <!-- Footer -->
      <footer class="mt-16 text-center text-zinc-700 text-xs font-medium tracking-wide">
        <span class="bg-gradient-to-r from-zinc-700 via-zinc-500 to-zinc-700 bg-clip-text text-transparent">FokusinAja — Tetap fokus, tetap keren.</span>
      </footer>
    </main>

    <!-- ===== XP REWARD MODAL ===== -->
    <transition
      enter-active-class="transition duration-300 ease-out"
      enter-from-class="opacity-0 scale-95"
      enter-to-class="opacity-100 scale-100"
      leave-active-class="transition duration-200 ease-in"
      leave-from-class="opacity-100 scale-100"
      leave-to-class="opacity-0 scale-95"
    >
      <div v-if="showRewardModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="showRewardModal = false">
        <div class="absolute inset-0 bg-black/70 backdrop-blur-sm"></div>
        <div class="relative bg-zinc-900/95 backdrop-blur-xl rounded-3xl p-8 max-w-sm w-full border border-white/10 text-center overflow-hidden">
          <!-- Celebratory glow -->
          <div class="absolute -top-20 left-1/2 -translate-x-1/2 w-72 h-72 rounded-full blur-[100px] opacity-25" :style="{ backgroundColor: moodColor }"></div>
          <div class="absolute -bottom-10 left-1/4 w-40 h-40 rounded-full blur-[80px] opacity-15" :style="{ backgroundColor: moodColor }"></div>
          <div class="relative z-10">
            <div class="w-20 h-20 mx-auto mb-5 rounded-2xl flex items-center justify-center animate-bounce" :style="{ backgroundColor: moodColor + '15' }">
              <svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" :stroke="moodColor" stroke-width="1.5" stroke-linecap="round">
                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" :fill="moodColor+'30'"/>
              </svg>
            </div>
            <h3 class="text-xl font-black text-white mb-2">Kerja Bagus!</h3>
            <p class="text-zinc-400 text-sm mb-6">Kamu dapat XP dari sesi ini.</p>
            <div class="flex justify-center gap-6 mb-6 p-4 rounded-2xl bg-white/[0.03] border border-white/5">
              <div>
                <span class="text-3xl font-black" :style="{ color: moodColor, textShadow: `0 0 20px ${moodColor}40` }">+{{ rewardData.xp }}</span>
                <div class="text-[10px] text-zinc-500 mt-1 uppercase tracking-[0.15em] font-semibold">XP Diperoleh</div>
              </div>
            </div>
            <button @click="showRewardModal = false" class="w-full py-3 rounded-2xl font-bold text-sm transition-all duration-300 active:scale-95 hover:shadow-lg" :style="{ background: `linear-gradient(135deg, ${moodColor}, ${moodColor}dd)`, color: '#000', boxShadow: `0 4px 20px ${moodColor}30` }">
              Mantap!
            </button>
          </div>
        </div>
      </div>
    </transition>

    <!-- AI FLOATING CHAT WIDGET -->
    <AIChatBubble 
      ref="aiChat"
      :token="token"
      :user="user"
      :moodColor="moodColor"
      :mutateUserStats="mutateUserStats"
      @update-user="emit('update-user-stats')"
      @go-shop="emit('go-shop')"
    />
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, onUnmounted, onActivated, watch, nextTick } from 'vue';
import axios from 'axios';
import ParticlesBg from './ParticlesBg.vue';
import StreakCard from './StreakCard.vue';
import QuoteWidget from './QuoteWidget.vue';
import AIChatBubble from './AIChatBubble.vue';
import AIProfileCard from './AIProfileCard.vue';

// AI Chat Bubble ref
const aiChat = ref(null);

// ---- Encouragement Phrases ----
const encouragePhrases = [
  'Mantap! Satu langkah lagi ke depan 🔥',
  'Keren banget! Terus lanjut ya ✨',
  'Gas terus! Kamu makin dekat 🚀',
  'Sip! Langkah kecil = progress besar 💪',
  'Wih, rajin banget! Keep going 🎯',
  'Luar biasa! Kamu on fire! 🔥',
  'Nice! Tinggal dikit lagi nih 💫',
  'Semangat terus! Kamu bisa! 🌟',
  'Ayo ayo! Jangan berhenti! 🏃‍♂️',
  'Top! Kamu lagi produktif banget 📈',
];

const celebrationPhrases = [
  '🎉 SEMUA SELESAI! Kamu luar biasa, {name}! Task sudah complete!',
  '🏆 TASK COMPLETE! Kerja keras kamu terbayar, {name}! XP gede nih!',
  '🥳 HEBAT! {name} berhasil menyelesaikan semua langkah! GG!',
];

const pickRandom = (arr) => arr[Math.floor(Math.random() * arr.length)];

const props = defineProps({
  user: { type: Object, default: () => ({}) },
  mood: { type: Object, default: null },
  token: { type: String, default: '' },
  selectedTask: { type: Object, default: null },
  mode: { type: String, default: 'focus' },
  themeColor: { type: String, default: '#3b82f6' },
  themeColorRgb: { type: String, default: '59, 130, 246' },
  mutateUserStats: { type: Function, default: () => {} }
});

const emit = defineEmits(['change-mood', 'logout', 'update-user-stats', 'view-all-tasks', 'direct-mode-changed', 'select-task', 'add-task', 'change-mode', 'go-shop', 'open-theme-selector']);

const baseColor = computed(() => props.themeColor);

// Dynamic Intensity based on Timer Progress
const dynamicColor = computed(() => {
  if (!focusTimerActive.value) return baseColor.value;
  
  // Calculate progress (0 to 1)
  const progress = 1 - (focusRemaining.value / focusTotal);
  
  // Beast Mode: Get brighter/redder
  // Focus Mode: Get deeper blue
  // Chill Mode: Stay calm green
  
  return baseColor.value; // Simplification for CSS handling, user requested distinct steps but smooth transition is better
});

const intensityOpacity = computed(() => {
  if (!focusTimerActive.value) return 0.3;
  const progress = 1 - (focusRemaining.value / focusTotal);
  return 0.3 + (progress * 0.4); // 0.3 -> 0.7 opacity
});

const moodColor = computed(() => baseColor.value); // Backward compatibility
const moodName = computed(() => props.mood?.name || (props.mode === 'beast' ? 'Beast Mode' : 'Ready'));
const moodIcon = computed(() => {
    if (props.mode === 'beast') return '🔥';
    if (props.mode === 'chill') return '🌿';
    return props.mood?.icon || '⚡';
});

// ---- User Info ----
const userName = computed(() => props.user?.name || 'Friend');
const userLevel = computed(() => props.user?.level || 1);
const userXp = computed(() => props.user?.xp || 0);
const xpToNextLevel = computed(() => userLevel.value * 100);
const xpPercent = computed(() => Math.min((userXp.value / xpToNextLevel.value) * 100, 100));

// ---- Greeting ----
const greeting = computed(() => {
  const hour = new Date().getHours();
  if (hour < 12) return 'Selamat Pagi';
  if (hour < 18) return 'Selamat Siang';
  return 'Selamat Malam';
});

// ---- Card Style ----
const cardClass = 'bg-zinc-900/70 backdrop-blur-2xl border-white/8 hover:border-white/15';



// ---- Sidebar State ----
const sidebarOpen = ref(false);
const showUserMenu = ref(false);

// ---- Mode Color Map (for navbar mode selector) ----
const modeColorMap = {
  chill: '#10b981',
  focus: '#3b82f6',
  beast: '#ef4444'
};

// ---- Custom Mode Logic ----
const isCustomUnlocked = computed(() => {
  const items = props.user?.shop_items || [];
  return items.some(ui => ui.item?.type === 'theme_unlock');
});

const customColor = computed(() => {
  return props.user?.custom_theme_color || '#a855f7';
});

const handleCustomModeClick = () => {
  if (!isCustomUnlocked.value) {
    // Locked: prompt user to buy
    if (aiChat.value) {
      aiChat.value.showNotification("🔒 Custom Mode terkunci! Beli di Toko untuk membuka (500 Koin).");
    }
    return;
  }
  if (props.mode === 'custom') {
    // Already in custom mode: open theme selector
    emit('open-theme-selector');
  } else {
    // Switch to custom mode with transition
    emit('change-mode', 'custom');
  }
};

// ---- Active Task (from prop) ----
const activeTask = computed(() => props.selectedTask || { title: '...', priority: 'medium', subtasks: [], xp_reward: 0 });
const activeTaskSubtasks = ref([]);
const isBreakingDown = ref(false);
const quickTaskInput = ref('');
const isCreatingTask = ref(false);

// ---- Direct Dashboard Mode ----
const directMode = ref(localStorage.getItem('direct_dashboard_mode') !== 'false'); // Default ON

const toggleDirectMode = () => {
  directMode.value = !directMode.value;
  localStorage.setItem('direct_dashboard_mode', directMode.value ? 'true' : 'false');
  emit('direct-mode-changed', directMode.value);
};

// ---- Quick Add Task (Empty State) ----
const handleQuickAddTask = async () => {
  const title = quickTaskInput.value.trim();
  if (!title || isCreatingTask.value) return;
  
  isCreatingTask.value = true;
  try {
    const res = await axios.post('/api/tasks', { title }, {
      headers: { Authorization: `Bearer ${props.token}` }
    });
    const newTask = res.data.data;
    // Set as active task (this will trigger the watcher and show the task detail)
    // We emit an event so App.vue sets selectedTask
    emit('select-task', newTask);
    quickTaskInput.value = '';
  } catch (e) {
    console.error('Failed to create quick task:', e);
  } finally {
    isCreatingTask.value = false;
  }
};

// Fetch fresh task data from API to ensure we have the latest state
const refreshActiveTask = async () => {
  if (!activeTask.value?.id || !props.token) return;
  try {
    const res = await axios.get(`/api/tasks/${activeTask.value.id}`, {
      headers: { Authorization: `Bearer ${props.token}` }
    });
    const freshTask = res.data.data;
    if (freshTask && freshTask.subtasks) {
      activeTaskSubtasks.value = freshTask.subtasks.map(s => ({
        id: s.id,
        title: s.title,
        completed: s.status === 'completed',
        isSubtask: true,
        parentId: freshTask.id
      }));
    }
  } catch (e) {
    console.error('Failed to refresh task:', e);
  }
};

// Watch selectedTask and build subtask list
watch(() => props.selectedTask, (task) => {
  if (task && task.subtasks) {
    activeTaskSubtasks.value = (task.subtasks || []).map(s => ({
      id: s.id,
      title: s.title,
      completed: s.status === 'completed',
      isSubtask: true,
      parentId: task.id
    }));
  } else {
    activeTaskSubtasks.value = [];
  }
}, { immediate: true, deep: true });

const completedCount = computed(() => activeTaskSubtasks.value.filter(s => s.completed).length);
const progressPercent = computed(() => {
  if (activeTaskSubtasks.value.length === 0) return 0;
  return Math.round((completedCount.value / activeTaskSubtasks.value.length) * 100);
});

const tasksDoneToday = computed(() => completedCount.value);

// ---- Subtask completion with inline feedback ----
const lastCompletedId = ref(null);
const globalSubtaskCooldown = ref(false); // Global cooldown for ANY subtask interaction

const toggleSubtaskDone = async (sub) => {
  if (!sub.id) return;

  // Prevent unchecking subtasks (once checked, it's permanent)
  if (sub.completed) return;

  // Global cooldown to prevent rapid farming across ANY subtasks
  if (globalSubtaskCooldown.value) {
    if (aiChat.value) {
      aiChat.value.showNotification("Sabar dulu bos! Tunggu 10 detik biar koinnya cair. 💪");
    }
    return;
  }

  const newStatus = !sub.completed;
  sub.completed = newStatus; // Optimistic
  
  // Force reactivity update
  activeTaskSubtasks.value = [...activeTaskSubtasks.value];

  if (newStatus) {
    lastCompletedId.value = sub.id;
    setTimeout(() => { if (lastCompletedId.value === sub.id) lastCompletedId.value = null; }, 1500);

    // Set global cooldown
    globalSubtaskCooldown.value = true;
    setTimeout(() => { globalSubtaskCooldown.value = false; }, 10000); // 10s global cooldown

    // OPTIMISTIC stats update
    props.mutateUserStats(20, 2);
    
    if (aiChat.value) {
      aiChat.value.showNotification(`✅ Mantap! +20 XP & +2 Koin ditambahkan`);
    }
  } else {
    // Reverted subtask? Optimistically deduct
    props.mutateUserStats(-20, -2);
  }

  try {
    const res = await axios.patch(`/api/subtasks/${sub.id}`, {
      status: newStatus ? 'completed' : 'pending'
    }, {
      headers: { Authorization: `Bearer ${props.token}` }
    });

    if (res.data.gamification) {
      emit('update-user-stats'); 
      fetchStreak();
    }

    // Check if ALL subtasks are now completed → complete main task
    await nextTick();
    const subtasks = activeTaskSubtasks.value;
    const allDone = subtasks.length > 0 && subtasks.every(s => s.completed);
    
    if (allDone && newStatus) {
      await completeMainTask();
    }
  } catch (error) {
    console.error('Failed to toggle subtask:', error);
    sub.completed = !newStatus; // Revert
    // Revert stats too
    props.mutateUserStats(newStatus ? -20 : 20, newStatus ? -2 : 2);
    // Clear cooldown on error
    if (newStatus) globalSubtaskCooldown.value = false;
  }
};

// ---- Complete Main Task (all subtasks done) ----
const taskCompleted = ref(false);

const completeMainTask = async () => {
  if (!activeTask.value?.id || taskCompleted.value) return;
  taskCompleted.value = true;

  try {
    const res = await axios.patch(`/api/tasks/${activeTask.value.id}`, {
      status: 'completed'
    }, {
      headers: { Authorization: `Bearer ${props.token}` }
    });

    const g = res.data.gamification;
    emit('update-user-stats');
    fetchStreak();

    // Show stats notification in AI Chat
    if (aiChat.value && g) {
      const xpGained = g.xp_gained || 0;
      const coinsGained = g.coins_gained || 0;
      const level = g.level || props.user?.level || 1;
      const statsMsg = `🎉 Tugas selesai! +${xpGained} XP, +${coinsGained} Koin | Level ${level} (Saldo: ${g.remaining_coins || 0} 🪙)`;

      // Delayed for dramatic effect
      setTimeout(() => {
        aiChat.value.showNotification(statsMsg);
      }, 1200);
    }
  } catch (error) {
    console.error('Failed to complete main task:', error);
    taskCompleted.value = false;
  }
};

const breakdownActiveTask = async () => {
  if (!activeTask.value?.id || isBreakingDown.value) return;
  isBreakingDown.value = true;

  try {
    const res = await axios.post(`/api/tasks/${activeTask.value.id}/breakdown`, {}, {
      headers: { Authorization: `Bearer ${props.token}` }
    });
    const updatedTask = res.data.data;
    activeTaskSubtasks.value = (updatedTask.subtasks || []).map(s => ({
      id: s.id,
      title: s.title,
      completed: s.status === 'completed',
      isSubtask: true,
      parentId: updatedTask.id
    }));
  } catch (error) {
    console.error('Breakdown failed:', error);
  } finally {
    isBreakingDown.value = false;
  }
};

// ---- Inline Focus Timer ----
const focusTotal = 25 * 60; // 25 minutes
const focusRemaining = ref(focusTotal);
const focusTimerActive = ref(false);
let focusInterval = null;

const focusFormatted = computed(() => {
  const m = Math.floor(focusRemaining.value / 60);
  const s = focusRemaining.value % 60;
  return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
});

const toggleFocusTimer = async () => {
  if (focusTimerActive.value) {
    // Pause
    focusTimerActive.value = false;
    clearInterval(focusInterval);
    try {
      await axios.post('/api/focus/pause', {}, {
        headers: { Authorization: `Bearer ${props.token}` }
      });
    } catch (e) { console.error(e); }
  } else {
    // Start / Resume
    try {
      if (focusRemaining.value < focusTotal) {
        await axios.post('/api/focus/resume', {}, {
          headers: { Authorization: `Bearer ${props.token}` }
        });
      } else {
        const res = await axios.post('/api/focus/start', { task_id: activeTask.value?.id }, {
          headers: { Authorization: `Bearer ${props.token}` }
        });
      }
      focusTimerActive.value = true;
      focusInterval = setInterval(() => {
        if (focusRemaining.value > 0) {
          focusRemaining.value--;
        } else {
          clearInterval(focusInterval);
          focusTimerActive.value = false;
          stopFocusSession();
        }
      }, 1000);
    } catch (e) { console.error(e); }
  }
};

const stopFocusSession = async () => {
  try {
    const response = await axios.post('/api/focus/stop', { status: 'completed' }, {
      headers: { Authorization: `Bearer ${props.token}` }
    });
    const g = response.data.gamification;
    if (g) {
      rewardData.value = { type: 'focus', xp: g.xp_gained || 0, totalXp: g.total_xp || 0, level: g.level || userLevel.value };
      showRewardModal.value = true;
      emit('update-user-stats');
    }
  } catch (e) { console.error(e); }
  focusRemaining.value = focusTotal;
};

// ---- Reward Modal ----
const showRewardModal = ref(false);
const rewardData = ref({ type: 'focus', xp: 0, totalXp: 0, level: 1 });

// ---- Streak ----
const streakData = ref({ streak_days: 0, character: '😴', message: 'Loading...', warning: false });
const isFocusing = computed(() => focusTimerActive.value);

const displayCharacter = computed(() => {
  return isFocusing.value ? '👨‍💻' : (streakData.value.character || '😴');
});

const fetchStreak = async () => {
  if (!props.token) return;
  try {
    const res = await axios.get('/api/streaks', {
      headers: { Authorization: `Bearer ${props.token}` }
    });
    streakData.value = res.data.data;
  } catch (e) {
    console.error('Failed to fetch streak:', e);
  }
};

// ---- Logout ----
const handleLogout = () => {
  emit('logout');
};

// ---- Cleanup ----
onUnmounted(() => {
  clearInterval(focusInterval);
});

// Init
onMounted(() => {
  if (props.token) {
    fetchStreak();
    refreshActiveTask();
    
    // AI Chatbot Greeting
    setTimeout(() => {
      if (aiChat.value) {
        aiChat.value.showNotification("Siap fokus hari ini? 🚀");
      }
    }, 1500);
  }
});

onActivated(() => {
  if (props.token) {
    refreshActiveTask();
    fetchStreak();
  }
});
// ---- AI Companion Message (Moved to end due to dependencies) ----
const aiMessage = ref('');

const companionMessage = computed(() => {
  if (aiMessage.value) return aiMessage.value;

  const name = userName.value;

  // 1. Focus Timer Active
  if (focusTimerActive.value) {
    const phrases = [
      `Gas terus ${name}! Kamu lagi on fire 🔥`,
      `Fokus mode on! Jangan kasih kendor ${name} ⚡`,
      `Setiap menit sangat berharga, semangat ${name}! 💪`,
      `${name} lagi mode serius nih! Respect 🫡`,
    ];
    return phrases[Math.floor(Date.now() / 30000) % phrases.length];
  }

  // 2. Task Progress High
  if (progressPercent.value === 100) {
    return `🎉 SELESAI! Kamu luar biasa ${name}! Ambil tugas baru yuk?`;
  }
  if (progressPercent.value > 50) {
    return `Tinggal dikit lagi ${name}! Progress kamu sudah ${progressPercent.value}% 🚀`;
  }

  // 3. Time-based Greetings
  const hour = new Date().getHours();
  if (hour < 4) return `Masih bangun ${name}? Jangan lupa istirahat ya 🌙`;
  if (hour < 11) return `Selamat pagi ${name}! Siap produktif hari ini? ☀️`;
  if (hour < 15) return `Selamat siang ${name}! Tetap semangat ya 💪`;
  if (hour < 19) return `Sore produktif ${name}! Yuk selesaikan misimu 🚀`;
  return `Selamat malam ${name}! Evaluasi hari ini yuk? 🌙`;
});

const fetchCompanionMessage = async () => {
    companionLoading.value = true;
    try {
        const res = await axios.post('/api/tasks/companion', {
            mode: props.mode,
            task_id: props.selectedTask?.id
        }, {
             headers: { Authorization: `Bearer ${props.token}` }
        });
        if (res.data.message) {
            aiMessage.value = res.data.message;
        }
    } catch (e) {
        console.error("AI Companion Error", e);
    } finally {
        companionLoading.value = false;
    }
};

const refreshCompanion = () => {
    aiMessage.value = '';
    fetchCompanionMessage();
};

const companionLoading = ref(false);

const companionPersonality = computed(() => {
  if (props.mode === 'beast') return '🔥 Beast Mode · Aggressive';
  if (props.mode === 'chill') return '🌿 Chill Mode · Supportive';
  return '⚡ Focus Mode · Coach';
});

const companionTime = computed(() => {
  const now = new Date();
  return `${now.getHours().toString().padStart(2, '0')}:${now.getMinutes().toString().padStart(2, '0')}`;
});

// Fetch when mode changes or timer starts
watch(() => props.mode, () => {
    aiMessage.value = ''; // Reset to local while loading
    fetchCompanionMessage();
});

watch(focusTimerActive, (val) => {
    if (val) fetchCompanionMessage();
});

onMounted(() => {
    if (props.token) fetchCompanionMessage();
});

</script>

<style scoped>
/* ===== ENTRY ANIMATIONS ===== */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
@keyframes slideDown {
  from { opacity: 0; transform: translateY(-16px); }
  to { opacity: 1; transform: translateY(0); }
}
@keyframes ambient {
  0%, 100% { transform: translateX(-50%) scale(1); opacity: 0.3; }
  50% { transform: translateX(-50%) scale(1.1); opacity: 0.4; }
}
@keyframes ambientAlt {
  0%, 100% { transform: scale(1); opacity: 0.15; }
  50% { transform: scale(1.15); opacity: 0.2; }
}
@keyframes bounceSlow {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-4px); }
}
@keyframes shimmer {
  0% { transform: translateX(-100%); }
  100% { transform: translateX(200%); }
}

.animate-fade-up {
  animation: fadeUp 0.6s ease-out both;
}
.animate-slide-down {
  animation: slideDown 0.5s ease-out both;
}
.animate-ambient {
  animation: ambient 8s ease-in-out infinite;
}
.animate-ambient-alt {
  animation: ambientAlt 10s ease-in-out infinite;
}
.animate-bounce-slow {
  animation: bounceSlow 2s ease-in-out infinite;
}

/* ===== CARD HOVER ===== */
.card-hover {
  transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
}
.card-hover:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(255,255,255,0.06);
}

/* ===== XP BAR SHIMMER ===== */
.xp-shimmer {
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.25), transparent);
  animation: shimmer 2s ease-in-out infinite;
}

/* ===== PROGRESS STRIPES ===== */
.progress-stripes {
  background-image: linear-gradient(
    -45deg,
    rgba(255,255,255,0.08) 25%,
    transparent 25%,
    transparent 50%,
    rgba(255,255,255,0.08) 50%,
    rgba(255,255,255,0.08) 75%,
    transparent 75%,
    transparent
  );
  background-size: 16px 16px;
  animation: progressStripeMove 0.8s linear infinite;
}
@keyframes progressStripeMove {
  0% { background-position: 0 0; }
  100% { background-position: 16px 0; }
}

/* ===== HEADER BUTTONS ===== */
.header-btn {
  transition: all 0.2s ease;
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

@keyframes spin {
  to { transform: rotate(360deg); }
}
.animate-spin {
  animation: spin 1s linear infinite;
}

/* ===== SIDEBAR TRANSITION ===== */
.slide-sidebar-enter-active,
.slide-sidebar-leave-active {
  transition: transform 0.3s ease, opacity 0.3s ease;
}
.slide-sidebar-enter-from,
.slide-sidebar-leave-to {
  transform: translateX(-100%);
  opacity: 0;
}
.slide-sidebar-enter-to,
.slide-sidebar-leave-from {
  transform: translateX(0);
  opacity: 1;
}

/* ===== MICRO INTERACTIONS ===== */
.task-card-hover {
  transition: transform 0.3s ease, box-shadow 0.5s ease, border-color 0.3s ease;
}
.task-card-hover:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 40px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(255,255,255,0.06);
}

.companion-card {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.companion-card:hover {
  transform: translateY(-2px);
}

.companion-avatar {
  animation: companionPulse 3s ease-in-out infinite;
}
@keyframes companionPulse {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.08); }
}

.companion-bubble {
  animation: bubbleAppear 0.4s ease-out;
}
@keyframes bubbleAppear {
  0% { opacity: 0; transform: translateY(5px) scale(0.97); }
  100% { opacity: 1; transform: translateY(0) scale(1); }
}

.typing-dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  display: inline-block;
  animation: typingBounce 1.2s ease-in-out infinite;
}
@keyframes typingBounce {
  0%, 80%, 100% { transform: translateY(0); opacity: 0.4; }
  40% { transform: translateY(-6px); opacity: 1; }
}

.animate-spin-slow {
  animation: spin 1.5s linear infinite;
}
@keyframes spin {
  to { transform: rotate(360deg); }
}

.animate-pulse-slow {
  animation: pulseSlow 3s ease-in-out infinite;
}
@keyframes pulseSlow {
  0%, 100% { opacity: 0.25; }
  50% { opacity: 0.4; }
}

.subtask-item {
  transition: transform 0.2s ease, background-color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
}
.subtask-item:hover {
  transform: translateX(4px);
}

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

.focus-btn-pulse:not(:disabled):hover {
  animation: focusPulse 1.5s ease-in-out infinite;
}
@keyframes focusPulse {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.03); }
}

.add-task-hover:hover {
  transform: translateY(-2px);
}

.stat-row {
  transition: transform 0.2s ease, border-color 0.3s ease;
}
.stat-row:hover {
  transform: translateX(3px);
}

/* Custom Mode button hover: full gradient background like other modes */
.custom-mode-btn:not(.text-zinc-600):hover {
  background: linear-gradient(135deg, var(--custom-clr, #a855f7)55, var(--custom-clr, #a855f7)30) !important;
  box-shadow: 0 2px 12px color-mix(in srgb, var(--custom-clr, #a855f7) 25%, transparent);
}
</style>

