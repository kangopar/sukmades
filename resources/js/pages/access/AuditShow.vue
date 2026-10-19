<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

type Pair = { field: string; value: string };
type Entry = {
    id: string;
    kind: string;
    at: string;
    actor: string;
    module: string;
    action: string;
    result: string;
    territory: string;
    correlation: string;
    href: string | null;
    before: Pair[];
    after: Pair[];
};

defineProps<{ entry: Entry }>();
</script>

<template>
    <Head :title="entry.action" />
    <p>
        <Link :href="entry.kind === 'operasional' ? '/admin/audit-operasional' : '/admin/riwayat-akses'">Kembali ke daftar</Link>
    </p>
    <h1>{{ entry.action }}</h1>
    <p>Jejak ini hanya dibaca.</p>
    <dl>
        <dt>Waktu (WIB)</dt>
        <dd>{{ entry.at }}</dd>
        <dt>Aktor</dt>
        <dd>{{ entry.actor }}</dd>
        <dt>Modul</dt>
        <dd>{{ entry.module || '—' }}</dd>
        <dt>Hasil</dt>
        <dd>{{ entry.result || '—' }}</dd>
        <dt>Wilayah</dt>
        <dd>{{ entry.territory }}</dd>
        <dt>Korelasi</dt>
        <dd>{{ entry.correlation || '—' }}</dd>
    </dl>
    <p v-if="entry.href"><Link :href="entry.href">Buka objek terkait</Link></p>
    <h2>Sebelum</h2>
    <p v-if="entry.before.length === 0">Tidak ada perubahan yang dicatat.</p>
    <dl v-else>
        <template v-for="pair in entry.before" :key="`before-${pair.field}`">
            <dt>{{ pair.field }}</dt>
            <dd>{{ pair.value }}</dd>
        </template>
    </dl>
    <h2>Sesudah</h2>
    <p v-if="entry.after.length === 0">Tidak ada perubahan yang dicatat.</p>
    <dl v-else>
        <template v-for="pair in entry.after" :key="`after-${pair.field}`">
            <dt>{{ pair.field }}</dt>
            <dd>{{ pair.value }}</dd>
        </template>
    </dl>
</template>
