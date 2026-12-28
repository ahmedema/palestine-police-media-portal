<script setup>
import { usePortalStore } from '@/stores/portalStore';

const store = usePortalStore();
</script>

<template>
    <transition name="fade">
        <div
            v-if="store.toastMessage"
            class="fixed bottom-6 start-6 z-50 bg-gov-obsidian text-white px-4 py-3 rounded-lg shadow-2xl border border-gov-gold/50 text-xs sm:text-sm font-medium flex items-center gap-2.5"
        >
            <span class="w-2 h-2 rounded-full bg-gov-goldLight"></span>
            <span>{{ store.toastMessage }}</span>
        </div>
    </transition>
</template>
