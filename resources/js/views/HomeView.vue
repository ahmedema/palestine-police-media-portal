<script setup>
import { onMounted } from 'vue';
import { useScrollReveal } from '@/composables/useScrollReveal';

import HeroBanner from '@/components/sections/HeroBanner.vue';
import BreakingStatementsBar from '@/components/sections/BreakingStatementsBar.vue';
import SpokespersonSpotlightSection from '@/components/sections/SpokespersonSpotlightSection.vue';
import TopNewsCarousel from '@/components/sections/TopNewsCarousel.vue';
import InFocusSection from '@/components/sections/InFocusSection.vue';
import InstitutionalIdentitySection from '@/components/sections/InstitutionalIdentitySection.vue';
import MagazineAndCatalogSection from '@/components/sections/MagazineAndCatalogSection.vue';
import MediaHubGallery from '@/components/sections/MediaHubGallery.vue';
import QuickAccessBentoStrip from '@/components/sections/QuickAccessBentoStrip.vue';
import JournalistPortalSection from '@/components/sections/JournalistPortalSection.vue';

const { initReveal } = useScrollReveal();

onMounted(() => {
    setTimeout(initReveal, 60);
});
</script>

<template>
    <div>
        <HeroBanner />
        <BreakingStatementsBar />

        <main>
            <SpokespersonSpotlightSection />
            <TopNewsCarousel />
            <MagazineAndCatalogSection />
            <InFocusSection />
            <InstitutionalIdentitySection />
            <MediaHubGallery />
            <QuickAccessBentoStrip />
            <JournalistPortalSection />
        </main>
    </div>
</template>
