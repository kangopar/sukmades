<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AnalyticChart from '@/components/analytics/AnalyticChart.vue';
import SukCombobox from '@/components/form/SukCombobox.vue';
import SukField from '@/components/form/SukField.vue';
import type { FormOption } from '@/components/form/types';
import DataTable from '@/components/table/DataTable.vue';
import TablePager from '@/components/table/TablePager.vue';
import TableToolbar from '@/components/table/TableToolbar.vue';
import type { TableColumn } from '@/components/table/types';
import { useListQuery } from '@/composables/useListQuery';
import { pageLoading } from '@/lib/pageLoading';
import type { EChartsCoreOption } from 'echarts/core';

type Row = {
    id: string;
    status: string;
    category: string;
    priority: string;
    territory: string;
    question: string;
    excerpt: string;
    source_invalidated: boolean;
    submitted_at: string;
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
type Filters = {
    q: string;
    status: string;
    category: string;
    priority: string;
    territory: string;
    from: string;
    until: string;
    question: string;
    source: string;
};

const props = defineProps<{
    title: string;
    path: string;
    cases: Pager;
    chart: { status: Count[]; category: Count[] };
    filters: Filters;
    statuses: FormOption[];
    categories: FormOption[];
    priorities: FormOption[];
    territories: FormOption[];
    questions: FormOption[];
    canTriage: boolean;
    canAssign: boolean;
    assignees: FormOption[];
    loadError: string | null;
}>();

const page = usePage();
const status = ref(props.filters.status);
const category = ref(props.filters.category);
const priority = ref(props.filters.priority);
const territory = ref(props.filters.territory);
const from = ref(props.filters.from);
const until = ref(props.filters.until);
const question = ref(props.filters.question);
const source = ref(props.filters.source);
const selected = ref<string[]>([]);
const bulkCategory = ref('');
const bulkPriority = ref('biasa');
const bulkAssignee = ref('');

const { search, pageSize, visit, queue } = useListQuery(props.path, () => ({
    status: status.value,
    kategori: category.value,
    prioritas: priority.value,
    wilayah: territory.value,
    dari: from.value,
    sampai: until.value,
    pertanyaan: question.value,
    sumber: source.value,
}));

const columns: TableColumn[] = [
    { id: 'excerpt', header: 'Masukan' },
    { id: 'status', header: 'Status' },
    { id: 'category', header: 'Kategori' },
    { id: 'priority', header: 'Prioritas' },
    { id: 'territory', header: 'Unit layanan' },
    { id: 'question', header: 'Pertanyaan' },
    { id: 'submitted_at', header: 'Periode' },
];
const sourceOptions: FormOption[] = [
    { id: 'aktif', label: 'Sumber aktif' },
    { id: 'dibatalkan', label: 'Sumber dibatalkan' },
];
const formError = computed(() => {
    const errors = page.props.errors as Record<string, string> | undefined;

    return errors?.ids ?? errors?.assignee_id ?? '';
});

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

function applyFilters(): void {
    visit({ halaman: 1 });
}

function bulk(action: 'triage' | 'close' | 'archive' | 'assign'): void {
    router.post(`${props.path}/massal`, {
        ids: selected.value.map((id) => Number(id)),
        action,
        category: bulkCategory.value || null,
        priority: bulkPriority.value,
        assignee_id: bulkAssignee.value === '' ? null : Number(bulkAssignee.value),
    });
}
</script>

<template>
    <Head :title="title" />
    <h1>{{ title }}</h1>
    <p v-if="loadError" role="alert">{{ loadError }}</p>
    <form class="suk-form" @submit.prevent="applyFilters">
        <div class="grid gap-3 md:grid-cols-2">
            <SukField label="Status" field-id="masukan-status">
                <SukCombobox id="masukan-status" v-model="status" :options="statuses" label="Status" />
            </SukField>
            <SukField label="Kategori" field-id="masukan-kategori">
                <SukCombobox id="masukan-kategori" v-model="category" :options="categories" label="Kategori" />
            </SukField>
            <SukField label="Prioritas" field-id="masukan-prioritas">
                <SukCombobox id="masukan-prioritas" v-model="priority" :options="priorities" label="Prioritas" />
            </SukField>
            <SukField label="Wilayah unit layanan" field-id="masukan-wilayah">
                <SukCombobox id="masukan-wilayah" v-model="territory" :options="territories" label="Wilayah" />
            </SukField>
            <SukField label="Pertanyaan" field-id="masukan-pertanyaan">
                <SukCombobox id="masukan-pertanyaan" v-model="question" :options="questions" label="Pertanyaan" />
            </SukField>
            <SukField label="Sumber" field-id="masukan-sumber">
                <SukCombobox id="masukan-sumber" v-model="source" :options="sourceOptions" label="Sumber" />
            </SukField>
            <SukField label="Dari" field-id="masukan-dari">
                <input id="masukan-dari" v-model="from" class="suk-input" type="date" />
            </SukField>
            <SukField label="Sampai" field-id="masukan-sampai">
                <input id="masukan-sampai" v-model="until" class="suk-input" type="date" />
            </SukField>
        </div>
        <button class="adm-btn" type="submit" :disabled="pageLoading.mutating">Terapkan saringan</button>
    </form>
    <div class="grid gap-4 md:grid-cols-2">
        <section>
            <h2>Jumlah menurut status</h2>
            <AnalyticChart :option="bars(chart.status)" />
        </section>
        <section>
            <h2>Jumlah menurut kategori</h2>
            <AnalyticChart :option="bars(chart.category)" />
        </section>
    </div>
    <p v-if="formError" role="alert">{{ formError }}</p>
    <form v-if="canTriage || canAssign" class="suk-form" @submit.prevent>
        <p v-if="selected.length > 25">Pilih paling banyak 25 case.</p>
        <div class="grid gap-3 md:grid-cols-2">
            <SukField v-if="canTriage" label="Kategori massal" field-id="massal-kategori">
                <SukCombobox id="massal-kategori" v-model="bulkCategory" :options="categories" label="Kategori massal" />
            </SukField>
            <SukField v-if="canTriage" label="Prioritas massal" field-id="massal-prioritas">
                <SukCombobox id="massal-prioritas" v-model="bulkPriority" :options="priorities" label="Prioritas massal" />
            </SukField>
            <SukField v-if="canAssign" label="Petugas" field-id="massal-petugas">
                <SukCombobox id="massal-petugas" v-model="bulkAssignee" :options="assignees" label="Petugas" />
            </SukField>
        </div>
        <button v-if="canTriage" class="adm-btn" type="button" :disabled="selected.length === 0 || selected.length > 25 || pageLoading.mutating" @click="bulk('triage')">
            Triase pilihan
        </button>
        <button v-if="canTriage" class="adm-btn-soft" type="button" :disabled="selected.length === 0 || selected.length > 25 || pageLoading.mutating" @click="bulk('close')">
            Selesaikan pilihan
        </button>
        <button v-if="canTriage" class="adm-btn-soft" type="button" :disabled="selected.length === 0 || selected.length > 25 || pageLoading.mutating" @click="bulk('archive')">
            Arsipkan pilihan
        </button>
        <button v-if="canAssign" class="adm-btn-soft" type="button" :disabled="selected.length === 0 || selected.length > 25 || bulkAssignee === '' || pageLoading.mutating" @click="bulk('assign')">
            Tugaskan pilihan
        </button>
    </form>
    <TableToolbar
        v-model:search="search"
        v-model:page-size="pageSize"
        search-label="Cari teks masukan"
        @update:search="queue({ halaman: 1 })"
        @update:page-size="visit({ halaman: 1 })"
    />
    <DataTable
        :columns="columns"
        :rows="cases.data"
        :selectable="canTriage || canAssign"
        :selected-ids="selected"
        empty-label="Tidak ada case untuk saringan ini."
        @toggle-row="(id, on) => (selected = on ? [...selected, id] : selected.filter((item) => item !== id))"
        @toggle-page="(on) => (selected = on ? props.cases.data.map((row) => row.id) : [])"
    >
        <template #cell-excerpt="{ row }">
            <Link :href="`${path}/${row.id}`">{{ row.excerpt }}</Link>
            <span v-if="row.source_invalidated"> Sumber dibatalkan</span>
        </template>
    </DataTable>
    <TablePager
        mode="page"
        :page="cases.current_page"
        :page-count="cases.last_page"
        :from="cases.from ?? 0"
        :to="cases.to ?? 0"
        :total="cases.total"
        :has-prev="cases.prev_page_url !== null"
        :has-next="cases.next_page_url !== null"
        :links="cases"
    />
</template>
