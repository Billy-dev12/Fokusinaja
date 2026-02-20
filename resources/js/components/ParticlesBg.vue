<template>
  <canvas ref="canvas" class="absolute inset-0 w-full h-full pointer-events-none"></canvas>
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue';

const props = defineProps({
  color: {
    type: String,
    default: '#a855f7' // Default purple-500
  },
  count: {
    type: Number,
    default: 50
  }
});

const canvas = ref(null);
let ctx = null;
let animationFrameId = null;
let particles = [];
let width = 0;
let height = 0;

class Particle {
  constructor() {
    this.reset();
  }

  reset() {
    this.x = Math.random() * width;
    this.y = Math.random() * height;
    this.vx = (Math.random() - 0.5) * 0.5;
    this.vy = (Math.random() - 0.5) * 0.5;
    this.size = Math.random() * 2 + 1; // 1-3px
    this.alpha = Math.random() * 0.5 + 0.1; // 0.1-0.6
  }

  update() {
    this.x += this.vx;
    this.y += this.vy;

    // Wrap around screen
    if (this.x < 0) this.x = width;
    if (this.x > width) this.x = 0;
    if (this.y < 0) this.y = height;
    if (this.y > height) this.y = 0;
  }

  draw() {
    ctx.beginPath();
    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
    ctx.fillStyle = props.color;
    ctx.globalAlpha = this.alpha;
    ctx.fill();
    ctx.globalAlpha = 1.0;
  }
}

const resize = () => {
  if (!canvas.value) return;
  width = window.innerWidth;
  height = window.innerHeight;
  canvas.value.width = width;
  canvas.value.height = height;
};

const initParticles = () => {
    particles = [];
    for (let i = 0; i < props.count; i++) {
        particles.push(new Particle());
    }
};

const animate = () => {
  ctx.clearRect(0, 0, width, height);
  particles.forEach(p => {
    p.update();
    p.draw();
  });
  
  // Interactive mouse connection could be added here later

  animationFrameId = requestAnimationFrame(animate);
};

onMounted(() => {
  if (!canvas.value) return;
  ctx = canvas.value.getContext('2d');
  
  resize();
  window.addEventListener('resize', resize);
  
  initParticles();
  animate();
});

onUnmounted(() => {
  window.removeEventListener('resize', resize);
  cancelAnimationFrame(animationFrameId);
});

watch(() => props.count, initParticles);
</script>
