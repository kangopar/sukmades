<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

defineProps<{
    respondent: { id: string; label: string };
}>();
</script>

<template>
    <Head title="Identitas responden" />
    <h1>Identitas responden</h1>
    <p>{{ respondent.label }}</p>
    <p>Pembukaan ini dicatat. NIK tidak ditampilkan pada halaman ini.</p>
</template>
