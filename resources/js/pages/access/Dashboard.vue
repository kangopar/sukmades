<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { defineAsyncComponent } from 'vue';
import AnalyticLoading from '@/components/analytics/AnalyticLoading.vue';
import MetricCard from '@/components/analytics/MetricCard.vue';
import OperationalPeriodBar from '@/components/analytics/OperationalPeriodBar.vue';
import RecentRespondents from '@/components/analytics/RecentRespondents.vue';
import type { OperationalCharts } from '@/components/analytics/OperationalBoard.vue';
import { formatCount } from '@/data/analyticTypes';

const OperationalBoard = defineAsyncComponent({
    loader: () => import('@/components/analytics/OperationalBoard.vue'),
    loadingComponent: AnalyticLoading,
    delay: 200,
    timeout: 30000,
});

type Family = {
    family: string;
    index_name: string;
    valid_submissions: number;
    unique_respondents: number;
    freshness_label: string;
    conversion: string | null;
};

defineProps<{
    counts: { territories: number; users: number; configurations: number };
    families: Family[];
    deduped_submissions: number | null;
    charts: OperationalCharts | null;
    choices: {
        kecamatan: { id: number; name: string }[];
        unit: { id: number; name: string; parent_id: number | null }[];
        layanan: { id: number; name: string; territory_id: number }[];
        konfigurasi: { id: number; name: string; service_id: number | null; territory_id: number }[];
    } | null;
    years: number[];
    can_view_reports: boolean;
    scope_level: 'kabupaten' | 'kecamatan' | 'desa';
    recent: {
        reveal: boolean;
        rows: {
            date: string;
            time: string;
            name: string | null;
            phone: string | null;
            unit: string;
            service: string;
            spkp: { scores: (string | null)[]; total: string | null; nrr: string | null; indeks: string | null };
            spak: { scores: (string | null)[]; total: string | null; nrr: string | null; indeks: string | null };
        }[];
    } | null;
}>();

function shown(value: string | null): string {
    return value === null || value === '' ? 'tidak tersedia' : value.replace('.', ',');
}
</script>

<template>
    <section v-if="charts" class="analytic-page">
        <header class="analytic-heading">
            <div>
                <h1>Dasbor operasional</h1>
                <p>{{ families.find((item) => item.family === 'spkp')?.freshness_label }}</p>
            </div>
            <Link v-if="can_view_reports" href="/admin/laporan" class="analytic-btn analytic-icon-btn analytic-compact-btn">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3h7l5 5v13H7V3zm7 1.5V9h4.5L14 4.5zM9 13h6v1.5H9V13zm0 3h6v1.5H9V16z" /></svg>
                Buka laporan
            </Link>
        </header>
        <OperationalPeriodBar v-if="choices" :choices="choices" :years="years" />
        <div class="analytic-grid">
            <div class="analytic-span-3">
                <MetricCard label="Pengiriman valid" :value="formatCount(deduped_submissions ?? 0)" hint="Setiap pengiriman dihitung sekali." />
            </div>
            <div class="analytic-span-3">
                <MetricCard label="Responden unik" :value="formatCount(families.find((item) => item.family === 'spkp')?.unique_respondents ?? 0)" hint="Unik pada filter, bukan jumlah unik harian." />
            </div>
            <div v-for="family in families.filter((item) => item.family === 'spkp' || item.family === 'spak')" :key="family.family" class="analytic-span-3">
                <MetricCard :label="family.index_name" :value="shown(family.conversion)" hint="Konversi indeks kali 25. Bukan skala bintang." />
            </div>
        </div>
        <OperationalBoard :charts="charts" :drill="scope_level !== 'kabupaten'" />
        <RecentRespondents :recent="recent" />
    </section>
    <section v-else class="analytic-page">
        <header class="analytic-heading">
            <div>
                <h1>Dasbor operasional</h1>
                <p>Angka laporan dan grafik skor tidak dimuat untuk izin peran ini.</p>
            </div>
        </header>
        <div class="analytic-grid">
            <div class="analytic-kpi">
                <MetricCard label="Wilayah dalam cakupan" :value="String(counts.territories)" hint="Bukan skor." />
            </div>
            <div class="analytic-kpi">
                <MetricCard label="Pengguna dalam cakupan" :value="String(counts.users)" hint="Bukan skor." />
            </div>
            <div class="analytic-kpi">
                <MetricCard label="Konfigurasi dalam cakupan" :value="String(counts.configurations)" hint="Bukan skor." />
            </div>
        </div>
    </section>
</template>
