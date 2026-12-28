<script setup>
import { usePortalStore } from '@/stores/portalStore';
import UiIcon from '@/components/ui/UiIcon.vue';

const store = usePortalStore();
</script>

<template>
    <section id="infocus" class="relative py-16 sm:py-20 bg-[#ECEEF2] overflow-hidden">
        <div class="absolute inset-0 sovereign-watermark pointer-events-none"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-12 items-start mb-10 sm:mb-12">
                <div class="lg:col-span-5">
                    <div class="text-xs sm:text-[13px] font-bold text-gov-gold mb-2">{{ store.t('inFocusEyebrow') }}</div>
                    <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-bold text-gov-navy leading-[1.42]">{{ store.t('inFocusHeading') }}</h2>
                    <div class="w-11 h-[2.5px] bg-gov-navy mt-4"></div>
                </div>
                <div class="lg:col-span-7">
                    <p class="text-sm sm:text-base font-semibold text-gov-ink leading-relaxed mb-3">
                        يقدم هذا القسم نظرة معمّقة حول أبرز الملفات والمبادرات التوعوية التي تنفذها الإدارات الشرطية المتخصصة.
                    </p>
                    <p class="text-xs sm:text-sm text-gov-muted leading-relaxed mb-6">
                        تعرّف على أبرز المحاور الوقائية لتعزيز الأمن المجتمعي، والوقاية من الجريمة الإلكترونية، ورفع مستوى السلامة المرورية بالتعاون مع المؤسسات الوطنية والتربوية.
                    </p>
                    <button
                        type="button"
                        @click="store.openSearch('تحت المجهر')"
                        class="group inline-flex items-center justify-center gap-2 px-7 py-2.5 rounded-full border border-gov-border bg-white hover:border-gov-navy hover:bg-gov-navy hover:text-white text-gov-navy text-xs sm:text-sm font-medium transition-all duration-300"
                    >
                        <span>قراءة المزيد</span>
                        <UiIcon name="arrow-left" size-class="w-4 h-4 icon-arrow-slide" />
                    </button>
                </div>
            </div>

            <div class="reveal reveal-delay-1 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                <div
                    v-for="topic in store.focusTopics"
                    :key="topic.id"
                    @click="store.selectedFocusTopic = topic"
                    class="group cursor-pointer relative min-h-[250px] sm:min-h-[360px] overflow-hidden bg-gov-obsidian flex flex-col justify-end card-zoom shadow-editorial"
                >
                    <img :src="topic.image" :alt="topic.title" class="absolute inset-0 w-full h-full object-cover editorial-grade" />
                    <div class="absolute inset-0 editorial-tint"></div>
                    <div class="absolute inset-0 editorial-scrim-card"></div>
                    <div class="relative z-10 p-4 sm:p-6">
                        <div class="w-7 h-[2px] bg-gov-goldLight mb-2.5 transition-all duration-300 group-hover:w-12"></div>
                        <div class="text-[10px] sm:text-[11px] font-bold text-gov-goldLight mb-1">{{ topic.department }}</div>
                        <h3 class="text-sm sm:text-lg font-bold text-white leading-snug mb-2.5">{{ topic.title }}</h3>
                        <span class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-medium text-white/85 group-hover:text-gov-goldLight transition">
                            <span>استعراض الملف</span>
                            <UiIcon name="arrow-left" size-class="w-3.5 h-3.5 icon-arrow-slide" />
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="editorial-divider-gold absolute bottom-0 inset-x-0"></div>
    </section>
</template>
