<script setup lang="ts">
defineProps<{
    title: string;
    ready: boolean;
    error: boolean;
    empty?: boolean;
    emptyText?: string;
    allowed: boolean;
}>();

const emit = defineEmits<{
    retry: [];
}>();
</script>

<template>
    <section>
        <h1>{{ title }}</h1>
        <p v-if="!allowed" class="adm-card" role="status">
            Peran demo ini tidak membuka halaman tersebut. Ini batas tampilan,
            bukan Policy server.
        </p>
        <p v-else-if="!ready" class="adm-card" role="status">
            Memuat data demo...
        </p>
        <div v-else-if="error" class="adm-card" role="alert">
            <p>Data demo gagal dimuat pada simulasi ini.</p>
            <button type="button" class="adm-btn mt-3" @click="emit('retry')">
                Coba lagi
            </button>
        </div>
        <p v-else-if="empty" class="adm-card" role="status">
            {{ emptyText ?? 'Tidak ada data demo pada saringan ini.' }}
        </p>
        <slot v-else />
    </section>
</template>
