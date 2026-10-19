<script setup lang="ts">
import { computed, defineAsyncComponent, onMounted, onUnmounted, ref, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import AnalyticLoading from '@/components/analytics/AnalyticLoading.vue';

const AnalyticChart = defineAsyncComponent({
    loader: () => import('@/components/analytics/AnalyticChart.vue'),
    loadingComponent: AnalyticLoading,
    delay: 0,
});
import ChartCard from '@/components/analytics/ChartCard.vue';
import {
    demographicOption,
    distributionOption,
    donutOption,
    elementOption,
    genderGaugeOption,
    indexBarOption,
    pieOption,
    targetOption,
    trendOption,
    unitOption,
    volumeOption,
} from '@/components/analytics/chartOptions';
import { useChartTheme } from '@/components/analytics/useChartTheme';
import { formatCount, formatDecimal, type ElementMetric, type SliceMetric, type TargetMetric, type TrendPoint, type UnitMetric, type VolumePoint } from '@/data/analyticTypes';

export type OperationalCharts = {
    context_token: string;
    grain: string;
    volume: VolumePoint[];
    index_trend: TrendPoint[];
    volume_grains?: { bulanan: VolumePoint[]; mingguan: VolumePoint[] };
    trend_grains?: { bulanan: TrendPoint[]; mingguan: TrendPoint[] };
    services: SliceMetric[];
    elements: { spkp: ElementMetric[]; spak: ElementMetric[] };
    targets: TargetMetric[];
    target_aggregate: { label: string; unique: number; target: number; ratio: number | null; note: string };
    comparison: { volume_percent: number | null; index_points: number | null; reason: string };
    deduped_submissions: number;
};

type Demographics = {
    denominator: string;
    note: string;
    total: number;
    sex: SliceMetric[];
    age: SliceMetric[];
    education: SliceMetric[];
    occupation: SliceMetric[];
};

const props = withDefaults(defineProps<{
    charts: OperationalCharts;
    presentation?: 'grid' | 'tabs';
    drill?: boolean;
}>(), {
    presentation: 'grid',
    drill: false,
});

type PlaceRow = {
    id: number;
    name: string;
    responden: number;
    nrr: string | null;
    indeks: string | null;
    indeks_nilai: number | null;
};

type Places = {
    level: string;
    param: string | null;
    title: string;
    rows: PlaceRow[];
};

const lowerTabs = [
    { id: 'distribusi', label: 'Distribusi jawaban' },
    { id: 'demografi', label: 'Demografi' },
];
const lower = ref('distribusi');
const places = ref<Places | null>(null);
const placesLoading = ref(false);
const placesError = ref(false);
const showPlaceTable = ref(false);
const placeHeight = computed(() => `${Math.min(640, Math.max(280, (places.value?.rows.length ?? 1) * 28))}px`);
const page = usePage();
const { theme, reduced } = useChartTheme();
const animation = computed(() => !reduced.value);
const volumeGrain = ref<'bulanan' | 'mingguan'>('bulanan');
const trendGrain = ref<'bulanan' | 'mingguan'>('bulanan');
const distributionFamily = ref<'spkp' | 'spak'>('spkp');
const volumePoints = computed(() => props.charts.volume_grains?.[volumeGrain.value] ?? props.charts.volume);
const trendPoints = computed(() => props.charts.trend_grains?.[trendGrain.value] ?? props.charts.index_trend);
const distributionElements = computed(() => props.charts.elements[distributionFamily.value]);
const targetDefinition = computed(() => `${props.charts.target_aggregate.note} Grafik dan tabel menampilkan dua belas konfigurasi terbaru.`);
const demographics = ref<Demographics | null>(null);
const units = ref<UnitMetric[] | null>(null);
const lowerError = ref(false);
const lowerLoading = ref(true);
let abort: AbortController | null = null;

function rowsOf(points: VolumePoint[]) {
    return points.map((item) => ({ tanggal: item.full, nilai: formatCount(item.value) }));
}

function trendRows(points: TrendPoint[]) {
    return points.map((item) => ({
        tanggal: item.full,
        ipkp: formatDecimal(item.ipkp, 2),
        ipak: formatDecimal(item.ipak, 2),
    }));
}

function elementRows(elements: ElementMetric[]) {
    return elements.map((item) => {
        const score = item.valid === 0 ? null : item.sum / item.valid;

        return {
            unsur: item.label,
            nrr: formatDecimal(score, 4),
            indeks: formatDecimal(score === null ? null : score * 25, 2),
        };
    });
}

function sliceRows(slices: SliceMetric[]) {
    return slices.map((item) => ({
        nama: item.name,
        jumlah: formatCount(item.value),
        persen: formatDecimal(item.percent, 2),
    }));
}

const maleSlice = computed(() => demographics.value?.sex.find((item) => item.name === 'Laki-laki'));
const femaleSlice = computed(() => demographics.value?.sex.find((item) => item.name === 'Perempuan'));
const maleGauge = computed(() => genderGaugeOption('Laki-laki', maleSlice.value?.percent ?? 0, maleSlice.value?.value ?? 0, theme.value.male, theme.value, animation.value));
const femaleGauge = computed(() => genderGaugeOption('Perempuan', femaleSlice.value?.percent ?? 0, femaleSlice.value?.value ?? 0, theme.value.female, theme.value, animation.value));

function cardVisible(id: string): boolean {
    if (props.presentation !== 'tabs') {
        return true;
    }

    if (id === 'distribusi') {
        return lower.value === 'distribusi';
    }

    if (id === 'kelamin' || id === 'usia' || id === 'pendidikan' || id === 'pekerjaan') {
        return lower.value === 'demografi';
    }

    return true;
}

function cardClass(id: string, span: string): string {
    if (props.presentation !== 'tabs') {
        return span;
    }

    const shown: Record<string, string> = {
        volume: 'analytic-span-8 analytic-order-1',
        layanan: 'analytic-span-4 analytic-order-2',
        tren: 'analytic-span-8 analytic-order-3',
        target: 'analytic-span-4 analytic-order-4',
        catatan: 'analytic-span-12 analytic-order-5',
        'nrr-spkp': 'analytic-span-6 analytic-order-6',
        'nrr-spak': 'analytic-span-6 analytic-order-7',
        distribusi: lower.value === 'distribusi' ? 'analytic-span-12 analytic-order-9' : 'analytic-collapsed',
        kelamin: lower.value === 'demografi' ? 'analytic-span-6 analytic-order-10' : 'analytic-collapsed',
        usia: lower.value === 'demografi' ? 'analytic-span-6 analytic-order-11' : 'analytic-collapsed',
        pekerjaan: lower.value === 'demografi' ? 'analytic-span-6 analytic-order-12' : 'analytic-collapsed',
        pendidikan: lower.value === 'demografi' ? 'analytic-span-6 analytic-order-13' : 'analytic-collapsed',
    };

    return shown[id] ?? span;
}

const placeOption = computed(() => indexBarOption(places.value?.rows ?? [], theme.value, animation.value));

function openPlace(id: number): void {
    const param = places.value?.param;

    if (param === null || param === undefined) {
        return;
    }

    const current = new URL(page.url, 'http://127.0.0.1');
    current.searchParams.set(param, String(id));

    if (param === 'kecamatan') {
        current.searchParams.delete('unit');
        current.searchParams.delete('layanan');
        current.searchParams.delete('konfigurasi');
    }

    if (param === 'unit') {
        current.searchParams.delete('layanan');
        current.searchParams.delete('konfigurasi');
    }

    if (param === 'layanan') {
        current.searchParams.delete('konfigurasi');
    }

    const query: Record<string, string> = {};
    current.searchParams.forEach((value, key) => {
        if (key !== 'bagian') {
            query[key] = value;
        }
    });
    router.get(current.pathname, query, { preserveScroll: true, replace: true });
}

async function loadSection(part: 'demografi' | 'unit'): Promise<void> {
    const current = new URL(page.url, 'http://127.0.0.1');
    current.searchParams.set('bagian', part);
    const response = await fetch(`/admin/laporan/bagian?${current.searchParams.toString()}`, {
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        signal: abort?.signal,
    });

    if (!response.ok) {
        throw new Error('bagian');
    }

    const body = await response.json() as { context_token?: string; demographics?: Demographics; units?: UnitMetric[] };

    if (body.context_token !== props.charts.context_token) {
        return;
    }

    if (part === 'demografi' && body.demographics) {
        demographics.value = body.demographics;
    }

    if (part === 'unit' && body.units) {
        units.value = body.units;
    }
}

async function loadPlaces(): Promise<void> {
    if (!props.drill) {
        places.value = null;

        return;
    }

    placesLoading.value = true;
    placesError.value = false;
    const current = new URL(page.url, 'http://127.0.0.1');
    current.searchParams.set('bagian', 'penelusuran');
    const response = await fetch(`/admin/laporan/bagian?${current.searchParams.toString()}`, {
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        signal: abort?.signal,
    });

    if (!response.ok) {
        throw new Error('penelusuran');
    }

    const body = await response.json() as { places?: Places };
    places.value = body.places ?? null;
    placesLoading.value = false;
}

async function loadLower(): Promise<void> {
    lowerLoading.value = true;
    lowerError.value = false;
    abort?.abort();
    abort = new AbortController();

    try {
        await Promise.all([
            loadSection('demografi'),
            loadSection('unit'),
            loadPlaces().catch((error: unknown) => {
                if (error instanceof DOMException && error.name === 'AbortError') {
                    throw error;
                }

                placesError.value = true;
                placesLoading.value = false;
            }),
        ]);
        lowerLoading.value = false;
    } catch (error) {
        if (error instanceof DOMException && error.name === 'AbortError') {
            return;
        }

        lowerError.value = true;
        lowerLoading.value = false;
    }
}

onMounted(() => {
    void loadLower();
});

watch(() => props.charts.context_token, () => {
    void loadLower();
});

onUnmounted(() => {
    abort?.abort();
});
</script>

<template>
    <div class="analytic-grid">
        <ChartCard
            v-if="cardVisible('volume')"
            :class="cardClass('volume', 'analytic-span-8')"
            title="Volume pengiriman"
            definition="Pengiriman valid per bulan atau pekan. Tiap pengiriman dihitung sekali. Tanggal kosong di dalam jendela yang sudah lewat bernilai nol."
            :empty="volumePoints.length === 0"
            caption="Tabel volume pengiriman"
            :columns="[{ key: 'tanggal', label: 'Periode' }, { key: 'nilai', label: 'Pengiriman valid' }]"
            :rows="rowsOf(volumePoints)"
        >
            <template #actions>
                <div class="analytic-segment" role="group" aria-label="Rentang volume">
                    <button type="button" :aria-pressed="volumeGrain === 'bulanan'" @click="volumeGrain = 'bulanan'">Bulanan</button>
                    <button type="button" :aria-pressed="volumeGrain === 'mingguan'" @click="volumeGrain = 'mingguan'">Mingguan</button>
                </div>
            </template>
            <AnalyticChart :option="volumeOption(volumePoints, theme, animation)" />
        </ChartCard>
        <ChartCard
            v-if="cardVisible('layanan')"
            :class="cardClass('layanan', 'analytic-span-4')"
            title="Komposisi layanan"
            definition="Pengiriman valid per layanan. Lima terbesar, sisanya Lainnya. Bukan tingkat partisipasi."
            :empty="charts.services.length === 0"
            caption="Tabel komposisi layanan"
            :columns="[{ key: 'nama', label: 'Layanan' }, { key: 'jumlah', label: 'Pengiriman' }, { key: 'persen', label: 'Persen' }]"
            :rows="sliceRows(charts.services)"
        >
            <AnalyticChart :option="donutOption(charts.services, theme, animation)" />
        </ChartCard>
        <ChartCard
            v-if="cardVisible('tren')"
            :class="cardClass('tren', 'analytic-span-8')"
            title="Tren IPKP dan IPAK"
            definition="Dua seri konversi pada skala 25–100. Indeks tidak digabung. Celah tanpa jawaban tidak disambung."
            :empty="trendPoints.length === 0"
            caption="Tabel tren indeks"
            :columns="[{ key: 'tanggal', label: 'Periode' }, { key: 'ipkp', label: 'IPKP' }, { key: 'ipak', label: 'IPAK' }]"
            :rows="trendRows(trendPoints)"
        >
            <template #actions>
                <div class="analytic-segment" role="group" aria-label="Rentang indeks">
                    <button type="button" :aria-pressed="trendGrain === 'bulanan'" @click="trendGrain = 'bulanan'">Bulanan</button>
                    <button type="button" :aria-pressed="trendGrain === 'mingguan'" @click="trendGrain = 'mingguan'">Mingguan</button>
                </div>
            </template>
            <AnalyticChart :option="trendOption(trendPoints, theme, animation)" />
        </ChartCard>
        <ChartCard
            v-if="cardVisible('target')"
            :class="cardClass('target', 'analytic-span-4')"
            title="Target konfigurasi"
            :definition="targetDefinition"
            :empty="charts.targets.length === 0"
            caption="Tabel target"
            :columns="[{ key: 'nama', label: 'Konfigurasi' }, { key: 'unik', label: 'Unik' }, { key: 'target', label: 'Target' }]"
            :rows="charts.targets.map((item) => ({ nama: item.name, unik: formatCount(item.unique), target: item.target > 0 ? formatCount(item.target) : 'tidak tersedia' }))"
        >
            <AnalyticChart :option="targetOption(charts.targets, theme, animation)" />
        </ChartCard>
        <p :class="cardClass('catatan', 'analytic-span-12')" class="text-sm text-slate-600">
            {{ charts.target_aggregate.label }}: {{ formatCount(charts.target_aggregate.unique) }}/{{ charts.target_aggregate.target > 0 ? formatCount(charts.target_aggregate.target) : 'tidak tersedia' }}.
            {{ charts.comparison.reason }}
            <template v-if="charts.comparison.volume_percent !== null"> Perubahan volume {{ formatDecimal(charts.comparison.volume_percent, 2) }}%.</template>
            <template v-if="charts.comparison.index_points !== null"> Selisih poin IPKP {{ formatDecimal(charts.comparison.index_points, 2) }}.</template>
        </p>
        <ChartCard
            v-if="cardVisible('nrr-spkp')"
            :class="cardClass('nrr-spkp', 'analytic-span-6')"
            title="NRR unsur SPKP"
            definition="Sembilan unsur pada skala 1–4 bila datanya ada. Tidak Berlaku bukan nol. Indeks kosong bila ada unsur tanpa jawaban valid."
            :empty="charts.elements.spkp.length === 0"
            caption="Tabel unsur SPKP"
            :columns="[{ key: 'unsur', label: 'Unsur' }, { key: 'nrr', label: 'NRR' }, { key: 'indeks', label: 'Indeks' }]"
            :rows="elementRows(charts.elements.spkp)"
        >
            <AnalyticChart :option="elementOption(charts.elements.spkp, theme, animation, theme.ipkp)" />
        </ChartCard>
        <ChartCard
            v-if="cardVisible('nrr-spak')"
            :class="cardClass('nrr-spak', 'analytic-span-6')"
            title="NRR unsur SPAK"
            definition="Lima unsur SPAK terpisah dari IPKP."
            :empty="charts.elements.spak.length === 0"
            caption="Tabel unsur SPAK"
            :columns="[{ key: 'unsur', label: 'Unsur' }, { key: 'nrr', label: 'NRR' }, { key: 'indeks', label: 'Indeks' }]"
            :rows="elementRows(charts.elements.spak)"
        >
            <AnalyticChart :option="elementOption(charts.elements.spak, theme, animation, theme.ipak)" />
        </ChartCard>
        <div v-if="presentation === 'tabs'" class="analytic-switch analytic-span-12 analytic-order-8" role="group" aria-label="Kelompok demografi">
            <button v-for="tab in lowerTabs" :key="tab.id" type="button" :aria-pressed="lower === tab.id" @click="lower = tab.id">{{ tab.label }}</button>
        </div>
        <ChartCard
            v-if="cardVisible('distribusi')"
            :class="cardClass('distribusi', 'analytic-span-6')"
            :title="distributionFamily === 'spkp' ? 'Distribusi jawaban SPKP' : 'Distribusi jawaban SPAK'"
            definition="Skor 1–4 per unsur. Tabel mengikuti NRR: unsur, NRR, dan indeks NRR kali 25."
            :empty="distributionElements.length === 0"
            caption="Tabel distribusi jawaban"
            :columns="[{ key: 'unsur', label: 'Unsur' }, { key: 'nrr', label: 'NRR' }, { key: 'indeks', label: 'Indeks' }]"
            :rows="elementRows(distributionElements)"
        >
            <template #actions>
                <div class="analytic-segment" role="group" aria-label="Keluarga distribusi">
                    <button type="button" :aria-pressed="distributionFamily === 'spkp'" @click="distributionFamily = 'spkp'">SPKP</button>
                    <button type="button" :aria-pressed="distributionFamily === 'spak'" @click="distributionFamily = 'spak'">SPAK</button>
                </div>
            </template>
            <AnalyticChart :option="distributionOption(distributionElements, theme, animation)" />
        </ChartCard>
        <ChartCard
            v-if="presentation !== 'tabs'"
            class="analytic-span-6"
            title="Desa/Kelurahan Terbaik"
            definition="Lima belas desa atau kelurahan dengan IPKP tertinggi pada filter. Bukan peringkat resmi. Basis kecil berarti kurang dari 5 pengiriman."
            :loading="lowerLoading"
            :error="lowerError"
            :empty="!lowerLoading && (units?.length ?? 0) === 0"
            caption="Tabel desa atau kelurahan terbaik"
            :columns="[{ key: 'nama', label: 'Desa/Kelurahan' }, { key: 'pengiriman', label: 'Pengiriman' }, { key: 'unik', label: 'Unik' }, { key: 'ipkp', label: 'IPKP' }, { key: 'ipak', label: 'IPAK' }]"
            :rows="(units ?? []).map((item) => ({ nama: item.name, pengiriman: formatCount(item.submissions), unik: formatCount(item.unique), ipkp: formatDecimal(item.ipkp, 2), ipak: formatDecimal(item.ipak, 2) }))"
            @retry="loadLower"
        >
            <AnalyticChart v-if="units" :option="unitOption(units, theme, animation)" />
        </ChartCard>
        <ChartCard
            v-if="cardVisible('kelamin')"
            :class="cardClass('kelamin', 'analytic-span-6')"
            title="Komposisi jenis kelamin"
            :definition="demographics?.note ?? 'Memuat komposisi pengiriman.'"
            :loading="lowerLoading"
            :error="lowerError"
            :empty="!lowerLoading && (demographics?.sex.length ?? 0) === 0"
            caption="Tabel jenis kelamin"
            :columns="[{ key: 'nama', label: 'Kategori' }, { key: 'jumlah', label: 'Pengiriman' }, { key: 'persen', label: 'Persen' }]"
            :rows="sliceRows(demographics?.sex ?? [])"
            @retry="loadLower"
        >
            <div v-if="demographics" class="analytic-gender">
                <AnalyticChart :option="maleGauge" />
                <AnalyticChart :option="femaleGauge" />
            </div>
        </ChartCard>
        <ChartCard
            v-if="cardVisible('usia')"
            :class="cardClass('usia', 'analytic-span-6')"
            title="Komposisi usia"
            :definition="demographics?.note ?? 'Memuat komposisi pengiriman.'"
            :loading="lowerLoading"
            :error="lowerError"
            :empty="!lowerLoading && (demographics?.age.length ?? 0) === 0"
            caption="Tabel usia"
            :columns="[{ key: 'nama', label: 'Kelompok' }, { key: 'jumlah', label: 'Pengiriman' }, { key: 'persen', label: 'Persen' }]"
            :rows="sliceRows(demographics?.age ?? [])"
            @retry="loadLower"
        >
            <AnalyticChart v-if="demographics" :option="pieOption(demographics.age, theme, animation, 'Usia')" />
        </ChartCard>
        <ChartCard
            v-if="cardVisible('pendidikan')"
            :class="cardClass('pendidikan', 'analytic-span-6')"
            title="Komposisi pendidikan"
            definition="Snapshot pendidikan pada pengiriman. Sel kecil tidak dipublikasikan."
            :loading="lowerLoading"
            :error="lowerError"
            :empty="!lowerLoading && (demographics?.education.length ?? 0) === 0"
            caption="Tabel pendidikan"
            :columns="[{ key: 'nama', label: 'Pendidikan' }, { key: 'jumlah', label: 'Pengiriman' }, { key: 'persen', label: 'Persen' }]"
            :rows="sliceRows(demographics?.education ?? [])"
            @retry="loadLower"
        >
            <AnalyticChart v-if="demographics" :option="demographicOption(demographics.education, theme, animation, 'Pengiriman')" />
        </ChartCard>
        <ChartCard
            v-if="cardVisible('pekerjaan')"
            :class="cardClass('pekerjaan', 'analytic-span-6')"
            title="Komposisi pekerjaan"
            definition="Snapshot pekerjaan pada pengiriman. Bukan profil terkini."
            :loading="lowerLoading"
            :error="lowerError"
            :empty="!lowerLoading && (demographics?.occupation.length ?? 0) === 0"
            caption="Tabel pekerjaan"
            :columns="[{ key: 'nama', label: 'Pekerjaan' }, { key: 'jumlah', label: 'Pengiriman' }, { key: 'persen', label: 'Persen' }]"
            :rows="sliceRows(demographics?.occupation ?? [])"
            @retry="loadLower"
        >
            <AnalyticChart v-if="demographics" :option="demographicOption(demographics.occupation, theme, animation, 'Pengiriman')" />
        </ChartCard>
    </div>
    <article v-if="drill" class="analytic-card analytic-places">
        <header class="analytic-card-head">
            <div class="min-w-0">
                <h2>{{ places?.title ?? 'Wilayah' }}</h2>
                <p class="analytic-definition">NRR SPKP pada skala 1–4. Indeks adalah NRR kali 25. Hanya konfigurasi yang responden uniknya mencapai target. Bukan peringkat resmi.</p>
            </div>
            <div class="analytic-card-actions">
                <button type="button" class="analytic-btn-soft" :aria-pressed="showPlaceTable" :disabled="placesLoading || placesError" @click="showPlaceTable = !showPlaceTable">
                    {{ showPlaceTable ? 'Tampilkan grafik' : 'Tampilkan tabel angka' }}
                </button>
            </div>
        </header>
        <div class="analytic-card-body">
            <p v-if="placesLoading" class="analytic-state">Memuat penelusuran.</p>
            <p v-else-if="placesError" class="analytic-state">Penelusuran gagal dimuat. <button type="button" class="analytic-btn-soft" @click="loadLower">Coba lagi</button></p>
            <p v-else-if="(places?.rows.length ?? 0) === 0" class="analytic-state">Belum ada data pada tingkat ini.</p>
            <template v-else>
                <div v-if="!showPlaceTable" class="analytic-plot analytic-place-plot" :style="{ height: placeHeight }">
                    <AnalyticChart :option="placeOption" />
                </div>
                <div v-show="showPlaceTable" class="analytic-table-wrap" tabindex="0">
                    <table class="analytic-table">
                        <caption>{{ places?.title }}</caption>
                        <thead>
                            <tr>
                                <th scope="col">{{ places?.title }}</th>
                                <th scope="col">Jumlah responden</th>
                                <th scope="col">NRR</th>
                                <th scope="col">Indeks</th>
                                <th v-if="places?.param" scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="row in places?.rows ?? []" :key="row.id">
                                <td>{{ row.name }}</td>
                                <td>{{ formatCount(row.responden) }}</td>
                                <td>{{ row.nrr ?? 'belum tersedia' }}</td>
                                <td>{{ row.indeks ?? 'belum tersedia' }}</td>
                                <td v-if="places?.param">
                                    <button type="button" class="analytic-detail" :title="`Lihat rincian ${row.name}`" @click="openPlace(row.id)">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 5h5v5h-2V8.4l-6.3 6.3-1.4-1.4L15.6 7H14V5zM5 7h6v2H7v8h8v-4h2v6H5V7z" /></svg>
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </template>
        </div>
    </article>
</template>
