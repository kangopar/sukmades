<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AdminCard from '@/components/admin/AdminCard.vue';
import AdminState from '@/components/admin/AdminState.vue';
import FixtureIndex from '@/components/table/FixtureIndex.vue';
import RowActions from '@/components/table/RowActions.vue';
import type { RowAction, TableColumn } from '@/components/table/types';
import { useAdminSession } from '@/composables/useAdminSession';
import { canMutateDemo, canOpen, formatWib } from '@/data/adminDemo';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';

const { state, role } = useAdminSession();
const allowed = computed(() => canOpen(role.value, 'audit'));
const viewed = ref<(typeof state.audit)[number] | null>(null);
const columns: TableColumn[] = [
    { id: 'actor', header: 'Pelaku', sortField: 'name' },
    { id: 'at', header: 'Waktu', sortField: 'at' },
    { id: 'action', header: 'Aksi' },
    { id: 'detail', header: 'Detail' },
];
const actions: RowAction[] = [
    { id: 'view', label: 'Lihat', icon: 'ri-eye-line' },
];

function nameOf(row: (typeof state.audit)[number]): string {
    return row.actor;
}

function timeOf(row: (typeof state.audit)[number]): string {
    return row.at;
}

function searchOf(row: (typeof state.audit)[number]): string {
    return `${row.actor} ${row.action}`;
}
</script>

<template>
    <Head title="Audit demo" />
    <AdminState
        title="Jejak audit"
        :ready="state.ready"
        :error="state.showError"
        :allowed="allowed"
        :empty="state.audit.length === 0"
        @retry="state.showError = false"
    >
        <AdminCard title="Catatan sesi">
            <FixtureIndex
                :rows="state.audit"
                :columns="columns"
                :optional-columns="['action', 'detail']"
                storage-key="sukmades-table-columns:audit"
                :name-of="nameOf"
                :time-of="timeOf"
                time-key="at"
                :search-of="searchOf"
                :can-mutate="canMutateDemo(role.id)"
                selection-note="Jejak audit tidak dihapus."
                footer="Jejak ini hilang saat halaman dimuat ulang. NIK tidak ditulis."
            >
                <template #cell-at="{ row }">{{ formatWib(row.at) }}</template>
                <template #actions="{ row }">
                    <RowActions
                        variant="menu"
                        :actions="actions"
                        :menu-label="`Menu aksi ${row.action}`"
                        @choose="viewed = row"
                    />
                </template>
            </FixtureIndex>
        </AdminCard>
        <Dialog :open="viewed !== null" @update:open="viewed = $event ? viewed : null">
            <DialogContent :show-close-button="false">
                <DialogHeader>
                    <DialogTitle>{{ viewed?.action }}</DialogTitle>
                    <DialogDescription>
                        {{ viewed ? formatWib(viewed.at) : '' }}. {{ viewed?.actor }}.
                        {{ viewed?.detail }}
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
