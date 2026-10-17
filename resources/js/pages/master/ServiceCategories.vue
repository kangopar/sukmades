<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import SukCombobox from '@/components/form/SukCombobox.vue';
import SukField from '@/components/form/SukField.vue';
import SukInput from '@/components/form/SukInput.vue';
import SukSelect from '@/components/form/SukSelect.vue';
import DataTable from '@/components/table/DataTable.vue';
import RowActions from '@/components/table/RowActions.vue';
import TablePager from '@/components/table/TablePager.vue';
import TableToolbar from '@/components/table/TableToolbar.vue';
import { useLocalIndex } from '@/composables/useLocalIndex';
import type { FormOption } from '@/components/form/types';
import type { RowAction, TableColumn } from '@/components/table/types';
import { pageLoading } from '@/lib/pageLoading';
import { Dialog, DialogContent, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';

type Row = { id: string; code: string; name: string; icon: string; active: boolean };

const props = defineProps<{
    categories: Row[];
    icons: FormOption[];
    canManage: boolean;
}>();
const list = useLocalIndex(() => props.categories);

const creating = ref(false);
const editing = ref<Row | null>(null);
const confirming = ref<Row | null>(null);
const createForm = useForm({ code: '', name: '', icon_key: 'ri-service-line' });
const editForm = useForm({ code: '', name: '', icon_key: 'ri-service-line', is_active: '1' });
const columns: TableColumn[] = [
    { id: 'icon', header: 'Ikon' },
    { id: 'code', header: 'Kode' },
    { id: 'name', header: 'Nama' },
    { id: 'status', header: 'Status' },
];
const actions: RowAction[] = [{ id: 'edit', label: 'Ubah', icon: 'ri-pencil-line' }];
const activeOptions: FormOption[] = [
    { id: '1', label: 'Aktif' },
    { id: '0', label: 'Nonaktif' },
];

function openEdit(row: Row): void {
    editing.value = row;
    editForm.code = row.code;
    editForm.name = row.name;
    editForm.icon_key = row.icon;
    editForm.is_active = row.active ? '1' : '0';
}

function submitCreate(): void {
    createForm.post('/admin/kategori-pelayanan', {
        preserveScroll: true,
        onSuccess: () => {
            creating.value = false;
            createForm.reset();
        },
    });
}

function submitEdit(): void {
    if (editing.value === null) {
        return;
    }

    editForm.post(`/admin/kategori-pelayanan/${editing.value.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editing.value = null;
        },
    });
}

function confirmStatus(): void {
    if (confirming.value === null) {
        return;
    }

    router.post(`/admin/kategori-pelayanan/${confirming.value.id}`, {
        code: confirming.value.code,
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
    <Head title="Kategori pelayanan" />
    <div class="admin-page-head">
        <h1>Kategori pelayanan</h1>
        <button v-if="canManage" class="adm-btn" type="button" @click="creating = true">Tambah data</button>
    </div>
    <TableToolbar
        v-model:search="list.search.value"
        v-model:page-size="list.pageSize.value"
    />
    <DataTable :columns="columns" :rows="list.pageRows.value" :show-actions="canManage">
        <template #cell-icon="{ row }">
            <i :class="row.icon" class="text-xl" aria-hidden="true" />
        </template>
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
            <RowActions variant="inline" :actions="actions" menu-label="Aksi baris" @choose="openEdit(row)" />
        </template>
    </DataTable>
    <TablePager
        mode="page"
        :page="list.safePage.value"
        :page-count="list.pageCount.value"
        :from="list.from.value"
        :to="list.to.value"
        :total="list.total.value"
        :has-prev="list.safePage.value > 1"
        :has-next="list.safePage.value < list.pageCount.value"
        @first="list.first"
        @prev="list.prev"
        @next="list.next"
        @last="list.last"
    />

    <Dialog :open="creating" @update:open="creating = $event">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Tambah kategori</DialogTitle>
            </DialogHeader>
            <form class="suk-form" @submit.prevent="submitCreate">
                <SukField label="Kode" field-id="kategori-kode" required :error="createForm.errors.code">
                    <SukInput id="kategori-kode" v-model="createForm.code" :maxlength="64" :invalid="Boolean(createForm.errors.code)" />
                </SukField>
                <SukField label="Nama" field-id="kategori-nama" required :error="createForm.errors.name">
                    <SukInput id="kategori-nama" v-model="createForm.name" :maxlength="150" :invalid="Boolean(createForm.errors.name)" />
                </SukField>
                <SukField label="Ikon" field-id="kategori-ikon" :error="createForm.errors.icon_key">
                    <SukCombobox
                        :model-value="createForm.icon_key || null"
                        :options="icons"
                        label="Ikon"
                        in-modal
                        placeholder="Pilih ikon"
                        @update:model-value="createForm.icon_key = typeof $event === 'string' ? $event : 'ri-service-line'"
                    />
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
                <DialogTitle>Ubah kategori</DialogTitle>
            </DialogHeader>
            <form class="suk-form" @submit.prevent="submitEdit">
                <SukField label="Kode" field-id="ubah-kategori-kode" required :error="editForm.errors.code">
                    <SukInput id="ubah-kategori-kode" v-model="editForm.code" :maxlength="64" :invalid="Boolean(editForm.errors.code)" />
                </SukField>
                <SukField label="Nama" field-id="ubah-kategori-nama" required :error="editForm.errors.name">
                    <SukInput id="ubah-kategori-nama" v-model="editForm.name" :maxlength="150" :invalid="Boolean(editForm.errors.name)" />
                </SukField>
                <SukField label="Ikon" field-id="ubah-kategori-ikon" :error="editForm.errors.icon_key">
                    <SukCombobox
                        :model-value="editForm.icon_key || null"
                        :options="icons"
                        label="Ikon"
                        in-modal
                        placeholder="Pilih ikon"
                        @update:model-value="editForm.icon_key = typeof $event === 'string' ? $event : 'ri-service-line'"
                    />
                </SukField>
                <SukField label="Status" field-id="ubah-kategori-status" required>
                    <SukSelect id="ubah-kategori-status" v-model="editForm.is_active" :options="activeOptions" placeholder="Status" :allow-empty="false" in-modal />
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
