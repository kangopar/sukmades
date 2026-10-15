<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import { toast } from 'vue-sonner';
import AdminCard from '@/components/admin/AdminCard.vue';
import AdminState from '@/components/admin/AdminState.vue';
import FixtureIndex from '@/components/table/FixtureIndex.vue';
import RowActions from '@/components/table/RowActions.vue';
import type { RowAction, TableColumn } from '@/components/table/types';
import { type ExportJob, useAdminSession } from '@/composables/useAdminSession';
import { canMutateDemo, canOpen } from '@/data/adminDemo';

const { state, role, summary, log } = useAdminSession();
const allowed = computed(() => canOpen(role.value, 'ekspor'));
const mutable = computed(() => canMutateDemo(role.value.id));
let sequence = 1;
const columns: TableColumn[] = [
    { id: 'label', header: 'Pekerjaan', sortField: 'name' },
    { id: 'status', header: 'Status' },
    { id: 'note', header: 'Catatan' },
];

function nameOf(row: ExportJob): string {
    return row.label;
}

function searchOf(row: ExportJob): string {
    return `${row.label} ${row.status}`;
}

function actionsFor(job: ExportJob): RowAction[] {
    if (job.status !== 'selesai') {
        return [];
    }

    return [{ id: 'download', label: 'Unduh ringkasan', icon: 'ri-download-line' }];
}

function queue(status: ExportJob['status']): void {
    const job: ExportJob = {
        id: `demo-job-${sequence}`,
        label: `Ekspor agregat ${sequence}`,
        status: 'antri',
        note: 'Identitas tidak ikut.',
    };
    sequence += 1;
    state.jobs.unshift(job);
    log(role.value.userName, 'Ekspor diminta', job.label);
    toast.message('Ekspor dimasukkan ke antrean demo.', { closeButton: true });

    if (status === 'gagal') {
        window.setTimeout(() => {
            job.status = 'gagal';
            job.note = 'Simulasi gagal. Tidak ada berkas.';
        }, 400);

        return;
    }

    window.setTimeout(() => {
        job.status = 'memproses';
    }, 400);
    window.setTimeout(() => {
        job.status = 'selesai';
        job.note = `Valid ${summary.value.valid}, unik ${summary.value.unique}, batal ${summary.value.cancelled}.`;
    }, 900);
}

function download(job: ExportJob): void {
    const blob = new Blob(
        [`Ekspor demo\n${job.note}\nIdentitas responden tidak disertakan.\n`],
        { type: 'text/plain' },
    );
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `${job.id}.txt`;
    link.click();
    URL.revokeObjectURL(url);
}

function removeRow(id: string): string | null {
    const job = state.jobs.find((item) => item.id === id);

    if (!job || job.status === 'selesai') {
        return 'Pekerjaan selesai tidak dibatalkan.';
    }

    job.status = 'gagal';
    job.note = 'Dibatalkan pada demo. Tidak ada berkas.';

    return null;
}
</script>

<template>
    <Head title="Ekspor demo" />
    <AdminState
        title="Ekspor"
        :ready="state.ready"
        :error="state.showError"
        :allowed="allowed"
        @retry="state.showError = false"
    >
        <AdminCard title="Antrean ekspor">
            <template #actions>
                <button type="button" class="adm-btn" @click="queue('antri')">
                    Minta ekspor
                </button>
                <button type="button" class="adm-btn-soft" @click="queue('gagal')">
                    Contoh antrean gagal
                </button>
            </template>
            <FixtureIndex
                :rows="state.jobs"
                :columns="columns"
                :optional-columns="['status', 'note']"
                storage-key="sukmades-table-columns:ekspor"
                :name-of="nameOf"
                :search-of="searchOf"
                :can-mutate="mutable"
                :remove-row="mutable ? removeRow : undefined"
                remove-label="Batalkan demo"
                footer="Identitas responden tidak ikut berkas demo."
            >
                <template #cell-status="{ row }">
                    <span
                        class="suk-badge"
                        :class="
                            row.status === 'gagal'
                                ? 'is-danger'
                                : row.status === 'selesai'
                                  ? 'is-success'
                                  : 'is-warning'
                        "
                    >
                        {{ row.status }}
                    </span>
                </template>
                <template #actions="{ row }">
                    <RowActions
                        variant="inline"
                        :actions="actionsFor(row)"
                        :menu-label="`Menu ${row.label}`"
                        @choose="download(row)"
                    />
                </template>
            </FixtureIndex>
        </AdminCard>
    </AdminState>
</template>
