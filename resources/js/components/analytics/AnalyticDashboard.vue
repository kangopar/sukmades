<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch } from 'vue';
import AnalyticChart from '@/components/analytics/AnalyticChart.vue';
import ChartCard from '@/components/analytics/ChartCard.vue';
import ChartDataTable from '@/components/analytics/ChartDataTable.vue';
import DataFreshness from '@/components/analytics/DataFreshness.vue';
import MethodologyNote from '@/components/analytics/MethodologyNote.vue';
import MetricCard from '@/components/analytics/MetricCard.vue';
import ReportFilterBar from '@/components/analytics/ReportFilterBar.vue';
import {
    demographicOption,
    distributionOption,
    donutOption,
    elementOption,
    genderGaugeOption,
    pieOption,
    targetOption,
    trendOption,
    unitOption,
    volumeOption,
} from '@/components/analytics/chartOptions';
import {
    distributionTable,
    elementTable,
    serviceTable,
    sliceTable,
    targetTable,
    trendTable,
    unitTable,
    volumeTable,
} from '@/components/analytics/analyticTables';
import { useChartTheme } from '@/components/analytics/useChartTheme';
import { useAnalyticDemo } from '@/composables/useAnalyticDemo';
import { grainLabels, grainsForSpan, type VolumeGrain } from '@/data/analyticDemo';

const page = usePage();
const reportHref = computed(() =>
    page.url.split('?')[0].startsWith('/demo/') ? '/demo/admin/laporan' : '/admin/laporan',
);
const { scenario, draft, model, choices, apply, reset, retry } = useAnalyticDemo();
const { reduced, theme } = useChartTheme();
const volumeGrain = ref<VolumeGrain>('bulanan');
const trendGrain = ref<VolumeGrain>('bulanan');
const distributionFamily = ref<'spkp' | 'spak'>('spkp');
const lowerReady = ref(false);
const panel = ref<'distribusi' | 'unit' | 'demografi'>('distribusi');
const tabs = ['distribusi', 'unit', 'demografi'] as const;

onMounted(() => {
    window.setTimeout(() => {
        lowerReady.value = true;
    }, 200);
});

const showLower = computed(() => lowerReady.value || model.value.error);
const volumeGrains = computed(() => grainsForSpan(model.value.spanDays));
const volumePoints = computed(() => model.value.volume[volumeGrain.value]);
const trendPoints = computed(() => model.value.trend[trendGrain.value]);
const animate = computed(() => !reduced.value);
const volumeChart = computed(() => volumeOption(volumePoints.value, theme.value, animate.value));
const trendChart = computed(() => trendOption(trendPoints.value, theme.value, animate.value));
const spkpChart = computed(() =>
    elementOption(model.value.elements.spkp, theme.value, animate.value, theme.value.ipkp),
);
const spakChart = computed(() =>
    elementOption(model.value.elements.spak, theme.value, animate.value, theme.value.ipak),
);
const distributionElements = computed(() => model.value.elements[distributionFamily.value]);
const distributionChart = computed(() =>
    distributionOption(distributionElements.value, theme.value, animate.value),
);
const donutChart = computed(() => donutOption(model.value.services, theme.value, animate.value));
const targetChart = computed(() => targetOption(model.value.targets, theme.value, animate.value));
const unitChart = computed(() => unitOption(model.value.units, theme.value, animate.value));
const educationChart = computed(() =>
    demographicOption(model.value.education, theme.value, animate.value, 'Pendidikan'),
);
const ageChart = computed(() => pieOption(model.value.age, theme.value, animate.value, 'Usia'));
const occupationChart = computed(() =>
    demographicOption(model.value.occupation, theme.value, animate.value, 'Pekerjaan'),
);
const topChart = computed(() => unitOption(model.value.topUnits, theme.value, animate.value));
const male = computed(() => model.value.gender.find((item) => item.label === 'Laki-laki'));
const female = computed(() => model.value.gender.find((item) => item.label === 'Perempuan'));
const maleGauge = computed(() =>
    genderGaugeOption(
        'Laki-laki',
        male.value?.percent ?? 0,
        male.value?.count ?? 0,
        theme.value.male,
        theme.value,
        animate.value,
    ),
);
const femaleGauge = computed(() =>
    genderGaugeOption(
        'Perempuan',
        female.value?.percent ?? 0,
        female.value?.count ?? 0,
        theme.value.female,
        theme.value,
        animate.value,
    ),
);
const recentColumns = [
    { key: 'name', label: 'Nama responden' },
    { key: 'unit', label: 'Desa atau kelurahan' },
    { key: 'service', label: 'Layanan' },
    { key: 'at', label: 'Waktu survei' },
    { key: 'ipkp', label: 'IPKP' },
    { key: 'ipak', label: 'IPAK' },
];

watch(volumeGrains, (grains) => {
    const next = grains[0] ?? 'bulanan';

    if (!grains.includes(volumeGrain.value)) {
        volumeGrain.value = next;
    }

    if (!grains.includes(trendGrain.value)) {
        trendGrain.value = next;
    }
});

const volumeRows = computed(() => (model.value.empty ? [] : volumeTable(volumePoints.value).rows));
const trendRows = computed(() => (model.value.empty ? [] : trendTable(trendPoints.value).rows));

function moveTab(event: KeyboardEvent): void {
    if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') {
        return;
    }

    event.preventDefault();
    const index = tabs.indexOf(panel.value);
    const next =
        event.key === 'ArrowRight'
            ? tabs[(index + 1) % tabs.length]
            : tabs[(index - 1 + tabs.length) % tabs.length];

    if (next) {
        panel.value = next;
        document.getElementById(`tab-${next}`)?.focus();
    }
}
</script>

<template>
    <section class="analytic-page">
        <p class="analytic-demo-flag">Demo. Bukan data operasional.</p>
        <header class="analytic-heading">
            <div>
                <h1>Dasbor SUKMA DES</h1>
                <p>{{ model.scopeLabel }}</p>
            </div>
            <DataFreshness
                :label="model.freshnessLabel"
                :note="model.freshnessNote"
                :cutoff="model.cutoffLabel"
                :context-id="model.contextId"
            />
        </header>
        <ReportFilterBar
            :scenario="scenario"
            :draft="draft"
            :districts="choices.districts"
            :units="choices.units"
            :services="choices.services"
            :configurations="choices.configurations"
            @update:scenario="scenario = $event"
            @update:draft="Object.assign(draft, $event)"
            @apply="apply"
            @reset="reset"
        />
        <div class="analytic-grid">
            <div v-for="item in model.kpis" :key="item.key" class="analytic-kpi">
                <MetricCard :label="item.label" :value="model.error ? '—' : item.value" :hint="item.hint" />
            </div>
            <div class="analytic-span-8">
                <ChartCard
                    title="Volume pengiriman"
                    definition="Pengiriman valid per bulan, pekan, atau hari. Hari tanpa pengiriman di dalam jendela yang sudah diproses bernilai nol. Tanggal setelah batas hitung tidak diisi nol."
                    :error="model.error"
                    :empty="model.empty"
                    :stale="model.stale"
                    caption="Tabel volume pengiriman demo"
                    :columns="volumeTable(volumePoints).columns"
                    :rows="volumeRows"
                    @retry="retry"
                >
                    <template #actions>
                        <div class="analytic-segment" role="group" aria-label="Rentang volume">
                            <button
                                v-for="grain in volumeGrains"
                                :key="`volume-${grain}`"
                                type="button"
                                :aria-pressed="volumeGrain === grain"
                                @click="volumeGrain = grain"
                            >
                                {{ grainLabels[grain] }}
                            </button>
                        </div>
                    </template>
                    <AnalyticChart :option="volumeChart" />
                </ChartCard>
            </div>
            <div class="analytic-span-4">
                <ChartCard
                    title="Komposisi layanan"
                    :definition="`Pengiriman valid menurut layanan. Satu pengiriman satu layanan. ${model.serviceCaption} Bukan tingkat partisipasi.`"
                    :error="model.error"
                    :empty="model.empty || model.services.length === 0"
                    :stale="model.stale"
                    caption="Tabel komposisi layanan demo"
                    :columns="serviceTable(model.services).columns"
                    :rows="model.empty ? [] : serviceTable(model.services).rows"
                    @retry="retry"
                >
                    <AnalyticChart :option="donutChart" />
                </ChartCard>
            </div>
            <div class="analytic-span-8">
                <ChartCard
                    title="Tren IPKP dan IPAK"
                    definition="Dua seri konversi pada skala 25–100. Indeks tidak digabung. Celah tanpa jawaban tidak dihubungkan. Menyembunyikan legenda hanya mengubah tampilan."
                    :error="model.error"
                    :empty="model.empty"
                    :stale="model.stale"
                    caption="Tabel tren IPKP dan IPAK demo"
                    :columns="trendTable(trendPoints).columns"
                    :rows="trendRows"
                    @retry="retry"
                >
                    <template #actions>
                        <div class="analytic-segment" role="group" aria-label="Rentang indeks">
                            <button
                                v-for="grain in volumeGrains"
                                :key="`tren-${grain}`"
                                type="button"
                                :aria-pressed="trendGrain === grain"
                                @click="trendGrain = grain"
                            >
                                {{ grainLabels[grain] }}
                            </button>
                        </div>
                    </template>
                    <AnalyticChart :option="trendChart" />
                </ChartCard>
            </div>
            <div class="analytic-span-4">
                <ChartCard
                    title="Pencapaian target unik"
                    definition="Responden unik dibagi target unik tiap konfigurasi. Pengulangan tidak menambah pencapaian. Target nol berstatus tidak tersedia. Nilai di atas 100% tetap terlihat."
                    :error="model.error"
                    :empty="model.empty"
                    :stale="model.stale"
                    caption="Tabel pencapaian target demo"
                    :columns="targetTable(model.targets).columns"
                    :rows="model.empty ? [] : targetTable(model.targets).rows"
                    @retry="retry"
                >
                    <AnalyticChart :option="targetChart" />
                </ChartCard>
            </div>
            <div v-if="showLower" class="analytic-span-6">
                <ChartCard
                    title="NRR unsur SPKP"
                    definition="Sembilan unsur SPKP pada skala 1–4. Tidak Berlaku tidak menjadi nol."
                    :error="model.error"
                    :empty="model.empty"
                    :stale="model.stale"
                    caption="Tabel NRR SPKP demo"
                    :columns="elementTable(model.elements.spkp).columns"
                    :rows="model.empty ? [] : elementTable(model.elements.spkp).rows"
                    @retry="retry"
                >
                    <AnalyticChart :option="spkpChart" />
                </ChartCard>
            </div>
            <div v-if="showLower" class="analytic-span-6">
                <ChartCard
                    title="NRR unsur SPAK"
                    definition="Lima unsur SPAK pada panel terpisah, skala 1–4."
                    :error="model.error"
                    :empty="model.empty"
                    :stale="model.stale"
                    caption="Tabel NRR SPAK demo"
                    :columns="elementTable(model.elements.spak).columns"
                    :rows="model.empty ? [] : elementTable(model.elements.spak).rows"
                    @retry="retry"
                >
                    <AnalyticChart :option="spakChart" />
                </ChartCard>
            </div>
            <div v-if="showLower" class="analytic-span-6">
                <ChartCard
                    title="Lima desa atau kelurahan terbaik"
                    definition="Urutan menurut konversi IPKP pada filter. Bukan peringkat resmi. Basis kecil berarti kurang dari 5 pengiriman valid."
                    :error="model.error"
                    :empty="model.empty || model.topUnits.length === 0"
                    :stale="model.stale"
                    caption="Tabel lima unit terbaik demo"
                    :columns="unitTable(model.topUnits).columns"
                    :rows="model.empty ? [] : unitTable(model.topUnits).rows"
                    @retry="retry"
                >
                    <AnalyticChart :option="topChart" />
                </ChartCard>
            </div>
            <div v-if="showLower" class="analytic-span-6">
                <article class="analytic-card analytic-recent">
                    <header class="analytic-card-head">
                        <div class="min-w-0">
                            <h2>Lima belas survei terakhir</h2>
                            <p class="analytic-definition">
                                Pengiriman terbaru pada filter. Nama fiktif hanya ada di mockup ini, bukan
                                data penduduk dan bukan NIK. Waktu dalam WIB. IPKP dan IPAK dihitung dari
                                pengiriman itu.
                            </p>
                        </div>
                        <p v-if="model.stale" class="analytic-stale">Tertunda</p>
                    </header>
                    <ChartDataTable
                        caption="Lima belas survei terakhir demo"
                        :columns="recentColumns"
                        :rows="model.empty || model.error ? [] : model.recent"
                    />
                </article>
            </div>
            <div v-else class="analytic-span-12">
                <ChartCard
                    title="Panel bawah"
                    definition="Distribusi, unsur, dan perbandingan dimuat setelah kartu utama."
                    loading
                    caption="Memuat"
                    :columns="[]"
                    :rows="[]"
                />
            </div>
        </div>
        <div v-if="showLower" class="analytic-tabs">
            <div role="tablist" aria-label="Panel tambahan demo" class="analytic-tablist">
                <button
                    id="tab-distribusi"
                    type="button"
                    class="analytic-tab"
                    role="tab"
                    :aria-selected="panel === 'distribusi'"
                    aria-controls="panel-distribusi"
                    @click="panel = 'distribusi'"
                    @keydown="moveTab"
                >
                    Distribusi jawaban
                </button>
                <button
                    id="tab-unit"
                    type="button"
                    class="analytic-tab"
                    role="tab"
                    :aria-selected="panel === 'unit'"
                    aria-controls="panel-unit"
                    @click="panel = 'unit'"
                    @keydown="moveTab"
                >
                    Perbandingan unit
                </button>
                <button
                    id="tab-demografi"
                    type="button"
                    class="analytic-tab"
                    role="tab"
                    :aria-selected="panel === 'demografi'"
                    aria-controls="panel-demografi"
                    @click="panel = 'demografi'"
                    @keydown="moveTab"
                >
                    Demografi
                </button>
            </div>
            <div v-if="panel === 'distribusi'" id="panel-distribusi" role="tabpanel" aria-labelledby="tab-distribusi">
                <ChartCard
                    :title="distributionFamily === 'spkp' ? 'Distribusi jawaban SPKP' : 'Distribusi jawaban SPAK'"
                    definition="Skor 1–4 per unsur, 100% dari jawaban valid. Jumlah valid dan Tidak Berlaku ada di luar tumpukan. Pola bukan hanya warna."
                    :error="model.error"
                    :empty="model.empty"
                    :stale="model.stale"
                    caption="Tabel distribusi jawaban demo"
                    :columns="distributionTable(distributionElements).columns"
                    :rows="model.empty ? [] : distributionTable(distributionElements).rows"
                    @retry="retry"
                >
                    <template #actions>
                        <div class="analytic-segment" role="group" aria-label="Keluarga distribusi">
                            <button
                                type="button"
                                :aria-pressed="distributionFamily === 'spkp'"
                                @click="distributionFamily = 'spkp'"
                            >
                                SPKP
                            </button>
                            <button
                                type="button"
                                :aria-pressed="distributionFamily === 'spak'"
                                @click="distributionFamily = 'spak'"
                            >
                                SPAK
                            </button>
                        </div>
                    </template>
                    <AnalyticChart :option="distributionChart" />
                </ChartCard>
            </div>
            <div v-else-if="panel === 'unit'" id="panel-unit" role="tabpanel" aria-labelledby="tab-unit">
                <ChartCard
                    title="Perbandingan unit"
                    definition="Urutan mengikuti nama unit. Basis kecil berarti kurang dari 5 pengiriman valid. Ini bukan peringkat resmi."
                    :error="model.error"
                    :empty="model.empty || model.units.length === 0"
                    :stale="model.stale"
                    caption="Tabel perbandingan unit demo"
                    :columns="unitTable(model.units).columns"
                    :rows="model.empty ? [] : unitTable(model.units).rows"
                    @retry="retry"
                >
                    <AnalyticChart :option="unitChart" />
                </ChartCard>
            </div>
            <div v-else id="panel-demografi" role="tabpanel" aria-labelledby="tab-demografi" class="analytic-grid">
                <div class="analytic-span-6">
                    <ChartCard
                        title="Komposisi usia"
                        definition="Kelompok usia tidak saling tumpang tindih. Sumbernya snapshot pengiriman."
                        :error="model.error"
                        :empty="model.empty"
                        :stale="model.stale"
                        caption="Tabel usia demo"
                        :columns="sliceTable(model.age, 'Usia').columns"
                        :rows="model.empty ? [] : sliceTable(model.age, 'Usia').rows"
                        @retry="retry"
                    >
                        <AnalyticChart :option="ageChart" />
                    </ChartCard>
                </div>
                <div class="analytic-span-6">
                    <ChartCard
                        title="Komposisi jenis kelamin"
                        definition="Komposisi pengiriman berdasarkan snapshot, bukan profil terkini dan bukan partisipasi penduduk. Penyebutnya pengiriman valid."
                        :error="model.error"
                        :empty="model.empty || model.gender.length === 0"
                        :stale="model.stale"
                        caption="Tabel jenis kelamin demo"
                        :columns="sliceTable(model.sex, 'Jenis kelamin').columns"
                        :rows="model.empty ? [] : sliceTable(model.sex, 'Jenis kelamin').rows"
                        @retry="retry"
                    >
                        <div class="analytic-gender">
                            <AnalyticChart :option="maleGauge" />
                            <AnalyticChart :option="femaleGauge" />
                        </div>
                    </ChartCard>
                </div>
                <div class="analytic-span-6">
                    <ChartCard
                        title="Komposisi pendidikan"
                        definition="Komposisi pengiriman berdasarkan snapshot, bukan profil terkini. Penyebutnya pengiriman valid."
                        :error="model.error"
                        :empty="model.empty"
                        :stale="model.stale"
                        caption="Tabel pendidikan demo"
                        :columns="sliceTable(model.education, 'Pendidikan').columns"
                        :rows="model.empty ? [] : sliceTable(model.education, 'Pendidikan').rows"
                        @retry="retry"
                    >
                        <AnalyticChart :option="educationChart" />
                    </ChartCard>
                </div>
                <div class="analytic-span-6">
                    <ChartCard
                        title="Komposisi pekerjaan"
                        definition="Komposisi pengiriman berdasarkan snapshot pekerjaan, bukan profil terkini. Nama mengikuti katalog pekerjaan yang sudah ada."
                        :error="model.error"
                        :empty="model.empty"
                        :stale="model.stale"
                        caption="Tabel pekerjaan demo"
                        :columns="sliceTable(model.occupation, 'Pekerjaan').columns"
                        :rows="model.empty ? [] : sliceTable(model.occupation, 'Pekerjaan').rows"
                        @retry="retry"
                    >
                        <AnalyticChart :option="occupationChart" />
                    </ChartCard>
                </div>
            </div>
        </div>
        <MethodologyNote />
        <p class="analytic-links">
            <Link :href="reportHref">Buka laporan rinci demo</Link>
        </p>
    </section>
</template>
