<script setup>
import { ref, computed, onMounted } from 'vue';
import { portalApi } from '@/services/portalApi';
import PageBanner from '@/components/ui/PageBanner.vue';
import UiIcon from '@/components/ui/UiIcon.vue';

const issues = ref([]);
const search = ref('');
const loading = ref(true);

const filteredIssues = computed(() => {
    const q = search.value.trim().toLowerCase();
    if (!q) return issues.value;
    return issues.value.filter(
        (m) =>
            m.issueTitle.toLowerCase().includes(q) ||
            (m.issueNumber || '').toLowerCase().includes(q)
    );
});

onMounted(async () => {
    try {
        issues.value = await portalApi.fetchMagazines();
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <div>
        <PageBanner
            eyebrow="الإصدارات الصحفية"
            title="مجلة الشرطة الفلسطينية"
            subtitle="الأعداد الإلكترونية المعتمدة لمجلة الشرطة — متاحة للاستعراض المباشر والتحميل بصيغة PDF."
            :breadcrumbs="[{ label: 'مجلة الشرطة' }]"
        />

        <section class="py-12 sm:py-16 bg-[#F4F5F7]">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white border border-gov-border p-4 mb-8 shadow-sm">
                    <div class="relative max-w-lg mx-auto">
                        <input
                            v-model.trim="search"
                            type="text"
                            placeholder="ابحث في أعداد مجلة الشرطة..."
                            class="w-full ps-10 pe-4 py-2.5 border border-gov-border bg-gov-surface/50 focus:bg-white text-sm focus:outline-none focus:border-gov-navy"
                        />
                        <UiIcon name="search" size-class="w-4 h-4 text-gov-muted absolute start-3.5 top-1/2 -translate-y-1/2" />
                    </div>
                </div>

                <div v-if="loading" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div v-for="n in 2" :key="n" class="h-72 skeleton-shimmer"></div>
                </div>

                <div v-else-if="filteredIssues.length === 0" class="bg-white border border-gov-border p-12 text-center text-sm text-gov-muted">
                    لا توجد أعداد مطابقة لعبارة البحث.
                </div>

                <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div
                        v-for="issue in filteredIssues"
                        :key="issue.id"
                        class="bg-white border border-gov-border shadow-editorial overflow-hidden flex flex-col sm:flex-row"
                    >
                        <div class="sm:w-48 bg-gov-obsidian shrink-0">
                            <img :src="issue.coverImage" :alt="issue.issueTitle" class="w-full h-56 sm:h-full object-cover editorial-grade" />
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="px-2.5 py-0.5 bg-gov-goldPale border border-gov-gold/40 text-gov-navy text-[11px] font-bold">
                                        {{ issue.issueNumber || 'إصدار رسمي' }}
                                    </span>
                                    <span class="text-[11px] text-gov-muted">{{ issue.publishedDate }}</span>
                                </div>
                                <h2 class="text-lg font-bold text-gov-navy leading-snug mb-2">{{ issue.issueTitle }}</h2>
                                <p class="text-xs text-gov-muted leading-relaxed">
                                    إصدار إعلامي وتوعوي موثق يتضمن تقارير ميدانية وإحصاءات ودراسات شرطية متخصصة.
                                </p>
                            </div>
                            <div class="mt-5 pt-4 border-t border-gov-border flex flex-wrap gap-2.5">
                                <a
                                    :href="issue.pdfUrl"
                                    target="_blank"
                                    rel="noopener"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-gov-navy hover:bg-gov-gold text-white hover:text-gov-obsidian text-xs font-bold transition"
                                >
                                    <UiIcon name="document" size-class="w-3.5 h-3.5" />
                                    <span>عرض المجلة</span>
                                </a>
                                <a
                                    :href="issue.pdfUrl"
                                    download
                                    class="inline-flex items-center gap-1.5 px-4 py-2 border border-gov-navy text-gov-navy hover:bg-gov-navy hover:text-white text-xs font-bold transition"
                                >
                                    <span>تحميل PDF</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>
