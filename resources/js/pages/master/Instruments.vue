<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import DataTable from '@/components/table/DataTable.vue';
import RowActions from '@/components/table/RowActions.vue';
import TablePager from '@/components/table/TablePager.vue';
import TableToolbar from '@/components/table/TableToolbar.vue';
import { useLocalIndex } from '@/composables/useLocalIndex';
import type { RowAction, TableColumn } from '@/components/table/types';

type Row = { id: string; family: string; name: string; status: string; source_note: string };

const props = defineProps<{
    instruments: Row[];
    weightsOpen: boolean;
}>();
const list = useLocalIndex(() => props.instruments);

const columns: TableColumn[] = [
    { id: 'family', header: 'Keluarga' },
    { id: 'name', header: 'Nama' },
    { id: 'status', header: 'Status' },
    { id: 'source_note', header: 'Sumber' },
];
const actions: RowAction[] = [{ id: 'view', label: 'Lihat', icon: 'ri-eye-line' }];
</script>

<template>
    <Head title="Instrumen" />
    <h1>Instrumen</h1>
    <p v-if="weightsOpen">SPKP dan SPAK sudah ditetapkan resmi dengan bobot unsur yang sama. Kategori mutu belum dikunci.</p>
    <TableToolbar
        v-model:search="list.search.value"
        v-model:page-size="list.pageSize.value"
    />
    <DataTable :columns="columns" :rows="list.pageRows.value" show-actions>
        <template #actions="{ row }">
            <RowActions variant="inline" :actions="actions" menu-label="Aksi baris" @choose="router.visit(`/admin/instrumen/${row.id}`)" />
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
</template>
