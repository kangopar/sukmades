<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import DataTable from '@/components/table/DataTable.vue';
import TablePager from '@/components/table/TablePager.vue';
import TableToolbar from '@/components/table/TableToolbar.vue';
import type { TableColumn } from '@/components/table/types';
import { useListQuery } from '@/composables/useListQuery';

type Row = { id: string; action: string; created_at: string };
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

defineProps<{ audits: Pager }>();
const { search, pageSize, visit, queue } = useListQuery('/admin/audit-operasional');

const columns: TableColumn[] = [
    { id: 'created_at', header: 'Waktu' },
    { id: 'action', header: 'Peristiwa' },
];
</script>

<template>
    <Head title="Audit operasional" />
    <h1>Audit operasional</h1>
    <TableToolbar
        v-model:search="search"
        v-model:page-size="pageSize"
        search-label="Cari peristiwa"
        @update:search="queue({ halaman: 1 })"
        @update:page-size="visit({ halaman: 1 })"
    />
    <DataTable :columns="columns" :rows="audits.data" empty-label="Belum ada peristiwa operasional." />
    <TablePager
        mode="page"
        :page="audits.current_page"
        :page-count="audits.last_page"
        :from="audits.from ?? 0"
        :to="audits.to ?? 0"
        :total="audits.total"
        :has-prev="audits.prev_page_url !== null"
        :has-next="audits.next_page_url !== null"
        :links="audits"
    />
</template>
