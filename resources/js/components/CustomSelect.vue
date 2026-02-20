<template>
  <div class="relative" ref="triggerRef">
    <button
      @click="toggleDropdown"
      type="button"
      class="w-full flex items-center justify-between px-3 py-2.5 bg-black/40 border rounded-lg text-sm transition-all duration-300 group"
      :class="isOpen ? 'rounded-b-none' : ''"
      :style="{ borderColor: isOpen ? moodColor : '#27272a' }"
    >
      <span :class="selectedLabel ? 'text-zinc-200' : 'text-zinc-500'">
        {{ selectedLabel || placeholder }}
      </span>
      <span 
        class="text-zinc-500 text-[10px] transform transition-transform duration-300 group-hover:text-zinc-300"
        :class="isOpen ? 'rotate-180' : ''"
      >▼</span>

    </button>

    <Teleport to="body">
      <transition
        enter-active-class="transition-all duration-200 ease-out origin-top"
        enter-from-class="opacity-0 scale-y-95"
        enter-to-class="opacity-100 scale-y-100"
        leave-active-class="transition-all duration-150 ease-in origin-top"
        leave-from-class="opacity-100 scale-y-100"
        leave-to-class="opacity-0 scale-y-95"
      >
        <div 
          v-if="isOpen" 
          :id="'dropdown-' + uid"
          class="fixed z-[9999] overflow-hidden bg-black border border-zinc-800 rounded-b-lg shadow-xl max-h-60 overflow-y-auto"
          :style="{ 
            borderColor: moodColor + '40',
            top: dropdownStyle.top + 'px',
            left: dropdownStyle.left + 'px',
            width: dropdownStyle.width + 'px'
          }"
        >
          <div 
            v-for="option in options" 
            :key="option.value"
            @click="select(option)"
            class="px-3 py-2 text-sm text-zinc-400 hover:text-white cursor-pointer transition-colors flex items-center justify-between group/item"
            :class="{ 'bg-zinc-900/50 text-white': modelValue === option.value }"
          >
            <span>{{ option.label }}</span>
            <span 
              v-if="modelValue === option.value" 
              class="text-xs transition-opacity duration-300"
              :style="{ color: moodColor }"
            >✓</span>
          </div>
        </div>
      </transition>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';

const props = defineProps({
  modelValue: { type: [String, Number], default: '' },
  options: { type: Array, required: true }, // [{ label: '...', value: '...' }]
  placeholder: { type: String, default: 'Select...' },
  moodColor: { type: String, default: '#a855f7' }
});

const emit = defineEmits(['update:modelValue']);

const isOpen = ref(false);
const triggerRef = ref(null);
const dropdownStyle = ref({ top: 0, left: 0, width: 0 });
const uid = Math.random().toString(36).substr(2, 9);

const selectedLabel = computed(() => {
  const opt = props.options.find(o => o.value === props.modelValue);
  return opt ? opt.label : '';
});

const updatePosition = () => {
  if (triggerRef.value) {
    const rect = triggerRef.value.getBoundingClientRect();
    dropdownStyle.value = {
      top: rect.bottom,
      left: rect.left,
      width: rect.width
    };
  }
};

const toggleDropdown = () => {
  if (!isOpen.value) {
    updatePosition();
    isOpen.value = true;
  } else {
    isOpen.value = false;
  }
};

const select = (option) => {
  emit('update:modelValue', option.value);
  isOpen.value = false;
};

const handleClickOutside = (event) => {
  if (!isOpen.value) return;
  
  // Check if click is inside trigger
  if (triggerRef.value && triggerRef.value.contains(event.target)) return;

  // Check if click is inside dropdown (using unique ID)
  const dropdownEl = document.getElementById('dropdown-' + uid);
  if (dropdownEl && dropdownEl.contains(event.target)) return;

  isOpen.value = false;
};

// Handle resize/scroll to update position or close
const handleScroll = () => {
  if (isOpen.value) {
    // Ideally update position, but closing is safer/easier to avoid detachment
    isOpen.value = false; 
  }
};

onMounted(() => {
  document.addEventListener('click', handleClickOutside);
  window.addEventListener('resize', handleScroll);
  window.addEventListener('scroll', handleScroll, true);
});

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside);
  window.removeEventListener('resize', handleScroll);
  window.removeEventListener('scroll', handleScroll, true);
});
</script>

