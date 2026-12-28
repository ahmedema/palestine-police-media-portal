<script setup>
import { usePortalStore } from '@/stores/portalStore';

const store = usePortalStore();
</script>

<template>
    <section id="institution" class="py-20 bg-gradient-to-br from-gov-obsidian via-gov-navy to-gov-deep text-white relative overflow-hidden">
        <div class="absolute inset-0 gov-lattice"></div>
        <div class="absolute -top-24 -end-24 w-96 h-96 rounded-full bg-gov-gold/10 blur-3xl pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7">
                    <div class="flex items-center gap-2.5 mb-3">
                        <span class="w-7 h-[2px] bg-gov-goldLight"></span>
                        <span class="text-xs font-bold tracking-wider text-gov-goldLight uppercase">{{ store.t('institutionEyebrow') }}</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold leading-snug mb-7">{{ store.t('institutionHeading') }}</h2>

                    <div class="flex flex-wrap gap-6 mb-8 border-b border-white/15">
                        <button type="button" @click="store.activeInstitutionTab = 'vision'" :class="store.activeInstitutionTab === 'vision' ? 'text-gov-goldLight border-gov-goldLight font-bold' : 'text-white/65 border-transparent hover:text-white'" class="pb-3.5 text-sm border-b-2 transition -mb-px">{{ store.t('tabVision') }}</button>
                        <button type="button" @click="store.activeInstitutionTab = 'values'" :class="store.activeInstitutionTab === 'values' ? 'text-gov-goldLight border-gov-goldLight font-bold' : 'text-white/65 border-transparent hover:text-white'" class="pb-3.5 text-sm border-b-2 transition -mb-px">{{ store.t('tabValues') }}</button>
                        <button type="button" @click="store.activeInstitutionTab = 'duties'" :class="store.activeInstitutionTab === 'duties' ? 'text-gov-goldLight border-gov-goldLight font-bold' : 'text-white/65 border-transparent hover:text-white'" class="pb-3.5 text-sm border-b-2 transition -mb-px">{{ store.t('tabDuties') }}</button>
                    </div>

                    <transition name="fade" mode="out-in">
                        <div v-if="store.activeInstitutionTab === 'vision'" key="vision" class="space-y-6">
                            <div class="border-s-2 border-gov-goldLight ps-5 py-1">
                                <div class="text-xs font-bold text-gov-goldLight uppercase tracking-wider mb-2">{{ store.t('missionLabel') }}</div>
                                <p class="text-base sm:text-lg text-white/95 leading-[1.9] font-light">
                                    «نثابر من أجل الوصول إلى مجتمع يسوده الأمن والأمان من خلال تقديم خدمات شرطية متميزة، نلتزم بالقانون والقيم وندعم البناء والتطوير والشراكة المحلية والإقليمية والدولية ونصون الحريات والحقوق.»
                                </p>
                            </div>
                            <div class="p-5 rounded-lg bg-white/[0.04] border border-white/10">
                                <div class="text-xs font-bold text-gov-goldLight mb-2">{{ store.t('visionLabel') }}</div>
                                <p class="text-sm text-white/80 leading-relaxed">
                                    تقديم الحقائق الأمنية إلى المجتمع ووسائل الإعلام بمهنية ومصداقية تواكب التطور التكنولوجي والإلكتروني، انسجاماً مع توجهات الشرطة نحو التميز في تقديم الخدمات الشرطية وحفظ الأمن وتعزيز سيادة القانون.
                                </p>
                            </div>
                        </div>

                        <div v-else-if="store.activeInstitutionTab === 'values'" key="values" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div v-for="val in store.institutionalValues" :key="val.title" class="p-4 rounded-lg bg-white/[0.04] border border-white/10 hover:border-gov-gold/40 transition">
                                <div class="flex items-center gap-2 mb-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-gov-goldLight"></span>
                                    <div class="font-bold text-sm text-white">{{ val.title }}</div>
                                </div>
                                <div class="text-xs text-white/70 leading-relaxed">{{ val.desc }}</div>
                            </div>
                        </div>

                        <div v-else key="duties" class="space-y-3">
                            <div v-for="(duty, i) in store.institutionalDuties" :key="i" class="p-4 rounded-lg bg-white/[0.04] border border-white/10 flex items-start gap-3.5 text-sm text-white/85">
                                <span class="text-gov-goldLight font-bold font-mono text-xs mt-0.5">0{{ i + 1 }}</span>
                                <span class="leading-relaxed">{{ duty }}</span>
                            </div>
                        </div>
                    </transition>
                </div>

                <div class="lg:col-span-5">
                    <div class="relative rounded-lg overflow-hidden border border-white/15 bg-gov-obsidian shadow-2xl">
                        <div class="relative aspect-[4/3] overflow-hidden">
                            <img :src="store.spokespersonImage" alt="منصة البيانات الصحفية الرسمية" class="w-full h-full object-cover" />
                            <div class="absolute inset-0 bg-gradient-to-t from-gov-obsidian via-transparent to-transparent"></div>
                            <span class="absolute top-4 start-4 inline-flex items-center gap-1.5 px-3 py-1 rounded bg-gov-obsidian/80 backdrop-blur border border-gov-gold/40 text-gov-goldLight text-[11px] font-bold">
                                {{ store.t('officialChannel') }}
                            </span>
                        </div>
                        <div class="p-6 sm:p-7">
                            <div class="text-lg font-bold text-white mb-2">{{ store.t('spokespersonDesk') }}</div>
                            <p class="text-xs sm:text-sm text-white/70 leading-relaxed mb-5">
                                توحيد السردية الإعلامية الرسمية وتزويد الصحفيين والمواطنين بالمعلومات الدقيقة والبيانات الموثقة على مدار الساعة.
                            </p>
                            <button type="button" @click="store.scrollToSection('services')" class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-gov-goldLight hover:text-white transition">
                                <span>{{ store.t('requestStatement') }}</span>
                                <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
