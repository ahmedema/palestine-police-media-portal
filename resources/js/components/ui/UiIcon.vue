<script setup>
defineProps({
    name: {
        type: String,
        required: true,
    },
    sizeClass: {
        type: String,
        default: 'w-4 h-4',
    },
});
</script>

<template>
    <svg
        :class="['ui-svg-icon', sizeClass]"
        fill="none"
        stroke="currentColor"
        stroke-width="1.6"
        stroke-linecap="round"
        stroke-linejoin="round"
        viewBox="0 0 24 24"
        aria-hidden="true"
    >
        <template v-if="name === 'arrow-left'">
            <path d="M19 12H5" />
            <path d="M11 6l-6 6 6 6" />
        </template>
        <template v-else-if="name === 'chevron-left'">
            <path d="M15 18l-6-6 6-6" />
        </template>
        <template v-else-if="name === 'chevron-right'">
            <path d="M9 18l6-6-6-6" />
        </template>
        <template v-else-if="name === 'search'">
            <circle cx="11" cy="11" r="7" />
            <path d="M20 20l-3.5-3.5" />
        </template>
        <template v-else-if="name === 'phone'">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.58 2.81.7A2 2 0 0 1 22 16.92z" />
        </template>
        <template v-else-if="name === 'mail'">
            <rect x="3" y="5" width="18" height="14" rx="2" />
            <path d="M3 7l9 6 9-6" />
        </template>
        <template v-else-if="name === 'shield'">
            <path d="M12 3l7 3v6c0 5-3.5 8.5-7 9.5-3.5-1-7-4.5-7-9.5V6l7-3z" />
            <path d="M9.5 12l1.8 1.8 3.7-3.8" />
        </template>
        <template v-else-if="name === 'document'">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            <path d="M14 2v6h6" />
            <path d="M8 13h8M8 17h5" />
        </template>
        <template v-else-if="name === 'play'">
            <polygon points="8 5 19 12 8 19 8 5" />
        </template>
        <template v-else-if="name === 'send'">
            <path d="M22 2L11 13" />
            <path d="M22 2l-7 20-4-9-9-4 20-7z" />
        </template>
    </svg>
</template>
