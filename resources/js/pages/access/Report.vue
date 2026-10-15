<script setup lang="ts">
type ElementRow = {
    id: number;
    label: string;
    version_number: number;
    score_sum: string;
    valid_answer_count: number;
    nrr: string | null;
    count_score_1: number;
    count_score_2: number;
    count_score_3: number;
    count_score_4: number;
    not_applicable_count: number;
    low_score_count: number;
};

type Report = {
    family: string;
    index_name: string;
    unit_of_analysis: string;
    method_note: string;
    sampling_note: string;
    official_status: string;
    official_reason: string;
    freshness: string;
    cutoff_event_id: number | null;
    lag: number;
    updated_at: string | null;
    projection_version: string;
    scoring_version: string;
    valid_submissions: number;
    unique_respondents: number;
    cancelled_submissions: number;
    excluded_drafts: number;
    elements: ElementRow[];
    trend: Array<{ date: string; valid_submissions: number }>;
    simulation: {
        label: string;
        available: boolean;
        reason: string;
        index: string | null;
        conversion: string | null;
        rounding: string;
        quality: string;
    };
};

defineProps<{
    report: Report;
    can_read_responses: boolean;
    snapshots: Array<{
        id: number;
        family: string;
        freshness: string;
        cutoff_event_id: number | null;
        scoring_version: string;
        projection_version: string;
        published_at: string | null;
    }>;
}>();
</script>

<template>
    <section class="space-y-4">
        <h1 class="text-2xl font-semibold">Laporan {{ report.family.toUpperCase() }} / {{ report.index_name }}</h1>
        <nav class="flex flex-wrap gap-2 text-sm">
            <a class="rounded border px-3 py-2" href="/admin/laporan?keluarga=skm">SKM</a>
            <a class="rounded border px-3 py-2" href="/admin/laporan?keluarga=spkp">SPKP</a>
            <a class="rounded border px-3 py-2" href="/admin/laporan?keluarga=spak">SPAK</a>
        </nav>
        <p class="rounded-md border border-amber-300 bg-amber-50 p-3 text-sm">
            {{ report.official_status === 'resmi' ? 'Indeks resmi.' : 'Indeks masih tertunda.' }} {{ report.official_reason }}
        </p>
        <dl class="grid gap-3 sm:grid-cols-2">
            <div class="rounded-md border p-3"><dt>Pengiriman valid</dt><dd class="text-xl">{{ report.valid_submissions }}</dd></div>
            <div class="rounded-md border p-3"><dt>Responden unik</dt><dd class="text-xl">{{ report.unique_respondents }}</dd></div>
            <div class="rounded-md border p-3"><dt>Dibatalkan</dt><dd class="text-xl">{{ report.cancelled_submissions }}</dd></div>
            <div class="rounded-md border p-3"><dt>Draf dikecualikan</dt><dd class="text-xl">{{ report.excluded_drafts }}</dd></div>
        </dl>
        <p class="text-sm text-slate-700">{{ report.method_note }}</p>
        <p class="text-sm text-slate-700">Unit analisis: {{ report.unit_of_analysis }}. Metode: {{ report.sampling_note }}.</p>
        <p class="text-sm text-slate-700">
            Versi skor {{ report.scoring_version }}, proyeksi {{ report.projection_version }}.
            Cutoff {{ report.cutoff_event_id ?? 'belum ada' }}, lag {{ report.lag }},
            diperbarui {{ report.updated_at ?? 'belum ada' }}, status {{ report.freshness }}.
        </p>
        <p v-if="report.elements.length === 0" class="rounded-md border border-dashed p-4 text-sm">Belum ada unsur dalam cakupan ini.</p>
        <ul v-else class="space-y-3">
            <li v-for="element in report.elements" :key="element.id" class="rounded-md border p-3 text-sm">
                <p class="font-medium">{{ element.label }}</p>
                <p>Versi {{ element.version_number }}. Skor {{ element.score_sum }}. Jawaban valid {{ element.valid_answer_count }}.</p>
                <p>NRR {{ element.nrr ?? 'tidak tersedia' }}. Tidak relevan {{ element.not_applicable_count }}. Skor rendah {{ element.low_score_count }}.</p>
                <p>Distribusi: 1={{ element.count_score_1 }}, 2={{ element.count_score_2 }}, 3={{ element.count_score_3 }}, 4={{ element.count_score_4 }}.</p>
            </li>
        </ul>
        <section>
            <h2 class="font-medium">Tren pengiriman valid</h2>
            <p v-if="report.trend.length === 0" class="text-sm text-slate-600">Belum ada tren.</p>
            <ul v-else class="text-sm">
                <li v-for="point in report.trend" :key="point.date">{{ point.date }}: {{ point.valid_submissions }}</li>
            </ul>
        </section>
        <section class="rounded-md border p-3 text-sm">
            <h2 class="font-medium">{{ report.simulation.label }}</h2>
            <p>{{ report.simulation.reason }}</p>
            <p v-if="report.simulation.available">Indeks {{ report.simulation.index }}. Konversi {{ report.simulation.conversion }}.</p>
            <p>{{ report.simulation.rounding }}</p>
            <p>Kategori mutu: {{ report.simulation.quality === 'tidak_tersedia' ? 'belum dikunci' : report.simulation.quality }}.</p>
        </section>
        <p v-if="!can_read_responses" class="text-sm text-slate-600">Alasan dan komentar tidak termasuk izin peran ini.</p>
        <section>
            <h2 class="font-medium">Cuplikan</h2>
            <p v-if="snapshots.length === 0" class="text-sm text-slate-600">Belum ada cuplikan.</p>
            <ul v-else class="space-y-2 text-sm">
                <li v-for="snapshot in snapshots" :key="snapshot.id" class="rounded border p-2">
                    {{ snapshot.family }} · {{ snapshot.freshness }} · cutoff {{ snapshot.cutoff_event_id ?? 'belum ada' }} ·
                    {{ snapshot.scoring_version }} / {{ snapshot.projection_version }} ·
                    {{ snapshot.published_at ? 'diterbitkan' : 'belum diterbitkan' }}
                </li>
            </ul>
        </section>
    </section>
</template>
