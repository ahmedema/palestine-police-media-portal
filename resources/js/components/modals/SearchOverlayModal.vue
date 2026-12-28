<script setup>
import { ref, watch, nextTick } from 'vue';
import { usePortalStore } from '@/stores/portalStore';

const store = usePortalStore();
const inputRef = ref(null);
const scopes = ['بحث شامل', 'أهم الأخبار', 'الإدارات', 'الألبومات', 'مجلة الشرطة', 'تحت المجهر', 'معرض الوسائط'];

watch(
    () => store.searchOpen,
    async (open) => {
        if (open) {
            await nextTick();
            inputRef.value?.focus();
        }
    }
);
</script>

<template>
    <transition name="fade">
        <div v-if="store.searchOpen" class="fixed inset-0 z-50 bg-gov-obsidian/95 backdrop-blur-md overflow-y-auto">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 py-10">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-[2px] bg-gov-goldLight"></span>
                        <span class="text-sm font-bold text-gov-goldLight">{{ store.t('searchHeading') }}</span>
                    </div>
                    <button type="button" @click="store.searchOpen = false" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-md bg-white/10 hover:bg-white/20 text-white text-xs font-semibold transition">
                        <span>إغلاق</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <div class="relative mb-6">
                    <input
                        ref="inputRef"
                        v-model.trim="store.searchQuery"
                        type="text"
                        placeholder="ابحث في الأخبار، الإدارات، الألبومات، مجلة الشرطة، والملفات التوعوية..."
                        class="w-full bg-white/[0.08] border border-white/20 focus:border-gov-goldLight rounded-lg px-5 py-4 text-white placeholder-white/45 text-base focus:outline-none"
                    />
                </div>

                <div class="flex flex-wrap gap-2 mb-8">
                    <button
                        v-for="scope in scopes"
                        :key="scope"
                        type="button"
                        @click="store.searchScope = scope"
                        class="px-4 py-1.5 rounded-md text-xs font-semibold transition border"
                        :class="store.searchScope === scope ? 'bg-gov-gold text-gov-obsidian border-gov-gold' : 'bg-white/5 text-white/75 border-white/15 hover:bg-white/10'"
                    >
                        {{ scope }}
                    </button>
                </div>

                <div class="space-y-3">
                    <div v-if="store.searchResults.length === 0" class="text-center py-12 text-white/60 text-sm">
                        لا توجد نتائج مطابقة لعبارة البحث الحالية. جرب كلمات مثل: «التدريب»، «المجلة»، «المرور»، أو «ألبوم».
                    </div>
                    <button
                        v-for="res in store.searchResults"
                        :key="res.uid"
                        type="button"
                        @click="store.openSearchResult(res)"
                        class="w-full text-start p-4 rounded-lg bg-white/[0.05] hover:bg-white/10 border border-white/10 transition flex items-center justify-between gap-4"
                    >
                        <div>
                            <div class="text-[11px] font-bold text-gov-goldLight mb-1">{{ res.scope }} • {{ res.date }}</div>
                            <div class="text-sm sm:text-base font-bold text-white">{{ res.title }}</div>
                            <div class="text-xs text-white/65 mt-1 line-clamp-1">{{ res.snippet }}</div>
                        </div>
                        <svg class="w-4 h-4 text-gov-goldLight shrink-0 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                    </button>
                </div>
            </div>
        </div>
    </transition>
</template>
