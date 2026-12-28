<script setup>
import { useClipboard } from '@/composables/useClipboard';
import UiIcon from '@/components/ui/UiIcon.vue';

const { copyText } = useClipboard();
</script>

<template>
    <div class="hidden sm:block bg-[#050E1D] text-white border-b border-[#B8964C]/45">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-10 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4 min-w-0">
                <button
                    type="button"
                    @click="copyText('100', 'تم نسخ رقم الطوارئ المجاني للشرطة الفلسطينية: 100')"
                    class="inline-flex items-center gap-2 text-[13px] font-bold text-white hover:text-[#E7CE92] transition shrink-0"
                >
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-80"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                    </span>
                    <UiIcon name="phone" size-class="w-3.5 h-3.5 text-[#E7CE92]" />
                    <span class="text-white">رقم التواصل والطوارئ:</span>
                    <strong class="text-[#F3D999] tracking-wider font-mono font-bold" dir="ltr">100</strong>
                </button>
            </div>

            <div class="flex items-center gap-4 shrink-0">
                <a
                    href="mailto:info@police.sec.ps"
                    @click.prevent="copyText('info@police.sec.ps', 'تم نسخ البريد الإلكتروني الرسمي: info@police.sec.ps')"
                    class="inline-flex items-center gap-2 text-[13px] text-white hover:text-[#E7CE92] transition font-semibold"
                >
                    <UiIcon name="mail" size-class="w-4 h-4 text-[#E7CE92]" />
                    <span class="font-mono" dir="ltr">info@police.sec.ps</span>
                </a>
            </div>
        </div>
    </div>
</template>
