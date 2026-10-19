<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import SukCombobox from '@/components/form/SukCombobox.vue';
import SukField from '@/components/form/SukField.vue';
import SukInput from '@/components/form/SukInput.vue';
import DataTable from '@/components/table/DataTable.vue';
import TablePager from '@/components/table/TablePager.vue';
import TableToolbar from '@/components/table/TableToolbar.vue';
import type { FormOption } from '@/components/form/types';
import type { TableColumn } from '@/components/table/types';
import { useListQuery } from '@/composables/useListQuery';
import { pageLoading } from '@/lib/pageLoading';

type Row = {
    id: string;
    action: string;
    permission: string;
    module: string;
    result: string;
    actor: string;
    territory: string;
    correlation: string;
    created_at: string;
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
type Filters = { q: string; actor: string; module: string; action: string; result: string; territory: string; from: string; until: string };

const props = defineProps<{
    title: string;
    endpoint: string;
    exportUrl: string;
    detailBase: string;
    rows: Pager;
    filters: Filters;
    modules: FormOption[];
    results: FormOption[];
    actors: FormOption[];
    units: FormOption[];
    canExport: boolean;
    loadError: string | null;
}>();

const actor = ref(props.filters.actor);
const module = ref(props.filters.module);
const activity = ref(props.filters.action);
const result = ref(props.filters.result);
const territory = ref(props.filters.territory);
const from = ref(props.filters.from);
const until = ref(props.filters.until);
const notice = ref('');
const exporting = ref(false);
const { search, pageSize, visit, queue } = useListQuery(props.endpoint, () => ({
    aktor: actor.value,
    modul: module.value,
    aktivitas: activity.value,
    hasil: result.value,
    wilayah: territory.value,
    dari: from.value,
    sampai: until.value,
}));
const columns: TableColumn[] = [
    { id: 'created_at', header: 'Waktu' },
    { id: 'actor', header: 'Aktor' },
    { id: 'module', header: 'Modul' },
    { id: 'action', header: 'Aktivitas' },
    { id: 'result', header: 'Hasil' },
    { id: 'territory', header: 'Wilayah' },
];

function csrf(): string {
    const match = document.cookie.match(/(?:^|; )XSRF-TOKEN=([^;]+)/);

    return match ? decodeURIComponent(match[1]) : '';
}

async function download(): Promise<void> {
    exporting.value = true;
    notice.value = '';
    const response = await fetch(props.exportUrl, {
        method: 'POST',
        headers: {
            Accept: 'application/json, text/csv',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-XSRF-TOKEN': csrf(),
        },
        body: JSON.stringify({
            dari: from.value,
            sampai: until.value,
            aktor: actor.value,
            modul: module.value,
            aktivitas: activity.value,
            hasil: result.value,
            wilayah: territory.value,
        }),
    });
    exporting.value = false;
    if (response.status === 202) {
        notice.value = 'Ekspor besar sedang disusun.';

        return;
    }
    if (! response.ok) {
        notice.value = 'Ekspor tidak dapat dibuat.';

        return;
    }
    const blob = await response.blob();
    const href = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = href;
    link.download = 'jejak.csv';
    link.click();
    URL.revokeObjectURL(href);
}
</script>

<template>
    <Head :title="title" />
    <h1>{{ title }}</h1>
    <p>Jejak ini hanya dibaca.</p>
    <p v-if="loadError" role="alert">{{ loadError }}</p>
    <p v-if="notice" role="status">{{ notice }}</p>
    <form class="suk-form" @submit.prevent="visit({ halaman: 1 })">
        <div class="grid gap-3 md:grid-cols-2">
            <SukField label="Aktor" field-id="jejak-aktor">
                <SukCombobox v-model="actor" :options="actors" label="Aktor" />
            </SukField>
            <SukField label="Modul" field-id="jejak-modul">
                <SukCombobox v-model="module" :options="modules" label="Modul" />
            </SukField>
            <SukField label="Aktivitas" field-id="jejak-aktivitas">
                <SukInput id="jejak-aktivitas" v-model="activity" :maxlength="64" />
            </SukField>
            <SukField label="Hasil" field-id="jejak-hasil">
                <SukCombobox v-model="result" :options="results" label="Hasil" />
            </SukField>
            <SukField label="Wilayah" field-id="jejak-wilayah">
                <SukCombobox v-model="territory" :options="units" label="Wilayah" />
            </SukField>
            <SukField label="Dari" field-id="jejak-dari">
                <input id="jejak-dari" v-model="from" class="suk-input" type="date" />
            </SukField>
            <SukField label="Sampai" field-id="jejak-sampai">
                <input id="jejak-sampai" v-model="until" class="suk-input" type="date" />
            </SukField>
        </div>
        <button class="adm-btn" type="submit" :disabled="pageLoading.mutating">Terapkan saringan</button>
        <button v-if="canExport" class="adm-btn-soft" type="button" :disabled="exporting || from === '' || until === ''" @click="download">
            Ekspor rentang
        </button>
    </form>
    <TableToolbar
        v-model:search="search"
        v-model:page-size="pageSize"
        search-label="Cari aktivitas"
        @update:search="queue({ halaman: 1 })"
        @update:page-size="visit({ halaman: 1 })"
    />
    <DataTable :columns="columns" :rows="rows.data" empty-label="Tidak ada jejak untuk saringan ini.">
        <template #cell-action="{ row }">
            <Link :href="`${detailBase}/${row.id}`">{{ row.action }}</Link>
        </template>
    </DataTable>
    <TablePager
        mode="page"
        :page="rows.current_page"
        :page-count="rows.last_page"
        :from="rows.from ?? 0"
        :to="rows.to ?? 0"
        :total="rows.total"
        :has-prev="rows.prev_page_url !== null"
        :has-next="rows.next_page_url !== null"
        :links="rows"
    />
</template>
