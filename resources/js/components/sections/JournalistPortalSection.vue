<script setup>
import { ref } from 'vue';
import { usePortalStore } from '@/stores/portalStore';
import { portalApi } from '@/services/portalApi';

const store = usePortalStore();
const isSubmitting = ref(false);
const submittedTicket = ref('');
const errors = ref({});

const form = ref({
    name: '',
    organization: '',
    email: '',
    requestType: 'تصريح صحفي',
    message: '',
});

const submitForm = async () => {
    errors.value = {};
    isSubmitting.value = true;
    try {
        const result = await portalApi.submitPressInquiry(form.value);
        submittedTicket.value = result.reference_code;
        store.showToast(`تم إرسال الطلب الإعلامي بنجاح برقم مرجعي: ${submittedTicket.value}`);
    } catch (err) {
        if (err.response?.status === 422 && err.response?.data?.errors) {
            errors.value = err.response.data.errors;
        } else {
            store.showToast('حدث خطأ أثناء إرسال الطلب، يرجى المحاولة لاحقاً');
        }
    } finally {
        isSubmitting.value = false;
    }
};

const resetForm = () => {
    submittedTicket.value = '';
    errors.value = {};
    form.value = { name: '', organization: '', email: '', requestType: 'تصريح صحفي', message: '' };
};
</script>

<template>
    <section id="services" class="py-20 bg-gov-surface border-t border-gov-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal bg-white rounded-xl border border-gov-border shadow-editorial overflow-hidden grid grid-cols-1 lg:grid-cols-12">
                <div class="lg:col-span-5 bg-gradient-to-br from-gov-navy to-gov-obsidian text-white p-6 sm:p-10 flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute inset-0 gov-lattice"></div>
                    <div class="relative z-10">
                        <div class="flex items-center gap-2.5 mb-3">
                            <span class="w-7 h-[2px] bg-gov-goldLight"></span>
                            <span class="text-xs font-bold tracking-wider text-gov-goldLight uppercase">{{ store.t('servicesEyebrow') }}</span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-bold leading-snug mb-4">{{ store.t('servicesHeading') }}</h2>
                        <p class="text-sm text-white/75 leading-relaxed mb-8">
                            قنوات تواصل مباشرة للصحفيين والمؤسسات الإعلامية لطلب التصريحات الرسمية، وتنسيق التغطيات الميدانية، والحصول على المواد الإعلامية المعتمدة.
                        </p>

                        <div class="space-y-4">
                            <div class="p-4 rounded-lg bg-white/[0.06] border border-white/10 flex items-center gap-3.5">
                                <div class="w-10 h-10 rounded-lg bg-gov-gold/20 text-gov-goldLight flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                                </div>
                                <div>
                                    <div class="text-[11px] text-white/60">{{ store.t('emergencyLabel') }}</div>
                                    <div class="text-lg font-bold text-white">100 <span class="text-xs font-normal text-white/65">(مجاني في كافة المحافظات)</span></div>
                                </div>
                            </div>

                            <div class="p-4 rounded-lg bg-white/[0.06] border border-white/10 flex items-center gap-3.5">
                                <div class="w-10 h-10 rounded-lg bg-gov-gold/20 text-gov-goldLight flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                </div>
                                <div>
                                    <div class="text-[11px] text-white/60">البريد الإلكتروني الرسمي</div>
                                    <div class="text-sm font-bold text-white">info@police.sec.ps</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="relative z-10 mt-8 pt-6 border-t border-white/10 text-xs text-white/55">
                        إدارة العلاقات العامة والإعلام — الشرطة الفلسطينية
                    </div>
                </div>

                <div class="lg:col-span-7 p-6 sm:p-10">
                    <div v-if="submittedTicket" class="text-center py-10">
                        <div class="w-16 h-16 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center mx-auto mb-5">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        </div>
                        <h3 class="text-xl font-bold text-gov-navy mb-2">تم استلام طلبكم الإعلامي بنجاح</h3>
                        <p class="text-sm text-gov-muted mb-6 max-w-md mx-auto">سيتواصل فريق إدارة العلاقات العامة والإعلام معكم عبر البريد الإلكتروني المسجل في أقرب وقت.</p>
                        <div class="inline-flex items-center gap-2.5 px-5 py-2.5 rounded-lg bg-gov-surface border border-gov-border text-sm font-bold text-gov-navy mb-7">
                            <span>رقم المرجع الرسمي:</span>
                            <span class="text-gov-gold font-mono">{{ submittedTicket }}</span>
                        </div>
                        <div>
                            <button type="button" @click="resetForm" class="px-6 py-2.5 rounded-md bg-gov-navy text-white text-sm font-semibold hover:bg-gov-slate transition">تقديم طلب جديد</button>
                        </div>
                    </div>

                    <form v-else @submit.prevent="submitForm" class="space-y-5">
                        <div>
                            <h3 class="text-xl font-bold text-gov-navy mb-1">نموذج الاستفسارات والاعتماد الصحفي</h3>
                            <p class="text-xs text-gov-muted">يرجى تعبئة البيانات أدناه لتوجيه الطلب إلى القسم المختص في المكتب الإعلامي.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gov-navy mb-1.5">الاسم الكامل *</label>
                                <input v-model.trim="form.name" type="text" required placeholder="مثال: أحمد خليل" class="w-full px-3.5 py-2.5 rounded-md border border-gov-border bg-gov-surface/40 focus:bg-white text-sm focus:outline-none focus:border-gov-navy focus:ring-2 focus:ring-gov-navy/10 transition" />
                                <p v-if="errors.name" class="text-xs text-gov-alert mt-1">{{ errors.name[0] }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gov-navy mb-1.5">المؤسسة الإعلامية / الجهة *</label>
                                <input v-model.trim="form.organization" type="text" required placeholder="اسم الوكالة أو الصحيفة" class="w-full px-3.5 py-2.5 rounded-md border border-gov-border bg-gov-surface/40 focus:bg-white text-sm focus:outline-none focus:border-gov-navy focus:ring-2 focus:ring-gov-navy/10 transition" />
                                <p v-if="errors.organization" class="text-xs text-gov-alert mt-1">{{ errors.organization[0] }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gov-navy mb-1.5">البريد الإلكتروني *</label>
                                <input v-model.trim="form.email" type="email" required placeholder="name@agency.ps" class="w-full px-3.5 py-2.5 rounded-md border border-gov-border bg-gov-surface/40 focus:bg-white text-sm focus:outline-none focus:border-gov-navy focus:ring-2 focus:ring-gov-navy/10 transition" />
                                <p v-if="errors.email" class="text-xs text-gov-alert mt-1">{{ errors.email[0] }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gov-navy mb-1.5">نوع الطلب</label>
                                <select v-model="form.requestType" class="w-full px-3.5 py-2.5 rounded-md border border-gov-border bg-gov-surface/40 focus:bg-white text-sm focus:outline-none focus:border-gov-navy transition">
                                    <option value="تصريح صحفي">طلب تصريح صحفي رسمي</option>
                                    <option value="مقابلة إعلامية">تنسيق مقابلة مع المتحدث الرسمي</option>
                                    <option value="تغطية ميدانية">تصريح تغطية فعالية شرطية</option>
                                    <option value="مواد عالية الدقة">طلب صور وفيديوهات عالية الدقة</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gov-navy mb-1.5">تفاصيل الطلب *</label>
                            <textarea v-model.trim="form.message" rows="3" required placeholder="اكتب ملخص الاستفسار أو تفاصيل التغطية المطلوبة..." class="w-full px-3.5 py-2.5 rounded-md border border-gov-border bg-gov-surface/40 focus:bg-white text-sm focus:outline-none focus:border-gov-navy focus:ring-2 focus:ring-gov-navy/10 transition"></textarea>
                            <p v-if="errors.message" class="text-xs text-gov-alert mt-1">{{ errors.message[0] }}</p>
                        </div>

                        <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <span class="text-[11px] text-gov-muted">تخضع كافة الطلبات لسياسة الخصوصية والنشر الرسمية.</span>
                            <button type="submit" :disabled="isSubmitting" class="px-7 py-3 rounded-md bg-gov-navy hover:bg-gov-gold hover:text-gov-obsidian text-white text-sm font-bold transition shadow-sm disabled:opacity-60">
                                {{ isSubmitting ? 'جاري الإرسال...' : 'إرسال الطلب' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</template>
