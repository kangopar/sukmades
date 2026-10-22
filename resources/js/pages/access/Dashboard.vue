<script setup lang="ts">
import { Deferred, Link } from '@inertiajs/vue3';
import BoardSkeleton from '@/components/analytics/BoardSkeleton.vue';
import BoardWait from '@/components/analytics/BoardWait.vue';
import MetricCard from '@/components/analytics/MetricCard.vue';
import OperationalPeriodBar from '@/components/analytics/OperationalPeriodBar.vue';
import RecentRespondents from '@/components/analytics/RecentRespondents.vue';
import BoardChunkHost from '@/components/analytics/BoardChunkHost.vue';
import { useDeferredBoard } from '@/components/analytics/useDeferredBoard';
import type { OperationalCharts } from '@/components/analytics/OperationalBoard.vue';
import { formatCount } from '@/data/analyticTypes';

const { loadError, sessionEnded, retryLoad } = useDeferredBoard('dasbor');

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
    papan: {
        state: 'siap' | 'menunggu' | 'berjalan' | 'usang' | 'gagal';
        label: string;
        payload: {
            families: Family[];
            deduped_submissions: number | null;
            charts: OperationalCharts | null;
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
        } | null;
    };
    years: number[];
    can_view_reports: boolean;
    scope_level: 'kabupaten' | 'kecamatan' | 'desa';
    filter_token: string;
}>();

function countLabel(value: number | null | undefined): string {
    return value === null || value === undefined ? 'tidak tersedia' : formatCount(value);
}

function shown(value: string | null): string {
    return value === null || value === '' ? 'tidak tersedia' : value.replace('.', ',');
}
</script>

<template>
    <Deferred data="papan">
        <template #fallback>
            <section class="analytic-page">
                <header class="analytic-heading">
                    <div>
                        <h1>Dasbor operasional</h1>
                        <p>Angka sedang disusun. Filter menunggu sampai angka ini selesai.</p>
                    </div>
                </header>
                <p v-if="loadError" role="alert">{{ loadError }}</p>
                <a v-if="sessionEnded" href="/login">Masuk kembali</a>
                <button v-else-if="loadError" type="button" class="analytic-btn analytic-compact-btn" @click="retryLoad">Coba lagi</button>
                <BoardSkeleton v-if="!loadError" />
            </section>
        </template>
        <section v-if="papan.payload?.charts" class="analytic-page">
            <header class="analytic-heading">
                <div>
                    <h1>Dasbor operasional</h1>
                    <p>{{ papan.label }} <template v-if="papan.state === 'siap'">{{ papan.payload.families.find((item) => item.family === 'spkp')?.freshness_label }}</template></p>
                    <p class="sr-only">Tingkat {{ scope_level }}.</p>
                </div>
                <Link v-if="can_view_reports && papan.state === 'siap'" href="/admin/laporan" class="analytic-btn analytic-icon-btn analytic-compact-btn">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3h7l5 5v13H7V3zm7 1.5V9h4.5L14 4.5zM9 13h6v1.5H9V13zm0 3h6v1.5H9V16z" /></svg>
                    Buka laporan
                </Link>
            </header>
            <BoardWait :state="papan.state" :token="filter_token" mode="dasbor" />
            <OperationalPeriodBar v-if="papan.state === 'siap' && years.length > 0" :years="years" :scope-level="scope_level" />
            <div class="analytic-grid">
                <div class="analytic-span-3">
                    <MetricCard label="Pengiriman valid" :value="countLabel(papan.payload.deduped_submissions)" hint="Setiap pengiriman dihitung sekali." />
                </div>
                <div class="analytic-span-3">
                    <MetricCard label="Responden unik" :value="countLabel(papan.payload.families.find((item) => item.family === 'spkp')?.unique_respondents)" hint="Unik pada filter, bukan jumlah unik harian." />
                </div>
                <div v-for="family in papan.payload.families.filter((item) => item.family === 'spkp' || item.family === 'spak')" :key="family.family" class="analytic-span-3">
                    <MetricCard :label="family.index_name" :value="shown(family.conversion)" hint="Konversi indeks kali 25. Bukan skala bintang." />
                </div>
            </div>
            <BoardChunkHost :charts="papan.payload.charts" />
            <RecentRespondents :recent="papan.payload.recent" />
        </section>
        <section v-else-if="papan.state === 'menunggu' || papan.state === 'berjalan' || papan.state === 'gagal' || papan.state === 'usang'" class="analytic-page">
            <header class="analytic-heading">
                <div>
                    <h1>Dasbor operasional</h1>
                    <p>{{ papan.label }}</p>
                </div>
            </header>
            <BoardWait :state="papan.state" :token="filter_token" mode="dasbor" />
            <div v-if="papan.payload?.families?.length" class="analytic-grid">
                <div class="analytic-span-3">
                    <MetricCard label="Pengiriman valid" :value="countLabel(papan.payload.deduped_submissions)" hint="Setiap pengiriman dihitung sekali." />
                </div>
                <div class="analytic-span-3">
                    <MetricCard label="Responden unik" :value="countLabel(papan.payload.families.find((item) => item.family === 'spkp')?.unique_respondents)" hint="Unik pada filter, bukan jumlah unik harian." />
                </div>
                <div v-for="family in papan.payload.families.filter((item) => item.family === 'spkp' || item.family === 'spak')" :key="family.family" class="analytic-span-3">
                    <MetricCard :label="family.index_name" :value="shown(family.conversion)" hint="Konversi indeks kali 25. Bukan skala bintang." />
                </div>
            </div>
            <BoardSkeleton :cards="!papan.payload?.families?.length" />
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
    </Deferred>
</template>
