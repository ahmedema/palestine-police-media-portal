<script setup>
defineProps({
    visible: { type: Boolean, default: false },
});
</script>

<template>
    <Transition name="fade">
        <div
            v-if="visible"
            class="fixed inset-0 z-[100] bg-[#050E1D] text-white flex flex-col items-center justify-center p-6 select-none"
            role="status"
            aria-live="polite"
            aria-label="جاري تحميل البوابة الرسمية"
        >
            <div class="absolute inset-0 sovereign-watermark-dark pointer-events-none"></div>
            <div class="absolute w-80 h-80 rounded-full bg-[#B8964C]/10 blur-3xl pointer-events-none"></div>

            <div class="relative flex flex-col items-center text-center">
                <!-- Animated Gold Crest Ring + Police Emblem -->
                <div class="relative w-28 h-28 sm:w-32 sm:h-32 flex items-center justify-center mb-7">
                    <span class="loader-ring-outer absolute inset-0 rounded-full border-2 border-[#D8BC7A]/20 border-t-[#D8BC7A] border-r-[#B8964C]"></span>
                    <span class="loader-ring-inner absolute inset-2.5 rounded-full border border-[#D8BC7A]/35 border-b-[#E7CE92]"></span>
                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-white/95 shadow-[0_0_32px_rgba(216,188,122,0.28)] p-2 flex items-center justify-center loader-emblem-pulse">
                        <img
                            src="/images/portal/logo-police.png"
                            alt="شعار الشرطة الفلسطينية"
                            class="w-full h-full object-contain"
                        />
                    </div>
                </div>

                <div class="flex items-center gap-2.5 mb-2">
                    <span class="w-6 h-[1.5px] bg-[#D8BC7A]"></span>
                    <span class="text-[11px] font-bold tracking-wider text-[#D8BC7A]">البوابة الرسمية المعتمدة</span>
                    <span class="w-6 h-[1.5px] bg-[#D8BC7A]"></span>
                </div>

                <h2 class="text-lg sm:text-xl font-bold text-white tracking-tight mb-2">
                    المكتب الإعلامي للشرطة الفلسطينية
                </h2>
                <p class="text-xs text-white/70 mb-5">إدارة العلاقات العامة والإعلام — جاري التحميل...</p>

                <!-- Sleek Gold Progress Shimmer Bar -->
                <div class="w-48 h-[2px] bg-white/15 overflow-hidden rounded-full">
                    <div class="h-full w-1/2 bg-gradient-to-r from-[#A07D36] via-[#E7CE92] to-[#A07D36] loader-bar-slide"></div>
                </div>
            </div>
        </div>
    </Transition>
</template>
