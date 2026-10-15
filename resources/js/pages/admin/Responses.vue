<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AdminCard from '@/components/admin/AdminCard.vue';
import AdminFilters from '@/components/admin/AdminFilters.vue';
import AdminState from '@/components/admin/AdminState.vue';
import FixtureIndex from '@/components/table/FixtureIndex.vue';
import RowActions from '@/components/table/RowActions.vue';
import type { RowAction, TableColumn } from '@/components/table/types';
import { useAdminSession } from '@/composables/useAdminSession';
import {
    canMutateDemo,
    canOpen,
    formatWib,
    maskedRespondent,
    revealLabel,
    serviceName,
    villageName,
} from '@/data/adminDemo';

type ResponseView = {
    id: string;
    serviceName: string;
    submittedAt: string;
    status: string;
    village: string;
    code: string;
    respondent: string;
    respondentCode: string;
    cancelled: boolean;
};

const { state, role, rows, log } = useAdminSession();
const allowed = computed(() => canOpen(role.value, 'respons'));
const opened = ref('');
const columns: TableColumn[] = [
    { id: 'serviceName', header: 'Layanan', sortField: 'name' },
    { id: 'submittedAt', header: 'Waktu', sortField: 'submittedAt' },
    { id: 'status', header: 'Status' },
    { id: 'village', header: 'Unit' },
    { id: 'code', header: 'Kode' },
    { id: 'respondent', header: 'Responden' },
];
const view: RowAction[] = [
    { id: 'identity', label: 'Lihat identitas', icon: 'ri-eye-line' },
];
const tableRows = computed<ResponseView[]>(() =>
    rows.value.map((row) => ({
        id: row.id,
        serviceName: serviceName(row.serviceCode),
        submittedAt: row.submittedAt,
        status: row.cancelled ? 'Dibatalkan' : 'Valid',
        village: villageName(row.villageCode),
        code: row.id,
        respondent: maskedRespondent(row.respondentCode),
        respondentCode: row.respondentCode,
        cancelled: row.cancelled,
    })),
);

function nameOf(row: ResponseView): string {
    return row.serviceName;
}

function timeOf(row: ResponseView): string {
    return row.submittedAt;
}

function searchOf(row: ResponseView): string {
    return `${row.serviceName} ${row.id}`;
}

function openIdentity(row: ResponseView): void {
    if (!role.value.identity) {
        return;
    }

    opened.value = row.respondentCode;
    log(
        role.value.userName,
        'Identitas demo dibuka',
        `Kode ${row.respondentCode}. NIK tidak ditulis.`,
    );
}
</script>

<template>
    <Head title="Respons demo" />
    <AdminState
        title="Respons"
        :ready="state.ready"
        :error="state.showError"
        :allowed="allowed"
        @retry="state.showError = false"
    >
        <AdminFilters />
        <AdminCard title="Daftar respons">
            <FixtureIndex
                :rows="tableRows"
                :columns="columns"
                :optional-columns="['status', 'village', 'code', 'respondent']"
                storage-key="sukmades-table-columns:respons"
                :name-of="nameOf"
                :time-of="timeOf"
                time-key="submittedAt"
                :search-of="searchOf"
                search-label="Cari layanan atau kode"
                mode="cursor"
                :can-mutate="canMutateDemo(role.id)"
                selection-note="Pembatalan respons tidak ada pada mock ini."
                wide
                footer="Identitas disamarkan. Bukan ekspor. Mode kursor tidak menampilkan nomor halaman."
            >
                <template #cell-submittedAt="{ row }">
                    {{ formatWib(row.submittedAt) }}
                </template>
                <template #cell-status="{ row }">
                    <span
                        class="suk-badge"
                        :class="row.cancelled ? 'is-danger' : 'is-success'"
                    >
                        {{ row.status }}
                    </span>
                </template>
                <template v-if="role.identity" #actions="{ row }">
                    <RowActions
                        variant="inline"
                        :actions="view"
                        menu-label="Menu respons"
                        @choose="openIdentity(row)"
                    />
                </template>
            </FixtureIndex>
        </AdminCard>
        <AdminCard v-if="opened && role.identity" title="Identitas demo">
            <p>Nama tampilan: {{ revealLabel(opened) }}</p>
            <p>Telepon: 08******{{ opened.slice(-2) }}</p>
            <p class="adm-help">
                NIK tidak ditampilkan. Pembukaan ini hanya jejak demo di
                peramban.
            </p>
        </AdminCard>
    </AdminState>
</template>
