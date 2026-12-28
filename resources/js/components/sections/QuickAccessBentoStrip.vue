<script setup>
import { ref } from 'vue';
import { usePortalStore } from '@/stores/portalStore';
import UiIcon from '@/components/ui/UiIcon.vue';

const store = usePortalStore();
const verifyCode = ref('');
const verifyResult = ref(null);

const validRegistry = {
    'PP-2026-01': 'بيان رسمي موثّق — انطلاق الخطة الشاملة للشرطة المجتمعية (2026)',
    'PP-2026-02': 'بيان رسمي موثّق — حملة التوعية بمخاطر الجريمة الإلكترونية (2026)',
    'PP-2026-03': 'بيان رسمي موثّق — الإيجاز المروري الأسبوعي والسلامة على الطرق (2026)',
};

const checkStatement = () => {
    const key = verifyCode.value.trim().toUpperCase();
    if (!key) return;
    if (validRegistry[key]) {
        verifyResult.value = { ok: true, message: validRegistry[key] };
    } else {
        verifyResult.value = { ok: false, message: 'لم يُعثر على بيان بهذا الرمز في السجل الرسمي.' };
    }
};
</script>

<template>
    <section id="trust-bento" class="relative py-14 sm:py-16 bg-[#ECEEF2] overflow-hidden">
        <div class="absolute inset-0 sovereign-watermark pointer-events-none"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal mb-8">
                <div class="text-xs font-bold text-gov-gold mb-1">الوصول السريع والموثوقية</div>
                <h2 class="text-2xl sm:text-3xl font-bold text-gov-navy">خدمات الثقة والتحقق الفوري</h2>
            </div>

            <div class="reveal reveal-delay-1 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Card 1: Emergency 100 -->
                <div class="bg-[#071528] text-white p-6 flex flex-col justify-between shadow-editorial border border-gov-gold/30">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="w-10 h-10 rounded-full bg-gov-gold/15 border border-gov-gold/40 flex items-center justify-center text-gov-goldLight">
                                <UiIcon name="phone" size-class="w-5 h-5" />
                            </span>
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-emerald-300">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                متاح 24/7
                            </span>
                        </div>
                        <div class="text-xs text-white/70 mb-1">الرقم المجاني للطوارئ</div>
                        <div class="text-4xl font-bold font-mono text-gov-goldLight tracking-wider mb-2">100</div>
                        <p class="text-xs text-white/70 leading-relaxed">استجابة فورية في كافة محافظات الوطن على مدار الساعة.</p>
                    </div>
                    <button type="button" @click="store.showToast('رقم طوارئ الشرطة المجاني: 100')" class="group mt-5 inline-flex items-center gap-2 text-xs font-bold text-gov-goldLight hover:text-white transition">
                        <span>نسخ رقم الطوارئ</span>
                        <UiIcon name="arrow-left" size-class="w-3.5 h-3.5 icon-arrow-slide" />
                    </button>
                </div>

                <!-- Card 2: Interactive Official Statement Verification -->
                <div class="bg-white p-6 flex flex-col justify-between shadow-editorial border border-gov-border md:col-span-2 lg:col-span-1">
                    <div>
                        <div class="w-10 h-10 rounded-full bg-gov-goldPale border border-gov-gold/30 flex items-center justify-center text-gov-navy mb-4">
                            <UiIcon name="shield" size-class="w-5 h-5" />
                        </div>
                        <div class="text-sm font-bold text-gov-navy mb-1">التحقق من صحة بيان رسمي</div>
                        <p class="text-xs text-gov-muted mb-3">أدخل الرمز المرجعي للبيان للتأكد من صدوره رسمياً.</p>
                        <div class="flex gap-1.5">
                            <input
                                v-model="verifyCode"
                                type="text"
                                dir="ltr"
                                placeholder="PP-2026-01"
                                class="flex-1 min-w-0 px-3 py-2 border border-gov-border text-xs font-mono focus:outline-none focus:border-gov-navy"
                            />
                            <button type="button" @click="checkStatement" class="px-3.5 py-2 bg-gov-navy hover:bg-gov-gold text-white hover:text-gov-obsidian text-xs font-bold transition shrink-0">تحقق</button>
                        </div>
                        <div v-if="verifyResult" class="mt-2.5 p-2 text-[11px] font-semibold" :class="verifyResult.ok ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200'">
                            {{ verifyResult.message }}
                        </div>
                    </div>
                    <button type="button" @click="verifyCode = 'PP-2026-01'; checkStatement()" class="mt-3 text-[11px] text-gov-gold hover:text-gov-navy font-semibold text-start transition">
                        جرّب الرمز: PP-2026-01
                    </button>
                </div>

                <!-- Card 3: Spokesperson Direct Contact -->
                <div class="bg-white p-6 flex flex-col justify-between shadow-editorial border border-gov-border">
                    <div>
                        <div class="w-10 h-10 rounded-full bg-gov-surface border border-gov-border flex items-center justify-center text-gov-navy mb-4">
                            <UiIcon name="mail" size-class="w-5 h-5" />
                        </div>
                        <div class="text-sm font-bold text-gov-navy mb-1">مكتب المتحدث الرسمي</div>
                        <p class="text-xs text-gov-muted leading-relaxed mb-3">للاستفسارات الصحفية العاجلة وتنسيق المقابلات التلفزيونية والإذاعية.</p>
                        <div class="text-xs font-mono font-bold text-gov-navy bg-gov-surface px-3 py-1.5 border border-gov-border inline-block">info@police.sec.ps</div>
                    </div>
                    <button type="button" @click="store.scrollToSection('services')" class="group mt-5 inline-flex items-center gap-2 text-xs font-bold text-gov-navy hover:text-gov-gold transition">
                        <span>فتح نموذج الصحفيين</span>
                        <UiIcon name="arrow-left" size-class="w-3.5 h-3.5 icon-arrow-slide" />
                    </button>
                </div>

                <!-- Card 4: Official Brand Logo & Press Kit -->
                <div class="bg-white p-6 flex flex-col justify-between shadow-editorial border border-gov-border">
                    <div>
                        <div class="w-10 h-10 rounded-full bg-gov-surface border border-gov-border flex items-center justify-center text-gov-navy mb-4">
                            <UiIcon name="document" size-class="w-5 h-5" />
                        </div>
                        <div class="text-sm font-bold text-gov-navy mb-1">حزمة الهوية والشعار الرسمي</div>
                        <p class="text-xs text-gov-muted leading-relaxed">الشعار الرسمي بدقة عالية (SVG / PNG) ودليل الاستخدام الإعلامي المعتمد.</p>
                    </div>
                    <button type="button" @click="store.showToast('تم بدء تحميل حزمة الهوية الرسمية للشرطة الفلسطينية (Press_Brand_Kit.zip)')" class="group mt-5 inline-flex items-center gap-2 px-4 py-2 rounded-full border border-gov-navy text-gov-navy hover:bg-gov-navy hover:text-white text-xs font-bold transition w-fit">
                        <span>تحميل الشعار الرسمي</span>
                        <UiIcon name="arrow-left" size-class="w-3.5 h-3.5 icon-arrow-slide" />
                    </button>
                </div>
            </div>
        </div>
        <div class="editorial-divider-gold absolute bottom-0 inset-x-0"></div>
    </section>
</template>
