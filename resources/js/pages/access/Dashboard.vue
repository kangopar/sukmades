<script setup lang="ts">
type FamilyCount = {
    family: string;
    index_name: string;
    valid_submissions: number;
    unique_respondents: number;
    cancelled_submissions: number;
    freshness: string;
    official_status: string;
};

defineProps<{
    counts: { territories: number; users: number };
    families: FamilyCount[];
    projection: string;
    cutoff_event_id: number | null;
}>();
</script>

<template>
    <section class="space-y-4">
        <h1 class="text-2xl font-semibold">Dasbor operasional</h1>
        <ul class="grid gap-3 sm:grid-cols-2">
            <li class="rounded-md border p-4">Wilayah dalam cakupan: {{ counts.territories }}</li>
            <li class="rounded-md border p-4">Pengguna dalam cakupan: {{ counts.users }}</li>
        </ul>
        <p v-if="families.length === 0" class="rounded-md border border-dashed p-4 text-sm text-slate-600">
            Angka laporan hanya tampil untuk izin membaca laporan.
        </p>
        <ul v-else class="grid gap-3 sm:grid-cols-3">
            <li v-for="family in families" :key="family.family" class="rounded-md border p-4 text-sm">
                <p class="font-medium">{{ family.family.toUpperCase() }} / {{ family.index_name }}</p>
                <p>Pengiriman valid: {{ family.valid_submissions }}</p>
                <p>Responden unik: {{ family.unique_respondents }}</p>
                <p>Dibatalkan: {{ family.cancelled_submissions }}</p>
                <p>{{ family.freshness }} · {{ family.official_status }}</p>
            </li>
        </ul>
        <p class="text-sm text-slate-600">
            Satu orang dapat berkontribusi lebih dari sekali. Proyeksi {{ projection }}, cutoff {{ cutoff_event_id ?? 'belum ada' }}.
        </p>
    </section>
</template>
