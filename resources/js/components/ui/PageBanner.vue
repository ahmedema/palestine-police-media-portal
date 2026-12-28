<script setup>
defineProps({
    eyebrow: { type: String, required: true },
    title: { type: String, required: true },
    subtitle: { type: String, default: '' },
    breadcrumbs: { type: Array, default: () => [] },
});
</script>

<template>
    <section class="relative bg-gradient-to-br from-gov-obsidian via-gov-navy to-gov-deep text-white py-12 sm:py-16 border-b border-gov-gold/40 overflow-hidden">
        <div class="absolute inset-0 gov-lattice"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav v-if="breadcrumbs.length" class="flex flex-wrap items-center gap-2 text-xs text-white/65 mb-4" aria-label="مسار الصفحة">
                <router-link to="/" class="hover:text-gov-goldLight transition">الرئيسية</router-link>
                <template v-for="(crumb, idx) in breadcrumbs" :key="idx">
                    <span>/</span>
                    <router-link v-if="crumb.to" :to="crumb.to" class="hover:text-gov-goldLight transition">{{ crumb.label }}</router-link>
                    <span v-else class="text-gov-goldLight font-semibold">{{ crumb.label }}</span>
                </template>
            </nav>

            <div class="flex items-center gap-2.5 mb-2">
                <span class="w-7 h-[2px] bg-gov-goldLight"></span>
                <span class="text-xs font-bold tracking-wider text-gov-goldLight">{{ eyebrow }}</span>
            </div>
            <h1 class="text-2xl sm:text-4xl font-bold leading-snug text-white">{{ title }}</h1>
            <p v-if="subtitle" class="mt-3 text-xs sm:text-sm text-white/75 max-w-2xl leading-relaxed">{{ subtitle }}</p>
        </div>
    </section>
</template>
