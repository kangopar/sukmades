<script setup lang="ts">
defineProps<{
    kind: 'loading' | 'empty' | 'error';
}>();

const emit = defineEmits<{
    retry: [];
}>();
</script>

<template>
    <div v-if="kind === 'loading'" class="analytic-state" role="status">
        Memuat grafik demo…
    </div>
    <div v-else-if="kind === 'empty'" class="analytic-state" role="status">
        Belum ada pengiriman pada filter ini. Ubah filter atau pilih kasus demo lain.
    </div>
    <div v-else class="analytic-state" role="alert">
        <p>Grafik demo gagal dimuat. Angka tidak ditampilkan.</p>
        <button type="button" class="analytic-btn" @click="emit('retry')">Coba lagi</button>
    </div>
</template>
