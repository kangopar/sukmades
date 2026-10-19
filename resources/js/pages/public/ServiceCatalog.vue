<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const props = defineProps<{
    rows: { code: string; name: string; path: string; village: string; district: string; category: string; survey: string | null }[];
    total: number;
    page: number;
    pages: number;
    districts: { code: string; name: string; units: number }[];
    categories: { name: string; icon: string; total: number }[];
    district: string;
    category: string;
}>();

const district = ref(props.district);
const category = ref(props.category);
const tones = ['pub-tone-teal', 'pub-tone-navy', 'pub-tone-amber', 'pub-tone-coral'];

watch(
    () => [props.district, props.category],
    () => {
        district.value = props.district;
        category.value = props.category;
    },
);

function visit(page = 1): void {
    const query: Record<string, string> = {};

    if (district.value !== '') {
        query.kecamatan = district.value;
    }

    if (category.value !== '') {
        query.kategori = category.value;
    }

    if (page > 1) {
        query.halaman = String(page);
    }

    router.get('/layanan', query, { preserveState: true, preserveScroll: true });
}

const from = computed(() => (props.total === 0 ? 0 : (props.page - 1) * 15 + 1));
const to = computed(() => Math.min(props.page * 15, props.total));
</script>

<template>
    <Head title="Daftar layanan">
        <meta head-key="description" name="description" content="Daftar layanan desa yang standarnya sudah diterbitkan di Kabupaten Banyuwangi." />
    </Head>
    <h1 class="text-3xl font-semibold">Daftar layanan</h1>
    <p class="mt-2 text-sm text-[var(--pub-muted)]">{{ total }} layanan tersedia</p>
    <form class="pub-card mt-6 grid gap-3 p-4 md:grid-cols-2" @submit.prevent="visit(1)">
        <label class="text-sm">
            <span class="mb-1 block text-[var(--pub-muted)]">Kecamatan</span>
            <select v-model="district" class="h-11 w-full rounded border border-[var(--pub-border)] bg-[var(--pub-input)] px-3" @change="visit(1)">
                <option value="">Semua kecamatan</option>
                <option v-for="item in districts" :key="item.code" :value="item.code">{{ item.name }}</option>
            </select>
        </label>
        <label class="text-sm">
            <span class="mb-1 block text-[var(--pub-muted)]">Kategori</span>
            <select v-model="category" class="h-11 w-full rounded border border-[var(--pub-border)] bg-[var(--pub-input)] px-3" @change="visit(1)">
                <option value="">Semua kategori</option>
                <option v-for="item in categories" :key="item.name" :value="item.name">{{ item.name }}</option>
            </select>
        </label>
    </form>
    <p v-if="rows.length === 0" class="pub-card mt-6 p-4">Belum ada layanan pada filter ini.</p>
    <ul v-else class="mt-6 grid gap-4">
        <li v-for="(row, index) in rows" :key="row.path || row.code">
            <Link :href="row.path" class="pub-card flex min-h-11 flex-wrap items-center justify-between gap-3 p-4" :class="tones[index % tones.length]">
                <span>
                    <span class="block font-medium text-[var(--pub-heading)]">{{ row.name }}</span>
                    <span class="mt-1 block text-sm text-[var(--pub-muted)]">{{ row.village }} · {{ row.district }}<template v-if="row.category"> · {{ row.category }}</template></span>
                </span>
                <span v-if="row.survey" class="pub-badge" :class="row.survey === 'Survei aktif' ? 'pub-status-open' : 'pub-status-closed'">{{ row.survey }}</span>
            </Link>
        </li>
    </ul>
    <div v-if="total > 0" class="mt-6 flex flex-wrap items-center justify-between gap-3 text-sm">
        <p>Menampilkan {{ from }}–{{ to }} dari {{ total }} data</p>
        <div class="flex gap-3">
            <button type="button" class="pub-btn-soft" :disabled="page <= 1" @click="visit(page - 1)">Sebelumnya</button>
            <button type="button" class="pub-btn-soft" :disabled="page >= pages" @click="visit(page + 1)">Selanjutnya</button>
        </div>
    </div>
</template>
