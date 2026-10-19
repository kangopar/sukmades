<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

type ElementRow = { label: string; nrr: string | null; width: number };
type PlaceRow = { name: string; kind?: string; district?: string; score: string | null; unique_respondents: number; configurations: number };
type Score = {
    name: string;
    year: number;
    territory: string;
    score: string | null;
    valid_submissions: number;
    unique_respondents: number;
    included_count: number;
    excluded: number;
    elements: ElementRow[];
    districts: PlaceRow[];
    units: PlaceRow[];
    reason: string | null;
};

const props = defineProps<{
    family: 'ipkp' | 'ipak';
    year: number;
    years: number[];
    scores: { ipkp: Score; ipak: Score };
}>();

const unitPage = ref(1);
const pageSize = 15;
const barTones = ['pub-bar-navy', 'pub-bar-teal', 'pub-bar-amber', 'pub-bar-coral'];
const active = computed(() => (props.family === 'ipak' ? props.scores.ipak : props.scores.ipkp));
const unitPages = computed(() => Math.max(1, Math.ceil(active.value.units.length / pageSize)));
const unitRows = computed(() => active.value.units.slice((unitPage.value - 1) * pageSize, unitPage.value * pageSize));
const unitFrom = computed(() => (active.value.units.length === 0 ? 0 : (unitPage.value - 1) * pageSize + 1));
const unitTo = computed(() => Math.min(unitPage.value * pageSize, active.value.units.length));

watch(() => [props.family, props.year], () => {
    unitPage.value = 1;
});

function scoreText(value: string | null): string {
    return value === null ? '—' : value.replace('.', ',');
}

function countText(value: number): string {
    return new Intl.NumberFormat('id-ID').format(value);
}

function visit(family: string, year: number): void {
    router.get('/hasil', { keluarga: family, tahun: String(year) }, { preserveScroll: true });
}
</script>

<template>
    <Head :title="family === 'ipak' ? 'Hasil IPAK' : 'Hasil IPKP'">
        <meta head-key="description" name="description" content="Hasil survei IPKP dan IPAK Kabupaten Banyuwangi dari konfigurasi yang sudah mencapai target responden." />
    </Head>
    <p class="pub-badge pub-status-open">Hasil survei</p>
    <h1 class="mt-3 text-3xl font-semibold">Hasil survei {{ active.name }}</h1>
    <p class="mt-2 max-w-3xl text-sm leading-6 text-[var(--pub-muted)]">
        Indeks {{ active.territory }} tahun {{ active.year }} dihitung dari jawaban tersimpan pada konfigurasi yang sudah mencapai target responden.
    </p>
    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
        <div class="flex gap-2" role="tablist" aria-label="Keluarga indeks">
            <button type="button" class="pub-btn-soft" :class="family === 'ipkp' ? 'pub-tab-on' : ''" role="tab" :aria-selected="family === 'ipkp'" @click="visit('ipkp', year)">IPKP</button>
            <button type="button" class="pub-btn-soft" :class="family === 'ipak' ? 'pub-tab-on' : ''" role="tab" :aria-selected="family === 'ipak'" @click="visit('ipak', year)">IPAK</button>
        </div>
        <label class="text-sm">
            <span class="sr-only">Tahun</span>
            <select class="h-11 rounded border border-[var(--pub-border)] bg-[var(--pub-input)] px-3" :value="year" @change="visit(family, Number(($event.target as HTMLSelectElement).value))">
                <option v-if="years.length === 0" :value="year">{{ year }}</option>
                <option v-for="item in years" :key="item" :value="item">{{ item }}</option>
            </select>
        </label>
    </div>

    <article class="pub-band mt-6" :class="family === 'ipak' ? 'pub-tone-teal' : 'pub-tone-navy'">
        <p class="text-sm">Indeks {{ active.name }} {{ active.year }}</p>
        <p class="mt-2 text-6xl font-semibold tracking-tight">{{ scoreText(active.score) }}</p>
        <p class="mt-2 text-sm">{{ active.territory }}</p>
        <p v-if="active.reason" class="mt-3 max-w-2xl text-sm leading-6">{{ active.reason }}</p>
    </article>

    <section class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="pub-card p-4">
            <h2 class="text-sm text-[var(--pub-muted)]">Nilai indeks</h2>
            <p class="mt-2 text-3xl font-semibold text-[var(--pub-heading)]">{{ scoreText(active.score) }}</p>
        </article>
        <article class="pub-card p-4">
            <h2 class="text-sm text-[var(--pub-muted)]">Pengiriman valid</h2>
            <p class="mt-2 text-3xl font-semibold text-[var(--pub-heading)]">{{ countText(active.valid_submissions) }}</p>
        </article>
        <article class="pub-card p-4">
            <h2 class="text-sm text-[var(--pub-muted)]">Responden unik</h2>
            <p class="mt-2 text-3xl font-semibold text-[var(--pub-heading)]">{{ countText(active.unique_respondents) }}</p>
        </article>
        <article class="pub-card p-4">
            <h2 class="text-sm text-[var(--pub-muted)]">Konfigurasi dihitung</h2>
            <p class="mt-2 text-3xl font-semibold text-[var(--pub-heading)]">{{ countText(active.included_count) }}</p>
            <p v-if="active.excluded > 0" class="mt-2 text-sm text-[var(--pub-muted)]">{{ countText(active.excluded) }} belum mencapai target.</p>
        </article>
    </section>

    <section class="pub-card mt-6 p-4 md:p-6">
        <h2 class="text-lg font-semibold text-[var(--pub-heading)]">Nilai rata-rata unsur</h2>
        <p class="mt-1 text-sm text-[var(--pub-muted)]">Panjang batang mengikuti nilai rata-rata unsur pada skala 1 sampai 4.</p>
        <p v-if="active.elements.length === 0" class="mt-4 text-sm">Unsur belum dapat ditampilkan.</p>
        <ol v-else class="mt-5 grid gap-4">
            <li v-for="(element, index) in active.elements" :key="element.label">
                <div class="mb-1 flex items-baseline justify-between gap-3 text-sm">
                    <span class="text-[var(--pub-heading)]">{{ index + 1 }}. {{ element.label }}</span>
                    <span class="font-medium">{{ scoreText(element.nrr) }}</span>
                </div>
                <div class="pub-bar" role="img" :aria-label="`${element.label}: ${scoreText(element.nrr)}`">
                    <span :class="barTones[index % barTones.length]" :style="{ width: `${element.width}%` }" />
                </div>
            </li>
        </ol>
    </section>

    <section class="pub-card mt-6 overflow-x-auto p-4 md:p-6">
        <h2 class="text-lg font-semibold text-[var(--pub-heading)]">Kecamatan</h2>
        <p v-if="active.districts.length === 0" class="mt-4 text-sm">Belum ada kecamatan yang masuk skor.</p>
        <table v-else class="mt-4 w-full min-w-[36rem] text-left text-sm">
            <thead>
                <tr class="border-b border-[var(--pub-border)] text-[var(--pub-muted)]">
                    <th class="py-2 pr-3 font-medium">Kecamatan</th>
                    <th class="py-2 pr-3 font-medium">Skor</th>
                    <th class="py-2 pr-3 font-medium">Responden unik</th>
                    <th class="py-2 font-medium">Konfigurasi</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="row in active.districts" :key="row.name" class="border-b border-[var(--pub-border)]">
                    <td class="py-3 pr-3 font-medium text-[var(--pub-heading)]">{{ row.name }}</td>
                    <td class="py-3 pr-3">{{ scoreText(row.score) }}</td>
                    <td class="py-3 pr-3">{{ countText(row.unique_respondents) }}</td>
                    <td class="py-3">{{ countText(row.configurations) }}</td>
                </tr>
            </tbody>
        </table>
    </section>

    <section class="pub-card mt-6 overflow-x-auto p-4 md:p-6">
        <h2 class="text-lg font-semibold text-[var(--pub-heading)]">Desa dan kelurahan</h2>
        <p v-if="active.units.length === 0" class="mt-4 text-sm">Belum ada desa atau kelurahan yang masuk skor.</p>
        <template v-else>
            <table class="mt-4 w-full min-w-[40rem] text-left text-sm">
                <thead>
                    <tr class="border-b border-[var(--pub-border)] text-[var(--pub-muted)]">
                        <th class="py-2 pr-3 font-medium">Desa/kelurahan</th>
                        <th class="py-2 pr-3 font-medium">Kecamatan</th>
                        <th class="py-2 pr-3 font-medium">Skor</th>
                        <th class="py-2 font-medium">Responden unik</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="row in unitRows" :key="`${row.district}-${row.name}`" class="border-b border-[var(--pub-border)]">
                        <td class="py-3 pr-3 font-medium text-[var(--pub-heading)]">{{ row.name }}</td>
                        <td class="py-3 pr-3">{{ row.district }}</td>
                        <td class="py-3 pr-3">{{ scoreText(row.score) }}</td>
                        <td class="py-3">{{ countText(row.unique_respondents) }}</td>
                    </tr>
                </tbody>
            </table>
            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-sm">
                <p>Menampilkan {{ unitFrom }}–{{ unitTo }} dari {{ countText(active.units.length) }} data</p>
                <div class="flex gap-3">
                    <button type="button" class="pub-btn-soft" :disabled="unitPage <= 1" @click="unitPage -= 1">Sebelumnya</button>
                    <button type="button" class="pub-btn-soft" :disabled="unitPage >= unitPages" @click="unitPage += 1">Selanjutnya</button>
                </div>
            </div>
        </template>
    </section>
</template>
