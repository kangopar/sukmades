<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import DataTable from '@/components/table/DataTable.vue';
import TablePager from '@/components/table/TablePager.vue';
import TableToolbar from '@/components/table/TableToolbar.vue';
import type { TableColumn } from '@/components/table/types';
import { useListQuery } from '@/composables/useListQuery';

type Row = { id: string; action: string; permission: string; created_at: string };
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

defineProps<{ logs: Pager }>();
const { search, pageSize, visit, queue } = useListQuery('/admin/riwayat-akses');

const columns: TableColumn[] = [
    { id: 'created_at', header: 'Waktu' },
    { id: 'action', header: 'Peristiwa' },
    { id: 'permission', header: 'Izin' },
];
</script>

<template>
    <Head title="Riwayat akses" />
    <h1>Riwayat perubahan akses</h1>
    <TableToolbar
        v-model:search="search"
        v-model:page-size="pageSize"
        search-label="Cari peristiwa"
        @update:search="queue({ halaman: 1 })"
        @update:page-size="visit({ halaman: 1 })"
    />
    <DataTable :columns="columns" :rows="logs.data" empty-label="Belum ada perubahan akses." />
    <TablePager
        mode="page"
        :page="logs.current_page"
        :page-count="logs.last_page"
        :from="logs.from ?? 0"
        :to="logs.to ?? 0"
        :total="logs.total"
        :has-prev="logs.prev_page_url !== null"
        :has-next="logs.next_page_url !== null"
        :links="logs"
    />
</template>
