<script setup lang="ts">
withDefaults(defineProps<{
    cards?: boolean;
}>(), {
    cards: true,
});

const chartSlots = [
    { key: 'volume', span: 'analytic-span-8' },
    { key: 'layanan', span: 'analytic-span-4' },
    { key: 'tren', span: 'analytic-span-8' },
    { key: 'target', span: 'analytic-span-4' },
    { key: 'nrr-spkp', span: 'analytic-span-6' },
    { key: 'nrr-spak', span: 'analytic-span-6' },
];
</script>

<template>
    <div aria-hidden="true">
        <div v-if="cards" class="analytic-grid">
            <div v-for="slot in 4" :key="`kartu-${slot}`" class="analytic-span-3">
                <article class="analytic-metric board-skeleton-card">
                    <span class="chart-skeleton__bar is-short" />
                    <span class="chart-skeleton__bar" />
                    <span class="chart-skeleton__bar is-short" />
                </article>
            </div>
        </div>
        <div class="analytic-grid">
            <div v-for="slot in chartSlots" :key="slot.key" :class="slot.span">
                <div class="chart-skeleton">
                    <span class="chart-skeleton__bar" />
                    <span class="chart-skeleton__bar" />
                    <span class="chart-skeleton__bar is-short" />
                </div>
            </div>
        </div>
    </div>
</template>
