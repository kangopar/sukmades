<script setup lang="ts">
import type { BulkFailure } from '@/components/table/types';

withDefaults(
    defineProps<{
        count: number;
        canMutate: boolean;
        running: boolean;
        done: number;
        total: number;
        failures: BulkFailure[];
        showDisable?: boolean;
        removeLabel?: string;
    }>(),
    {
        showDisable: true,
        removeLabel: 'Hapus demo',
    },
);

const emit = defineEmits<{
    disable: [];
    remove: [];
}>();
</script>

<template>
    <div v-if="count > 0 || total > 0" class="suk-bulk">
        <p v-if="count > 0">
            {{ count }} dipilih. Cakupan: baris halaman ini saja.
        </p>
        <button
            v-if="canMutate && count > 0 && showDisable"
            type="button"
            class="adm-btn-soft"
            :disabled="running"
            @click="emit('disable')"
        >
            Nonaktifkan
        </button>
        <button
            v-if="canMutate && count > 0"
            type="button"
            class="adm-btn"
            :disabled="running"
            @click="emit('remove')"
        >
            {{ removeLabel }}
        </button>
        <p v-if="!canMutate && count > 0" class="suk-bulk-note">
            Peran ini hanya membaca. Tidak ada aksi perubahan.
        </p>
        <p v-if="running" role="status">
            Memproses {{ done }} dari {{ total }}. Demo, tidak disimpan di
            server.
        </p>
        <p v-else-if="total > 0" role="status">
            Selesai {{ total - failures.length }} dari {{ total }}.
            <template v-if="failures.length">
                Gagal: {{ failures.map((item) => item.id).join(', ') }}.
            </template>
            Demo, tidak disimpan di server.
        </p>
    </div>
</template>
