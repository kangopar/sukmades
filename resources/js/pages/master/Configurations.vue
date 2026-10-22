<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import SukField from '@/components/form/SukField.vue';
import SukSelect from '@/components/form/SukSelect.vue';
import DataTable from '@/components/table/DataTable.vue';
import RowActions from '@/components/table/RowActions.vue';
import TablePager from '@/components/table/TablePager.vue';
import TableToolbar from '@/components/table/TableToolbar.vue';
import { Dialog, DialogContent, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import type { FormOption } from '@/components/form/types';
import type { RowAction, TableColumn } from '@/components/table/types';
import { useListQuery } from '@/composables/useListQuery';
import { pageLoading } from '@/lib/pageLoading';

type Place = FormOption & { parent: string };
type Row = {
    id: string;
    name: string;
    territory: string;
    district: string;
    starts_on: string;
    ends_on: string;
    period: 'berlangsung' | 'selesai' | 'belum';
    filled: number;
    target: number;
    match: 'sesuai' | 'belum';
    survey_path: string | null;
};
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
type Filters = { kecamatan: string; desa: string; periode: string; kesesuaian: string };
type PlaceScope = 'kabupaten' | 'kecamatan' | 'desa';

const props = defineProps<{
    configurations: Pager;
    places: Place[];
    districts: FormOption[];
    filters: Filters;
    scope_level?: PlaceScope;
    canCreate: boolean;
    canUpdate: boolean;
    canDelete: boolean;
}>();

const periodLabel: Record<Row['period'], string> = {
    berlangsung: 'Sedang berlangsung',
    selesai: 'Sudah selesai',
    belum: 'Belum mulai',
};
const periodOptions: FormOption[] = [
    { id: 'semua', label: 'Semua' },
    { id: 'berlangsung', label: 'Sedang berlangsung' },
    { id: 'selesai', label: 'Sudah selesai' },
    { id: 'belum', label: 'Belum mulai' },
];
const matchOptions: FormOption[] = [
    { id: 'semua', label: 'Semua' },
    { id: 'sesuai', label: 'Sesuai target' },
    { id: 'belum', label: 'Belum sesuai' },
];
const columns: TableColumn[] = [
    { id: 'name', header: 'Nama', sortField: 'name' },
    { id: 'district', header: 'Kecamatan' },
    { id: 'territory', header: 'Desa/kelurahan' },
    { id: 'target', header: 'Target' },
    { id: 'filled', header: 'Realisasi' },
    { id: 'starts_on', header: 'Waktu mulai', sortField: 'starts_on' },
    { id: 'ends_on', header: 'Waktu selesai' },
    { id: 'period', header: 'Periode' },
];

const { search, pageSize, visit, queue } = useListQuery('/admin/konfigurasi', () => ({
    kecamatan: props.filters.kecamatan,
    desa: props.filters.desa,
    periode: props.filters.periode,
    kesesuaian: props.filters.kesesuaian,
}));
const removing = ref<Row | null>(null);
const sharing = ref<Row | null>(null);
const copied = ref(false);

const placeScope = computed(() => props.scope_level ?? 'kabupaten');
const villageOptions = computed(() =>
    props.places.filter((place) => placeScope.value === 'kecamatan' || props.filters.kecamatan === '' || place.parent === props.filters.kecamatan),
);

function textValue(value: string | string[] | null): string {
    return typeof value === 'string' ? value : '';
}

function periodClass(period: Row['period']): string {
    if (period === 'berlangsung') {
        return 'is-success';
    }

    if (period === 'selesai') {
        return 'is-warning';
    }

    return 'is-primary';
}

function actionsFor(): RowAction[] {
    const actions: RowAction[] = [{ id: 'open', label: 'Buka', icon: 'ri-eye-line' }];

    if (props.canUpdate) {
        actions.push({ id: 'edit', label: 'Ubah', icon: 'ri-pencil-line' });
    }

    if (props.canDelete) {
        actions.push({ id: 'delete', label: 'Hapus', icon: 'ri-delete-bin-line', destructive: true });
    }

    return actions;
}

function actionsForRow(row: Row): RowAction[] {
    const actions = actionsFor();

    if (row.period === 'berlangsung' && row.survey_path) {
        actions.push({ id: 'link', label: 'Tautan', icon: 'ri-link', tone: 'success' });
        actions.push({ id: 'qr', label: 'QR', icon: 'ri-qr-code-line', tone: 'primary' });
    }

    return actions;
}

function choose(row: Row, action: string): void {
    if (action === 'delete') {
        removing.value = row;

        return;
    }

    if (action === 'link' && row.survey_path) {
        window.open(row.survey_path, '_blank', 'noopener,noreferrer');

        return;
    }

    if (action === 'qr' && row.survey_path) {
        copied.value = false;
        sharing.value = row;

        return;
    }

    router.visit(`/admin/konfigurasi/${row.id}`);
}

async function copyLink(): Promise<void> {
    if (sharing.value?.survey_path == null) {
        return;
    }

    await navigator.clipboard.writeText(`${window.location.origin}${sharing.value.survey_path}`);
    copied.value = true;
}

function remove(): void {
    if (removing.value === null) {
        return;
    }

    router.delete(`/admin/konfigurasi/${removing.value.id}`, {
        preserveScroll: true,
        onFinish: () => {
            removing.value = null;
        },
    });
}
</script>

<template>
    <Head title="Konfigurasi survei" />
    <div class="admin-page-head">
        <h1>Konfigurasi survei</h1>
        <Link v-if="canCreate" href="/admin/konfigurasi/baru" class="adm-btn">Tambah konfigurasi</Link>
    </div>
    <p>Survei dapat diakses segera setelah disimpan. Hasil agregat tidak ikut terbit. Jeda dan lanjut hanya untuk Super Admin.</p>
    <div class="adm-filters is-layanan">
        <SukField v-if="placeScope === 'kabupaten'" label="Kecamatan" field-id="konfigurasi-kecamatan">
            <SukSelect
                id="konfigurasi-kecamatan"
                label="Kecamatan"
                :model-value="filters.kecamatan"
                :options="districts"
                placeholder="Semua kecamatan"
                @update:model-value="visit({ kecamatan: textValue($event), desa: '', halaman: 1 })"
            />
        </SukField>
        <SukField v-if="placeScope !== 'desa'" label="Desa/kelurahan" field-id="konfigurasi-desa">
            <SukSelect
                id="konfigurasi-desa"
                label="Desa/kelurahan"
                :model-value="filters.desa"
                :options="villageOptions"
                :disabled="placeScope === 'kabupaten' && filters.kecamatan === ''"
                :placeholder="placeScope === 'kabupaten' && filters.kecamatan === '' ? 'Pilih kecamatan dahulu' : 'Semua desa/kelurahan'"
                @update:model-value="visit({ desa: textValue($event), halaman: 1 })"
            />
        </SukField>
        <SukField label="Periode" field-id="konfigurasi-periode">
            <SukSelect
                id="konfigurasi-periode"
                label="Periode"
                :model-value="filters.periode"
                :options="periodOptions"
                :allow-empty="false"
                @update:model-value="visit({ periode: textValue($event), halaman: 1 })"
            />
        </SukField>
        <SukField label="Kesesuaian target" field-id="konfigurasi-kesesuaian">
            <SukSelect
                id="konfigurasi-kesesuaian"
                label="Kesesuaian target"
                :model-value="filters.kesesuaian"
                :options="matchOptions"
                :allow-empty="false"
                @update:model-value="visit({ kesesuaian: textValue($event), halaman: 1 })"
            />
        </SukField>
    </div>
    <TableToolbar
        v-model:search="search"
        v-model:page-size="pageSize"
        @update:search="queue({ halaman: 1 })"
        @update:page-size="visit({ halaman: 1 })"
    />
    <DataTable
        :columns="columns"
        :rows="configurations.data"
        show-actions
        @sort="(field) => visit({ sort: field, arah: 'asc', halaman: 1 })"
    >
        <template #cell-filled="{ row }">
            <span class="suk-badge" :class="row.match === 'sesuai' ? 'is-success' : 'is-danger'">{{ row.filled }}</span>
        </template>
        <template #cell-period="{ row }">
            <span class="suk-badge" :class="periodClass(row.period)">{{ periodLabel[row.period] }}</span>
        </template>
        <template #actions="{ row }">
            <RowActions variant="inline" :actions="actionsForRow(row)" menu-label="Aksi baris" @choose="choose(row, $event)" />
        </template>
    </DataTable>
    <TablePager
        mode="page"
        :page="configurations.current_page"
        :page-count="configurations.last_page"
        :from="configurations.from ?? 0"
        :to="configurations.to ?? 0"
        :total="configurations.total"
        :has-prev="configurations.prev_page_url !== null"
        :has-next="configurations.next_page_url !== null"
        :links="configurations"
    />
    <Dialog :open="removing !== null" @update:open="removing = $event ? removing : null">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Hapus konfigurasi</DialogTitle>
            </DialogHeader>
            <p v-if="removing">{{ removing.name }} hilang dari daftar dan halaman survei. Data tidak dihapus permanen.</p>
            <DialogFooter>
                <button class="adm-btn-soft" type="button" @click="removing = null">Batal</button>
                <button class="adm-btn" type="button" :disabled="pageLoading.mutating" @click="remove">Hapus</button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
    <Dialog :open="sharing !== null" @update:open="sharing = $event ? sharing : null">
        <DialogContent class="is-qr">
            <DialogHeader>
                <DialogTitle>{{ sharing?.name }}</DialogTitle>
            </DialogHeader>
            <div v-if="sharing" class="suk-qr-panel">
                <img
                    class="suk-qr-image"
                    :src="`/admin/konfigurasi/${sharing.id}/qr`"
                    alt="Kode QR halaman survei"
                />
                <div class="suk-qr-actions">
                    <a class="adm-btn" :href="sharing.survey_path ?? undefined" target="_blank" rel="noopener noreferrer">
                        <i class="ri-external-link-line" aria-hidden="true" />
                        Menuju tautan
                    </a>
                    <button class="adm-btn-warning" type="button" @click="copyLink">
                        <i class="ri-file-copy-line" aria-hidden="true" />
                        Salin tautan
                    </button>
                </div>
                <p v-if="copied">Tautan disalin.</p>
            </div>
        </DialogContent>
    </Dialog>
</template>
