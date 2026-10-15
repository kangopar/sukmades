<script setup lang="ts">
import { onMounted, ref } from 'vue';

const ready = ref(false);

onMounted(() => {
    window.setTimeout(() => {
        ready.value = true;
    }, 180);
});
</script>

<template>
    <p
        v-if="!ready"
        class="rounded-xl border border-slate-200 bg-white p-6 text-sm"
        role="status"
    >
        Memuat data demo...
    </p>
    <slot v-else />
</template>
