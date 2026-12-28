<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';

const progress = ref(0);
const visible = ref(false);
const radius = 20;
const circumference = 2 * Math.PI * radius;

const dashOffset = computed(() => circumference * (1 - progress.value / 100));

const onScroll = () => {
    const y = window.scrollY || 0;
    visible.value = y > 320;
    const h = document.documentElement.scrollHeight - window.innerHeight;
    progress.value = h > 0 ? Math.min(100, Math.round((y / h) * 100)) : 0;
};

const scrollTop = () => window.scrollTo({ top: 0, behavior: 'smooth' });

onMounted(() => window.addEventListener('scroll', onScroll, { passive: true }));
onUnmounted(() => window.removeEventListener('scroll', onScroll));
</script>

<template>
    <Transition name="fade">
        <button
            v-if="visible"
            type="button"
            @click="scrollTop"
            class="fixed bottom-20 md:bottom-7 start-5 z-40 w-12 h-12 rounded-full bg-[#071528]/90 backdrop-blur-md text-white shadow-2xl flex items-center justify-center hover:bg-gov-gold hover:text-gov-obsidian transition-all duration-300 group"
            aria-label="العودة إلى الأعلى"
        >
            <svg class="absolute inset-0 w-full h-full -rotate-90" viewBox="0 0 48 48">
                <circle cx="24" cy="24" :r="radius" fill="none" stroke="rgba(255,255,255,0.14)" stroke-width="2" />
                <circle
                    cx="24"
                    cy="24"
                    :r="radius"
                    fill="none"
                    stroke="#D8BC7A"
                    stroke-width="2"
                    :stroke-dasharray="circumference"
                    :stroke-dashoffset="dashOffset"
                    stroke-linecap="round"
                />
            </svg>
            <svg class="w-4 h-4 ui-svg-icon transition-transform group-hover:-translate-y-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M12 19V5" />
                <path d="M6 11l6-6 6 6" />
            </svg>
        </button>
    </Transition>
</template>
