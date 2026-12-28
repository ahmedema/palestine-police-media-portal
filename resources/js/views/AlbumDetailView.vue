<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import { useRoute } from 'vue-router';
import { portalApi } from '@/services/portalApi';
import { usePortalStore } from '@/stores/portalStore';
import PageBanner from '@/components/ui/PageBanner.vue';
import UiIcon from '@/components/ui/UiIcon.vue';

const route = useRoute();
const store = usePortalStore();

const album = ref(null);
const loading = ref(true);

const photos = computed(() => (album.value?.items || []).filter((i) => i.mediaType === 'photo'));
const videos = computed(() => (album.value?.items || []).filter((i) => i.mediaType === 'video'));

const loadAlbum = async (id) => {
    loading.value = true;
    try {
        album.value = await portalApi.fetchAlbum(id);
        if (album.value?.title) {
            document.title = `${album.value.title} — المكتب الإعلامي للشرطة الفلسطينية`;
        }
    } catch {
        album.value = null;
    } finally {
        loading.value = false;
    }
};

const openItem = (item) => {
    store.activeLightboxItem = {
        id: `album-item-${item.id}`,
        type: item.mediaType === 'video' ? 'الإصدارات المرئية' : album.value?.title,
        meta: item.mediaType === 'video' ? 'MP4 HD' : 'صورة رسمية',
        title: item.title || album.value?.title,
        date: album.value?.publishedDate || '',
        image: item.thumbnail || item.url,
        videoUrl: item.mediaType === 'video' ? item.url : null,
        fileUrl: item.url,
    };
};

onMounted(() => loadAlbum(route.params.id));
watch(() => route.params.id, (newId) => {
    if (newId) loadAlbum(newId);
});
</script>

<template>
    <div>
        <PageBanner
            eyebrow="تفاصيل الألبوم"
            :title="album?.title || 'ألبوم الصور'"
            :subtitle="album ? `${album.photosCount} صورة • ${album.videosCount} فيديو` : ''"
            :breadcrumbs="[{ label: 'الألبومات', to: '/albums' }, { label: album?.title || 'التفاصيل' }]"
        />

        <section class="py-12 sm:py-16 bg-[#F4F5F7]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div v-if="loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    <div v-for="n in 6" :key="n" class="h-60 skeleton-shimmer"></div>
                </div>

                <div v-else-if="!album" class="bg-white border border-gov-border p-12 text-center space-y-4">
                    <p class="text-sm text-gov-muted">لم يتم العثور على الألبوم المطلوب.</p>
                    <router-link to="/albums" class="inline-block px-6 py-2.5 bg-gov-navy text-white text-xs font-bold">العودة إلى الألبومات</router-link>
                </div>

                <div v-else class="space-y-10">
                    <div v-if="photos.length">
                        <h2 class="text-lg font-bold text-gov-navy mb-4">الصور الموثقة</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                            <button
                                v-for="photo in photos"
                                :key="photo.id"
                                type="button"
                                @click="openItem(photo)"
                                class="group relative aspect-[16/11] overflow-hidden bg-gov-obsidian shadow-editorial card-zoom text-start"
                            >
                                <img :src="photo.url" :alt="photo.title || album.title" class="w-full h-full object-cover editorial-grade" />
                                <div class="absolute inset-0 editorial-scrim-card opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                <div v-if="photo.title" class="absolute bottom-0 inset-x-0 p-4 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <div class="text-xs font-bold text-white">{{ photo.title }}</div>
                                </div>
                            </button>
                        </div>
                    </div>

                    <div v-if="videos.length">
                        <h2 class="text-lg font-bold text-gov-navy mb-4">المقاطع المرئية المرفقة</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                            <button
                                v-for="vid in videos"
                                :key="vid.id"
                                type="button"
                                @click="openItem(vid)"
                                class="group relative aspect-[16/10] overflow-hidden bg-gov-obsidian shadow-editorial card-zoom text-start"
                            >
                                <img :src="vid.thumbnail" :alt="vid.title" class="w-full h-full object-cover editorial-grade" />
                                <div class="absolute inset-0 editorial-scrim-card"></div>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="relative w-12 h-12 rounded-full bg-white/15 backdrop-blur-md border border-white/60 flex items-center justify-center text-white group-hover:scale-110 group-hover:bg-gov-gold group-hover:text-gov-obsidian transition">
                                        <span class="play-pulse-ring"></span>
                                        <UiIcon name="play" size-class="w-5 h-5" />
                                    </div>
                                </div>
                                <div class="absolute bottom-0 inset-x-0 p-4">
                                    <div class="text-xs font-bold text-white">{{ vid.title }}</div>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>
