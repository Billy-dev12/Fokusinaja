<template>
  <div class="color-picker-container">
    <!-- Saturation/Value Box -->
    <div 
      ref="svBox"
      class="sv-box"
      :style="{ background: `linear-gradient(to right, #fff, hsl(${hue}, 100%, 50%))` }"
      @mousedown="startSVDrag"
      @touchstart.prevent="startSVDrag"
    >
      <div class="sv-overlay"></div>
      <!-- Cursor -->
      <div 
        class="sv-cursor"
        :style="{ 
          left: saturation + '%', 
          top: (100 - value) + '%',
          backgroundColor: currentHex,
          boxShadow: `0 0 0 2px #fff, 0 0 0 3px rgba(0,0,0,0.3), 0 0 12px ${currentHex}60`
        }"
      ></div>
    </div>

    <!-- Hue Slider (Rainbow Bar) -->
    <div 
      ref="hueBar"
      class="hue-bar"
      @mousedown="startHueDrag"
      @touchstart.prevent="startHueDrag"
    >
      <div 
        class="hue-cursor"
        :style="{ 
          left: (hue / 360 * 100) + '%',
          boxShadow: `0 0 0 2px #fff, 0 0 0 3px rgba(0,0,0,0.3), 0 0 8px hsl(${hue}, 100%, 50%)`
        }"
      ></div>
    </div>

    <!-- Preview + HEX -->
    <div class="preview-row">
      <div 
        class="color-preview"
        :style="{ backgroundColor: currentHex }"
      ></div>
      <div class="hex-info">
        <span class="hex-label">HEX</span>
        <input 
          type="text"
          :value="currentHex"
          @change="handleHexInput"
          class="hex-input"
          maxlength="7"
        />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue';

const props = defineProps({
  modelValue: { type: String, default: '#a855f7' }
});
const emit = defineEmits(['update:modelValue']);

const hue = ref(0);
const saturation = ref(100);
const value = ref(100);

const svBox = ref(null);
const hueBar = ref(null);
let draggingSV = false;
let draggingHue = false;

// ---- HSV to HEX ----
function hsvToHex(h, s, v) {
  s /= 100; v /= 100;
  const c = v * s;
  const x = c * (1 - Math.abs(((h / 60) % 2) - 1));
  const m = v - c;
  let r, g, b;
  if (h < 60)      { r = c; g = x; b = 0; }
  else if (h < 120) { r = x; g = c; b = 0; }
  else if (h < 180) { r = 0; g = c; b = x; }
  else if (h < 240) { r = 0; g = x; b = c; }
  else if (h < 300) { r = x; g = 0; b = c; }
  else              { r = c; g = 0; b = x; }
  const toHex = (n) => Math.round((n + m) * 255).toString(16).padStart(2, '0');
  return `#${toHex(r)}${toHex(g)}${toHex(b)}`;
}

// ---- HEX to HSV ----
function hexToHsv(hex) {
  hex = hex.replace('#', '');
  if (hex.length === 3) hex = hex.split('').map(c => c + c).join('');
  const r = parseInt(hex.substring(0, 2), 16) / 255;
  const g = parseInt(hex.substring(2, 4), 16) / 255;
  const b = parseInt(hex.substring(4, 6), 16) / 255;
  const max = Math.max(r, g, b), min = Math.min(r, g, b);
  const d = max - min;
  let h = 0;
  if (d !== 0) {
    if (max === r) h = ((g - b) / d) % 6;
    else if (max === g) h = (b - r) / d + 2;
    else h = (r - g) / d + 4;
    h = Math.round(h * 60);
    if (h < 0) h += 360;
  }
  const s = max === 0 ? 0 : (d / max) * 100;
  const v = max * 100;
  return { h, s, v };
}

const currentHex = computed(() => hsvToHex(hue.value, saturation.value, value.value));

watch(currentHex, (hex) => {
  emit('update:modelValue', hex);
});

// Init from prop
function initFromHex(hex) {
  if (!hex || typeof hex !== 'string') return;
  const hsv = hexToHsv(hex);
  hue.value = hsv.h;
  saturation.value = hsv.s;
  value.value = hsv.v;
}

onMounted(() => {
  initFromHex(props.modelValue);
  document.addEventListener('mousemove', onMouseMove);
  document.addEventListener('mouseup', onMouseUp);
  document.addEventListener('touchmove', onTouchMove, { passive: false });
  document.addEventListener('touchend', onMouseUp);
});

onUnmounted(() => {
  document.removeEventListener('mousemove', onMouseMove);
  document.removeEventListener('mouseup', onMouseUp);
  document.removeEventListener('touchmove', onTouchMove);
  document.removeEventListener('touchend', onMouseUp);
});

watch(() => props.modelValue, (newVal) => {
  // Only update if significantly different (avoid loop)
  if (newVal && newVal.toLowerCase() !== currentHex.value.toLowerCase()) {
    initFromHex(newVal);
  }
});

// ---- Drag Handlers ----
function startSVDrag(e) {
  draggingSV = true;
  updateSV(e);
}
function startHueDrag(e) {
  draggingHue = true;
  updateHue(e);
}

function onMouseMove(e) {
  if (draggingSV) updateSV(e);
  if (draggingHue) updateHue(e);
}
function onTouchMove(e) {
  if (draggingSV || draggingHue) e.preventDefault();
  if (draggingSV) updateSV(e.touches[0]);
  if (draggingHue) updateHue(e.touches[0]);
}
function onMouseUp() {
  draggingSV = false;
  draggingHue = false;
}

function updateSV(e) {
  if (!svBox.value) return;
  const rect = svBox.value.getBoundingClientRect();
  const clientX = e.clientX ?? e.touches?.[0]?.clientX ?? 0;
  const clientY = e.clientY ?? e.touches?.[0]?.clientY ?? 0;
  let x = (clientX - rect.left) / rect.width;
  let y = (clientY - rect.top) / rect.height;
  x = Math.max(0, Math.min(1, x));
  y = Math.max(0, Math.min(1, y));
  saturation.value = Math.round(x * 100);
  value.value = Math.round((1 - y) * 100);
}

function updateHue(e) {
  if (!hueBar.value) return;
  const rect = hueBar.value.getBoundingClientRect();
  const clientX = e.clientX ?? e.touches?.[0]?.clientX ?? 0;
  let x = (clientX - rect.left) / rect.width;
  x = Math.max(0, Math.min(1, x));
  hue.value = Math.round(x * 360);
}

function handleHexInput(e) {
  let val = e.target.value.trim();
  if (!val.startsWith('#')) val = '#' + val;
  if (/^#[0-9a-fA-F]{6}$/.test(val)) {
    initFromHex(val);
  }
}
</script>

<style scoped>
.color-picker-container {
  width: 100%;
}
.sv-box {
  position: relative;
  width: 100%;
  height: 160px;
  border-radius: 12px;
  cursor: crosshair;
  overflow: hidden;
  border: 1px solid rgba(255,255,255,0.1);
}
.sv-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(to bottom, transparent, #000);
}
.sv-cursor {
  position: absolute;
  width: 18px;
  height: 18px;
  border-radius: 50%;
  transform: translate(-50%, -50%);
  pointer-events: none;
  z-index: 2;
  transition: box-shadow 0.15s;
}
.hue-bar {
  position: relative;
  width: 100%;
  height: 16px;
  margin-top: 12px;
  border-radius: 8px;
  cursor: pointer;
  background: linear-gradient(to right, 
    hsl(0,100%,50%), hsl(30,100%,50%), hsl(60,100%,50%), 
    hsl(90,100%,50%), hsl(120,100%,50%), hsl(150,100%,50%), 
    hsl(180,100%,50%), hsl(210,100%,50%), hsl(240,100%,50%), 
    hsl(270,100%,50%), hsl(300,100%,50%), hsl(330,100%,50%), 
    hsl(360,100%,50%)
  );
  border: 1px solid rgba(255,255,255,0.1);
}
.hue-cursor {
  position: absolute;
  top: 50%;
  width: 20px;
  height: 20px;
  border-radius: 50%;
  background: #fff;
  transform: translate(-50%, -50%);
  pointer-events: none;
  z-index: 2;
  transition: box-shadow 0.15s;
}
.preview-row {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-top: 14px;
}
.color-preview {
  width: 40px;
  height: 40px;
  border-radius: 10px;
  border: 2px solid rgba(255,255,255,0.15);
  flex-shrink: 0;
  transition: background-color 0.15s;
}
.hex-info {
  display: flex;
  flex-direction: column;
  gap: 2px;
}
.hex-label {
  font-size: 10px;
  color: #71717a;
  text-transform: uppercase;
  letter-spacing: 0.1em;
  font-weight: 600;
}
.hex-input {
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 8px;
  padding: 4px 10px;
  color: #fff;
  font-family: monospace;
  font-size: 14px;
  font-weight: 700;
  width: 100px;
  outline: none;
  transition: border-color 0.2s;
}
.hex-input:focus {
  border-color: rgba(255,255,255,0.3);
}
</style>
