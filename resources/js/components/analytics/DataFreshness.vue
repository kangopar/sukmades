<script setup lang="ts">
defineProps<{
    label: string;
    note: string;
    cutoff: string;
    contextId: string;
}>();
</script>

<template>
    <p class="analytic-freshness">
        <span>{{ note }}</span>
        <span>Status {{ label }}.</span>
        <span>Batas hitung {{ cutoff }}.</span>
        <span>Konteks {{ contextId }}.</span>
    </p>
</template>
