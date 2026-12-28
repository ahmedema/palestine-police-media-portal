<script setup>
import { ref, computed, onMounted } from 'vue';
import { portalApi } from '@/services/portalApi';
import PageBanner from '@/components/ui/PageBanner.vue';
import UiIcon from '@/components/ui/UiIcon.vue';

const departments = ref([]);
const search = ref('');
const loading = ref(true);

const filteredDepartments = computed(() => {
    const q = search.value.trim().toLowerCase();
    if (!q) return departments.value;
    return departments.value.filter(
        (d) => d.name.toLowerCase().includes(q) || d.description.toLowerCase().includes(q)
    );
});

onMounted(async () => {
    try {
        departments.value = await portalApi.fetchDepartments();
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <div>
        <PageBanner
            eyebrow="الهيكل التنظيمي"
            title="الإدارات الشرطية المتخصصة"
            subtitle="تعرّف على الإدارات المركزية للشرطة الفلسطينية ومهامها التخصصية وقنوات التواصل المباشرة معها."
            :breadcrumbs="[{ label: 'الإدارات' }]"
        />

        <section class="py-12 sm:py-16 bg-[#F4F5F7]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white border border-gov-border p-4 mb-8 shadow-sm">
                    <div class="relative max-w-lg mx-auto">
                        <input
                            v-model.trim="search"
                            type="text"
                            placeholder="ابحث في الإدارات الشرطية..."
                            class="w-full ps-10 pe-4 py-2.5 border border-gov-border bg-gov-surface/50 focus:bg-white text-sm focus:outline-none focus:border-gov-navy"
                        />
                        <UiIcon name="search" size-class="w-4 h-4 text-gov-muted absolute start-3.5 top-1/2 -translate-y-1/2" />
                    </div>
                </div>

                <div v-if="loading" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div v-for="n in 4" :key="n" class="h-80 skeleton-shimmer"></div>
                </div>

                <div v-else-if="filteredDepartments.length === 0" class="bg-white border border-gov-border p-12 text-center text-sm text-gov-muted">
                    لا توجد إدارات مطابقة لعبارة البحث.
                </div>

                <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <router-link
                        v-for="dept in filteredDepartments"
                        :key="dept.id"
                        :to="{ name: 'department-detail', params: { id: dept.id } }"
                        class="group bg-white border border-gov-border hover:border-gov-gold shadow-editorial bento-card-lift overflow-hidden flex flex-col"
                    >
                        <div class="aspect-[16/10] overflow-hidden bg-gov-navy relative">
                            <img :src="dept.coverImage" :alt="dept.name" class="w-full h-full object-cover editorial-grade group-hover:scale-105 transition-transform duration-500" />
                            <div class="absolute inset-0 bg-gradient-to-t from-gov-obsidian/60 via-transparent to-transparent"></div>
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <h2 class="text-lg font-bold text-gov-navy group-hover:text-gov-gold transition mb-2">{{ dept.name }}</h2>
                                <p class="text-xs text-gov-muted leading-relaxed line-clamp-3">{{ dept.description }}</p>
                            </div>
                            <div class="mt-5 pt-4 border-t border-gov-border flex items-center justify-between text-xs font-bold text-gov-navy">
                                <span>عرض المهام وقنوات التواصل</span>
                                <UiIcon name="arrow-left" size-class="w-4 h-4 text-gov-gold icon-arrow-slide" />
                            </div>
                        </div>
                    </router-link>
                </div>
            </div>
        </section>
    </div>
</template>
