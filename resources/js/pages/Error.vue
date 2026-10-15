<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/layouts/PublicLayout.vue';
import { home } from '@/routes';

defineOptions({
    layout: PublicLayout,
});

const props = defineProps<{
    status: number;
}>();

const messages: Record<number, { title: string; body: string }> = {
    403: {
        title: 'Akses ditolak',
        body: 'Anda tidak memiliki akses ke halaman ini.',
    },
    404: {
        title: 'Halaman tidak ditemukan',
        body: 'Alamat yang dibuka tidak tersedia.',
    },
    419: {
        title: 'Sesi berakhir',
        body: 'Muat ulang halaman, lalu coba lagi.',
    },
    500: {
        title: 'Terjadi kesalahan',
        body: 'Permintaan tidak dapat diselesaikan. Coba lagi beberapa saat lagi.',
    },
};

const message = messages[props.status] ?? {
    title: 'Terjadi kesalahan',
    body: 'Permintaan tidak dapat diselesaikan.',
};
</script>

<template>
    <Head :title="message.title" />

    <section class="max-w-xl space-y-3">
        <p class="text-sm text-slate-500">{{ status }}</p>
        <h1 class="text-2xl font-semibold">{{ message.title }}</h1>
        <p class="text-slate-700">{{ message.body }}</p>
        <Link :href="home()" class="inline-flex text-sm font-medium underline">
            Kembali ke beranda
        </Link>
    </section>
</template>
