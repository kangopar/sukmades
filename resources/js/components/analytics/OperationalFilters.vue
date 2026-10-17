<script setup lang="ts">
import { onUnmounted, reactive, ref, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';

type Choice = { id: number; name: string; kind?: string };

const props = defineProps<{
    path: string;
    choices: {
        kecamatan: Choice[];
        unit: Choice[];
        layanan: Choice[];
        konfigurasi: Choice[];
        terbatas: boolean;
    };
}>();

const page = usePage();
const options = ref(props.choices);
let timer = 0;
let abort: AbortController | null = null;

async function refreshChoices(query: string): Promise<void> {
    abort?.abort();
    abort = new AbortController();
    const params = new URLSearchParams();

    if (query !== '') {
        params.set('q', query);
    }

    if (form.kecamatan !== '') {
        params.set('kecamatan', form.kecamatan);
    }

    const response = await fetch(`/admin/laporan/saringan?${params.toString()}`, {
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        signal: abort.signal,
    });

    if (!response.ok) {
        return;
    }

    options.value = await response.json();
}

onUnmounted(() => {
    window.clearTimeout(timer);
    abort?.abort();
});

const current = new URL(page.url, 'http://127.0.0.1');
const form = reactive({
    dari: current.searchParams.get('dari') ?? '',
    sampai: current.searchParams.get('sampai') ?? '',
    kecamatan: current.searchParams.get('kecamatan') ?? '',
    unit: current.searchParams.get('unit') ?? '',
    layanan: current.searchParams.get('layanan') ?? '',
    konfigurasi: current.searchParams.get('konfigurasi') ?? '',
    versi: current.searchParams.get('versi') ?? '',
    arsip: current.searchParams.get('arsip') ?? 'semua',
    keluarga: current.searchParams.get('keluarga') ?? '',
    q: '',
});

watch(() => form.q, (value) => {
    window.clearTimeout(timer);
    timer = window.setTimeout(() => {
        void refreshChoices(value);
    }, 300);
});

function apply(): void {
    const params: Record<string, string> = {};

    for (const [key, value] of Object.entries(form)) {
        if (key === 'q' || value === '') {
            continue;
        }

        params[key] = value;
    }

    router.get(props.path, params, { preserveScroll: true });
}

function onDistrict(): void {
    form.unit = '';
    form.layanan = '';
    form.konfigurasi = '';
}
</script>

<template>
    <form class="grid gap-3 md:grid-cols-4" @submit.prevent="apply">
        <label class="text-sm">Mulai
            <input v-model="form.dari" class="mt-1 w-full rounded border px-2 py-2" type="date" name="dari">
        </label>
        <label class="text-sm">Sampai
            <input v-model="form.sampai" class="mt-1 w-full rounded border px-2 py-2" type="date" name="sampai">
        </label>
        <label class="text-sm">Kecamatan
            <input v-model="form.q" class="mt-1 w-full rounded border px-2 py-2" type="search" name="q" placeholder="Cari pilihan" autocomplete="off">
            <select v-model="form.kecamatan" class="mt-1 w-full rounded border px-2 py-2" name="kecamatan" @change="onDistrict">
                <option value="">Semua</option>
                <option v-for="item in options.kecamatan" :key="item.id" :value="String(item.id)">{{ item.name }}</option>
            </select>
        </label>
        <label class="text-sm">Desa atau kelurahan
            <select v-model="form.unit" class="mt-1 w-full rounded border px-2 py-2" name="unit">
                <option value="">Semua</option>
                <option v-for="item in options.unit" :key="item.id" :value="String(item.id)">{{ item.name }}</option>
            </select>
        </label>
        <label class="text-sm">Layanan
            <select v-model="form.layanan" class="mt-1 w-full rounded border px-2 py-2" name="layanan">
                <option value="">Semua</option>
                <option v-for="item in options.layanan" :key="item.id" :value="String(item.id)">{{ item.name }}</option>
            </select>
        </label>
        <label class="text-sm">Konfigurasi
            <select v-model="form.konfigurasi" class="mt-1 w-full rounded border px-2 py-2" name="konfigurasi">
                <option value="">Semua</option>
                <option v-for="item in options.konfigurasi" :key="item.id" :value="String(item.id)">{{ item.name }}</option>
            </select>
        </label>
        <label class="text-sm">Arsip
            <select v-model="form.arsip" class="mt-1 w-full rounded border px-2 py-2" name="arsip">
                <option value="semua">Semua</option>
                <option value="aktif">Aktif</option>
                <option value="arsip">Arsip</option>
            </select>
        </label>
        <div class="flex items-end">
            <button class="rounded border px-3 py-2 text-sm" type="submit">Terapkan</button>
        </div>
        <p v-if="choices.terbatas" class="md:col-span-4 text-sm text-slate-600">Daftar pilihan dimuat paling banyak 20. Perbesar pencarian bila unit yang dicari belum muncul.</p>
    </form>
</template>
