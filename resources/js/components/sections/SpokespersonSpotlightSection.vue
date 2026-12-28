<script setup>
import { usePortalStore } from '@/stores/portalStore';
import UiIcon from '@/components/ui/UiIcon.vue';

const store = usePortalStore();
</script>

<template>
    <section id="spokesperson" class="relative py-16 sm:py-24 bg-[#F4F5F7] overflow-hidden">
        <div class="absolute inset-0 sovereign-watermark pointer-events-none"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
                <div class="lg:col-span-5">
                    <div class="relative bg-[#ECEEF2] overflow-hidden shadow-editorial group">
                        <div class="aspect-[4/3.6] overflow-hidden">
                            <img
                                :src="store.spokespersonImage"
                                alt="المتحدث الرسمي باسم الشرطة الفلسطينية"
                                class="w-full h-full object-cover object-center editorial-grade group-hover:scale-105"
                            />
                            <div class="absolute inset-0 editorial-tint"></div>
                            <div class="absolute inset-0 bg-gradient-to-t from-gov-obsidian/65 via-transparent to-transparent"></div>
                        </div>
                        <div class="absolute bottom-0 inset-x-0 p-5 sm:p-6 text-white">
                            <div class="w-8 h-[2px] bg-gov-goldLight mb-2"></div>
                            <div class="text-xs text-gov-goldLight font-semibold">المنصة الرسمية المعتمدة</div>
                            <div class="text-sm sm:text-base font-bold mt-0.5">إدارة العلاقات العامة والإعلام</div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="flex items-center gap-2.5 mb-3">
                        <span class="w-7 h-[2px] bg-gov-gold"></span>
                        <span class="text-xs sm:text-[13px] font-bold text-gov-gold">كلمة المكتب الإعلامي</span>
                    </div>
                    <h2 class="text-xl sm:text-2xl lg:text-[32px] font-bold text-gov-navy leading-[1.45] mb-5">
                        المتحدث الرسمي ومنظومة الاتصال المؤسسي في الشرطة الفلسطينية
                    </h2>
                    <p class="text-sm sm:text-base text-gov-ink leading-[1.95] font-medium mb-4">
                        يعمل المكتب الإعلامي للشرطة الفلسطينية كجسر موثوق بين المؤسسة الشرطية والمواطن ووسائل الإعلام، لتقديم الحقائق الأمنية بمهنية وشفافية عالية تواكب التحول الرقمي وتعزز سيادة القانون.
                    </p>
                    <p class="text-xs sm:text-sm text-gov-muted leading-[1.9] mb-8">
                        نلتزم بإصدار البيانات الصحفية الدقيقة، وتنظيم الإيجازات الدورية، وإتاحة المواد الإعلامية المعتمدة للصحفيين والمؤسسات المحلية والدولية على مدار الساعة عبر القنوات الرسمية.
                    </p>
                    <div class="flex flex-wrap items-center gap-3.5">
                        <button
                            type="button"
                            @click="store.openInstitutionTab('vision')"
                            class="group inline-flex items-center justify-center gap-2 px-7 py-2.5 rounded-full border border-gov-border bg-white hover:border-gov-navy hover:bg-gov-navy hover:text-white text-gov-navy text-xs sm:text-sm font-medium transition-all duration-300"
                        >
                            <span>الرؤية والمهام كاملة</span>
                            <UiIcon name="arrow-left" size-class="w-4 h-4 icon-arrow-slide" />
                        </button>
                        <button
                            type="button"
                            @click="store.scrollToSection('services')"
                            class="group inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-full bg-gov-navy hover:bg-gov-gold text-white hover:text-gov-obsidian text-xs sm:text-sm font-medium transition-all duration-300"
                        >
                            <span>طلب تصريح صحفي</span>
                            <UiIcon name="arrow-left" size-class="w-4 h-4 icon-arrow-slide" />
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="editorial-divider-gold absolute bottom-0 inset-x-0"></div>
    </section>
</template>
