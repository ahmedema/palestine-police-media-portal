<script setup>
import { usePortalStore } from '@/stores/portalStore';
import UiIcon from '@/components/ui/UiIcon.vue';

const store = usePortalStore();

const quickDownload = (item) => {
    if (item.fileUrl) {
        window.open(item.fileUrl, '_blank', 'noopener');
    }
    store.showToast(`تم فتح «${item.title}» (${item.meta}) — ملف رسمي معتمد`);
};
</script>

<template>
    <section id="gallery" class="relative py-16 sm:py-20 bg-[#F4F5F7]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 pb-5 border-b border-gov-border">
                <div>
                    <div class="text-xs font-bold text-gov-gold mb-1">الأرشيف المرئي</div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-gov-navy">معرض الصور والفيديوهات والحقائب الصحفية</h2>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <div class="flex gap-2 overflow-x-auto no-scrollbar">
                        <button
                            v-for="tab in store.mediaTabs"
                            :key="tab"
                            type="button"
                            @click="store.selectedMediaFilter = tab"
                            class="px-4 py-1.5 rounded-full text-xs font-semibold border transition-all whitespace-nowrap"
                            :class="store.selectedMediaFilter === tab ? 'bg-gov-navy text-white border-gov-navy shadow-sm' : 'bg-white text-gov-muted border-gov-border hover:border-gov-navy hover:text-gov-navy'"
                        >
                            {{ tab }}
                        </button>
                    </div>
                    <router-link
                        to="/albums"
                        class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-gov-gold text-gov-obsidian text-xs font-bold hover:bg-gov-navy hover:text-white transition"
                    >
                        <span>كافة الألبومات</span>
                        <UiIcon name="arrow-left" size-class="w-3.5 h-3.5" />
                    </router-link>
                </div>
            </div>

            <div class="reveal reveal-delay-1 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <div
                    v-for="(item, idx) in store.filteredMedia"
                    :key="item.id"
                    @click="store.activeLightboxItem = item"
                    class="group cursor-pointer relative overflow-hidden bg-gov-obsidian card-zoom shadow-editorial"
                    :class="idx === 0 && store.selectedMediaFilter === 'الكل' ? 'md:col-span-2 lg:row-span-2 min-h-[300px]' : 'aspect-[16/11]'"
                >
                    <img :src="item.image" :alt="item.title" class="w-full h-full object-cover editorial-grade" />
                    <div class="absolute inset-0 editorial-tint"></div>
                    <div class="absolute inset-0 editorial-scrim-card"></div>

                    <div class="absolute top-3.5 inset-x-3.5 flex items-center justify-between gap-2 z-10">
                        <span class="px-2.5 py-0.5 rounded-full bg-gov-obsidian/80 backdrop-blur-sm text-gov-goldLight text-[11px] font-semibold border border-gov-gold/30">{{ item.type }}</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-black/55 backdrop-blur-sm text-white text-[11px] font-mono">{{ item.meta }}</span>
                    </div>

                    <!-- Glassmorphic Pulsing Play Button for Videos -->
                    <div v-if="item.type === 'الفيديوهات'" class="absolute inset-0 flex items-center justify-center z-10 pointer-events-none">
                        <div class="relative w-14 h-14 rounded-full bg-white/15 backdrop-blur-md border border-white/60 flex items-center justify-center text-white group-hover:scale-110 group-hover:bg-gov-gold group-hover:text-gov-obsidian transition-all duration-300 shadow-xl">
                            <span class="play-pulse-ring"></span>
                            <UiIcon name="play" size-class="w-6 h-6" />
                        </div>
                    </div>

                    <div class="absolute bottom-0 inset-x-0 p-4 sm:p-5 z-10">
                        <div class="text-[11px] text-white/75 mb-1">{{ item.date }}</div>
                        <h3 class="text-sm sm:text-base font-bold text-white line-clamp-2 mb-2.5">{{ item.title }}</h3>
                        <div v-if="item.type === 'حقائب صحفية'" class="flex items-center justify-between gap-2 pt-2 border-t border-white/15">
                            <span class="text-[11px] text-gov-goldLight font-medium">ملف جاهز للنشر الصحفي</span>
                            <button
                                type="button"
                                @click.stop="quickDownload(item)"
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gov-gold text-gov-obsidian text-[11px] font-bold hover:bg-white transition"
                            >
                                <UiIcon name="document" size-class="w-3.5 h-3.5" />
                                <span>عرض / تحميل</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="editorial-divider-gold absolute bottom-0 inset-x-0"></div>
    </section>
</template>
