<script setup>
import { usePortalStore } from '@/stores/portalStore';

const store = usePortalStore();
</script>

<template>
    <footer class="relative bg-[#050E1D] text-white overflow-hidden border-t border-gov-gold/45">
        <div class="absolute inset-0 sovereign-watermark-dark pointer-events-none"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 sm:pt-16 pb-20 md:pb-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-white/15">
                <!-- Brand & Mission -->
                <div class="lg:col-span-5 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-gov-navy/60 border border-gov-gold/60 flex items-center justify-center p-1 shadow-lg">
                            <img src="/images/portal/logo-white-police.png" alt="شعار الشرطة الفلسطينية" class="w-full h-full object-contain" />
                        </div>
                        <div>
                            <div class="text-base font-bold text-white">المكتب الإعلامي للشرطة الفلسطينية</div>
                            <div class="text-xs text-gov-goldLight">إدارة العلاقات العامة والإعلام</div>
                        </div>
                    </div>
                    <p class="text-xs text-white/80 leading-[1.9] max-w-md">
                        البوابة الرسمية المعتمدة للبيانات الصحفية، الإيجازات الأمنية، دليل الإدارات، مجلة الشرطة، والأرشيف المرئي للشرطة الفلسطينية.
                    </p>
                    <div class="inline-flex items-center gap-3 px-4 py-2.5 bg-white/[0.06] border border-gov-gold/40">
                        <span class="relative flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-400"></span>
                        </span>
                        <span class="text-xs text-white/90">الرقم المجاني للطوارئ:</span>
                        <span class="font-mono text-base font-bold text-gov-goldLight">100</span>
                    </div>
                </div>

                <!-- Portal Pages Navigation -->
                <div class="lg:col-span-4">
                    <div class="text-xs font-bold text-gov-goldLight tracking-wide mb-4">أقسام البوابة</div>
                    <ul class="space-y-2.5 text-xs text-white/85">
                        <li><router-link to="/" class="hover:text-gov-goldLight transition">الرئيسية والبانر الرسمي</router-link></li>
                        <li><router-link to="/news" class="hover:text-gov-goldLight transition">أرشيف الأخبار والبيانات</router-link></li>
                        <li><router-link to="/departments" class="hover:text-gov-goldLight transition">الإدارات الشرطية المتخصصة</router-link></li>
                        <li><router-link to="/albums" class="hover:text-gov-goldLight transition">ألبومات الصور والإصدارات المرئية</router-link></li>
                        <li><router-link to="/magazine" class="hover:text-gov-goldLight transition">مجلة الشرطة (PDF)</router-link></li>
                    </ul>
                </div>

                <!-- Services & Direct Contact -->
                <div class="lg:col-span-3">
                    <div class="text-xs font-bold text-gov-goldLight tracking-wide mb-4">خدمات الصحفيين والتواصل</div>
                    <ul class="space-y-2.5 text-xs text-white/85">
                        <li><button type="button" @click="store.scrollToSection('trust-bento')" class="hover:text-gov-goldLight transition">التحقق من صحة بيان رسمي</button></li>
                        <li><button type="button" @click="store.scrollToSection('services')" class="hover:text-gov-goldLight transition">طلب تصريح أو تغطية ميدانية</button></li>
                        <li><button type="button" @click="store.openInstitutionTab('vision')" class="hover:text-gov-goldLight transition">الرؤية والرسالة والقيم</button></li>
                        <li><span class="text-white/65">البريد الرسمي:</span> <span class="font-mono text-white font-semibold" dir="ltr">info@police.sec.ps</span></li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px] text-white/65">
                <div>© 2026 المكتب الإعلامي للشرطة الفلسطينية — جميع الحقوق محفوظة.</div>
                <div class="flex items-center gap-3 font-mono">
                    <span>Laravel 11 + Vue 3</span>
                    <span>•</span>
                    <span class="text-gov-goldLight">Official Sovereign Portal</span>
                </div>
            </div>
        </div>
    </footer>
</template>
