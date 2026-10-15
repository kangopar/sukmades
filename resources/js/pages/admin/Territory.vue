<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AdminState from '@/components/admin/AdminState.vue';
import SukCombobox from '@/components/form/SukCombobox.vue';
import SukField from '@/components/form/SukField.vue';
import FixtureIndex from '@/components/table/FixtureIndex.vue';
import RowActions from '@/components/table/RowActions.vue';
import type { RowAction, TableColumn } from '@/components/table/types';
import { useAdminSession } from '@/composables/useAdminSession';
import {
    canMutateDemo,
    canOpen,
    services,
    visibleDistricts,
    visibleVillages,
} from '@/data/adminDemo';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';

type UnitRow = {
    id: string;
    name: string;
    kind: string;
    district: string;
    services: string;
};

const { state, role } = useAdminSession();
const allowed = computed(() => canOpen(role.value, 'wilayah'));
const districtId = ref<string | null>(null);
const viewed = ref<UnitRow | null>(null);
const columns: TableColumn[] = [
    { id: 'name', header: 'Unit', sortField: 'name' },
    { id: 'kind', header: 'Jenis' },
    { id: 'district', header: 'Kecamatan' },
    { id: 'services', header: 'Layanan demo' },
];
const actions: RowAction[] = [
    { id: 'view', label: 'Lihat', icon: 'ri-eye-line' },
];
const rows = computed<UnitRow[]>(() =>
    visibleVillages(role.value)
        .filter(
            (village) =>
                districtId.value === null ||
                village.districtCode === districtId.value,
        )
        .map((village) => ({
            id: village.code,
            name: village.name,
            kind: village.kind === 'desa' ? 'Desa' : 'Kelurahan',
            district:
                visibleDistricts(role.value).find(
                    (district) => district.code === village.districtCode,
                )?.name ?? village.districtCode,
            services:
                services
                    .filter((service) => service.villageCode === village.code)
                    .map((service) => service.name)
                    .join(', ') || 'Belum ada layanan demo',
        })),
);
const districtOptions = computed(() =>
    visibleDistricts(role.value).map((district) => ({
        id: district.code,
        label: district.name,
    })),
);

function nameOf(row: UnitRow): string {
    return row.name;
}

function searchOf(row: UnitRow): string {
    return `${row.name} ${row.district} ${row.services}`;
}
</script>

<template>
    <Head title="Wilayah demo" />
    <AdminState
        title="Wilayah dan layanan"
        :ready="state.ready"
        :error="state.showError"
        :allowed="allowed"
        :empty="visibleVillages(role).length === 0"
        @retry="state.showError = false"
    >
        <FixtureIndex
            :rows="rows"
            :columns="columns"
            :optional-columns="['kind', 'district', 'services']"
            storage-key="sukmades-table-columns:wilayah"
            :name-of="nameOf"
            :search-of="searchOf"
            :can-mutate="canMutateDemo(role.id)"
            selection-note="Daftar wilayah demo tidak dihapus."
            wide
            footer="Unit dalam cakupan peran. Bukan master wilayah resmi."
        >
            <template #filters>
                <SukField label="Kecamatan" field-id="demo-kecamatan">
                    <SukCombobox
                        :model-value="districtId"
                        :options="districtOptions"
                        label="Kecamatan"
                        clearable
                        placeholder="Semua dalam cakupan"
                        @update:model-value="districtId = typeof $event === 'string' ? $event : null"
                    />
                </SukField>
            </template>
            <template #actions="{ row }">
                <RowActions
                    variant="inline"
                    :actions="actions"
                    menu-label="Menu unit"
                    @choose="viewed = row"
                />
            </template>
        </FixtureIndex>
        <Dialog :open="viewed !== null" @update:open="viewed = $event ? viewed : null">
            <DialogContent :show-close-button="false">
                <DialogHeader>
                    <DialogTitle>{{ viewed?.name }}</DialogTitle>
                    <DialogDescription>
                        {{ viewed?.kind }} di {{ viewed?.district }}.
                        {{ viewed?.services }}
                    </DialogDescription>
                </DialogHeader>
                <DialogFooter>
                    <button type="button" class="adm-btn-soft" @click="viewed = null">
                        Tutup
                    </button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </AdminState>
</template>
