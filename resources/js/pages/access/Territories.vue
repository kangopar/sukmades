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
import type { RowAction, TableColumn } from '@/components/table/types';
import { useListQuery } from '@/composables/useListQuery';
import { pageLoading } from '@/lib/pageLoading';
import { Dialog, DialogContent, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import type { FormOption } from '@/components/form/types';

type Row = { id: string; name: string; kind: string; code: string; district: string; active: boolean };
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

const props = defineProps<{
    territories: Pager;
    filters: { kecamatan: string; status: string };
    districts: FormOption[];
    canManage: boolean;
}>();

const { search, pageSize, visit, queue } = useListQuery('/admin/wilayah', () => ({
    kecamatan: props.filters.kecamatan,
    status: props.filters.status,
}));
const creating = ref(false);
const editing = ref<Row | null>(null);
const confirming = ref<Row | null>(null);
const createForm = useForm({ parent_id: props.filters.kecamatan, kind: 'desa', code: '', name: '' });
const editForm = useForm({ name: '', is_active: '1' });

const columns: TableColumn[] = [
    { id: 'name', header: 'Nama' },
    { id: 'district', header: 'Kecamatan' },
    { id: 'kind', header: 'Jenis' },
    { id: 'status', header: 'Status' },
];

const statusOptions: FormOption[] = [
    { id: 'aktif', label: 'Aktif' },
    { id: 'nonaktif', label: 'Nonaktif' },
    { id: 'semua', label: 'Semua' },
];
const kindOptions: FormOption[] = [
    { id: 'desa', label: 'Desa' },
    { id: 'kelurahan', label: 'Kelurahan' },
];
const activeOptions: FormOption[] = [
    { id: '1', label: 'Aktif' },
    { id: '0', label: 'Nonaktif' },
];

const rowActions = computed<RowAction[]>(() => {
    if (!props.canManage) {
        return [];
    }

    return [{ id: 'edit', label: 'Ubah', icon: 'ri-pencil-line' }];
});

function setDistrict(value: string | string[] | null): void {
    visit({ kecamatan: typeof value === 'string' ? value : '', halaman: '1' });
}

function submitCreate(): void {
    createForm
        .transform((data) => ({ ...data, parent_id: Number(data.parent_id) }))
        .post('/admin/wilayah', {
            preserveScroll: true,
            onSuccess: () => {
                creating.value = false;
                createForm.reset('code', 'name');
            },
        });
}

function openEdit(row: Row): void {
    editing.value = row;
    editForm.name = row.name;
    editForm.is_active = row.active ? '1' : '0';
}

function submitEdit(): void {
    if (editing.value === null) {
        return;
    }

    editForm.post(`/admin/wilayah/${editing.value.id}/ubah`, {
        preserveScroll: true,
        onSuccess: () => {
            editing.value = null;
        },
    });
}

function choose(row: Row, action: string): void {
    if (action === 'edit') {
        openEdit(row);
    }
}

function confirmStatus(): void {
    if (confirming.value === null) {
        return;
    }

    router.post(`/admin/wilayah/${confirming.value.id}/ubah`, {
        name: confirming.value.name,
        is_active: confirming.value.active ? 0 : 1,
    }, {
        preserveScroll: true,
        onFinish: () => {
            confirming.value = null;
        },
    });
}
</script>

<template>
    <Head title="Kelurahan/Desa" />
    <div class="admin-page-head">
        <h1>Kelurahan/Desa</h1>
        <button v-if="canManage" class="adm-btn" type="button" @click="creating = true">Tambah data</button>
    </div>
    <div class="adm-filters is-pair">
        <SukField label="Kecamatan" field-id="wilayah-kecamatan">
            <SukCombobox
                :model-value="filters.kecamatan || null"
                :options="districts"
                label="Kecamatan"
                clearable
                placeholder="Semua kecamatan"
                @update:model-value="setDistrict"
            />
        </SukField>
        <SukField label="Status" field-id="wilayah-status">
            <SukSelect
                id="wilayah-status"
                label="Status"
                :model-value="filters.status"
                :options="statusOptions"
                :allow-empty="false"
                @update:model-value="visit({ status: $event, halaman: '1' })"
            />
        </SukField>
    </div>
    <TableToolbar
        v-model:search="search"
        v-model:page-size="pageSize"
        @update:search="queue({ halaman: 1 })"
        @update:page-size="visit({ halaman: 1 })"
    />
    <DataTable :columns="columns" :rows="territories.data" :show-actions="rowActions.length > 0">
        <template #cell-status="{ row }">
            <button
                type="button"
                class="suk-switch"
                role="switch"
                :aria-checked="row.active"
                :aria-label="`Status ${row.name}`"
                :disabled="!canManage"
                @click="confirming = row"
            >
                <span />
            </button>
        </template>
        <template #actions="{ row }">
            <RowActions variant="inline" :actions="rowActions" menu-label="Aksi baris" @choose="choose(row, $event)" />
        </template>
    </DataTable>
    <TablePager
        mode="page"
        :page="territories.current_page"
        :page-count="territories.last_page"
        :from="territories.from ?? 0"
        :to="territories.to ?? 0"
        :total="territories.total"
        :has-prev="territories.prev_page_url !== null"
        :has-next="territories.next_page_url !== null"
        :links="territories"
    />

    <Dialog :open="creating" @update:open="creating = $event">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Tambah desa atau kelurahan</DialogTitle>
            </DialogHeader>
            <form class="suk-form" @submit.prevent="submitCreate">
                <SukField label="Kecamatan" field-id="wilayah-induk" required :error="createForm.errors.parent_id">
                    <SukCombobox
                        :model-value="createForm.parent_id || null"
                        :options="districts"
                        label="Kecamatan"
                        in-modal
                        placeholder="Pilih kecamatan"
                        @update:model-value="createForm.parent_id = typeof $event === 'string' ? $event : ''"
                    />
                </SukField>
                <SukField label="Jenis" field-id="wilayah-jenis" required>
                    <SukSelect id="wilayah-jenis" v-model="createForm.kind" :options="kindOptions" placeholder="Pilih jenis" in-modal />
                </SukField>
                <SukField label="Nama" field-id="wilayah-nama" required :error="createForm.errors.name">
                    <SukInput id="wilayah-nama" v-model="createForm.name" :maxlength="150" :invalid="Boolean(createForm.errors.name)" />
                </SukField>
                <SukField label="Kode" field-id="wilayah-kode" required :error="createForm.errors.code">
                    <SukInput id="wilayah-kode" v-model="createForm.code" :maxlength="64" :invalid="Boolean(createForm.errors.code)" />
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
                <DialogTitle>Ubah kelurahan/desa</DialogTitle>
            </DialogHeader>
            <form class="suk-form" @submit.prevent="submitEdit">
                <SukField label="Nama" field-id="ubah-wilayah-nama" required :error="editForm.errors.name">
                    <SukInput id="ubah-wilayah-nama" v-model="editForm.name" :maxlength="150" :invalid="Boolean(editForm.errors.name)" />
                </SukField>
                <SukField label="Status" field-id="ubah-wilayah-status" required>
                    <SukSelect id="ubah-wilayah-status" v-model="editForm.is_active" :options="activeOptions" placeholder="Status" :allow-empty="false" in-modal />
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
                Yakin mengubah status {{ confirming.name }} menjadi {{ confirming.active ? 'nonaktif' : 'aktif' }}?
            </p>
            <DialogFooter>
                <button class="adm-btn-soft" type="button" @click="confirming = null">Batal</button>
                <button class="adm-btn" type="button" :disabled="pageLoading.mutating" @click="confirmStatus">Ya, ubah</button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
