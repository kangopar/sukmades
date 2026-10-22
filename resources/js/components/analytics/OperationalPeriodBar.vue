<script setup lang="ts">
import { computed, onMounted, onUnmounted, reactive, ref, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { cancelLevelTimer, scheduleLevelSearch } from '@/components/analytics/filterSearch';
import SukCombobox from '@/components/form/SukCombobox.vue';
import SukField from '@/components/form/SukField.vue';
import SukSelect from '@/components/form/SukSelect.vue';
import type { FormOption } from '@/components/form/types';

type Level = 'kecamatan' | 'unit' | 'layanan' | 'konfigurasi';

const props = defineProps<{
    years: number[];
    scopeLevel?: 'kabupaten' | 'kecamatan' | 'desa';
}>();

const page = usePage();
const levels: Level[] = ['kecamatan', 'unit', 'layanan', 'konfigurasi'];
const visibleLevels = computed<Level[]>(() => {
    if (props.scopeLevel === 'desa') {
        return ['layanan', 'konfigurasi'];
    }

    if (props.scopeLevel === 'kecamatan') {
        return ['unit', 'layanan', 'konfigurasi'];
    }

    return levels;
});
const form = reactive({
    year: '',
    period: '',
    kecamatan: '',
    unit: '',
    layanan: '',
    konfigurasi: '',
});
const options = reactive<Record<Level, FormOption[]>>({
    kecamatan: [],
    unit: [],
    layanan: [],
    konfigurasi: [],
});
const loading = reactive<Record<Level, boolean>>({
    kecamatan: false,
    unit: false,
    layanan: false,
    konfigurasi: false,
});
const errors = reactive<Record<Level, string>>({
    kecamatan: '',
    unit: '',
    layanan: '',
    konfigurasi: '',
});
const queries = reactive<Record<Level, string>>({
    kecamatan: '',
    unit: '',
    layanan: '',
    konfigurasi: '',
});
const datesTouched = ref(false);
const serials: Record<Level, number> = { kecamatan: 0, unit: 0, layanan: 0, konfigurasi: 0 };
const timers: Partial<Record<Level, number>> = {};
const controllers: Partial<Record<Level, AbortController>> = {};

const yearOptions = computed<FormOption[]>(() => {
    const values = props.years.map(String);

    if (form.year !== '' && !values.includes(form.year)) {
        values.push(form.year);
    }

    return values.map((year) => ({ id: year, label: year }));
});

const periodOptions: FormOption[] = [
    { id: 'tw1', label: 'Triwulan I' },
    { id: 'tw2', label: 'Triwulan II' },
    { id: 'tw3', label: 'Triwulan III' },
    { id: 'tw4', label: 'Triwulan IV' },
];

function paramsOf(url: string): URLSearchParams {
    return new URLSearchParams(url.split('?')[1] ?? '');
}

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

function syncFromUrl(): void {
    const current = paramsOf(page.url);
    const dari = current.get('dari') ?? '';
    const sampai = current.get('sampai') ?? '';
    const year = dari.slice(0, 4);
    form.year = dari === '' && sampai === '' ? '' : year;
    form.period = form.year === '' ? '' : detectPeriod(dari, sampai, form.year);
    form.kecamatan = current.get('kecamatan') ?? '';
    form.unit = current.get('unit') ?? '';
    form.layanan = current.get('layanan') ?? '';
    form.konfigurasi = current.get('konfigurasi') ?? '';
    datesTouched.value = false;
}

function textValue(value: string | string[] | null): string {
    return typeof value === 'string' ? value : '';
}

function bounds(): { dari?: string; sampai?: string } {
    if (!datesTouched.value) {
        const current = paramsOf(page.url);
        const dari = current.get('dari') ?? '';
        const sampai = current.get('sampai') ?? '';

        return dari !== '' && sampai !== '' ? { dari, sampai } : {};
    }

    if (form.year === '' && form.period === '') {
        return {};
    }

    const year = form.year || String(props.years.at(-1) ?? '');

    if (year === '') {
        return {};
    }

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
    const current = paramsOf(page.url);
    const query: Record<string, string> = bounds();

    for (const key of ['keluarga', 'versi', 'arsip', 'wilayah'] as const) {
        const value = current.get(key);

        if (value) {
            query[key] = value;
        }
    }

    for (const key of ['kecamatan', 'unit', 'layanan', 'konfigurasi'] as const) {
        if (form[key] !== '') {
            query[key] = form[key];
        }
    }

    router.get(page.url.split('?')[0], query, { preserveScroll: true, preserveState: true, replace: true });
}

async function load(level: Level, query = queries[level]): Promise<void> {
    const serial = ++serials[level];
    controllers[level]?.abort();
    const controller = new AbortController();
    controllers[level] = controller;
    loading[level] = true;
    const params = new URLSearchParams({ tingkat: level, q: query });
    const selected = form[level];

    if (selected !== '') {
        params.set('id', selected);
    }

    if (form.kecamatan !== '') {
        params.set('kecamatan', form.kecamatan);
    }

    if (level !== 'unit' && form.unit !== '') {
        params.set('unit', form.unit);
    }

    if (level === 'konfigurasi' && form.layanan !== '') {
        params.set('layanan', form.layanan);
    }

    try {
        const response = await fetch(`/admin/laporan/saringan?${params.toString()}`, {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            signal: controller.signal,
        });

        if (serial !== serials[level]) {
            return;
        }

        if (!response.ok) {
            errors[level] = 'Pilihan belum dapat dimuat.';

            return;
        }

        const body = await response.json() as { baris?: Array<{ id: number | string; name?: string; label?: string }> };
        errors[level] = '';
        options[level] = (body.baris ?? []).map((row) => ({
            id: String(row.id),
            label: row.label || row.name || String(row.id),
        }));
    } catch (error) {
        if (error instanceof DOMException && error.name === 'AbortError') {
            return;
        }

        if (serial === serials[level]) {
            errors[level] = 'Pilihan belum dapat dimuat.';
        }
    } finally {
        if (serial === serials[level]) {
            loading[level] = false;
        }
    }
}

function onSearch(level: Level, query: string): void {
    queries[level] = query;
    scheduleLevelSearch(timers, level, 300, () => {
        void load(level, query);
    }, (fn, ms) => window.setTimeout(fn, ms), (id) => window.clearTimeout(id));
}

function reloadChildren(from: Level): void {
    const order = visibleLevels.value.slice(visibleLevels.value.indexOf(from) + 1);

    for (const level of order) {
        queries[level] = '';
        cancelLevelTimer(timers, level, (id) => window.clearTimeout(id));
        controllers[level]?.abort();
        void load(level, '');
    }
}

function onYear(value: string): void {
    form.year = value;

    if (form.year === '') {
        form.period = '';
    }

    datesTouched.value = true;
    apply();
}

function onPeriod(value: string): void {
    form.period = value;

    if (form.period !== '' && form.year === '') {
        form.year = String(props.years.at(-1) ?? '');
    }

    datesTouched.value = true;
    apply();
}

function onKecamatan(value: string | string[] | null): void {
    form.kecamatan = textValue(value);
    form.unit = '';
    form.layanan = '';
    form.konfigurasi = '';
    reloadChildren('kecamatan');
    apply();
}

function onUnit(value: string | string[] | null): void {
    form.unit = textValue(value);
    form.layanan = '';
    form.konfigurasi = '';
    reloadChildren('unit');
    apply();
}

function onLayanan(value: string | string[] | null): void {
    form.layanan = textValue(value);
    form.konfigurasi = '';
    reloadChildren('layanan');
    apply();
}

function onKonfigurasi(value: string | string[] | null): void {
    form.konfigurasi = textValue(value);
    apply();
}

syncFromUrl();

watch(() => page.url, () => {
    syncFromUrl();

    for (const level of visibleLevels.value) {
        void load(level, queries[level]);
    }
});

onMounted(() => {
    for (const level of visibleLevels.value) {
        void load(level, '');
    }
});

onUnmounted(() => {
    for (const level of levels) {
        cancelLevelTimer(timers, level, (id) => window.clearTimeout(id));
        controllers[level]?.abort();
    }
});
</script>

<template>
    <div class="analytic-filters">
        <SukField label="Tahun" field-id="saringan-tahun">
            <SukSelect
                id="saringan-tahun"
                :model-value="form.year"
                :options="yearOptions"
                label="Tahun"
                placeholder="Semua tahun"
                @update:model-value="onYear"
            />
        </SukField>
        <SukField label="Periode" field-id="saringan-periode">
            <SukSelect
                id="saringan-periode"
                :model-value="form.period"
                :options="periodOptions"
                label="Periode"
                placeholder="Semua"
                @update:model-value="onPeriod"
            />
        </SukField>
        <SukField v-if="scopeLevel !== 'kecamatan' && scopeLevel !== 'desa'" label="Kecamatan" field-id="saringan-kecamatan">
            <SukCombobox
                :model-value="form.kecamatan || null"
                :options="options.kecamatan"
                label="Kecamatan"
                clearable
                remote
                placeholder="Semua kecamatan"
                empty-label="Tidak ada kecamatan"
                :loading="loading.kecamatan"
                :error="errors.kecamatan || null"
                @search="onSearch('kecamatan', $event)"
                @retry="load('kecamatan')"
                @update:model-value="onKecamatan"
            />
        </SukField>
        <SukField v-if="scopeLevel !== 'desa'" label="Desa/kelurahan" field-id="saringan-unit">
            <SukCombobox
                :model-value="form.unit || null"
                :options="options.unit"
                label="Desa/kelurahan"
                clearable
                remote
                placeholder="Semua desa/kelurahan"
                empty-label="Tidak ada desa/kelurahan"
                :loading="loading.unit"
                :error="errors.unit || null"
                @search="onSearch('unit', $event)"
                @retry="load('unit')"
                @update:model-value="onUnit"
            />
        </SukField>
        <SukField label="Layanan" field-id="saringan-layanan">
            <SukCombobox
                :model-value="form.layanan || null"
                :options="options.layanan"
                label="Layanan"
                clearable
                remote
                placeholder="Semua layanan"
                empty-label="Tidak ada layanan"
                :loading="loading.layanan"
                :error="errors.layanan || null"
                @search="onSearch('layanan', $event)"
                @retry="load('layanan')"
                @update:model-value="onLayanan"
            />
        </SukField>
        <SukField label="Konfigurasi" field-id="saringan-konfigurasi">
            <SukCombobox
                :model-value="form.konfigurasi || null"
                :options="options.konfigurasi"
                label="Konfigurasi"
                clearable
                remote
                placeholder="Semua konfigurasi"
                empty-label="Tidak ada konfigurasi"
                :loading="loading.konfigurasi"
                :error="errors.konfigurasi || null"
                @search="onSearch('konfigurasi', $event)"
                @retry="load('konfigurasi')"
                @update:model-value="onKonfigurasi"
            />
        </SukField>
    </div>
</template>
