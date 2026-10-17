<script setup lang="ts">
defineProps<{
    label: string;
    value: string;
    hint: string;
}>();
</script>

<template>
    <article class="analytic-metric">
        <p class="analytic-metric-label">{{ label }}</p>
        <p class="analytic-metric-value">{{ value }}</p>
        <p class="analytic-metric-hint">{{ hint }}</p>
    </article>
</template>
