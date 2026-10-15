<script setup lang="ts">
import { useAppearance } from '@/composables/useAppearance';

const { appearance, updateAppearance } = useAppearance();

const options = [
    { value: 'light', label: 'Terang', icon: 'ri-sun-line' },
    { value: 'dark', label: 'Gelap', icon: 'ri-moon-line' },
    { value: 'system', label: 'Sistem', icon: 'ri-computer-line' },
] as const;
</script>

<template>
    <div
        class="inline-flex rounded border border-[var(--pub-border)] p-1"
        role="group"
        aria-label="Tampilan"
    >
        <button
            v-for="{ value, label, icon } in options"
            :key="value"
            type="button"
            class="inline-flex size-9 items-center justify-center rounded"
            :class="
                appearance === value
                    ? 'bg-[var(--pub-primary)] text-white'
                    : 'text-[var(--pub-text)] hover:bg-[var(--pub-hero)]'
            "
            :aria-pressed="appearance === value"
            :aria-label="label"
            @click="updateAppearance(value)"
        >
            <i
                :class="icon"
                class="text-base leading-none"
                aria-hidden="true"
            />
        </button>
    </div>
</template>
