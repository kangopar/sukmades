<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed, defineAsyncComponent, ref } from 'vue';
import AnalyticLoading from '@/components/analytics/AnalyticLoading.vue';
import MetricCard from '@/components/analytics/MetricCard.vue';
import OperationalPeriodBar from '@/components/analytics/OperationalPeriodBar.vue';
import type { OperationalCharts } from '@/components/analytics/OperationalBoard.vue';
import { formatCount } from '@/data/analyticTypes';

defineOptions({ inheritAttrs: false });

const props = defineProps<{
    report: Record<string, unknown>;
    charts: OperationalCharts | null;
    can_read_responses: boolean;
    can_export: boolean;
    can_snapshot: boolean;
    can_publish: boolean;
    choices: {
        kecamatan: { id: number; name: string }[];
        unit: { id: number; name: string; parent_id: number | null }[];
        layanan: { id: number; name: string; territory_id: number }[];
        konfigurasi: { id: number; name: string; service_id: number | null; territory_id: number }[];
    } | null;
    years: number[];
    scope_level: 'kabupaten' | 'kecamatan' | 'desa';
    summary: {
        deduped_submissions: number | null;
        unique_respondents: number | null;
        ipkp: string | null;
        ipak: string | null;
        freshness_label: string;
    };
}>();

const OperationalBoard = defineAsyncComponent({
    loader: () => import('@/components/analytics/OperationalBoard.vue'),
    loadingComponent: AnalyticLoading,
    delay: 200,
    timeout: 30000,
});

const page = usePage();
const showMatrix = computed(() => {
    const params = new URLSearchParams(page.url.split('?')[1] ?? '');
    const filled = (key: string) => {
        const value = params.get(key);

        return value !== null && value !== '';
    };

    return !filled('layanan') && !filled('konfigurasi');
});
const reportMenu = ref(false);
const freshness = computed(() => props.summary?.freshness_label || String(props.report.freshness_label ?? ''));

function downloadHref(kind: 'pdf' | 'excel', family?: 'spkp' | 'spak'): string {
    const params = new URLSearchParams(page.url.includes('?') ? page.url.slice(page.url.indexOf('?') + 1) : '');

    if (family) {
        params.set('keluarga', family);
    }

    const query = params.toString();

    return `/admin/laporan/${kind}${query === '' ? '' : `?${query}`}`;
}

function shown(value: string | null | undefined): string {
    return value === null || value === undefined || value === '' ? 'tidak tersedia' : value.replace('.', ',');
}
</script>

<template>
    <section v-if="charts" class="analytic-page">
        <header class="analytic-heading">
            <div>
                <h1>Laporan</h1>
                <p>{{ freshness }}</p>
            </div>
            <div class="analytic-export">
                <button type="button" class="analytic-btn analytic-compact-btn" :aria-expanded="reportMenu" @click="reportMenu = !reportMenu">Laporan</button>
                <div v-if="reportMenu" class="analytic-report-menu">
                    <a :href="downloadHref('pdf', 'spkp')">SPKP</a>
                    <a :href="downloadHref('pdf', 'spak')">SPAK</a>
                    <a v-if="showMatrix" :href="downloadHref('excel')">Matriks</a>
                </div>
            </div>
        </header>
        <OperationalPeriodBar v-if="choices" :choices="choices" :years="years" />
        <div class="analytic-grid">
            <div class="analytic-span-3">
                <MetricCard label="Pengiriman valid" :value="formatCount(summary.deduped_submissions ?? 0)" hint="Setiap pengiriman dihitung sekali." />
            </div>
            <div class="analytic-span-3">
                <MetricCard label="Responden unik" :value="formatCount(summary.unique_respondents ?? 0)" hint="Unik pada filter, bukan jumlah unik harian." />
            </div>
            <div class="analytic-span-3">
                <MetricCard label="IPKP" :value="shown(summary.ipkp)" hint="Konversi indeks kali 25. Bukan skala bintang." />
            </div>
            <div class="analytic-span-3">
                <MetricCard label="IPAK" :value="shown(summary.ipak)" hint="Konversi indeks kali 25. IPKP dan IPAK tidak digabung." />
            </div>
        </div>
        <p v-if="can_read_responses" class="text-sm text-slate-600">Alasan skor terendah tersedia pada halaman alasan bagi izin ini.</p>
        <p class="text-sm text-slate-600">Menu Laporan mengunduh PDF SPKP dan PDF SPAK. Matriks Excel tersedia pada level kabupaten, kecamatan, dan desa atau kelurahan. Berkas mengikuti filter yang sedang terbuka dan hanya konfigurasi yang targetnya tercapai.</p>
        <p v-if="can_snapshot || can_publish" class="sr-only">Izin cuplikan atau publikasi mengikuti server.</p>
        <OperationalBoard :charts="charts" presentation="tabs" drill />
    </section>
</template>
