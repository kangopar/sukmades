<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AnalyticChart from '@/components/analytics/AnalyticChart.vue';
import SukCombobox from '@/components/form/SukCombobox.vue';
import SukField from '@/components/form/SukField.vue';
import SukInput from '@/components/form/SukInput.vue';
import SukTextarea from '@/components/form/SukTextarea.vue';
import DataTable from '@/components/table/DataTable.vue';
import TablePager from '@/components/table/TablePager.vue';
import TableToolbar from '@/components/table/TableToolbar.vue';
import type { FormOption } from '@/components/form/types';
import type { TableColumn } from '@/components/table/types';
import { useListQuery } from '@/composables/useListQuery';
import { pageLoading } from '@/lib/pageLoading';
import type { EChartsCoreOption } from 'echarts/core';

type Row = {
    id: string;
    title: string;
    status: string;
    priority: string;
    territory: string;
    assignee: string;
    due_on: string;
    overdue: boolean;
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
type Count = { label: string; total: number };
type Filters = { q: string; status: string; assignee: string; due: string; territory: string };

const props = defineProps<{
    followUps: Pager;
    chart: { status: Count[]; pace: Count[] };
    filters: Filters;
    units: FormOption[];
    statuses: FormOption[];
    priorities: FormOption[];
    people: FormOption[];
    notices: { id: string; body: string; href: string }[];
    canCreate: boolean;
    canUpdate: boolean;
    loadError: string | null;
}>();

const status = ref(props.filters.status);
const assignee = ref(props.filters.assignee);
const due = ref(props.filters.due);
const territory = ref(props.filters.territory);
const form = useForm({
    territory_id: '',
    title: '',
    detail: '',
    priority: 'biasa',
    due_on: '',
});
const dueOptions: FormOption[] = [
    { id: 'terlambat', label: 'Terlambat' },
];
const { search, pageSize, visit, queue } = useListQuery('/admin/tindak-lanjut', () => ({
    status: status.value,
    pic: assignee.value,
    tempo: due.value,
    wilayah: territory.value,
}));
const columns: TableColumn[] = [
    { id: 'title', header: 'Judul' },
    { id: 'status', header: 'Status' },
    { id: 'assignee', header: 'PIC' },
    { id: 'due_on', header: 'Tenggat' },
    { id: 'territory', header: 'Unit layanan' },
];

function bars(rows: Count[]): EChartsCoreOption {
    return {
        aria: { enabled: true },
        tooltip: { trigger: 'axis' },
        grid: { left: 36, right: 8, top: 16, bottom: 56 },
        xAxis: { type: 'category', data: rows.map((row) => row.label), axisLabel: { interval: 0, rotate: 20 } },
        yAxis: { type: 'value', minInterval: 1 },
        series: [{ type: 'bar', data: rows.map((row) => row.total) }],
    };
}

function save(): void {
    form.transform((data) => ({
        ...data,
        territory_id: Number(data.territory_id),
        due_on: data.due_on || null,
    })).post('/admin/tindak-lanjut');
}
</script>

<template>
    <Head title="Tindak lanjut" />
    <h1>Tindak lanjut</h1>
    <p v-if="loadError" role="alert">{{ loadError }}</p>
    <ul v-if="notices.length > 0">
        <li v-for="notice in notices" :key="notice.id">
            <Link :href="notice.href">{{ notice.body }}</Link>
        </li>
    </ul>
    <form v-if="canCreate" class="suk-form" @submit.prevent="save">
        <div class="grid gap-3 md:grid-cols-2">
            <SukField label="Wilayah" field-id="tindak-wilayah" required :error="form.errors.territory_id">
                <SukCombobox v-model="form.territory_id" :options="units" label="Wilayah" />
            </SukField>
            <SukField label="Prioritas" field-id="tindak-prioritas" :error="form.errors.priority">
                <SukCombobox v-model="form.priority" :options="priorities" label="Prioritas" />
            </SukField>
            <SukField label="Judul" field-id="tindak-judul" required :error="form.errors.title">
                <SukInput id="tindak-judul" v-model="form.title" :maxlength="150" />
            </SukField>
            <SukField label="Tenggat (WIB)" field-id="tindak-tenggat" :error="form.errors.due_on">
                <input id="tindak-tenggat" v-model="form.due_on" class="suk-input" type="date" />
            </SukField>
        </div>
        <SukField label="Uraian" field-id="tindak-uraian" required :error="form.errors.detail">
            <SukTextarea id="tindak-uraian" v-model="form.detail" :maxlength="2000" />
        </SukField>
        <button class="adm-btn" type="submit" :disabled="pageLoading.mutating || form.processing">Simpan</button>
    </form>
    <form class="suk-form" @submit.prevent="visit({ halaman: 1 })">
        <div class="grid gap-3 md:grid-cols-2">
            <SukField label="Status" field-id="saring-status">
                <SukCombobox v-model="status" :options="statuses" label="Status" />
            </SukField>
            <SukField label="PIC" field-id="saring-pic">
                <SukCombobox v-model="assignee" :options="people" label="PIC" />
            </SukField>
            <SukField label="Jatuh tempo" field-id="saring-tempo">
                <SukCombobox v-model="due" :options="dueOptions" label="Jatuh tempo" />
            </SukField>
            <SukField label="Wilayah unit layanan" field-id="saring-wilayah">
                <SukCombobox v-model="territory" :options="units" label="Wilayah" />
            </SukField>
        </div>
        <button class="adm-btn" type="submit" :disabled="pageLoading.mutating">Terapkan saringan</button>
    </form>
    <div class="grid gap-4 md:grid-cols-2">
        <section>
            <h2>Status tugas</h2>
            <AnalyticChart :option="bars(chart.status)" />
        </section>
        <section>
            <h2>Selesai dan terlambat</h2>
            <AnalyticChart :option="bars(chart.pace)" />
        </section>
    </div>
    <TableToolbar
        v-model:search="search"
        v-model:page-size="pageSize"
        search-label="Cari judul"
        @update:search="queue({ halaman: 1 })"
        @update:page-size="visit({ halaman: 1 })"
    />
    <DataTable :columns="columns" :rows="followUps.data" empty-label="Tidak ada tugas untuk saringan ini.">
        <template #cell-title="{ row }">
            <Link :href="`/admin/tindak-lanjut/${row.id}`">{{ row.title }}</Link>
        </template>
        <template #cell-due_on="{ row }">
            {{ row.due_on || '—' }}
            <span v-if="row.overdue"> Terlambat</span>
        </template>
    </DataTable>
    <TablePager
        mode="page"
        :page="followUps.current_page"
        :page-count="followUps.last_page"
        :from="followUps.from ?? 0"
        :to="followUps.to ?? 0"
        :total="followUps.total"
        :has-prev="followUps.prev_page_url !== null"
        :has-next="followUps.next_page_url !== null"
        :links="followUps"
    />
</template>
