<script setup>
import { ref, onMounted, watch } from 'vue';
import { portalApi } from '@/services/portalApi';
import PageBanner from '@/components/ui/PageBanner.vue';
import UiIcon from '@/components/ui/UiIcon.vue';

const articles = ref([]);
const mostRead = ref([]);
const categories = ref([]);
const provinces = ref([]);
const selectedCategory = ref('الكل');
const selectedProvince = ref('الكل');
const searchQuery = ref('');
const currentPage = ref(1);
const lastPage = ref(1);
const loading = ref(true);
const loadingMore = ref(false);

const loadArticles = async (append = false) => {
    if (append) loadingMore.value = true;
    else loading.value = true;

    try {
        const res = await portalApi.fetchNews({
            category: selectedCategory.value,
            province: selectedProvince.value,
            q: searchQuery.value,
            page: currentPage.value,
            perPage: 9,
        });
        const items = res.data || [];
        articles.value = append ? [...articles.value, ...items] : items;
        lastPage.value = res.meta?.last_page || 1;
        if (res.filters) {
            categories.value = ['الكل', ...(res.filters.categories || [])];
            provinces.value = ['الكل', ...(res.filters.provinces || [])];
        }
        if (res.mostRead) {
            mostRead.value = res.mostRead;
        }
    } finally {
        loading.value = false;
        loadingMore.value = false;
    }
};

const resetAndLoad = () => {
    currentPage.value = 1;
    loadArticles(false);
};

const loadMore = () => {
    if (currentPage.value < lastPage.value) {
        currentPage.value += 1;
        loadArticles(true);
    }
};

let searchTimer = null;
watch(searchQuery, () => {
    if (searchTimer) clearTimeout(searchTimer);
    searchTimer = setTimeout(resetAndLoad, 280);
});

onMounted(() => loadArticles(false));
</script>

<template>
    <div>
        <PageBanner
            eyebrow="المركز الإعلامي"
            title="أرشيف الأخبار والبيانات الصحفية"
            subtitle="تغطيات ميدانية، تصريحات رسمية، ونشرات توعوية صادرة عن المكتب الإعلامي للشرطة الفلسطينية في كافة المحافظات."
            :breadcrumbs="[{ label: 'الأخبار' }]"
        />

        <section class="py-12 sm:py-16 bg-[#F4F5F7]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Filter & Search Bar -->
                <div class="bg-white border border-gov-border p-4 sm:p-5 mb-8 shadow-sm space-y-4">
                    <div class="flex flex-col md:flex-row gap-3 items-stretch md:items-center justify-between">
                        <div class="relative flex-1">
                            <input
                                v-model.trim="searchQuery"
                                type="text"
                                placeholder="ابحث في عناوين الأخبار والبيانات..."
                                class="w-full ps-10 pe-4 py-2.5 border border-gov-border bg-gov-surface/50 focus:bg-white text-sm focus:outline-none focus:border-gov-navy"
                            />
                            <UiIcon name="search" size-class="w-4 h-4 text-gov-muted absolute start-3.5 top-1/2 -translate-y-1/2" />
                        </div>
                        <div class="flex items-center gap-2">
                            <label class="text-xs font-bold text-gov-navy shrink-0">المحافظة:</label>
                            <select
                                v-model="selectedProvince"
                                @change="resetAndLoad"
                                class="px-3 py-2 border border-gov-border bg-white text-xs font-semibold text-gov-navy focus:outline-none focus:border-gov-navy"
                            >
                                <option v-for="prov in provinces" :key="prov" :value="prov">{{ prov }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2 pt-2 border-t border-gov-border/60">
                        <button
                            v-for="cat in categories"
                            :key="cat"
                            type="button"
                            @click="selectedCategory = cat; resetAndLoad()"
                            class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition"
                            :class="selectedCategory === cat ? 'bg-gov-navy text-white border-gov-navy' : 'bg-gov-surface text-gov-muted border-gov-border hover:border-gov-navy hover:text-gov-navy'"
                        >
                            {{ cat }}
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    <!-- Main News Grid -->
                    <div class="lg:col-span-8">
                        <div v-if="loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                            <div v-for="n in 6" :key="n" class="h-72 skeleton-shimmer"></div>
                        </div>

                        <div v-else-if="articles.length === 0" class="bg-white border border-gov-border p-12 text-center text-sm text-gov-muted">
                            لا توجد أخبار مطابقة لمعايير التصفية الحالية.
                        </div>

                        <div v-else class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                            <router-link
                                v-for="item in articles"
                                :key="item.id"
                                :to="{ name: 'news-detail', params: { id: item.id } }"
                                class="group bg-white border border-gov-border hover:border-gov-gold transition bento-card-lift overflow-hidden flex flex-col"
                            >
                                <div class="relative aspect-[16/10] overflow-hidden bg-gov-obsidian">
                                    <img :src="item.image" :alt="item.title" class="w-full h-full object-cover editorial-grade group-hover:scale-105 transition-transform duration-500" />
                                    <span class="absolute top-3 start-3 px-2.5 py-0.5 rounded-full bg-gov-gold text-gov-obsidian text-[10px] font-bold">
                                        {{ item.category }}
                                    </span>
                                </div>
                                <div class="p-4 flex-1 flex flex-col justify-between">
                                    <div>
                                        <div class="text-[11px] text-gov-muted mb-1.5 flex items-center justify-between gap-2">
                                            <span>{{ item.date }}</span>
                                            <span v-if="item.province" class="text-gov-gold font-semibold">{{ item.province }}</span>
                                        </div>
                                        <h3 class="text-sm font-bold text-gov-navy group-hover:text-gov-gold transition leading-snug line-clamp-2 mb-2">
                                            {{ item.title }}
                                        </h3>
                                        <p class="text-xs text-gov-muted line-clamp-2 leading-relaxed">{{ item.excerpt }}</p>
                                    </div>
                                    <div class="mt-4 pt-3 border-t border-gov-border/60 flex items-center justify-between text-[11px] font-bold text-gov-navy">
                                        <span>قراءة التفاصيل</span>
                                        <UiIcon name="arrow-left" size-class="w-3.5 h-3.5 text-gov-gold icon-arrow-slide" />
                                    </div>
                                </div>
                            </router-link>
                        </div>

                        <div v-if="currentPage < lastPage" class="mt-8 text-center">
                            <button
                                type="button"
                                @click="loadMore"
                                :disabled="loadingMore"
                                class="px-8 py-2.5 rounded-full bg-gov-navy hover:bg-gov-gold text-white hover:text-gov-obsidian text-xs font-bold transition disabled:opacity-60"
                            >
                                {{ loadingMore ? 'جاري التحميل...' : 'عرض المزيد من الأخبار' }}
                            </button>
                        </div>
                    </div>

                    <!-- Sidebar: Most Read & Official Channels -->
                    <aside class="lg:col-span-4 space-y-6">
                        <div class="bg-[#071528] text-white p-6 border border-gov-gold/30 shadow-editorial">
                            <div class="text-xs font-bold text-gov-goldLight mb-1">القنوات الرسمية</div>
                            <h3 class="text-lg font-bold mb-2">انضم لمتابعي الشرطة الفلسطينية</h3>
                            <p class="text-xs text-white/70 leading-relaxed mb-4">تابع البيانات العاجلة والإيجازات الميدانية عبر المنصات الرسمية المعتمدة.</p>
                            <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-white/10 border border-white/15 text-xs font-mono">
                                <span>طوارئ الشرطة:</span>
                                <strong class="text-gov-goldLight">100</strong>
                            </div>
                        </div>

                        <div v-if="mostRead.length" class="bg-white border border-gov-border p-5 shadow-sm">
                            <h3 class="text-sm font-bold text-gov-navy pb-3 mb-4 border-b border-gov-border flex items-center gap-2">
                                <span class="w-2 h-2 bg-gov-gold"></span>
                                <span>الأكثر قراءة</span>
                            </h3>
                            <div class="space-y-4">
                                <router-link
                                    v-for="m in mostRead"
                                    :key="'most-' + m.id"
                                    :to="{ name: 'news-detail', params: { id: m.id } }"
                                    class="group flex items-center gap-3"
                                >
                                    <img :src="m.image" :alt="m.title" class="w-16 h-14 object-cover shrink-0 editorial-grade" />
                                    <div class="min-w-0">
                                        <div class="text-[10px] font-bold text-gov-gold mb-0.5">{{ m.category }}</div>
                                        <div class="text-xs font-bold text-gov-navy group-hover:text-gov-gold transition line-clamp-2 leading-snug">{{ m.title }}</div>
                                    </div>
                                </router-link>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </section>
    </div>
</template>
