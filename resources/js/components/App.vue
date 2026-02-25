<template>
  <div 
    class="min-h-screen w-full bg-black text-white font-sans antialiased overflow-x-hidden overflow-y-auto theme-root"
    :style="{
      '--primary-clr': appFlow.themeColor,
      '--primary-clr-rgb': appFlow.themeColorRgb
    }"
  >
    <transition name="fade" mode="out-in">
      <KeepAlive :include="['Dashboard', 'ShopPage']">
        <component 
          :is="appFlow.currentComponent" 
          @login-success="appFlow.handleLoginSuccess"
          @register-success="appFlow.handleLoginSuccess"
          @go-register="appFlow.currentView = 'register'"
          @go-login="appFlow.currentView = 'login'"
          @mode-selected="appFlow.handleModeSelection"
          @finished="appFlow.handleTransitionFinished"
          @start-focus="appFlow.handleStartFocus"
          @skip="appFlow.handleSkipSuggestion"
          @create-task="appFlow.handleAddTask"
          @direct-mode-changed="appFlow.handleDirectModeChanged"
          @task-created="appFlow.handleTaskCreated"
          @logout="appFlow.handleLogout"
          @view-all-tasks="appFlow.handleViewAllTasks"
          @go-back="appFlow.handleGoBack"
          @update-user-stats="appFlow.checkAuth(false)"
          @select-task="appFlow.handleSelectTask"
          @add-task="appFlow.handleAddTask"
          @change-mode="appFlow.handleChangeMode"
          @open-theme-selector="appFlow.showThemeModal = true"
          @go-shop="appFlow.currentView = 'shop'"
          @update-user="appFlow.checkAuth(false)"
          :themeColor="appFlow.themeColor"
          :themeColorRgb="appFlow.themeColorRgb"
          :secondaryColor="appFlow.secondaryColor"
          :currentMoodId="appFlow.currentMood?.id"
          :user="appFlow.currentUser"
          :mood="appFlow.currentMood"
          :token="appFlow.authToken"

          :selectedTask="appFlow.selectedTask"
          :task="appFlow.suggestedTask"
          :mode="appFlow.selectedMode"
          :loading="appFlow.loadingSuggestion"
          :mutateUserStats="appFlow.mutateUserStats"
        />
      </KeepAlive>
    </transition>
    
    <!-- Theme Selector Modal -->
    <ThemeSelectorModal 
      :show="appFlow.showThemeModal"
      :currentTheme="appFlow.themeColor"
      :userItems="appFlow.currentUser?.shop_items || []"
      :currentMode="appFlow.selectedMode"
      @close="appFlow.showThemeModal = false"
      @select-theme="appFlow.handleSelectTheme"
      @go-shop="appFlow.handleGoShopFromModal"
    />
  </div>
</template>

<script setup>
import { reactive } from 'vue';
import { useAppFlow } from '../composables/useAppFlow';
import ThemeSelectorModal from './ThemeSelectorModal.vue';

const appFlow = reactive(useAppFlow());
</script>

<style>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.5s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
