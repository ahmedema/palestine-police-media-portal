<script setup>
import { onMounted, onUnmounted, ref } from 'vue';
import { usePortalStore } from '@/stores/portalStore';
import { isRouteNavigating } from '@/router';

import PortalLoader from '@/components/layout/PortalLoader.vue';
import TopUtilityBar from '@/components/layout/TopUtilityBar.vue';
import AppHeader from '@/components/layout/AppHeader.vue';
import AppFooter from '@/components/layout/AppFooter.vue';
import BackToTopButton from '@/components/layout/BackToTopButton.vue';
import ToastNotification from '@/components/layout/ToastNotification.vue';

import ArticleReaderModal from '@/components/modals/ArticleReaderModal.vue';
import FocusDossierModal from '@/components/modals/FocusDossierModal.vue';
import MediaLightboxModal from '@/components/modals/MediaLightboxModal.vue';
import SearchOverlayModal from '@/components/modals/SearchOverlayModal.vue';

const store = usePortalStore();
const isScrolled = ref(false);
const scrollProgress = ref(0);
const initialBooting = ref(true);

const onScroll = () => {
    const y = window.scrollY || 0;
    isScrolled.value = y > 24;
    const h = document.documentElement.scrollHeight - window.innerHeight;
    scrollProgress.value = h > 0 ? Math.min(100, Math.round((y / h) * 100)) : 0;
};

onMounted(async () => {
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    const minSplash = new Promise((resolve) => setTimeout(resolve, 650));
    await Promise.all([store.loadPortalData(), minSplash]);
    initialBooting.value = false;
});

onUnmounted(() => {
    window.removeEventListener('scroll', onScroll);
});
</script>

<template>
    <div dir="rtl" class="high-contrast-theme min-h-screen flex flex-col">
        <PortalLoader :visible="initialBooting || isRouteNavigating" />
        <TopUtilityBar />
        <AppHeader :is-scrolled="isScrolled" :scroll-progress="scrollProgress" />

        <div class="flex-1">
            <router-view />
        </div>

        <AppFooter />
        <BackToTopButton :visible="isScrolled" />

        <ArticleReaderModal />
        <FocusDossierModal />
        <MediaLightboxModal />
        <SearchOverlayModal />
        <ToastNotification />
    </div>
</template>
