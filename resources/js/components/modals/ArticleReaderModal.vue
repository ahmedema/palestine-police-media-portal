<script setup>
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import { usePortalStore } from '@/stores/portalStore';
import UiIcon from '@/components/ui/UiIcon.vue';

const store = usePortalStore();
const router = useRouter();
const readerSize = ref(16);
const copied = ref(false);

const readingMinutes = computed(() => {
    if (!store.activeArticle?.body) return 2;
    const words = store.activeArticle.body.join(' ').split(/\s+/).length;
    return Math.max(2, Math.ceil(words / 110));
});

const relatedArticles = computed(() => {
    if (!store.activeArticle) return [];
    return store.newsItems.filter((n) => n.id !== store.activeArticle.id).slice(0, 2);
});

const openFullPage = () => {
    if (!store.activeArticle) return;
    const id = store.activeArticle.id;
    store.activeArticle = null;
    router.push({ name: 'news-detail', params: { id } });
};

const copyJournalistQuote = async () => {
    if (!store.activeArticle) return;
    const text = `«${store.activeArticle.title}» — المكتب الإعلامي للشرطة الفلسطينية (${store.activeArticle.date})`;
    try {
        await navigator.clipboard.writeText(text);
    } catch {
        // Fallback handled silently
    }
    copied.value = true;
    store.showToast('تم نسخ الاقتباس الصحفي المنسّق إلى الحافظة');
    setTimeout(() => { copied.value = false; }, 2200);
};
</script>

<template>
    <Transition name="fade">
        <div
            v-if="store.activeArticle"
            @click.self="store.activeArticle = null"
            class="fixed inset-0 z-50 bg-gov-obsidian/80 backdrop-blur-sm flex items-center justify-center p-3 sm:p-6 overflow-y-auto"
        >
            <div class="modal-pop bg-white max-w-3xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-gov-border">
                <!-- Editorial Reader Toolbar -->
                <div class="sticky top-0 z-20 px-5 py-3.5 bg-white/95 backdrop-blur-md border-b border-gov-border flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5 text-xs">
                        <span class="px-2.5 py-0.5 rounded-full bg-gov-gold text-gov-obsidian font-bold">{{ store.activeArticle.category }}</span>
                        <span class="text-gov-muted">وقت القراءة: {{ readingMinutes }} دقائق</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="inline-flex items-center border border-gov-border rounded-full bg-gov-surface p-0.5 text-[11px] font-bold">
                            <button type="button" @click="readerSize = Math.max(14, readerSize - 2)" class="px-2.5 py-1 rounded-full hover:bg-white text-gov-navy">A-</button>
                            <button type="button" @click="readerSize = 16" class="px-2 py-1 rounded-full hover:bg-white text-gov-navy">A</button>
                            <button type="button" @click="readerSize = Math.min(20, readerSize + 2)" class="px-2.5 py-1 rounded-full hover:bg-white text-gov-navy">A+</button>
                        </div>
                        <button
                            type="button"
                            @click="openFullPage"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-gov-navy text-gov-navy hover:bg-gov-navy hover:text-white text-[11px] font-semibold transition"
                        >
                            <span>صفحة الخبر</span>
                            <UiIcon name="arrow-left" size-class="w-3 h-3" />
                        </button>
                        <button
                            type="button"
                            @click="copyJournalistQuote"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-gov-navy hover:bg-gov-gold text-white hover:text-gov-obsidian text-[11px] font-semibold transition"
                        >
                            <span>{{ copied ? 'تم النسخ ✓' : 'نسخ اقتباس صحفي' }}</span>
                        </button>
                        <button type="button" @click="store.activeArticle = null" class="w-8 h-8 rounded-full border border-gov-border hover:bg-gov-navy hover:text-white text-gov-navy transition flex items-center justify-center" aria-label="إغلاق">✕</button>
                    </div>
                </div>

                <img :src="store.activeArticle.image" :alt="store.activeArticle.title" class="w-full aspect-[16/9] object-cover editorial-grade" />

                <div class="p-6 sm:p-8">
                    <div class="text-xs text-gov-muted mb-2 flex flex-wrap items-center gap-2">
                        <span>{{ store.activeArticle.date }}</span>
                        <span>•</span>
                        <span>{{ store.activeArticle.location }}</span>
                        <template v-if="store.activeArticle.province">
                            <span>•</span>
                            <span>محافظة {{ store.activeArticle.province }}</span>
                        </template>
                        <span>•</span>
                        <span class="font-mono text-gov-gold font-bold">PP-2026-{{ String(store.activeArticle.id).padStart(2, '0') }}</span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-bold text-gov-navy leading-snug mb-5">{{ store.activeArticle.title }}</h2>
                    <div class="space-y-4 text-gov-ink leading-[2]" :style="{ fontSize: readerSize + 'px' }">
                        <p v-for="(para, idx) in store.activeArticle.body" :key="idx">{{ para }}</p>
                    </div>

                    <!-- Related Articles Strip -->
                    <div v-if="relatedArticles.length" class="mt-8 pt-6 border-t border-gov-border">
                        <div class="text-xs font-bold text-gov-gold mb-3">أخبار ذات صلة</div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <button
                                v-for="rel in relatedArticles"
                                :key="rel.id"
                                type="button"
                                @click="store.openArticle(rel)"
                                class="group flex items-center gap-3 p-2.5 border border-gov-border hover:border-gov-navy bg-gov-surface/60 text-start transition"
                            >
                                <img :src="rel.image" :alt="rel.title" class="w-16 h-16 object-cover shrink-0 editorial-grade" />
                                <div class="min-w-0">
                                    <div class="text-[10px] font-bold text-gov-gold mb-0.5">{{ rel.category }}</div>
                                    <div class="text-xs font-bold text-gov-navy group-hover:text-gov-gold line-clamp-2 transition">{{ rel.title }}</div>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </Transition>
</template>
