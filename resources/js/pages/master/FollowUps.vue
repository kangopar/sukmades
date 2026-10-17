<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import SukCombobox from '@/components/form/SukCombobox.vue';
import SukField from '@/components/form/SukField.vue';
import SukInput from '@/components/form/SukInput.vue';
import SukTextarea from '@/components/form/SukTextarea.vue';
import DataTable from '@/components/table/DataTable.vue';
import TablePager from '@/components/table/TablePager.vue';
import TableToolbar from '@/components/table/TableToolbar.vue';
import type { FormOption } from '@/components/form/types';
import { useListQuery } from '@/composables/useListQuery';
import { pageLoading } from '@/lib/pageLoading';
import type { TableColumn } from '@/components/table/types';

type Row = { id: string; title: string; status: string };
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
    followUps: Pager;
    units: FormOption[];
    canManage: boolean;
}>();

const { search, pageSize, visit, queue } = useListQuery('/admin/tindak-lanjut');
const columns: TableColumn[] = [
    { id: 'title', header: 'Judul' },
    { id: 'status', header: 'Status' },
];
const selected = ref<string[]>([]);
const form = ref({ territory_id: '', title: '', detail: '' });
</script>

<template>
    <Head title="Tindak lanjut" />
    <h1>Tindak lanjut</h1>
    <form v-if="canManage" class="suk-form" @submit.prevent="router.post('/admin/tindak-lanjut', { ...form, territory_id: Number(form.territory_id) })">
        <SukField label="Wilayah" field-id="tindak-wilayah" required>
            <SukCombobox v-model="form.territory_id" :options="units" label="Wilayah" />
        </SukField>
        <SukField label="Judul" field-id="tindak-judul" required>
            <SukInput id="tindak-judul" v-model="form.title" :maxlength="150" />
        </SukField>
        <SukField label="Uraian" field-id="tindak-uraian" required>
            <SukTextarea id="tindak-uraian" v-model="form.detail" :maxlength="2000" />
        </SukField>
        <button class="adm-btn" type="submit" :disabled="pageLoading.mutating">Simpan</button>
    </form>
    <button
        v-if="canManage"
        class="adm-btn-soft"
        type="button"
        :disabled="selected.length === 0 || pageLoading.mutating"
        @click="router.post('/admin/tindak-lanjut/tutup', { ids: selected.map((id) => Number(id)) })"
    >
        Tutup pilihan halaman ini
    </button>
    <TableToolbar
        v-model:search="search"
        v-model:page-size="pageSize"
        search-label="Cari judul"
        @update:search="queue({ halaman: 1 })"
        @update:page-size="visit({ halaman: 1 })"
    />
    <DataTable
        :columns="columns"
        :rows="followUps.data"
        :selectable="canManage"
        :selected-ids="selected"
        @toggle-row="(id, on) => (selected = on ? [...selected, id] : selected.filter((item) => item !== id))"
        @toggle-page="(on) => (selected = on ? props.followUps.data.map((row) => row.id) : [])"
    />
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
