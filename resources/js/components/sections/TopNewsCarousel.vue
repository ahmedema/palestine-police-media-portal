<script setup>
import { ref, computed, watch, nextTick, onMounted, onUnmounted } from 'vue';
import { usePortalStore } from '@/stores/portalStore';
import UiIcon from '@/components/ui/UiIcon.vue';

const store = usePortalStore();
const railRef = ref(null);
const tabBtnRefs = ref({});
const pillStyle = ref({ width: '0px', transform: 'translateX(0px)', opacity: 0 });

const categories = computed(() => {
    const counts = new Map();
    counts.set('الكل', store.newsItems.length);
    store.newsItems.forEach((n) => {
        counts.set(n.category, (counts.get(n.category) || 0) + 1);
    });
    return Array.from(counts.entries()).map(([name, count]) => ({ name, count }));
});

const updatePill = () => {
    const rail = railRef.value;
    const activeBtn = tabBtnRefs.value[store.selectedNewsCategory];
    if (!rail || !activeBtn) return;
    const railRect = rail.getBoundingClientRect();
    const btnRect = activeBtn.getBoundingClientRect();
    const offsetLeft = btnRect.left - railRect.left + rail.scrollLeft;
    pillStyle.value = {
        width: `${btnRect.width}px`,
        transform: `translateX(${offsetLeft}px)`,
        opacity: 1,
    };
};

const selectCategory = (cat) => {
    store.selectedNewsCategory = cat;
    store.newsCarouselIndex = 0;
    nextTick(updatePill);
};

watch([() => store.selectedNewsCategory, () => store.newsItems.length, () => store.lang], () => {
    nextTick(updatePill);
});

onMounted(() => {
    nextTick(updatePill);
    window.addEventListener('resize', updatePill);
});

onUnmounted(() => {
    window.removeEventListener('resize', updatePill);
});

const leadNews = computed(() => {
    const list = store.filteredNews;
    if (!list.length) return null;
    return list[store.newsCarouselIndex % list.length];
});

const sideNews = computed(() => {
    const list = store.filteredNews;
    if (list.length <= 1) return [];
    const res = [];
    for (let i = 1; i <= Math.min(2, list.length - 1); i++) {
        res.push(list[(store.newsCarouselIndex + i) % list.length]);
    }
    return res;
});

const peekNews = computed(() => {
    const list = store.filteredNews;
    if (list.length <= 3) return [];
    const res = [];
    for (let i = 3; i <= Math.min(4, list.length - 1); i++) {
        res.push(list[(store.newsCarouselIndex + i) % list.length]);
    }
    return res;
});

const nextNewsPage = () => {
    if (!store.filteredNews.length) return;
    store.newsCarouselIndex = (store.newsCarouselIndex + 1) % store.filteredNews.length;
};

const prevNewsPage = () => {
    if (!store.filteredNews.length) return;
    store.newsCarouselIndex = (store.newsCarouselIndex - 1 + store.filteredNews.length) % store.filteredNews.length;
};

const progressPercent = computed(() => {
    if (!store.filteredNews.length) return 0;
    return Math.round((((store.newsCarouselIndex % store.filteredNews.length) + 1) / store.filteredNews.length) * 100);
});
</script>

<template>
    <section id="news" class="relative py-16 sm:py-20 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Row -->
            <div class="reveal flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
                <div>
                    <div class="text-xs sm:text-[13px] font-bold text-gov-gold mb-1.5">{{ store.t('newsEyebrow') }}</div>
                    <h2 class="text-xl sm:text-3xl lg:text-[36px] font-bold text-gov-navy leading-tight">{{ store.t('newsHeading') }}</h2>
                    <div class="w-11 h-[2.5px] bg-gov-navy mt-3"></div>
                </div>
                <router-link
                    to="/news"
                    class="group self-start sm:self-end inline-flex items-center justify-center gap-2 px-4 py-2 sm:px-6 sm:py-2.5 rounded-full bg-gov-navy hover:bg-gov-gold text-white hover:text-gov-obsidian text-xs sm:text-[13px] font-semibold transition-all duration-300 shrink-0"
                >
                    <span>الانتقال إلى صفحة الأخبار</span>
                    <UiIcon name="arrow-left" size-class="w-3.5 h-3.5 icon-arrow-slide" />
                </router-link>
            </div>

            <!-- Point 4: Live Category Filter Tabs with Sliding Pill Indicator -->
            <div class="reveal mb-7 sm:mb-9 overflow-x-auto no-scrollbar pb-1">
                <div ref="railRef" class="category-tab-rail">
                    <div class="category-tab-pill" :style="pillStyle"></div>
                    <button
                        v-for="cat in categories"
                        :key="cat.name"
                        :ref="(el) => { if (el) tabBtnRefs[cat.name] = el; }"
                        type="button"
                        @click="selectCategory(cat.name)"
                        class="relative z-10 inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-colors duration-300"
                        :class="store.selectedNewsCategory === cat.name ? 'text-white' : 'text-gov-muted hover:text-gov-navy'"
                    >
                        <span>{{ cat.name }}</span>
                        <span
                            class="px-1.5 py-0.5 rounded-full text-[10px] font-bold transition-colors"
                            :class="store.selectedNewsCategory === cat.name ? 'bg-gov-gold text-gov-obsidian' : 'bg-white text-gov-navy/70 border border-gov-border'"
                        >
                            {{ cat.count }}
                        </span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Point 10: API Skeleton Loader Grid -->
        <div v-if="store.isLoading" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-12 gap-4">
            <div class="col-span-12 lg:col-span-7 min-h-[380px] skeleton-shimmer"></div>
            <div class="col-span-12 lg:col-span-5 grid grid-rows-2 gap-4">
                <div class="min-h-[180px] skeleton-shimmer"></div>
                <div class="min-h-[180px] skeleton-shimmer"></div>
            </div>
        </div>

        <!-- Sharp-Cornered Peeking News Grid (Stacked cleanly on Mobile, Peeking Row on Tablet/Desktop) -->
        <div v-else class="max-w-7xl mx-auto px-4 sm:ps-6 lg:ps-8 sm:pe-0 overflow-hidden">
            <div :key="store.selectedNewsCategory + '-' + store.newsCarouselIndex" class="news-filter-fade flex flex-col sm:flex-row gap-3 sm:gap-4 lg:gap-5 items-stretch">
                <article
                    v-if="leadNews"
                    @click="store.openArticle(leadNews)"
                    class="shrink-0 group cursor-pointer relative min-h-[260px] sm:min-h-[410px] lg:min-h-[480px] overflow-hidden bg-gov-obsidian card-zoom"
                    :class="sideNews.length ? 'w-full sm:w-[55%] lg:w-[52%]' : 'w-full sm:w-[calc(100%-1.5rem)] lg:w-[calc(100%-2rem)]'"
                >
                    <img :src="leadNews.image" :alt="leadNews.title" class="absolute inset-0 w-full h-full object-cover editorial-grade" />
                    <div class="absolute inset-0 editorial-tint"></div>
                    <div class="absolute inset-0 editorial-scrim-card"></div>
                    <div class="relative z-10 h-full flex flex-col justify-end p-4 sm:p-6 lg:p-8">
                        <span class="self-start px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full bg-gov-gold text-gov-obsidian text-[10px] sm:text-[11px] font-bold mb-2 sm:mb-3">{{ leadNews.category }}</span>
                        <h3 class="text-base sm:text-lg lg:text-[22px] font-bold text-white leading-[1.48] mb-3 sm:mb-4 line-clamp-2">{{ leadNews.title }}</h3>
                        <div>
                            <span class="inline-flex items-center justify-center gap-2 px-4 py-1.5 sm:px-6 sm:py-2 rounded-full border border-white/85 text-white group-hover:bg-white group-hover:text-gov-navy text-xs sm:text-[13px] font-medium transition">
                                <span>اقرأ الخبر كاملاً</span>
                                <UiIcon name="arrow-left" size-class="w-3.5 h-3.5 icon-arrow-slide" />
                            </span>
                        </div>
                    </div>
                </article>

                <div v-if="sideNews.length" class="w-full sm:w-[31%] lg:w-[29%] shrink-0 grid grid-cols-2 sm:grid-cols-1 gap-3 sm:gap-4 lg:gap-5">
                    <article
                        v-for="item in sideNews"
                        :key="item.id"
                        @click="store.openArticle(item)"
                        class="group cursor-pointer relative h-full min-h-[165px] sm:min-h-[190px] overflow-hidden bg-gov-obsidian card-zoom"
                    >
                        <img :src="item.image" :alt="item.title" class="absolute inset-0 w-full h-full object-cover editorial-grade" />
                        <div class="absolute inset-0 editorial-tint"></div>
                        <div class="absolute inset-0 editorial-scrim-card"></div>
                        <div class="relative z-10 h-full flex flex-col justify-end p-3 sm:p-4 lg:p-5">
                            <span class="self-start px-2 py-0.5 rounded-full bg-gov-gold text-gov-obsidian text-[9px] sm:text-[10px] font-bold mb-1.5 sm:mb-2">{{ item.category }}</span>
                            <h3 class="text-xs sm:text-[13px] font-bold text-white leading-[1.52] line-clamp-2 group-hover:text-gov-goldLight transition">{{ item.title }}</h3>
                        </div>
                    </article>
                </div>

                <div v-if="peekNews.length" class="hidden sm:grid sm:w-[24%] shrink-0 grid-cols-1 gap-4 lg:gap-5 opacity-95">
                    <article
                        v-for="item in peekNews"
                        :key="'peek-' + item.id"
                        @click="store.openArticle(item)"
                        class="group cursor-pointer relative h-full min-h-[138px] overflow-hidden bg-gov-obsidian card-zoom"
                    >
                        <img :src="item.image" :alt="item.title" class="absolute inset-0 w-full h-full object-cover editorial-grade" />
                        <div class="absolute inset-0 editorial-tint"></div>
                        <div class="absolute inset-0 editorial-scrim-card"></div>
                        <div class="relative z-10 h-full flex flex-col justify-end p-2.5 sm:p-4">
                            <span class="self-start px-2 py-0.5 rounded-full bg-gov-gold text-gov-obsidian text-[8px] sm:text-[10px] font-bold mb-1">{{ item.category }}</span>
                            <h3 class="text-[11px] sm:text-[13px] font-bold text-white leading-[1.52] line-clamp-2">{{ item.title }}</h3>
                        </div>
                    </article>
                </div>
            </div>
        </div>

        <!-- Bottom Progress Track & Circular Controls -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-7 flex items-center justify-between gap-6">
            <div class="flex-1 max-w-xs h-[2px] bg-black/10 overflow-hidden">
                <div class="h-full bg-gov-navy transition-all duration-300" :style="{ width: progressPercent + '%' }"></div>
            </div>
            <div class="flex items-center gap-2.5 shrink-0">
                <button type="button" @click="prevNewsPage" class="w-9 h-9 rounded-full bg-gov-navy hover:bg-gov-gold text-white hover:text-gov-obsidian transition flex items-center justify-center shadow-sm" aria-label="السابق">
                    <UiIcon name="chevron-right" size-class="w-4 h-4" />
                </button>
                <button type="button" @click="nextNewsPage" class="w-9 h-9 rounded-full border border-gov-navy/30 bg-white text-gov-navy hover:bg-gov-navy hover:text-white transition flex items-center justify-center" aria-label="التالي">
                    <UiIcon name="chevron-left" size-class="w-4 h-4" />
                </button>
            </div>
        </div>
        <div class="editorial-divider-gold absolute bottom-0 inset-x-0"></div>
    </section>
</template>
