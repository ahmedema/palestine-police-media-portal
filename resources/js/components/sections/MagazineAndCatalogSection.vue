<script setup>
import { usePortalStore } from '@/stores/portalStore';
import UiIcon from '@/components/ui/UiIcon.vue';

const store = usePortalStore();

const openVideo = (video) => {
    store.activeLightboxItem = {
        id: `vid-${video.id}`,
        type: 'الإصدارات المرئية',
        meta: 'MP4 HD',
        title: video.title,
        date: 'أرشيف الإصدارات المرئية',
        image: video.thumbnail,
        videoUrl: video.url,
        fileUrl: video.url,
    };
};
</script>

<template>
    <section id="catalog" class="relative py-16 sm:py-20 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            <!-- Row 1: Police Magazine + Photo Albums Preview -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                <!-- Latest Police Magazine Card -->
                <div v-if="store.latestMagazine" class="lg:col-span-5 flex flex-col">
                    <div class="mb-5">
                        <div class="text-xs font-bold text-gov-gold mb-1">الإصدار الدوري المعتمد</div>
                        <h2 class="text-2xl font-bold text-gov-navy">مجلة الشرطة</h2>
                    </div>
                    <div class="flex-1 bg-[#071528] text-white border border-gov-gold/35 shadow-editorial overflow-hidden flex flex-col justify-between">
                        <div class="relative aspect-[16/10] overflow-hidden bg-gov-obsidian">
                            <img :src="store.latestMagazine.coverImage" :alt="store.latestMagazine.issueTitle" class="w-full h-full object-cover editorial-grade" />
                            <div class="absolute inset-0 bg-gradient-to-t from-[#071528] via-transparent to-transparent"></div>
                            <span class="absolute top-4 start-4 px-3 py-1 bg-gov-gold text-gov-obsidian text-[11px] font-bold">
                                {{ store.latestMagazine.issueNumber || 'أحدث إصدار' }}
                            </span>
                        </div>
                        <div class="p-6 space-y-4">
                            <div>
                                <div class="text-xs text-gov-goldLight font-mono mb-1">{{ store.latestMagazine.publishedDate }}</div>
                                <h3 class="text-lg font-bold text-white leading-snug">{{ store.latestMagazine.issueTitle }}</h3>
                            </div>
                            <div class="flex flex-wrap items-center gap-2.5 pt-2">
                                <a
                                    :href="store.latestMagazine.pdfUrl"
                                    target="_blank"
                                    rel="noopener"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-gov-gold hover:bg-gov-goldLight text-gov-obsidian text-xs font-bold transition"
                                >
                                    <UiIcon name="document" size-class="w-3.5 h-3.5" />
                                    <span>عرض العدد (PDF)</span>
                                </a>
                                <router-link
                                    to="/magazine"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 border border-white/25 hover:border-gov-goldLight text-white hover:text-gov-goldLight text-xs font-semibold transition"
                                >
                                    <span>أرشيف المجلة</span>
                                    <UiIcon name="arrow-left" size-class="w-3.5 h-3.5" />
                                </router-link>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Photo Albums Preview -->
                <div :class="store.latestMagazine ? 'lg:col-span-7' : 'lg:col-span-12'" class="flex flex-col">
                    <div class="flex items-end justify-between gap-3 mb-5">
                        <div>
                            <div class="text-xs font-bold text-gov-gold mb-1">التوثيق الميداني</div>
                            <h2 class="text-2xl font-bold text-gov-navy">ألبومات الصور</h2>
                        </div>
                        <router-link to="/albums" class="group inline-flex items-center gap-1.5 text-xs font-bold text-gov-navy hover:text-gov-gold transition">
                            <span>عرض جميع الألبومات</span>
                            <UiIcon name="arrow-left" size-class="w-3.5 h-3.5 icon-arrow-slide" />
                        </router-link>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 flex-1">
                        <router-link
                            v-for="album in store.featuredAlbums"
                            :key="album.id"
                            :to="{ name: 'album-detail', params: { id: album.id } }"
                            class="group relative min-h-[195px] overflow-hidden bg-gov-obsidian card-zoom shadow-editorial flex flex-col justify-end"
                        >
                            <img :src="album.coverImage" :alt="album.title" class="absolute inset-0 w-full h-full object-cover editorial-grade" />
                            <div class="absolute inset-0 editorial-tint"></div>
                            <div class="absolute inset-0 editorial-scrim-card"></div>
                            <div class="relative z-10 p-4">
                                <span class="inline-block px-2.5 py-0.5 bg-gov-obsidian/80 border border-gov-gold/40 text-gov-goldLight text-[10px] font-bold mb-2">
                                    {{ album.photosCount }} صورة
                                </span>
                                <h3 class="text-sm font-bold text-white group-hover:text-gov-goldLight transition line-clamp-2">{{ album.title }}</h3>
                            </div>
                        </router-link>
                    </div>
                </div>
            </div>

            <!-- Row 2: Video Releases (الإصدارات المرئية) -->
            <div v-if="store.featuredVideos.length">
                <div class="flex items-end justify-between gap-3 mb-6 pb-4 border-b border-gov-border">
                    <div>
                        <div class="text-xs font-bold text-gov-gold mb-1">الإنتاج المرئي والتوعوي</div>
                        <h2 class="text-2xl font-bold text-gov-navy">الإصدارات المرئية</h2>
                    </div>
                    <router-link to="/albums" class="group inline-flex items-center gap-1.5 text-xs font-bold text-gov-navy hover:text-gov-gold transition">
                        <span>المكتبة المرئية</span>
                        <UiIcon name="arrow-left" size-class="w-3.5 h-3.5 icon-arrow-slide" />
                    </router-link>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <button
                        v-for="vid in store.featuredVideos"
                        :key="vid.id"
                        type="button"
                        @click="openVideo(vid)"
                        class="group text-start bg-gov-obsidian overflow-hidden shadow-editorial card-zoom relative aspect-[16/10]"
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

            <!-- Row 3: Police Departments Directory Strip -->
            <div v-if="store.featuredDepartments.length">
                <div class="flex items-end justify-between gap-3 mb-6 pb-4 border-b border-gov-border">
                    <div>
                        <div class="text-xs font-bold text-gov-gold mb-1">الهيكلية والاختصاصات</div>
                        <h2 class="text-2xl font-bold text-gov-navy">الإدارات الشرطية المتخصصة</h2>
                    </div>
                    <router-link to="/departments" class="group inline-flex items-center gap-1.5 text-xs font-bold text-gov-navy hover:text-gov-gold transition">
                        <span>دليل الإدارات الكامل</span>
                        <UiIcon name="arrow-left" size-class="w-3.5 h-3.5 icon-arrow-slide" />
                    </router-link>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <router-link
                        v-for="dept in store.featuredDepartments"
                        :key="dept.id"
                        :to="{ name: 'department-detail', params: { id: dept.id } }"
                        class="group bg-[#FAF8F4] border border-[#E4DFD5] hover:border-gov-gold transition bento-card-lift overflow-hidden flex flex-col"
                    >
                        <div class="aspect-[16/10] overflow-hidden bg-gov-navy">
                            <img :src="dept.coverImage" :alt="dept.name" class="w-full h-full object-cover editorial-grade group-hover:scale-105 transition-transform duration-500" />
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-sm font-bold text-gov-navy group-hover:text-gov-gold transition mb-1.5">{{ dept.name }}</h3>
                                <p class="text-xs text-gov-muted line-clamp-2 leading-relaxed">{{ dept.description }}</p>
                            </div>
                            <div class="mt-3 pt-2.5 border-t border-[#E4DFD5] flex items-center justify-between text-[11px] font-bold text-gov-navy">
                                <span>المهام والتواصل</span>
                                <UiIcon name="arrow-left" size-class="w-3.5 h-3.5 text-gov-gold icon-arrow-slide" />
                            </div>
                        </div>
                    </router-link>
                </div>
            </div>
        </div>
        <div class="editorial-divider-gold absolute bottom-0 inset-x-0"></div>
    </section>
</template>
