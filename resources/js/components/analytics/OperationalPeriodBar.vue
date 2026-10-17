<script setup lang="ts">
import { computed, reactive } from 'vue';
import { router, usePage } from '@inertiajs/vue3';

type Choice = { id: number; name: string };
type UnitChoice = Choice & { parent_id: number | null };
type ServiceChoice = Choice & { territory_id: number };
type ConfigurationChoice = Choice & { service_id: number | null; territory_id: number };

const props = defineProps<{
    choices: {
        kecamatan: Choice[];
        unit: UnitChoice[];
        layanan: ServiceChoice[];
        konfigurasi: ConfigurationChoice[];
    };
    years: number[];
}>();

const page = usePage();
const current = new URL(page.url, 'http://127.0.0.1');
const dari = current.searchParams.get('dari') ?? '';
const sampai = current.searchParams.get('sampai') ?? '';
const yearFromDate = dari.slice(0, 4);
const fallbackYear = String(props.years.at(-1) ?? new Date().getFullYear());

function detectPeriod(start: string, end: string, year: string): string {
    const periods: Record<string, [string, string]> = {
        '': [`${year}-01-01`, `${year}-12-31`],
        tw1: [`${year}-01-01`, `${year}-03-31`],
        tw2: [`${year}-04-01`, `${year}-06-30`],
        tw3: [`${year}-07-01`, `${year}-09-30`],
        tw4: [`${year}-10-01`, `${year}-12-31`],
    };

    return Object.entries(periods).find(([, bounds]) => bounds[0] === start && bounds[1] === end)?.[0] ?? '';
}

const form = reactive({
    year: props.years.map(String).includes(yearFromDate) ? yearFromDate : fallbackYear,
    period: detectPeriod(dari, sampai, props.years.map(String).includes(yearFromDate) ? yearFromDate : fallbackYear),
    kecamatan: current.searchParams.get('kecamatan') ?? '',
    unit: current.searchParams.get('unit') ?? '',
    layanan: current.searchParams.get('layanan') ?? '',
    konfigurasi: current.searchParams.get('konfigurasi') ?? '',
});

const unitOptions = computed(() => {
    if (form.kecamatan === '') {
        return props.choices.unit;
    }

    return props.choices.unit.filter((item) => String(item.parent_id ?? '') === form.kecamatan);
});

const layananOptions = computed(() => {
    if (form.kecamatan === '' && form.unit === '') {
        return props.choices.layanan;
    }

    const territoryIds = new Set(unitOptions.value.filter((item) => form.unit === '' || String(item.id) === form.unit).map((item) => String(item.id)));

    return props.choices.layanan.filter((item) => territoryIds.has(String(item.territory_id)));
});

const konfigurasiOptions = computed(() => {
    if (form.layanan !== '') {
        return props.choices.konfigurasi.filter((item) => String(item.service_id ?? '') === form.layanan);
    }

    if (form.kecamatan === '' && form.unit === '') {
        return props.choices.konfigurasi;
    }

    const serviceIds = new Set(layananOptions.value.map((item) => String(item.id)));

    return props.choices.konfigurasi.filter((item) => serviceIds.has(String(item.service_id ?? '')));
});

function bounds(): { dari: string; sampai: string } {
    const year = form.year;
    const periods: Record<string, [string, string]> = {
        '': [`${year}-01-01`, `${year}-12-31`],
        tw1: [`${year}-01-01`, `${year}-03-31`],
        tw2: [`${year}-04-01`, `${year}-06-30`],
        tw3: [`${year}-07-01`, `${year}-09-30`],
        tw4: [`${year}-10-01`, `${year}-12-31`],
    };
    const [start, end] = periods[form.period] ?? periods[''];

    return { dari: start, sampai: end };
}

function apply(): void {
    const params: Record<string, string> = bounds();

    for (const key of ['kecamatan', 'unit', 'layanan', 'konfigurasi'] as const) {
        if (form[key] !== '') {
            params[key] = form[key];
        }
    }

    router.get(page.url.split('?')[0], params, { preserveScroll: true, preserveState: true, replace: true });
}

function onKecamatan(): void {
    form.unit = '';
    form.layanan = '';
    form.konfigurasi = '';
    apply();
}

function onUnit(): void {
    form.layanan = '';
    form.konfigurasi = '';
    apply();
}

function onLayanan(): void {
    form.konfigurasi = '';
    apply();
}
</script>

<template>
    <form class="analytic-filters" @submit.prevent>
        <label>
            Tahun
            <select v-model="form.year" @change="apply">
                <option v-for="year in years" :key="year" :value="String(year)">{{ year }}</option>
            </select>
        </label>
        <label>
            Periode
            <select v-model="form.period" @change="apply">
                <option value="">Semua</option>
                <option value="tw1">Triwulan I</option>
                <option value="tw2">Triwulan II</option>
                <option value="tw3">Triwulan III</option>
                <option value="tw4">Triwulan IV</option>
            </select>
        </label>
        <label>
            Kecamatan
            <select v-model="form.kecamatan" @change="onKecamatan">
                <option value="">Semua</option>
                <option v-for="item in choices.kecamatan" :key="item.id" :value="String(item.id)">{{ item.name }}</option>
            </select>
        </label>
        <label>
            Desa atau kelurahan
            <select v-model="form.unit" @change="onUnit">
                <option value="">Semua</option>
                <option v-for="item in unitOptions" :key="item.id" :value="String(item.id)">{{ item.name }}</option>
            </select>
        </label>
        <label>
            Layanan
            <select v-model="form.layanan" @change="onLayanan">
                <option value="">Semua</option>
                <option v-for="item in layananOptions" :key="item.id" :value="String(item.id)">{{ item.name }}</option>
            </select>
        </label>
        <label>
            Konfigurasi
            <select v-model="form.konfigurasi" @change="apply">
                <option value="">Semua</option>
                <option v-for="item in konfigurasiOptions" :key="item.id" :value="String(item.id)">{{ item.name }}</option>
            </select>
        </label>
    </form>
</template>
