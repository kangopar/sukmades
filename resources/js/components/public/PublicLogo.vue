<script setup lang="ts">
withDefaults(
    defineProps<{
        hideWordOnNarrow?: boolean;
        wordClass?: string;
    }>(),
    {
        hideWordOnNarrow: false,
        wordClass: '',
    },
);
</script>

<template>
    <span class="inline-flex items-center gap-2">
        <svg viewBox="0 0 32 32" class="size-8 shrink-0" aria-hidden="true">
            <rect width="32" height="32" rx="7" fill="#405189" />
            <rect x="7" y="8" width="12" height="2" rx="1" fill="#ffffff" />
            <rect
                x="7"
                y="13"
                width="10"
                height="2"
                rx="1"
                fill="#ffffff"
                opacity="0.88"
            />
            <rect
                x="7"
                y="18"
                width="8"
                height="2"
                rx="1"
                fill="#ffffff"
                opacity="0.72"
            />
            <circle cx="22.5" cy="21.5" r="6" fill="#0ab39c" />
            <path
                d="M19.7 21.6 21.5 23.4 25.2 19.6"
                fill="none"
                stroke="#ffffff"
                stroke-width="1.7"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
        </svg>
        <span
            class="text-[20px] leading-none font-bold tracking-wide"
            :class="[wordClass, hideWordOnNarrow ? 'max-sm:sr-only' : '']"
            >SUKMADES</span
        >
    </span>
</template>
