<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import { useRoute } from 'vue-router';
import { portalApi } from '@/services/portalApi';
import { usePortalStore } from '@/stores/portalStore';
import { useClipboard } from '@/composables/useClipboard';
import PageBanner from '@/components/ui/PageBanner.vue';
import UiIcon from '@/components/ui/UiIcon.vue';

const route = useRoute();
const store = usePortalStore();
const { copyText } = useClipboard();

const article = ref(null);
const mostRead = ref([]);
const loading = ref(true);
const readerSize = ref(16);

const photos = computed(() => (article.value?.attachments || []).filter((a) => a.kind === 'photo'));
const links = computed(() => (article.value?.attachments || []).filter((a) => a.kind === 'link'));

const loadArticle = async (id) => {
    loading.value = true;
    try {
        const res = await portalApi.fetchNewsArticle(id);
        article.value = res.data || null;
        mostRead.value = res.mostRead || [];
        if (article.value?.title) {
            document.title = `${article.value.title} — المكتب الإعلامي للشرطة الفلسطينية`;
        }
    } catch {
        article.value = null;
    } finally {
        loading.value = false;
    }
};

const openPhoto = (photo) => {
    store.activeLightboxItem = {
        id: `news-photo-${photo.id}`,
        type: 'مرفق إخباري',
        meta: 'صورة رسمية',
        title: article.value?.title || photo.title,
        date: article.value?.date || '',
        image: photo.url,
    };
};

const copyQuote = () => {
    if (!article.value) return;
    copyText(`«${article.value.title}» — المكتب الإعلامي للشرطة الفلسطينية (${article.value.date})`, 'تم نسخ الاقتباس الصحفي');
};

onMounted(() => loadArticle(route.params.id));
watch(() => route.params.id, (newId) => {
    if (newId) loadArticle(newId);
});
</script>

<template>
    <div>
        <PageBanner
            eyebrow="تفاصيل الخبر"
            :title="article?.title || 'الخبر الصحفي'"
            :breadcrumbs="[{ label: 'الأخبار', to: '/news' }, { label: article?.category || 'التفاصيل' }]"
        />

        <section class="py-12 sm:py-16 bg-[#F4F5F7]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div v-if="loading" class="h-96 skeleton-shimmer"></div>

                <div v-else-if="!article" class="bg-white border border-gov-border p-12 text-center space-y-4">
                    <p class="text-sm text-gov-muted">لم يتم العثور على الخبر المطلوب.</p>
                    <router-link to="/news" class="inline-block px-6 py-2.5 bg-gov-navy text-white text-xs font-bold">العودة إلى الأرشيف</router-link>
                </div>

                <div v-else class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    <!-- Article Body -->
                    <article class="lg:col-span-8 bg-white border border-gov-border shadow-editorial overflow-hidden">
                        <img :src="article.image" :alt="article.title" class="w-full aspect-[16/9] object-cover editorial-grade" />

                        <div class="p-6 sm:p-8">
                            <div class="flex flex-wrap items-center justify-between gap-3 pb-5 mb-6 border-b border-gov-border">
                                <div class="flex flex-wrap items-center gap-2 text-xs text-gov-muted">
                                    <span class="px-2.5 py-0.5 rounded-full bg-gov-gold text-gov-obsidian font-bold">{{ article.category }}</span>
                                    <span>{{ article.date }}</span>
                                    <span>•</span>
                                    <span>{{ article.location }}</span>
                                    <template v-if="article.province">
                                        <span>•</span>
                                        <span>محافظة {{ article.province }}</span>
                                    </template>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="inline-flex items-center border border-gov-border rounded-full bg-gov-surface p-0.5 text-[11px] font-bold">
                                        <button type="button" @click="readerSize = Math.max(14, readerSize - 2)" class="px-2.5 py-1 rounded-full hover:bg-white text-gov-navy">A-</button>
                                        <button type="button" @click="readerSize = 16" class="px-2 py-1 rounded-full hover:bg-white text-gov-navy">A</button>
                                        <button type="button" @click="readerSize = Math.min(20, readerSize + 2)" class="px-2.5 py-1 rounded-full hover:bg-white text-gov-navy">A+</button>
                                    </div>
                                    <button type="button" @click="copyQuote" class="px-3.5 py-1.5 rounded-full bg-gov-navy hover:bg-gov-gold text-white hover:text-gov-obsidian text-[11px] font-bold transition">
                                        نسخ الاقتباس
                                    </button>
                                </div>
                            </div>

                            <div class="space-y-4 text-gov-ink leading-[2]" :style="{ fontSize: readerSize + 'px' }">
                                <p v-for="(para, idx) in article.body" :key="idx">{{ para }}</p>
                            </div>

                            <!-- Attached Photos -->
                            <div v-if="photos.length" class="mt-8 pt-6 border-t border-gov-border">
                                <h3 class="text-sm font-bold text-gov-navy mb-4">معرض الصور المرفقة</h3>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                    <button
                                        v-for="p in photos"
                                        :key="p.id"
                                        type="button"
                                        @click="openPhoto(p)"
                                        class="group overflow-hidden bg-gov-obsidian aspect-[16/11] relative"
                                    >
                                        <img :src="p.url" :alt="article.title" class="w-full h-full object-cover editorial-grade group-hover:scale-105 transition-transform duration-500" />
                                    </button>
                                </div>
                            </div>

                            <!-- External Links -->
                            <div v-if="links.length" class="mt-8 pt-6 border-t border-gov-border">
                                <h3 class="text-sm font-bold text-gov-navy mb-3">روابط ومرفقات ذات صلة</h3>
                                <div class="flex flex-wrap gap-2.5">
                                    <a
                                        v-for="lnk in links"
                                        :key="lnk.id"
                                        :href="lnk.url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-2 px-4 py-2 bg-gov-surface border border-gov-border hover:border-gov-navy text-xs font-bold text-gov-navy transition"
                                    >
                                        <span>{{ lnk.title || 'رابط خارجي' }}</span>
                                        <UiIcon name="arrow-left" size-class="w-3.5 h-3.5 text-gov-gold" />
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>

                    <!-- Sidebar -->
                    <aside class="lg:col-span-4 space-y-6">
                        <div class="bg-white border border-gov-border p-5 shadow-sm">
                            <h3 class="text-sm font-bold text-gov-navy pb-3 mb-4 border-b border-gov-border">أخبار ومستجدات أخرى</h3>
                            <div class="space-y-4">
                                <router-link
                                    v-for="m in mostRead"
                                    :key="'rel-' + m.id"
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
