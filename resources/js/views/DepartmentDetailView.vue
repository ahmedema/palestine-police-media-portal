<script setup>
import { ref, onMounted, watch } from 'vue';
import { useRoute } from 'vue-router';
import { portalApi } from '@/services/portalApi';
import { usePortalStore } from '@/stores/portalStore';
import { useClipboard } from '@/composables/useClipboard';
import PageBanner from '@/components/ui/PageBanner.vue';
import UiIcon from '@/components/ui/UiIcon.vue';

const route = useRoute();
const store = usePortalStore();
const { copyText } = useClipboard();

const department = ref(null);
const loading = ref(true);

const loadDepartment = async (id) => {
    loading.value = true;
    try {
        department.value = await portalApi.fetchDepartment(id);
        if (department.value?.name) {
            document.title = `${department.value.name} — المكتب الإعلامي للشرطة الفلسطينية`;
        }
    } catch {
        department.value = null;
    } finally {
        loading.value = false;
    }
};

const openPhoto = (img) => {
    store.activeLightboxItem = {
        id: `dept-img-${img.id}`,
        type: department.value?.name || 'الإدارات الشرطية',
        meta: 'صورة رسمية',
        title: department.value?.name || 'نشاط الإدارة',
        date: 'دليل الإدارات الشرطية',
        image: img.url,
    };
};

onMounted(() => loadDepartment(route.params.id));
watch(() => route.params.id, (newId) => {
    if (newId) loadDepartment(newId);
});
</script>

<template>
    <div>
        <PageBanner
            eyebrow="ملف الإدارة الشرطية"
            :title="department?.name || 'تفاصيل الإدارة'"
            :breadcrumbs="[{ label: 'الإدارات', to: '/departments' }, { label: department?.name || 'التفاصيل' }]"
        />

        <section class="py-12 sm:py-16 bg-[#F4F5F7]">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div v-if="loading" class="h-96 skeleton-shimmer"></div>

                <div v-else-if="!department" class="bg-white border border-gov-border p-12 text-center space-y-4">
                    <p class="text-sm text-gov-muted">لم يتم العثور على الإدارة المطلوبة.</p>
                    <router-link to="/departments" class="inline-block px-6 py-2.5 bg-gov-navy text-white text-xs font-bold">العودة إلى دليل الإدارات</router-link>
                </div>

                <div v-else class="space-y-8">
                    <div class="bg-white border border-gov-border shadow-editorial overflow-hidden grid grid-cols-1 lg:grid-cols-12">
                        <div class="lg:col-span-5 bg-gov-navy">
                            <img :src="department.coverImage" :alt="department.name" class="w-full h-full min-h-[260px] object-cover editorial-grade" />
                        </div>
                        <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-between space-y-6">
                            <div>
                                <div class="text-xs font-bold text-gov-gold mb-2">نبذة عن الإدارة</div>
                                <h2 class="text-2xl font-bold text-gov-navy mb-4">{{ department.name }}</h2>
                                <p class="text-sm text-gov-ink leading-[1.9]">{{ department.description }}</p>

                                <div class="mt-6 p-4 bg-[#FAF8F4] border-s-4 border-gov-gold">
                                    <div class="text-xs font-bold text-gov-navy mb-1">المهام والاختصاصات الرئيسية</div>
                                    <p class="text-xs sm:text-sm text-gov-muted leading-relaxed">{{ department.tasks }}</p>
                                </div>
                            </div>

                            <div v-if="department.contacts?.length" class="pt-5 border-t border-gov-border">
                                <div class="text-xs font-bold text-gov-navy mb-3">قنوات التواصل الرسمية</div>
                                <div class="flex flex-wrap gap-3">
                                    <button
                                        v-for="c in department.contacts"
                                        :key="c.id"
                                        type="button"
                                        @click="copyText(c.value, `تم نسخ ${c.label || c.type}: ${c.value}`)"
                                        class="inline-flex items-center gap-2.5 px-4 py-2.5 border text-xs font-bold transition"
                                        :class="c.type === 'phone' ? 'bg-emerald-950 text-white border-emerald-900 hover:bg-emerald-800' : 'bg-gov-navy text-white border-gov-navy hover:bg-gov-gold hover:text-gov-obsidian'"
                                    >
                                        <UiIcon :name="c.type === 'phone' ? 'phone' : 'mail'" size-class="w-4 h-4" />
                                        <span>{{ c.label ? c.label + ':' : '' }}</span>
                                        <span class="font-mono" dir="ltr">{{ c.value }}</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Department Gallery -->
                    <div v-if="department.images?.length" class="bg-white border border-gov-border p-6 sm:p-8 shadow-sm">
                        <h3 class="text-lg font-bold text-gov-navy mb-5">الأرشيف المصور للإدارة</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                            <button
                                v-for="img in department.images"
                                :key="img.id"
                                type="button"
                                @click="openPhoto(img)"
                                class="group overflow-hidden bg-gov-obsidian aspect-[16/11]"
                            >
                                <img :src="img.url" :alt="department.name" class="w-full h-full object-cover editorial-grade group-hover:scale-105 transition-transform duration-500" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>
