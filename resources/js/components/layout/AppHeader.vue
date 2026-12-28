<script setup>
import { ref, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { usePortalStore } from '@/stores/portalStore';
import UiIcon from '@/components/ui/UiIcon.vue';

const props = defineProps({
    isScrolled: { type: Boolean, default: false },
    scrollProgress: { type: Number, default: 0 },
});

const store = usePortalStore();
const route = useRoute();
const router = useRouter();
const mobileDrawerOpen = ref(false);

const navItems = [
    { type: 'route', to: '/', name: 'home', label: 'الرئيسية' },
    { type: 'route', to: '/news', name: 'news', label: 'الأخبار' },
    { type: 'route', to: '/departments', name: 'departments', label: 'الإدارات' },
    { type: 'route', to: '/albums', name: 'albums', label: 'الألبومات' },
    { type: 'route', to: '/magazine', name: 'magazine', label: 'مجلة الشرطة' },
    { type: 'section', id: 'infocus', label: 'تحت المجهر' },
    { type: 'section', id: 'services', label: 'خدمات الصحفيين' },
];

const isItemActive = (item) => {
    if (item.type !== 'route') return false;
    if (item.name === 'home') return route.name === 'home';
    if (item.name === 'news') return route.name === 'news' || route.name === 'news-detail';
    if (item.name === 'departments') return route.name === 'departments' || route.name === 'department-detail';
    if (item.name === 'albums') return route.name === 'albums' || route.name === 'album-detail';
    return route.name === item.name;
};

const handleNav = (item) => {
    mobileDrawerOpen.value = false;
    if (item.type === 'route') {
        router.push(item.to);
    } else {
        store.scrollToSection(item.id);
    }
};

const activePercent = computed(() => props.scrollProgress || 0);
</script>

<template>
    <header
        class="navbar-pure-white sticky top-0 z-40"
        :class="{ 'is-scrolled': isScrolled }"
    >
        <!-- Refined 2.5px Antique Brass Sovereign Top Hairline -->
        <div class="h-[3px] w-full bg-gradient-to-l from-[#0A192F] via-[#A07D36] to-[#0A192F]"></div>
        <div class="scroll-progress-bar" :style="{ width: activePercent + '%' }"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 lg:h-[76px] flex items-center justify-between gap-4">
            <!-- Official Police Emblem & Clean Editorial Lockup -->
            <router-link to="/" class="group flex items-center gap-3 shrink-0">
                <div class="shrink-0 transition-transform duration-300 group-hover:scale-105">
                    <img src="/images/portal/logo-police.png" alt="شعار الشرطة الفلسطينية" class="w-10 h-10 lg:w-11 lg:h-11 object-contain" />
                </div>
                <div class="leading-snug border-s-2 border-[#CBBFA8] ps-3">
                    <div class="text-[14.5px] sm:text-[16px] font-extrabold text-[#050E1D]">
                        المكتب الإعلامي للشرطة الفلسطينية
                    </div>
                    <div class="text-[12px] font-bold text-[#8A661F] mt-0.5">
                        إدارة العلاقات العامة والإعلام
                    </div>
                </div>
            </router-link>

            <!-- Crisp High-Contrast Navigation Links -->
            <nav class="hidden lg:flex items-center gap-1 xl:gap-2" aria-label="التنقل الرئيسي">
                <template v-for="item in navItems" :key="item.label">
                    <router-link
                        v-if="item.type === 'route'"
                        :to="item.to"
                        @click="mobileDrawerOpen = false"
                        class="nav-link-sovereign px-3 xl:px-3.5 py-2 text-[14.5px] font-bold text-[#0A192F] hover:text-[#8A661F] transition-colors whitespace-nowrap leading-normal"
                        :class="{ 'is-active': isItemActive(item) }"
                    >
                        {{ item.label }}
                    </router-link>
                    <button
                        v-else
                        type="button"
                        @click="handleNav(item)"
                        class="nav-link-sovereign px-3 xl:px-3.5 py-2 text-[14.5px] font-bold text-[#0A192F] hover:text-[#8A661F] transition-colors whitespace-nowrap leading-normal"
                    >
                        {{ item.label }}
                    </button>
                </template>
            </nav>

            <!-- Architectural Sharp Action Controls -->
            <div class="flex items-center gap-2.5 shrink-0">
                <button
                    type="button"
                    @click="store.showToast('رقم الطوارئ المجاني للشرطة الفلسطينية: 100 (متاح 24/7)')"
                    class="hidden xl:inline-flex items-center gap-2 px-3.5 py-2 bg-[#FAF8F4] border border-[#C9BFA9] hover:border-[#8C6B28] text-[#050E1D] text-xs font-bold transition-colors"
                >
                    <span class="w-2 h-2 rounded-full bg-[#B91C1C]"></span>
                    <span class="text-[11.5px] font-semibold text-[#1E293B]">طوارئ</span>
                    <span class="font-mono tracking-wider text-[#050E1D] font-bold">100</span>
                </button>

                <button
                    type="button"
                    @click="store.openSearch('بحث شامل')"
                    class="arch-btn-navy inline-flex items-center gap-2 px-4 py-2 text-xs font-bold"
                    aria-label="بحث شامل"
                >
                    <UiIcon name="search" size-class="w-3.5 h-3.5" />
                    <span class="hidden sm:inline">بحث</span>
                </button>

                <button
                    type="button"
                    @click="mobileDrawerOpen = true"
                    class="lg:hidden arch-btn-outline w-9 h-9 flex items-center justify-center"
                    aria-label="فتح القائمة"
                >
                    <svg class="w-4 h-4 ui-svg-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M4 7h16M4 12h16M4 17h12" />
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Full-Screen Architectural Mobile Drawer -->
    <Transition name="fade">
        <div v-if="mobileDrawerOpen" class="fixed inset-0 z-50 bg-[#050E1D] text-white sovereign-watermark-dark flex flex-col justify-between p-6 overflow-y-auto">
            <div class="flex items-center justify-between border-b border-white/15 pb-4">
                <div class="flex items-center gap-2.5">
                    <img src="/images/portal/logo-white-police.png" alt="شعار الشرطة الفلسطينية" class="w-9 h-9 object-contain" />
                    <div class="text-sm font-bold">المكتب الإعلامي للشرطة</div>
                </div>
                <button type="button" @click="mobileDrawerOpen = false" class="w-9 h-9 border border-white/25 flex items-center justify-center text-white hover:bg-white hover:text-[#0A192F] transition" aria-label="إغلاق">✕</button>
            </div>
            <nav class="my-6 flex flex-col">
                <template v-for="item in navItems" :key="'mob-' + item.label">
                    <router-link
                        v-if="item.type === 'route'"
                        :to="item.to"
                        @click="mobileDrawerOpen = false"
                        class="group flex items-center justify-between py-3.5 px-2 border-b border-white/10 text-base font-bold text-white hover:text-[#D4B46A] transition text-start"
                    >
                        <span>{{ item.label }}</span>
                        <UiIcon name="arrow-left" size-class="w-5 h-5 text-[#D4B46A] icon-arrow-slide" />
                    </router-link>
                    <button
                        v-else
                        type="button"
                        @click="handleNav(item)"
                        class="group flex items-center justify-between py-3.5 px-2 border-b border-white/10 text-base font-bold text-white hover:text-[#D4B46A] transition text-start"
                    >
                        <span>{{ item.label }}</span>
                        <UiIcon name="arrow-left" size-class="w-5 h-5 text-[#D4B46A] icon-arrow-slide" />
                    </button>
                </template>
            </nav>
            <div class="space-y-3 pt-4 border-t border-white/15">
                <div class="flex items-center justify-between text-xs text-white/80 px-1">
                    <span>البريد الرسمي:</span>
                    <span class="font-mono text-white" dir="ltr">info@police.sec.ps</span>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <button type="button" @click="store.showToast('طوارئ الشرطة المجانية: 100'); mobileDrawerOpen = false" class="py-3 px-4 bg-[#A07D36] text-white font-bold text-xs flex items-center justify-center gap-2">
                        <UiIcon name="phone" size-class="w-4 h-4" />
                        <span>طوارئ 100</span>
                    </button>
                    <button type="button" @click="mobileDrawerOpen = false; store.openSearch('بحث شامل')" class="py-3 px-4 bg-white/10 border border-white/20 text-white font-semibold text-xs flex items-center justify-center gap-2">
                        <UiIcon name="search" size-class="w-4 h-4" />
                        <span>بحث شامل</span>
                    </button>
                </div>
            </div>
        </div>
    </Transition>

    <!-- Grounded Architectural Mobile Bottom Utility Bar -->
    <div class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white border-t border-[#CBD5E1] shadow-[0_-6px_24px_rgba(10,25,47,0.12)]">
        <div class="grid grid-cols-3 divide-x divide-x-reverse divide-[#CBD5E1] text-xs font-bold">
            <button type="button" @click="store.showToast('رقم الطوارئ المجاني للشرطة الفلسطينية: 100')" class="py-3 flex items-center justify-center gap-1.5 bg-[#050E1D] text-[#E7CE92] font-bold">
                <span class="w-1.5 h-1.5 bg-[#DC2626]"></span>
                <span>طوارئ 100</span>
            </button>
            <button type="button" @click="store.openSearch('بحث شامل')" class="py-3 flex items-center justify-center gap-1.5 text-[#050E1D] hover:bg-[#FAF8F4]">
                <UiIcon name="search" size-class="w-3.5 h-3.5 text-[#8C6B28]" />
                <span>بحث سريع</span>
            </button>
            <button type="button" @click="mobileDrawerOpen = true" class="py-3 flex items-center justify-center gap-1.5 text-[#050E1D] hover:bg-[#FAF8F4]">
                <svg class="w-3.5 h-3.5 ui-svg-icon text-[#8C6B28]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h12" /></svg>
                <span>القائمة</span>
            </button>
        </div>
    </div>
</template>
