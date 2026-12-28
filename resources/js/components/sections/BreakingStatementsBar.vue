<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { usePortalStore } from '@/stores/portalStore';

const store = usePortalStore();
const tickerIndex = ref(0);
const tickerPaused = ref(false);
let tickerInterval = null;

const activeItem = computed(() => {
    if (!store.newsItems.length) return null;
    return store.newsItems[tickerIndex.value % store.newsItems.length];
});

const nextTicker = () => {
    if (!store.newsItems.length) return;
    tickerIndex.value = (tickerIndex.value + 1) % store.newsItems.length;
};

const prevTicker = () => {
    if (!store.newsItems.length) return;
    tickerIndex.value = (tickerIndex.value - 1 + store.newsItems.length) % store.newsItems.length;
};

onMounted(() => {
    tickerInterval = setInterval(() => {
        if (!tickerPaused.value) nextTicker();
    }, 5500);
});

onUnmounted(() => {
    if (tickerInterval) clearInterval(tickerInterval);
});
</script>

<template>
    <div v-if="activeItem" class="bg-gov-surface border-b border-gov-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3.5 min-w-0 flex-1">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded bg-gov-navy text-white text-[11px] font-bold shrink-0 tracking-wide">
                    <span class="w-1.5 h-1.5 rounded-full bg-gov-goldLight"></span>
                    {{ store.t('latestStatements') }}
                </span>
                <button type="button" @click="store.openArticleById(activeItem.id)" class="text-xs sm:text-sm font-semibold text-gov-ink hover:text-gov-gold truncate text-start transition">
                    {{ activeItem.title }}
                </button>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
                <button type="button" @click="prevTicker" class="w-7 h-7 rounded border border-gov-border bg-white hover:bg-gov-navy hover:text-white hover:border-gov-navy text-gov-navy transition flex items-center justify-center" :aria-label="store.t('prev')">
                    <svg class="w-3.5 h-3.5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                </button>
                <button type="button" @click="tickerPaused = !tickerPaused" class="w-7 h-7 rounded border border-gov-border bg-white hover:bg-gov-navy hover:text-white hover:border-gov-navy text-gov-navy transition flex items-center justify-center" :aria-label="tickerPaused ? 'Play' : 'Pause'">
                    <svg v-if="tickerPaused" class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z" /></svg>
                    <svg v-else class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z" /></svg>
                </button>
                <button type="button" @click="nextTicker" class="w-7 h-7 rounded border border-gov-border bg-white hover:bg-gov-navy hover:text-white hover:border-gov-navy text-gov-navy transition flex items-center justify-center" :aria-label="store.t('next')">
                    <svg class="w-3.5 h-3.5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                </button>
            </div>
        </div>
    </div>
</template>
