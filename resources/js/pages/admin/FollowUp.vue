<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import { toast } from 'vue-sonner';
import AdminState from '@/components/admin/AdminState.vue';
import FixtureIndex from '@/components/table/FixtureIndex.vue';
import type { TableColumn } from '@/components/table/types';
import { type FollowUp, useAdminSession } from '@/composables/useAdminSession';
import { canMutateDemo, canOpen } from '@/data/adminDemo';

const { state, role, log } = useAdminSession();
const allowed = computed(() => canOpen(role.value, 'tindak'));
const mutable = computed(() => canMutateDemo(role.value.id));
const columns: TableColumn[] = [
    { id: 'element', header: 'Unsur', sortField: 'name' },
    { id: 'text', header: 'Ringkasan' },
    { id: 'count', header: 'Jumlah alasan' },
    { id: 'status', header: 'Status' },
];

function nameOf(row: FollowUp): string {
    return row.element;
}

function searchOf(row: FollowUp): string {
    return row.element;
}

function toggle(row: FollowUp): void {
    if (!mutable.value) {
        return;
    }

    row.status = row.status === 'terbuka' ? 'selesai' : 'terbuka';
    log(
        role.value.userName,
        'Tindak lanjut diubah',
        `${row.element} menjadi ${row.status}.`,
    );
    toast.success(`Status demo: ${row.status}. Tidak disimpan di server.`, {
        closeButton: true,
    });
}
</script>

<template>
    <Head title="Tindak lanjut" />
    <AdminState
        title="Tindak lanjut"
        :ready="state.ready"
        :error="state.showError"
        :allowed="allowed"
        :empty="state.followUps.length === 0"
        @retry="state.showError = false"
    >
        <FixtureIndex
            :rows="state.followUps"
            :columns="columns"
            :optional-columns="['text', 'count', 'status']"
            storage-key="sukmades-table-columns:tindak"
            :name-of="nameOf"
            :search-of="searchOf"
            :can-mutate="mutable"
            selection-note="Perubahan status memakai saklar pada baris, bukan tindakan massal."
            footer="Alasan pada fixture. Bukan teks responden produksi."
        >
            <template #cell-status="{ row }">
                <button
                    type="button"
                    class="suk-switch"
                    role="switch"
                    :aria-checked="row.status === 'selesai'"
                    :aria-label="
                        row.status === 'selesai'
                            ? `Buka lagi ${row.element}`
                            : `Tandai selesai ${row.element}`
                    "
                    :disabled="!mutable"
                    @click="toggle(row)"
                >
                    <span />
                </button>
            </template>
        </FixtureIndex>
    </AdminState>
</template>
