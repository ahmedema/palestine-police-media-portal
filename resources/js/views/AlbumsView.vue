<script setup>
import { ref, computed, onMounted } from 'vue';
import { portalApi } from '@/services/portalApi';
import { usePortalStore } from '@/stores/portalStore';
import PageBanner from '@/components/ui/PageBanner.vue';
import UiIcon from '@/components/ui/UiIcon.vue';

const store = usePortalStore();
const albums = ref([]);
const videos = ref([]);
const search = ref('');
const loading = ref(true);

const filteredAlbums = computed(() => {
    const q = search.value.trim().toLowerCase();
    if (!q) return albums.value;
    return albums.value.filter((a) => a.title.toLowerCase().includes(q));
});

const openVideo = (vid) => {
    store.activeLightboxItem = {
        id: `vid-${vid.id}`,
        type: 'الإصدارات المرئية',
        meta: 'MP4 HD',
        title: vid.title,
        date: 'الأرشيف المرئي',
        image: vid.thumbnail,
        videoUrl: vid.url,
        fileUrl: vid.url,
    };
};

onMounted(async () => {
    try {
        const [albumsRes, videosRes] = await Promise.all([
            portalApi.fetchAlbums(),
            portalApi.fetchVideos(8),
        ]);
        albums.value = albumsRes;
        videos.value = videosRes;
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <div>
        <PageBanner
            eyebrow="التوثيق المرئي"
            title="ألبومات الصور والإصدارات المرئية"
            subtitle="تغطيات مصورة ومقاطع فيديو توثيقية للفعاليات الشرطية والمبادرات المجتمعية في كافة المحافظات."
            :breadcrumbs="[{ label: 'الألبومات' }]"
        />

        <section class="py-12 sm:py-16 bg-[#F4F5F7]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                <div class="bg-white border border-gov-border p-4 shadow-sm">
                    <div class="relative max-w-lg mx-auto">
                        <input
                            v-model.trim="search"
                            type="text"
                            placeholder="ابحث في ألبومات الصور..."
                            class="w-full ps-10 pe-4 py-2.5 border border-gov-border bg-gov-surface/50 focus:bg-white text-sm focus:outline-none focus:border-gov-navy"
                        />
                        <UiIcon name="search" size-class="w-4 h-4 text-gov-muted absolute start-3.5 top-1/2 -translate-y-1/2" />
                    </div>
                </div>

                <!-- Photo Albums Grid -->
                <div>
                    <h2 class="text-xl font-bold text-gov-navy mb-5">ألبومات الصور</h2>
                    <div v-if="loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        <div v-for="n in 4" :key="n" class="h-64 skeleton-shimmer"></div>
                    </div>
                    <div v-else-if="filteredAlbums.length === 0" class="bg-white border border-gov-border p-10 text-center text-sm text-gov-muted">
                        لا توجد ألبومات مطابقة لبحثك.
                    </div>
                    <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        <router-link
                            v-for="album in filteredAlbums"
                            :key="album.id"
                            :to="{ name: 'album-detail', params: { id: album.id } }"
                            class="group bg-white border border-gov-border hover:border-gov-gold shadow-editorial bento-card-lift overflow-hidden flex flex-col"
                        >
                            <div class="aspect-[16/11] overflow-hidden bg-gov-obsidian relative">
                                <img :src="album.coverImage" :alt="album.title" class="w-full h-full object-cover editorial-grade group-hover:scale-105 transition-transform duration-500" />
                                <span class="absolute top-3 start-3 px-2.5 py-0.5 bg-gov-obsidian/80 border border-gov-gold/40 text-gov-goldLight text-[10px] font-bold">
                                    {{ album.photosCount }} صورة
                                </span>
                            </div>
                            <div class="p-4 flex-1 flex flex-col justify-between">
                                <h3 class="text-sm font-bold text-gov-navy group-hover:text-gov-gold transition leading-snug mb-2">{{ album.title }}</h3>
                                <div class="text-[11px] text-gov-muted flex items-center justify-between">
                                    <span>{{ album.publishedDate }}</span>
                                    <UiIcon name="arrow-left" size-class="w-3.5 h-3.5 text-gov-gold icon-arrow-slide" />
                                </div>
                            </div>
                        </router-link>
                    </div>
                </div>

                <!-- Videos Archive -->
                <div v-if="videos.length">
                    <h2 class="text-xl font-bold text-gov-navy mb-5">الإصدارات المرئية</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        <button
                            v-for="vid in videos"
                            :key="vid.id"
                            type="button"
                            @click="openVideo(vid)"
                            class="group text-start relative aspect-[16/10] bg-gov-obsidian overflow-hidden shadow-editorial card-zoom"
                        >
                            <img :src="vid.thumbnail" :alt="vid.title" class="w-full h-full object-cover editorial-grade" />
                            <div class="absolute inset-0 editorial-scrim-card"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="relative w-12 h-12 rounded-full bg-white/15 backdrop-blur-md border border-white/60 flex items-center justify-center text-white group-hover:scale-110 group-hover:bg-gov-gold group-hover:text-gov-obsidian transition">
                                    <span class="play-pulse-ring"></span>
                                    <UiIcon name="play" size-class="w-5 h-5" />
                                </div>
                            </div>
                            <div class="absolute bottom-0 inset-x-0 p-3.5">
                                <div class="text-xs font-bold text-white line-clamp-2">{{ vid.title }}</div>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>
