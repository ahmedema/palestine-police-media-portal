<script setup>
import { usePortalStore } from '@/stores/portalStore';
import { useClipboard } from '@/composables/useClipboard';

const store = usePortalStore();
const { copyText } = useClipboard();

const copyAttribution = (media) => {
    copyText(
        `المصدر: المكتب الإعلامي للشرطة الفلسطينية — ${media.title} (${media.date || 'أرشيف رسمي'})`,
        'تم نسخ بيانات المصدر الصحفي بنجاح'
    );
};
</script>

<template>
    <transition name="fade">
        <div v-if="store.activeLightboxItem" @click.self="store.activeLightboxItem = null" class="fixed inset-0 z-50 bg-gov-obsidian/90 backdrop-blur-md flex items-center justify-center p-4">
            <div class="bg-gov-obsidian border border-white/15 rounded-xl max-w-3xl w-full overflow-hidden shadow-2xl text-white">
                <div class="px-5 py-3.5 border-b border-white/10 flex items-center justify-between">
                    <span class="text-xs font-bold text-gov-goldLight">{{ store.activeLightboxItem.type || 'معرض الوسائط' }} — {{ store.activeLightboxItem.meta || 'أصل رسمي' }}</span>
                    <button type="button" @click="store.activeLightboxItem = null" class="p-1.5 rounded-lg hover:bg-white/10 text-white/80 hover:text-white transition" aria-label="Close">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <video
                    v-if="store.activeLightboxItem.videoUrl"
                    :src="store.activeLightboxItem.videoUrl"
                    :poster="store.activeLightboxItem.image"
                    controls
                    autoplay
                    class="w-full max-h-[58vh] bg-black"
                ></video>
                <img
                    v-else
                    :src="store.activeLightboxItem.image"
                    :alt="store.activeLightboxItem.title"
                    class="w-full max-h-[58vh] object-contain bg-black"
                />

                <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-bold text-white mb-1">{{ store.activeLightboxItem.title }}</h3>
                        <p class="text-xs text-white/65">المصدر الرسمي: المكتب الإعلامي للشرطة الفلسطينية • {{ store.activeLightboxItem.date || 'أرشيف رسمي' }}</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a
                            v-if="store.activeLightboxItem.fileUrl"
                            :href="store.activeLightboxItem.fileUrl"
                            target="_blank"
                            download
                            class="px-4 py-2.5 rounded-md border border-white/25 hover:border-gov-gold text-white text-xs font-bold transition"
                        >
                            تحميل الملف
                        </a>
                        <button type="button" @click="copyAttribution(store.activeLightboxItem)" class="px-4 py-2.5 rounded-md bg-gov-gold hover:bg-gov-goldLight text-gov-obsidian text-xs font-bold transition">
                            نسخ بيانات المصدر للنشر
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </transition>
</template>
