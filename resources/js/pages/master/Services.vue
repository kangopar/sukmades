<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import SukCombobox from '@/components/form/SukCombobox.vue';
import SukField from '@/components/form/SukField.vue';
import SukInput from '@/components/form/SukInput.vue';
import SukSelect from '@/components/form/SukSelect.vue';
import DataTable from '@/components/table/DataTable.vue';
import RowActions from '@/components/table/RowActions.vue';
import TablePager from '@/components/table/TablePager.vue';
import TableToolbar from '@/components/table/TableToolbar.vue';
import type { FormOption } from '@/components/form/types';
import type { RowAction, TableColumn } from '@/components/table/types';
import { useListQuery } from '@/composables/useListQuery';
import { pageLoading } from '@/lib/pageLoading';
import { Dialog, DialogContent, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';

type Place = FormOption & { parent: string };
type Row = {
    id: string;
    name: string;
    active: boolean;
    percent: number;
    standard: 'lengkap' | 'belum';
    territory: string;
    type_id: string;
    officer: string;
    sop: string | null;
    decree: string | null;
    recognition: string | null;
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
type Filters = { kecamatan: string; desa: string; status: string; keterisian: string };
type PlaceScope = 'kabupaten' | 'kecamatan' | 'desa';

const props = defineProps<{
    services: Pager;
    types: FormOption[];
    places: Place[];
    districts: FormOption[];
    filters: Filters;
    scope_level?: PlaceScope;
    canCreate: boolean;
    canUpdate: boolean;
    canArchive: boolean;
}>();

const columns: TableColumn[] = [
    { id: 'name', header: 'Nama', sortField: 'name' },
    { id: 'territory', header: 'Unit' },
    { id: 'officer', header: 'Petugas pengaduan' },
    { id: 'standard', header: 'Keterisian' },
    { id: 'status', header: 'Status' },
];
const statusOptions: FormOption[] = [
    { id: 'semua', label: 'Semua' },
    { id: 'aktif', label: 'Aktif' },
    { id: 'arsip', label: 'Arsip' },
];
const completenessOptions: FormOption[] = [
    { id: 'semua', label: 'Semua' },
    { id: 'lengkap', label: 'Lengkap (100%)' },
    { id: 'belum', label: 'Belum lengkap' },
];

const { search, pageSize, visit, queue } = useListQuery('/admin/layanan', () => ({
    kecamatan: props.filters.kecamatan,
    desa: props.filters.desa,
    status: props.filters.status,
    keterisian: props.filters.keterisian,
}));
const creating = ref(false);
const editing = ref<Row | null>(null);
const confirming = ref<Row | null>(null);
const createForm = useForm({
    territory_id: '',
    service_type_id: '',
    name: '',
});
const editForm = useForm({
    service_type_id: '',
    name: '',
});

const placeScope = computed(() => props.scope_level ?? 'kabupaten');
const villageOptions = computed(() => {
    if (placeScope.value === 'kecamatan') {
        return props.places;
    }

    return props.filters.kecamatan === ''
        ? []
        : props.places.filter((place) => place.parent === props.filters.kecamatan);
});

function textValue(value: string | string[] | null): string {
    return typeof value === 'string' ? value : '';
}

function openCreate(): void {
    createForm.reset();
    createForm.clearErrors();
    creating.value = true;
}

function submitCreate(): void {
    createForm
        .transform((data) => ({
            ...data,
            territory_id: data.territory_id === '' ? '' : Number(data.territory_id),
            service_type_id: data.service_type_id === '' ? '' : Number(data.service_type_id),
        }))
        .post('/admin/layanan', {
            preserveScroll: true,
            onSuccess: () => {
                creating.value = false;
                createForm.reset();
            },
        });
}

function openEdit(row: Row): void {
    editing.value = row;
    editForm.clearErrors();
    editForm.service_type_id = row.type_id;
    editForm.name = row.name;
}

function submitEdit(): void {
    if (editing.value === null) {
        return;
    }

    editForm
        .transform((data) => ({
            ...data,
            service_type_id: data.service_type_id === '' ? '' : Number(data.service_type_id),
        }))
        .post(`/admin/layanan/${editing.value.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                editing.value = null;
            },
        });
}

function serviceActions(row: Row): RowAction[] {
    const actions: RowAction[] = [
        { id: 'standard', label: 'Standar', icon: 'ri-file-list-3-line' },
    ];

    if (props.canUpdate) {
        actions.push({ id: 'edit', label: 'Ubah', icon: 'ri-pencil-line' });
    }

    if (row.sop) {
        actions.push({ id: 'sop', label: 'SOP', icon: 'ri-file-pdf-2-line' });
    }

    if (row.decree) {
        actions.push({ id: 'decree', label: 'SK pengaduan', icon: 'ri-file-text-line' });
    }

    if (row.recognition) {
        actions.push({ id: 'recognition', label: 'Rekognisi', icon: 'ri-image-line' });
    }

    return actions;
}

const fileNote = ref('');

function downloadFile(url: string): void {
    fileNote.value = 'Berkas sedang disiapkan.';
    window.location.assign(url);
}

function chooseService(row: Row, action: string): void {
    if (action === 'standard') {
        router.visit(`/admin/standar/${row.id}`);
    } else if (action === 'edit') {
        openEdit(row);
    } else if (action === 'sop') {
        downloadFile(`/admin/layanan/${row.id}/berkas/sop`);
    } else if (action === 'decree') {
        downloadFile(`/admin/layanan/${row.id}/berkas/sk-pengaduan`);
    } else if (action === 'recognition') {
        downloadFile(`/admin/layanan/${row.id}/berkas/rekognisi`);
    }
}

function completenessClass(percent: number): string {
    if (percent >= 100) {
        return 'is-success';
    }

    if (percent >= 50) {
        return 'is-warning';
    }

    return 'is-danger';
}

function confirmStatus(): void {
    if (confirming.value === null) {
        return;
    }

    router.post(`/admin/layanan/${confirming.value.id}/status`, {
        active: confirming.value.active ? 0 : 1,
    }, {
        preserveScroll: true,
        onFinish: () => {
            confirming.value = null;
        },
    });
}
</script>

<template>
    <Head title="Layanan" />
    <div class="admin-page-head">
        <h1>Layanan</h1>
        <p v-if="fileNote" role="status">{{ fileNote }}</p>
        <button v-if="canCreate" class="adm-btn" type="button" @click="openCreate">Tambah layanan</button>
    </div>
    <div class="adm-filters is-layanan">
        <SukField v-if="placeScope === 'kabupaten'" label="Kecamatan" field-id="saringan-kecamatan">
            <SukCombobox
                :model-value="filters.kecamatan || null"
                :options="districts"
                label="Kecamatan"
                clearable
                placeholder="Semua kecamatan"
                @update:model-value="visit({ kecamatan: textValue($event), desa: '', halaman: 1 })"
            />
        </SukField>
        <SukField v-if="placeScope !== 'desa'" label="Desa/kelurahan" field-id="saringan-desa">
            <SukCombobox
                :model-value="filters.desa || null"
                :options="villageOptions"
                label="Desa/kelurahan"
                clearable
                :disabled="placeScope === 'kabupaten' && filters.kecamatan === ''"
                :placeholder="placeScope === 'kabupaten' && filters.kecamatan === '' ? 'Pilih kecamatan dahulu' : 'Semua desa/kelurahan'"
                empty-label="Tidak ada desa/kelurahan"
                @update:model-value="visit({ desa: textValue($event), halaman: 1 })"
            />
        </SukField>
        <SukField label="Status" field-id="layanan-status">
            <SukSelect
                id="layanan-status"
                label="Status"
                :model-value="filters.status"
                :options="statusOptions"
                :allow-empty="false"
                @update:model-value="visit({ status: $event, halaman: 1 })"
            />
        </SukField>
        <SukField label="Keterisian" field-id="layanan-keterisian">
            <SukSelect
                id="layanan-keterisian"
                label="Keterisian"
                :model-value="filters.keterisian"
                :options="completenessOptions"
                :allow-empty="false"
                @update:model-value="visit({ keterisian: $event, halaman: 1 })"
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
        :rows="services.data"
        show-actions
        @sort="(field) => visit({ sort: field, arah: 'asc', halaman: 1 })"
    >
        <template #cell-standard="{ row }">
            <span class="suk-badge" :class="completenessClass(row.percent)">{{ row.percent }}%</span>
        </template>
        <template #cell-status="{ row }">
            <button
                type="button"
                class="suk-switch"
                role="switch"
                :aria-checked="row.active"
                :aria-label="`Status ${row.name}`"
                :disabled="!canArchive"
                @click="confirming = row"
            >
                <span />
            </button>
        </template>
        <template #actions="{ row }">
            <RowActions variant="inline" :actions="serviceActions(row)" menu-label="Aksi baris" @choose="chooseService(row, $event)" />
        </template>
    </DataTable>
    <TablePager
        mode="page"
        :page="services.current_page"
        :page-count="services.last_page"
        :from="services.from ?? 0"
        :to="services.to ?? 0"
        :total="services.total"
        :has-prev="services.prev_page_url !== null"
        :has-next="services.next_page_url !== null"
        :links="services"
    />

    <Dialog :open="creating" @update:open="creating = $event">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Tambah layanan</DialogTitle>
            </DialogHeader>
            <form class="suk-form" @submit.prevent="submitCreate">
                <SukField label="Desa/kelurahan" field-id="layanan-unit" required :error="createForm.errors.territory_id">
                    <SukCombobox
                        :model-value="createForm.territory_id || null"
                        :options="places"
                        label="Desa/kelurahan"
                        in-modal
                        placeholder="Pilih desa atau kelurahan"
                        :error="createForm.errors.territory_id"
                        @update:model-value="createForm.territory_id = textValue($event)"
                    />
                </SukField>
                <SukField label="Kategori layanan" field-id="layanan-kategori" required :error="createForm.errors.service_type_id">
                    <SukCombobox
                        :model-value="createForm.service_type_id || null"
                        :options="types"
                        label="Kategori layanan"
                        in-modal
                        placeholder="Pilih kategori layanan"
                        :error="createForm.errors.service_type_id"
                        @update:model-value="createForm.service_type_id = textValue($event)"
                    />
                </SukField>
                <SukField label="Nama" field-id="layanan-nama" required :error="createForm.errors.name">
                    <SukInput id="layanan-nama" v-model="createForm.name" :maxlength="150" :invalid="Boolean(createForm.errors.name)" />
                </SukField>
                <DialogFooter>
                    <button class="adm-btn-soft" type="button" @click="creating = false">Batal</button>
                    <button class="adm-btn" type="submit" :disabled="createForm.processing">Simpan</button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>

    <Dialog :open="editing !== null" @update:open="editing = $event ? editing : null">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Ubah layanan</DialogTitle>
            </DialogHeader>
            <form v-if="editing" class="suk-form" @submit.prevent="submitEdit">
                <SukField label="Kategori layanan" field-id="ubah-layanan-kategori" required :error="editForm.errors.service_type_id">
                    <SukCombobox
                        :model-value="editForm.service_type_id || null"
                        :options="types"
                        label="Kategori layanan"
                        in-modal
                        placeholder="Pilih kategori layanan"
                        :error="editForm.errors.service_type_id"
                        @update:model-value="editForm.service_type_id = textValue($event)"
                    />
                </SukField>
                <SukField label="Nama" field-id="ubah-layanan-nama" required :error="editForm.errors.name">
                    <SukInput id="ubah-layanan-nama" v-model="editForm.name" :maxlength="150" :invalid="Boolean(editForm.errors.name)" />
                </SukField>
                <DialogFooter>
                    <button class="adm-btn-soft" type="button" @click="editing = null">Batal</button>
                    <button class="adm-btn" type="submit" :disabled="editForm.processing">Simpan</button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>

    <Dialog :open="confirming !== null" @update:open="confirming = $event ? confirming : null">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Ubah status</DialogTitle>
            </DialogHeader>
            <p v-if="confirming">
                Yakin mengubah status {{ confirming.name }} menjadi {{ confirming.active ? 'arsip' : 'aktif' }}?
            </p>
            <DialogFooter>
                <button class="adm-btn-soft" type="button" @click="confirming = null">Batal</button>
                <button class="adm-btn" type="button" :disabled="pageLoading.mutating" @click="confirmStatus">Ya, ubah</button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
