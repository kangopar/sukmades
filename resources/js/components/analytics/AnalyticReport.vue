<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue';
import AnalyticChart from '@/components/analytics/AnalyticChart.vue';
import ChartCard from '@/components/analytics/ChartCard.vue';
import DataFreshness from '@/components/analytics/DataFreshness.vue';
import ExportStatus from '@/components/analytics/ExportStatus.vue';
import MethodologyNote from '@/components/analytics/MethodologyNote.vue';
import MetricCard from '@/components/analytics/MetricCard.vue';
import ReportFilterBar from '@/components/analytics/ReportFilterBar.vue';
import {
    demographicOption,
    distributionOption,
    elementOption,
    genderGaugeOption,
    pieOption,
    trendOption,
    unitOption,
} from '@/components/analytics/chartOptions';
import {
    distributionTable,
    elementTable,
    proofTable,
    sliceTable,
    trendTable,
    unitTable,
} from '@/components/analytics/analyticTables';
import { useChartTheme } from '@/components/analytics/useChartTheme';
import { useAnalyticDemo } from '@/composables/useAnalyticDemo';
import { grainLabels, grainsForSpan, type AnalyticFamily, type VolumeGrain } from '@/data/analyticDemo';

const { scenario, draft, model, choices, apply, reset, retry } = useAnalyticDemo();
const { reduced, theme } = useChartTheme();
const family = ref<AnalyticFamily>('spkp');
const grain = ref<VolumeGrain>('bulanan');
const detailReady = ref(false);
const extra = ref<'unsur' | 'unit' | 'demo'>('unsur');

onMounted(() => {
    window.setTimeout(() => {
        detailReady.value = true;
    }, 200);
});

const showDetail = computed(() => detailReady.value || model.value.error);
const grains = computed(() => grainsForSpan(model.value.spanDays));
const elements = computed(() => model.value.elements[family.value]);
const trendPoints = computed(() => model.value.trend[grain.value]);
const animate = computed(() => !reduced.value);
const trendChart = computed(() => trendOption(trendPoints.value, theme.value, animate.value));
const elementChart = computed(() =>
    elementOption(
        elements.value,
        theme.value,
        animate.value,
        family.value === 'spkp' ? theme.value.ipkp : theme.value.ipak,
    ),
);
const distributionChart = computed(() =>
    distributionOption(elements.value, theme.value, animate.value),
);
const unitChart = computed(() => unitOption(model.value.units, theme.value, animate.value));
const educationChart = computed(() =>
    demographicOption(model.value.education, theme.value, animate.value, 'Pendidikan'),
);
const ageChart = computed(() => pieOption(model.value.age, theme.value, animate.value, 'Usia'));
const occupationChart = computed(() =>
    demographicOption(model.value.occupation, theme.value, animate.value, 'Pekerjaan'),
);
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

watch(grains, (options) => {
    if (!options.includes(grain.value)) {
        grain.value = options[0] ?? 'bulanan';
    }
});
const proof = computed(() => proofTable(elements.value));
const familyName = computed(() => (family.value === 'spkp' ? 'IPKP' : 'IPAK'));

function moveFamily(event: KeyboardEvent): void {
    if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') {
        return;
    }

    event.preventDefault();
    family.value = family.value === 'spkp' ? 'spak' : 'spkp';
    document.getElementById(`keluarga-${family.value}`)?.focus();
}

function moveExtra(event: KeyboardEvent): void {
    const tabs = ['unsur', 'unit', 'demo'] as const;

    if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') {
        return;
    }

    event.preventDefault();
    const index = tabs.indexOf(extra.value);
    const next =
        event.key === 'ArrowRight'
            ? tabs[(index + 1) % tabs.length]
            : tabs[(index - 1 + tabs.length) % tabs.length];

    if (next) {
        extra.value = next;
        document.getElementById(`ekstra-${next}`)?.focus();
    }
}
</script>

<template>
    <section class="analytic-page">
        <p class="analytic-demo-flag">Demo. Bukan data operasional.</p>
        <header class="analytic-heading">
            <div>
                <h1>Laporan {{ familyName }}</h1>
                <p>SKM/IKM tidak tersedia pada mockup ini.</p>
                <p>{{ model.scopeLabel }} · {{ model.periodLabel }}</p>
                <p>{{ model.versionLabel }}</p>
            </div>
            <DataFreshness
                :label="model.freshnessLabel"
                :note="model.freshnessNote"
                :cutoff="model.cutoffLabel"
                :context-id="model.contextId"
            />
        </header>
        <div role="tablist" aria-label="Keluarga laporan" class="analytic-tablist">
            <button
                id="keluarga-spkp"
                type="button"
                class="analytic-tab"
                role="tab"
                :aria-selected="family === 'spkp'"
                @click="family = 'spkp'"
                @keydown="moveFamily"
            >
                IPKP
            </button>
            <button
                id="keluarga-spak"
                type="button"
                class="analytic-tab"
                role="tab"
                :aria-selected="family === 'spak'"
                @click="family = 'spak'"
                @keydown="moveFamily"
            >
                IPAK
            </button>
        </div>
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
            <div v-for="item in model.familyKpis[family]" :key="item.key" class="analytic-kpi">
                <MetricCard :label="item.label" :value="model.error ? '—' : item.value" :hint="item.hint" />
            </div>
        </div>
        <div class="analytic-stack">
            <ChartCard
                :title="`Tren ${familyName}`"
                definition="IPKP dan IPAK tetap dua seri. Agregat pekan dihitung ulang dari pengiriman, bukan rata-rata NRR harian."
                :error="model.error"
                :empty="model.empty"
                :stale="model.stale"
                caption="Tabel tren laporan demo"
                :columns="trendTable(trendPoints).columns"
                :rows="model.empty ? [] : trendTable(trendPoints).rows"
                @retry="retry"
            >
                <template #actions>
                    <div class="analytic-segment" role="group" aria-label="Rentang tren">
                        <button
                            v-for="option in grains"
                            :key="option"
                            type="button"
                            :aria-pressed="grain === option"
                            @click="grain = option"
                        >
                            {{ grainLabels[option] }}
                        </button>
                    </div>
                </template>
                <AnalyticChart :option="trendChart" />
            </ChartCard>
            <div v-if="!showDetail" class="analytic-card" aria-busy="true">
                <p role="status">Memuat unsur, distribusi, dan tabel…</p>
            </div>
            <template v-else>
                <div role="tablist" aria-label="Rincian laporan" class="analytic-tablist">
                    <button
                        id="ekstra-unsur"
                        type="button"
                        class="analytic-tab"
                        role="tab"
                        :aria-selected="extra === 'unsur'"
                        @click="extra = 'unsur'"
                        @keydown="moveExtra"
                    >
                        Unsur
                    </button>
                    <button
                        id="ekstra-unit"
                        type="button"
                        class="analytic-tab"
                        role="tab"
                        :aria-selected="extra === 'unit'"
                        @click="extra = 'unit'"
                        @keydown="moveExtra"
                    >
                        Unit
                    </button>
                    <button
                        id="ekstra-demo"
                        type="button"
                        class="analytic-tab"
                        role="tab"
                        :aria-selected="extra === 'demo'"
                        @click="extra = 'demo'"
                        @keydown="moveExtra"
                    >
                        Demografi
                    </button>
                </div>
                <template v-if="extra === 'unsur'">
                    <ChartCard
                        :title="`NRR ${familyName}`"
                        definition="Nilai unsur pada keluarga yang sedang dibuka. Skala 1–4."
                        :error="model.error"
                        :empty="model.empty"
                        :stale="model.stale"
                        :caption="`Tabel unsur ${familyName}`"
                        :columns="elementTable(elements).columns"
                        :rows="model.empty ? [] : elementTable(elements).rows"
                        @retry="retry"
                    >
                        <AnalyticChart :option="elementChart" />
                    </ChartCard>
                    <ChartCard
                        title="Distribusi jawaban"
                        definition="Tumpukan 100% skor 1–4. Jumlah valid dan Tidak Berlaku ditampilkan terpisah."
                        :error="model.error"
                        :empty="model.empty"
                        :stale="model.stale"
                        caption="Tabel distribusi laporan demo"
                        :columns="distributionTable(elements).columns"
                        :rows="model.empty ? [] : distributionTable(elements).rows"
                        @retry="retry"
                    >
                        <AnalyticChart :option="distributionChart" />
                    </ChartCard>
                    <div class="analytic-table-wrap" tabindex="0">
                        <table class="analytic-table">
                            <caption>
                                Tabel rinci unsur {{ familyName }}. Alasan rendah tidak dimuat pada mockup ini.
                            </caption>
                            <thead>
                                <tr>
                                    <th scope="col">Unsur</th>
                                    <th scope="col">Versi</th>
                                    <th scope="col">Jumlah skor</th>
                                    <th scope="col">Jawaban valid</th>
                                    <th scope="col">NRR</th>
                                    <th class="analytic-optional" scope="col">Bobot</th>
                                    <th class="analytic-optional" scope="col">Kontribusi</th>
                                    <th class="analytic-optional" scope="col">1</th>
                                    <th class="analytic-optional" scope="col">2</th>
                                    <th class="analytic-optional" scope="col">3</th>
                                    <th class="analytic-optional" scope="col">4</th>
                                    <th class="analytic-optional" scope="col">NA</th>
                                    <th class="analytic-optional" scope="col">Alasan rendah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-for="row in proof.rows" :key="row.unsur">
                                    <tr>
                                        <th scope="row">{{ row.unsur }}</th>
                                        <td>{{ row.versi }}</td>
                                        <td>{{ row.jumlah }}</td>
                                        <td>{{ row.valid }}</td>
                                        <td>{{ row.nrr }}</td>
                                        <td class="analytic-optional">{{ row.bobot }}</td>
                                        <td class="analytic-optional">{{ row.kontribusi }}</td>
                                        <td class="analytic-optional">{{ row.s1 }}</td>
                                        <td class="analytic-optional">{{ row.s2 }}</td>
                                        <td class="analytic-optional">{{ row.s3 }}</td>
                                        <td class="analytic-optional">{{ row.s4 }}</td>
                                        <td class="analytic-optional">{{ row.na }}</td>
                                        <td class="analytic-optional">{{ row.alasan }}</td>
                                    </tr>
                                    <tr class="analytic-row-more">
                                        <td colspan="5">
                                            <details>
                                                <summary>Rincian {{ row.unsur }}</summary>
                                                <p>Bobot {{ row.bobot }}. Kontribusi {{ row.kontribusi }}.</p>
                                                <p>
                                                    Skor 1–4: {{ row.s1 }}, {{ row.s2 }}, {{ row.s3 }},
                                                    {{ row.s4 }}. NA {{ row.na }}.
                                                </p>
                                                <p>Alasan rendah: {{ row.alasan }}.</p>
                                            </details>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </template>
                <ChartCard
                    v-else-if="extra === 'unit'"
                    title="Perbandingan unit"
                    definition="Bukan peringkat resmi. Basis kecil ditandai pada tabel."
                    :error="model.error"
                    :empty="model.empty || model.units.length === 0"
                    :stale="model.stale"
                    caption="Tabel unit laporan demo"
                    :columns="unitTable(model.units).columns"
                    :rows="model.empty ? [] : unitTable(model.units).rows"
                    @retry="retry"
                >
                    <AnalyticChart :option="unitChart" />
                </ChartCard>
                <div v-else class="analytic-grid">
                    <div class="analytic-span-6">
                        <ChartCard
                            title="Komposisi usia"
                            definition="Kelompok usia tidak saling tumpang tindih."
                            :error="model.error"
                            :empty="model.empty"
                            :stale="model.stale"
                            caption="Tabel usia laporan demo"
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
                            definition="Komposisi pengiriman berdasarkan snapshot, bukan partisipasi penduduk."
                            :error="model.error"
                            :empty="model.empty || model.gender.length === 0"
                            :stale="model.stale"
                            caption="Tabel jenis kelamin laporan demo"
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
                            definition="Komposisi pengiriman berdasarkan snapshot."
                            :error="model.error"
                            :empty="model.empty"
                            :stale="model.stale"
                            caption="Tabel pendidikan laporan demo"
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
                            definition="Komposisi pengiriman berdasarkan snapshot pekerjaan. Nama mengikuti katalog pekerjaan yang sudah ada."
                            :error="model.error"
                            :empty="model.empty"
                            :stale="model.stale"
                            caption="Tabel pekerjaan laporan demo"
                            :columns="sliceTable(model.occupation, 'Pekerjaan').columns"
                            :rows="model.empty ? [] : sliceTable(model.occupation, 'Pekerjaan').rows"
                            @retry="retry"
                        >
                            <AnalyticChart :option="occupationChart" />
                        </ChartCard>
                    </div>
                </div>
            </template>
        </div>
        <ExportStatus
            :status="model.exportStatus"
            :filter-label="model.filterLabel"
            :cutoff="model.cutoffLabel"
            :context-id="model.contextId"
        />
        <MethodologyNote />
    </section>
</template>
