<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { usePortalStore } from '@/stores/portalStore';
import UiIcon from '@/components/ui/UiIcon.vue';

const store = usePortalStore();
const activeSlide = ref(0);
const slideProgress = ref(0);
const heroHovered = ref(false);
const parallaxY = ref(0);
let heroInterval = null;

const currentHero = computed(() => store.heroSlides[activeSlide.value] || null);

const selectSlide = (idx) => {
    activeSlide.value = idx;
    slideProgress.value = 0;
};

const nextHero = () => {
    if (!store.heroSlides.length) return;
    selectSlide((activeSlide.value + 1) % store.heroSlides.length);
};

const prevHero = () => {
    if (!store.heroSlides.length) return;
    selectSlide((activeSlide.value - 1 + store.heroSlides.length) % store.heroSlides.length);
};

const onScroll = () => {
    const y = window.scrollY || 0;
    parallaxY.value = y < 760 ? Math.round(y * 0.22) : 168;
};

onMounted(() => {
    window.addEventListener('scroll', onScroll, { passive: true });
    heroInterval = setInterval(() => {
        if (heroHovered.value || !store.heroSlides.length) return;
        slideProgress.value += 2;
        if (slideProgress.value >= 100) {
            slideProgress.value = 0;
            activeSlide.value = (activeSlide.value + 1) % store.heroSlides.length;
        }
    }, 150);
});

onUnmounted(() => {
    window.removeEventListener('scroll', onScroll);
    if (heroInterval) clearInterval(heroInterval);
});
</script>

<template>
    <section id="home" v-if="currentHero" class="relative bg-gov-obsidian" @mouseenter="heroHovered = true" @mouseleave="heroHovered = false">
        <div class="relative bg-gov-obsidian overflow-hidden">
            <div class="relative min-h-[390px] sm:min-h-[465px] lg:min-h-[505px] flex flex-col justify-between">
                <!-- Dual-Layer Crossfade + Parallax + Lively Alternating Ken Burns Zoom-In/Zoom-Out -->
                <div class="absolute inset-0 overflow-hidden hero-parallax-wrap" :style="{ transform: `translate3d(0, ${parallaxY}px, 0)` }">
                    <div
                        v-for="(slide, idx) in store.heroSlides"
                        :key="slide.id"
                        class="hero-slide-layer"
                        :class="{ 'is-active': activeSlide === idx }"
                    >
                        <img
                            :src="slide.image"
                            :alt="slide.title"
                            class="w-full h-full object-cover object-center editorial-grade"
                            :class="activeSlide === idx ? (idx % 2 === 0 ? 'hero-zoom-in' : 'hero-zoom-out') : ''"
                        />
                    </div>
                    <div class="absolute inset-0 editorial-tint"></div>
                    <div class="absolute inset-0 editorial-scrim-hero"></div>
                </div>

                <!-- Top-Left Bordered 7-Icon Social Strip -->
                <div class="relative z-20 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-4 sm:pt-7 flex items-center justify-end">
                    <div class="inline-flex items-center border border-white/40 divide-x divide-x-reverse divide-white/40 bg-gov-obsidian/40 backdrop-blur-sm">
                        <button type="button" @click="store.showToast('منصة إكس الرسمية — الشرطة الفلسطينية')" class="w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center text-white hover:bg-white hover:text-gov-navy transition" aria-label="X">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </button>
                        <button type="button" @click="store.showToast('إنستغرام الرسمي — الشرطة الفلسطينية')" class="w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center text-white hover:bg-white hover:text-gov-navy transition" aria-label="Instagram">
                            <svg class="w-3.5 h-3.5 ui-svg-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/></svg>
                        </button>
                        <button type="button" @click="store.showToast('قناة يوتيوب الرسمية — الشرطة الفلسطينية')" class="w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center text-white hover:bg-white hover:text-gov-navy transition" aria-label="YouTube">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
                        </button>
                        <button type="button" @click="store.showToast('صفحة لينكدإن الرسمية — الشرطة الفلسطينية')" class="w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center text-white hover:bg-white hover:text-gov-navy transition" aria-label="LinkedIn">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M4.98 3.5C4.98 4.88 3.87 6 2.5 6S0 4.88 0 3.5 1.12 1 2.5 1s2.48 1.12 2.48 2.5zM.5 8h4V23h-4V8zm7.5 0h3.8v2.05h.05c.53-1 1.83-2.05 3.77-2.05 4.03 0 4.78 2.65 4.78 6.1V23h-4v-7.8c0-1.86-.03-4.25-2.59-4.25-2.59 0-2.99 2.02-2.99 4.12V23h-4V8z"/></svg>
                        </button>
                        <button type="button" @click="store.showToast('فيسبوك الرسمي — الشرطة الفلسطينية')" class="w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center text-white hover:bg-white hover:text-gov-navy transition" aria-label="Facebook">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M13.5 22v-8.2h2.8l.4-3.2h-3.2V8.6c0-.9.3-1.6 1.6-1.6h1.7V4.1c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.3H7.3v3.2h2.8V22h3.4z"/></svg>
                        </button>
                        <button type="button" @click="store.showToast('تيليجرام البيانات العاجلة — الشرطة الفلسطينية')" class="w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center text-white hover:bg-white hover:text-gov-navy transition" aria-label="Telegram">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M21.9 3.6c-.3-.2-.8-.3-1.2-.1L2.6 10.6c-.9.3-.9 1.6 0 1.9l4.5 1.5 1.7 5.3c.2.7 1.1.9 1.6.4l2.5-2.5 4.9 3.6c.6.4 1.5.1 1.7-.7l3-15.2c.1-.5-.1-1-.6-1.3z"/></svg>
                        </button>
                        <button type="button" @click="store.showToast('واتساب الإشعارات الرسمية — الشرطة الفلسطينية')" class="w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center text-white hover:bg-white hover:text-gov-navy transition" aria-label="WhatsApp">
                            <svg class="w-3.5 h-3.5 ui-svg-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5z"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Right-Aligned Editorial Text Block -->
                <div class="relative z-10 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 my-auto py-5">
                    <div :key="'hero-txt-' + currentHero.id" class="max-w-2xl text-white">
                        <div class="hero-stagger-1 flex items-center gap-3 mb-3">
                            <span class="w-8 h-[1.5px] bg-gov-goldLight/90"></span>
                            <span class="text-xs sm:text-[13px] font-bold text-gov-goldLight tracking-wide">{{ currentHero.eyebrow }}</span>
                        </div>
                        <h1 class="hero-stagger-2 text-[22px] sm:text-3xl lg:text-[36px] font-extrabold leading-[1.45] mb-3 drop-shadow-sm">
                            {{ currentHero.title }}
                        </h1>
                        <p v-if="currentHero.summary" class="hero-stagger-2 text-xs sm:text-sm text-white/85 leading-[1.8] mb-5 max-w-xl line-clamp-2">
                            {{ currentHero.summary }}
                        </p>
                        <div class="hero-stagger-3">
                            <button
                                type="button"
                                @click="store.openArticleById(currentHero.articleId)"
                                class="group inline-flex items-center justify-center gap-2.5 px-7 py-2.5 rounded-full border border-white/90 bg-white/10 hover:bg-white hover:text-gov-navy text-white text-xs sm:text-sm font-bold transition-all duration-300 backdrop-blur-sm"
                            >
                                <span>الذهاب إلى التفاصيل</span>
                                <UiIcon name="arrow-left" size-class="w-4 h-4 icon-arrow-slide" />
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Bottom Row: Thin Progress Line + Circular Prev/Next Controls -->
                <div class="relative z-20 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pb-9 sm:pb-12 flex items-center justify-between gap-6">
                    <div class="flex-1 max-w-md h-[1.5px] bg-white/30 overflow-hidden">
                        <div class="h-full bg-white transition-all duration-150" :style="{ width: slideProgress + '%' }"></div>
                    </div>
                    <div class="flex items-center gap-2.5 shrink-0">
                        <button type="button" @click="prevHero" class="w-9 h-9 rounded-full bg-white text-gov-navy hover:bg-gov-gold hover:text-gov-obsidian transition flex items-center justify-center shadow-md" aria-label="الشريحة السابقة">
                            <UiIcon name="chevron-right" size-class="w-4 h-4" />
                        </button>
                        <button type="button" @click="nextHero" class="w-9 h-9 rounded-full border border-white/75 text-white hover:bg-white hover:text-gov-navy transition flex items-center justify-center" aria-label="الشريحة التالية">
                            <UiIcon name="chevron-left" size-class="w-4 h-4" />
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Overlapping Solid Dark Horizontal Thumbnail Strip with Live Active Progress Bar -->
        <div class="relative z-30 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-4 sm:-mt-8 pb-2">
            <div class="bg-[#060911] shadow-2xl border border-white/10">
                <div class="flex md:grid md:grid-cols-4 overflow-x-auto no-scrollbar divide-x divide-x-reverse divide-white/10">
                    <button
                        v-for="(slide, idx) in store.heroSlides"
                        :key="slide.id"
                        type="button"
                        @click="selectSlide(idx)"
                        class="relative shrink-0 w-[72vw] sm:w-[44vw] md:w-auto py-3 px-3 sm:py-4 sm:px-5 text-start transition-all duration-300 flex items-center gap-3 group"
                        :class="activeSlide === idx ? 'bg-white/[0.07] text-white' : 'text-white/70 hover:text-white hover:bg-white/[0.04]'"
                    >
                        <div class="absolute top-0 inset-x-0 h-[2.5px] bg-white/10 overflow-hidden">
                            <div
                                v-if="activeSlide === idx"
                                class="h-full bg-gov-goldLight transition-all duration-150"
                                :style="{ width: slideProgress + '%' }"
                            ></div>
                        </div>
                        <div class="w-12 h-12 sm:w-14 sm:h-14 overflow-hidden shrink-0 bg-[#141821]">
                            <img
                                :src="slide.image"
                                :alt="slide.shortTitle"
                                class="w-full h-full object-cover editorial-grade transition-transform duration-500 group-hover:scale-110"
                                :class="activeSlide === idx ? 'opacity-100' : 'opacity-65 group-hover:opacity-100'"
                            />
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-[11px] sm:text-[13px] font-medium leading-snug line-clamp-2">{{ slide.shortTitle }}</div>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </section>
</template>
