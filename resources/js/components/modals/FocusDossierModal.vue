<script setup>
import { usePortalStore } from '@/stores/portalStore';

const store = usePortalStore();
</script>

<template>
    <transition name="fade">
        <div v-if="store.selectedFocusTopic" @click.self="store.selectedFocusTopic = null" class="fixed inset-0 z-50 bg-gov-obsidian/80 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-xl max-w-2xl w-full max-h-[88vh] overflow-y-auto shadow-2xl border border-gov-border">
                <div class="relative aspect-[16/8] bg-gov-navy">
                    <img :src="store.selectedFocusTopic.image" :alt="store.selectedFocusTopic.title" class="w-full h-full object-cover" />
                    <div class="absolute inset-0 bg-gradient-to-t from-gov-obsidian/90 via-gov-obsidian/30 to-transparent"></div>
                    <button type="button" @click="store.selectedFocusTopic = null" class="absolute top-4 end-4 p-2 rounded-full bg-black/40 text-white hover:bg-black/60 transition" aria-label="Close">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                    <div class="absolute bottom-4 start-6 end-6">
                        <div class="text-xs font-bold text-gov-goldLight mb-1">{{ store.selectedFocusTopic.department }}</div>
                        <h3 class="text-xl font-bold text-white">{{ store.selectedFocusTopic.title }}</h3>
                    </div>
                </div>
                <div class="p-6 space-y-5">
                    <p class="text-sm text-gov-ink leading-relaxed">{{ store.selectedFocusTopic.details }}</p>
                    <div>
                        <div class="text-xs font-bold text-gov-navy uppercase mb-3">أبرز المحاور والإرشادات الوقائية</div>
                        <ul class="space-y-2.5">
                            <li v-for="(pt, idx) in store.selectedFocusTopic.points" :key="idx" class="flex items-start gap-2.5 text-sm text-gov-muted">
                                <span class="w-5 h-5 rounded-full bg-gov-goldPale text-gov-gold font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">{{ idx + 1 }}</span>
                                <span>{{ pt }}</span>
                            </li>
                        </ul>
                    </div>
                    <div class="pt-4 border-t border-gov-border flex justify-end">
                        <button type="button" @click="store.selectedFocusTopic = null" class="px-5 py-2 rounded-md bg-gov-navy text-white text-xs font-bold hover:bg-gov-slate transition">إغلاق الملف</button>
                    </div>
                </div>
            </div>
        </div>
    </transition>
</template>
