<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { computed } from 'vue';
import SukField from '@/components/form/SukField.vue';
import SukSelect from '@/components/form/SukSelect.vue';
import DataTable from '@/components/table/DataTable.vue';
import RowActions from '@/components/table/RowActions.vue';
import TablePager from '@/components/table/TablePager.vue';
import TableToolbar from '@/components/table/TableToolbar.vue';
import type { FormOption } from '@/components/form/types';
import type { RowAction, TableColumn } from '@/components/table/types';
import { useListQuery } from '@/composables/useListQuery';

type Place = FormOption & { parent: string };
type Row = { id: string; name: string; territory: string };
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
type Filters = { kecamatan: string; desa: string };
type PlaceScope = 'kabupaten' | 'kecamatan' | 'desa';

const props = defineProps<{
    services: Pager;
    places: Place[];
    districts: FormOption[];
    filters: Filters;
    scope_level?: PlaceScope;
}>();
const { search, pageSize, visit, queue } = useListQuery('/admin/standar', () => ({
    kecamatan: props.filters.kecamatan,
    desa: props.filters.desa,
}));

const columns: TableColumn[] = [
    { id: 'name', header: 'Layanan' },
    { id: 'territory', header: 'Unit' },
];
const actions: RowAction[] = [{ id: 'open', label: 'Buka', icon: 'ri-eye-line' }];
const placeScope = computed(() => props.scope_level ?? 'kabupaten');
const villageOptions = computed(() =>
    props.places.filter((place) => placeScope.value === 'kecamatan' || props.filters.kecamatan === '' || place.parent === props.filters.kecamatan),
);

function textValue(value: string | string[] | null): string {
    return typeof value === 'string' ? value : '';
}
</script>

<template>
    <Head title="Standar pelayanan" />
    <h1>Standar pelayanan</h1>
    <TableToolbar
        v-model:search="search"
        v-model:page-size="pageSize"
        :show-search="placeScope !== 'desa'"
        @update:search="queue({ halaman: 1 })"
        @update:page-size="visit({ halaman: 1 })"
    >
        <template #after-count>
            <SukField v-if="placeScope === 'kabupaten'" label="Kecamatan" field-id="standar-kecamatan">
                <SukSelect
                    id="standar-kecamatan"
                    label="Kecamatan"
                    :model-value="filters.kecamatan"
                    :options="districts"
                    placeholder="Semua kecamatan"
                    @update:model-value="visit({ kecamatan: textValue($event), desa: '', halaman: 1 })"
                />
            </SukField>
            <SukField v-if="placeScope !== 'desa'" label="Desa/kelurahan" field-id="standar-desa">
                <SukSelect
                    id="standar-desa"
                    label="Desa/kelurahan"
                    :model-value="filters.desa"
                    :options="villageOptions"
                    :disabled="placeScope === 'kabupaten' && filters.kecamatan === ''"
                    :placeholder="placeScope === 'kabupaten' && filters.kecamatan === '' ? 'Pilih kecamatan dahulu' : 'Semua desa/kelurahan'"
                    @update:model-value="visit({ desa: textValue($event), halaman: 1 })"
                />
            </SukField>
        </template>
    </TableToolbar>
    <DataTable :columns="columns" :rows="services.data" show-actions>
        <template #actions="{ row }">
            <RowActions variant="inline" :actions="actions" menu-label="Aksi baris" @choose="router.visit(`/admin/standar/${row.id}`)" />
        </template>
    </DataTable>
    <TablePager
        mode="page"
        :page="services.current_page"
        :page-count="services.last_page"
        :from="services.from ?? 0"
        :to="services.to ?? 0"
        :total="services.total"
        :has-prev="services.prev_page_url !== null"
        :has-next="services.next_page_url !== null"
        :links="services"
    />
</template>
