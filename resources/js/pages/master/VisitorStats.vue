<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AnalyticChart from '@/components/analytics/AnalyticChart.vue';
import MetricCard from '@/components/analytics/MetricCard.vue';
import { visitBarOption, visitTrendOption } from '@/components/analytics/chartOptions';
import { useChartTheme } from '@/components/analytics/useChartTheme';
import DataTable from '@/components/table/DataTable.vue';
import TablePager from '@/components/table/TablePager.vue';
import type { FormOption } from '@/components/form/types';
import type { TableColumn } from '@/components/table/types';
import { useListQuery } from '@/composables/useListQuery';
import { formatCount } from '@/data/analyticTypes';
import { pageLoading } from '@/lib/pageLoading';

type Point = { label: string; pageviews: number };
type Row = { id: string; date: string; page: string; territory: string; pageviews: string; sessions: string };
type Pager = {
    data: Row[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};

const props = defineProps<{
    cards: { pageviews: number; sessions: number | null; browsers: number | null };
    trend: Point[];
    popular: Point[];
    rows: Pager;
    filters: { rentang: string; butir: string; wilayah: string; kategori: string };
    territories: FormOption[];
    pages: FormOption[];
    scope_note: string;
    note: string;
}>();

const range = ref(props.filters.rentang);
const grain = ref(props.filters.butir);
const territory = ref(props.filters.wilayah);
const category = ref(props.filters.kategori);
const { pageSize, visit } = useListQuery('/admin/statistik-pengunjung', () => ({
    rentang: range.value,
    butir: grain.value,
    wilayah: territory.value,
    kategori: category.value,
}));
const { theme, reduced } = useChartTheme();
const trendOption = computed(() => visitTrendOption(props.trend, theme.value, !reduced.value));
const barOption = computed(() => visitBarOption(props.popular, theme.value, !reduced.value));
const columns: TableColumn[] = [
    { id: 'date', header: 'Tanggal' },
    { id: 'page', header: 'Halaman' },
    { id: 'territory', header: 'Wilayah' },
    { id: 'pageviews', header: 'Tayangan' },
    { id: 'sessions', header: 'Sesi' },
];
const shown = (value: number | null): string => (value === null ? 'Belum tersedia' : formatCount(value));

function apply(): void {
    visit({ halaman: 1 });
}
</script>

<template>
    <Head title="Statistik pengunjung">
        <meta name="description" content="Estimasi kunjungan situs publik. Bukan responden survei dan bukan orang unik." />
    </Head>
    <h1>Statistik pengunjung</h1>
    <p>{{ note }}</p>
    <p>{{ scope_note }}</p>
    <form class="mt-4 grid gap-3 md:grid-cols-4" @submit.prevent="apply">
        <label class="grid gap-1 text-sm" for="saring-rentang">
            Rentang
            <select id="saring-rentang" v-model="range" class="h-11 rounded-md border px-3">
                <option value="7">7 hari</option>
                <option value="30">30 hari</option>
                <option value="bulan">Bulan ini</option>
                <option value="13">13 bulan</option>
            </select>
        </label>
        <label class="grid gap-1 text-sm" for="saring-butir">
            Butir tren
            <select id="saring-butir" v-model="grain" class="h-11 rounded-md border px-3">
                <option value="hari">Harian</option>
                <option value="bulan">Bulanan</option>
            </select>
        </label>
        <label class="grid gap-1 text-sm" for="saring-wilayah">
            Wilayah
            <select id="saring-wilayah" v-model="territory" class="h-11 rounded-md border px-3">
                <option value="">Semua wilayah cakupan</option>
                <option v-for="option in territories" :key="option.id" :value="option.id">{{ option.label }}</option>
            </select>
        </label>
        <label class="grid gap-1 text-sm" for="saring-halaman">
            Halaman
            <select id="saring-halaman" v-model="category" class="h-11 rounded-md border px-3">
                <option value="">Semua halaman</option>
                <option v-for="option in pages" :key="option.id" :value="option.id">{{ option.label }}</option>
            </select>
        </label>
        <button class="adm-btn md:col-span-4 md:justify-self-start" type="submit" :disabled="pageLoading.partial">Terapkan saringan</button>
    </form>
    <label class="mt-3 grid max-w-xs gap-1 text-sm" for="ukuran-statistik">
        Baris tabel
        <select id="ukuran-statistik" v-model="pageSize" class="h-11 rounded-md border px-3" @change="visit({ halaman: 1 })">
            <option :value="15">15</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
        </select>
    </label>
    <p v-if="pageLoading.partial" class="mt-4" role="status">Memuat statistik…</p>
    <div class="mt-4 grid gap-3 md:grid-cols-3">
        <MetricCard label="Tayangan halaman" :value="formatCount(cards.pageviews)" hint="Kunjungan publik yang lolos saringan." />
        <MetricCard label="Sesi kunjungan" :value="shown(cards.sessions)" hint="Estimasi penanda sesi, bukan orang." />
        <MetricCard label="Estimasi peramban" :value="shown(cards.browsers)" hint="Bukan orang unik dan bukan responden." />
    </div>
    <section class="mt-6">
        <h2>Tren tayangan</h2>
        <p>Satuan tayangan halaman pada waktu Asia/Jakarta. Bukan responden survei.</p>
        <p v-if="trend.length === 0" role="status">Belum ada kunjungan pada saringan ini.</p>
        <template v-else>
            <AnalyticChart :option="trendOption" />
            <table class="mt-3 w-full text-sm">
                <caption class="sr-only">Tabel tren tayangan</caption>
                <thead><tr><th>Periode</th><th>Tayangan</th></tr></thead>
                <tbody>
                    <tr v-for="point in trend" :key="point.label">
                        <td>{{ point.label }}</td>
                        <td>{{ formatCount(point.pageviews) }}</td>
                    </tr>
                </tbody>
            </table>
        </template>
    </section>
    <section class="mt-6">
        <h2>Halaman populer</h2>
        <p>Perbandingan tayangan per kategori halaman. Bukan komposisi orang.</p>
        <p v-if="popular.length === 0" role="status">Belum ada halaman pada saringan ini.</p>
        <template v-else>
            <AnalyticChart :option="barOption" />
            <table class="mt-3 w-full text-sm">
                <caption class="sr-only">Tabel halaman populer</caption>
                <thead><tr><th>Halaman</th><th>Tayangan</th></tr></thead>
                <tbody>
                    <tr v-for="point in popular" :key="point.label">
                        <td>{{ point.label }}</td>
                        <td>{{ formatCount(point.pageviews) }}</td>
                    </tr>
                </tbody>
            </table>
        </template>
    </section>
    <div class="mt-6">
        <DataTable :columns="columns" :rows="rows.data" :loading="pageLoading.partial" empty-label="Belum ada kunjungan pada saringan ini." />
        <TablePager
            mode="page"
            :page="rows.current_page"
            :page-count="rows.last_page"
            :from="rows.from ?? 0"
            :to="rows.to ?? 0"
            :total="rows.total"
            :has-prev="rows.prev_page_url !== null"
            :has-next="rows.next_page_url !== null"
            :links="rows"
        />
    </div>
</template>
