<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import SukField from '@/components/form/SukField.vue';
import SukInput from '@/components/form/SukInput.vue';
import DataTable from '@/components/table/DataTable.vue';
import RowActions from '@/components/table/RowActions.vue';
import TablePager from '@/components/table/TablePager.vue';
import TableToolbar from '@/components/table/TableToolbar.vue';
import { useLocalIndex } from '@/composables/useLocalIndex';
import type { RowAction, TableColumn } from '@/components/table/types';
import { Dialog, DialogContent, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';

type Row = { code: string; name: string };

const props = defineProps<{
    label: string;
    endpoint: string;
    rows: Row[];
    canManage: boolean;
}>();

const creating = ref(false);
const editing = ref<Row | null>(null);
const createForm = useForm({ code: '', name: '' });
const editForm = useForm({ name: '' });
const columns: TableColumn[] = [
    { id: 'code', header: 'Kode' },
    { id: 'name', header: 'Nama' },
];
const actions: RowAction[] = [{ id: 'edit', label: 'Ubah', icon: 'ri-pencil-line' }];
const list = useLocalIndex(() => props.rows);
const tableRows = computed(() => list.pageRows.value.map((row) => ({ ...row, id: row.code })));

function openEdit(row: Row): void {
    editing.value = row;
    editForm.name = row.name;
    editForm.clearErrors();
}

function submitCreate(): void {
    createForm.post(props.endpoint, {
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

    editForm.post(`${props.endpoint}/${editing.value.code}`, {
        preserveScroll: true,
        onSuccess: () => {
            editing.value = null;
        },
    });
}
</script>

<template>
    <Head :title="label" />
    <div class="admin-page-head">
        <h1>{{ label }}</h1>
        <button v-if="canManage" class="adm-btn" type="button" @click="creating = true">Tambah data</button>
    </div>
    <TableToolbar
        v-model:search="list.search.value"
        v-model:page-size="list.pageSize.value"
    />
    <DataTable :columns="columns" :rows="tableRows" :show-actions="canManage">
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
                <DialogTitle>Tambah {{ label.toLowerCase() }}</DialogTitle>
            </DialogHeader>
            <form class="suk-form" @submit.prevent="submitCreate">
                <SukField label="Kode" field-id="katalog-kode" required :error="createForm.errors.code">
                    <SukInput id="katalog-kode" v-model="createForm.code" :maxlength="16" :invalid="Boolean(createForm.errors.code)" />
                </SukField>
                <SukField label="Nama" field-id="katalog-nama" required :error="createForm.errors.name">
                    <SukInput id="katalog-nama" v-model="createForm.name" :maxlength="150" :invalid="Boolean(createForm.errors.name)" />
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
                <DialogTitle>Ubah {{ label.toLowerCase() }}</DialogTitle>
            </DialogHeader>
            <form class="suk-form" @submit.prevent="submitEdit">
                <SukField label="Nama" field-id="ubah-katalog-nama" required :error="editForm.errors.name">
                    <SukInput id="ubah-katalog-nama" v-model="editForm.name" :maxlength="150" :invalid="Boolean(editForm.errors.name)" />
                </SukField>
                <DialogFooter>
                    <button class="adm-btn-soft" type="button" @click="editing = null">Batal</button>
                    <button class="adm-btn" type="submit" :disabled="editForm.processing">Simpan</button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
