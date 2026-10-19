<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import SukCombobox from '@/components/form/SukCombobox.vue';
import SukField from '@/components/form/SukField.vue';
import DataTable from '@/components/table/DataTable.vue';
import RowActions from '@/components/table/RowActions.vue';
import TablePager from '@/components/table/TablePager.vue';
import TableToolbar from '@/components/table/TableToolbar.vue';
import type { FormOption } from '@/components/form/types';
import { useListQuery } from '@/composables/useListQuery';
import { pageLoading } from '@/lib/pageLoading';
import type { RowAction, TableColumn } from '@/components/table/types';

type Row = {
    id: string;
    family: string;
    name: string;
    number: number;
    status: string;
    source: string;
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
    first_page_url: string | null;
    last_page_url: string | null;
};

const props = defineProps<{
    versions: Pager;
    filters: { keluarga: string; status: string };
    weightsOpen: boolean;
    canCreate: boolean;
}>();

const family = ref(props.filters.keluarga);
const status = ref(props.filters.status);
const draftFamily = ref('spkp');
const { search, pageSize, visit, queue } = useListQuery('/admin/instrumen', () => ({
    keluarga: family.value,
    status: status.value,
}));
const families: FormOption[] = [
    { id: '', label: 'Semua keluarga' },
    { id: 'spkp', label: 'SPKP' },
    { id: 'spak', label: 'SPAK' },
];
const statuses: FormOption[] = [
    { id: '', label: 'Semua status' },
    { id: 'draft', label: 'Draf' },
    { id: 'in_review', label: 'Ditinjau' },
    { id: 'revision_requested', label: 'Perlu revisi' },
    { id: 'approved', label: 'Disetujui' },
    { id: 'frozen', label: 'Aktif' },
    { id: 'archived', label: 'Diarsipkan' },
];
const draftFamilies: FormOption[] = [
    { id: 'spkp', label: 'SPKP' },
    { id: 'spak', label: 'SPAK' },
];
const columns: TableColumn[] = [
    { id: 'family', header: 'Keluarga' },
    { id: 'number', header: 'Versi' },
    { id: 'name', header: 'Nama' },
    { id: 'status', header: 'Status' },
    { id: 'source', header: 'Sumber' },
];
const actions: RowAction[] = [{ id: 'view', label: 'Lihat', icon: 'ri-eye-line' }];
</script>

<template>
    <Head title="Instrumen" />
    <h1>Instrumen</h1>
    <p v-if="weightsOpen">SPKP dan SPAK sudah ditetapkan resmi dengan bobot unsur yang sama. Kategori mutu belum dikunci.</p>
    <form
        v-if="canCreate"
        class="suk-form"
        @submit.prevent="router.post('/admin/instrumen/draf', { family: draftFamily })"
    >
        <SukField label="Keluarga draf" field-id="draf-keluarga" hint="Draf kosong tidak memakai naskah resmi.">
            <SukCombobox v-model="draftFamily" :options="draftFamilies" label="Keluarga draf" />
        </SukField>
        <button class="adm-btn" type="submit" :disabled="pageLoading.mutating">Buat draf kosong</button>
    </form>
    <TableToolbar
        v-model:search="search"
        v-model:page-size="pageSize"
        search-label="Cari keluarga atau nama"
        @update:search="queue({ halaman: 1 })"
        @update:page-size="visit({ halaman: 1 })"
    />
    <div class="suk-inline">
        <SukCombobox
            v-model="family"
            :options="families"
            label="Saring keluarga"
            @update:model-value="visit({ halaman: 1 })"
        />
        <SukCombobox
            v-model="status"
            :options="statuses"
            label="Saring status"
            @update:model-value="visit({ halaman: 1 })"
        />
    </div>
    <p v-if="versions.total === 0">Belum ada versi instrumen pada saringan ini.</p>
    <DataTable v-else :columns="columns" :rows="versions.data" show-actions>
        <template #actions="{ row }">
            <RowActions
                variant="inline"
                :actions="actions"
                menu-label="Aksi baris"
                @choose="router.visit(`/admin/instrumen/${row.id}`)"
            />
        </template>
    </DataTable>
    <TablePager
        mode="page"
        :page="versions.current_page"
        :page-count="versions.last_page"
        :from="versions.from ?? 0"
        :to="versions.to ?? 0"
        :total="versions.total"
        :has-prev="versions.prev_page_url !== null"
        :has-next="versions.next_page_url !== null"
        :links="versions"
    />
</template>
