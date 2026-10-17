<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import SukCombobox from '@/components/form/SukCombobox.vue';
import SukField from '@/components/form/SukField.vue';
import DataTable from '@/components/table/DataTable.vue';
import RowActions from '@/components/table/RowActions.vue';
import type { RowAction, TableColumn } from '@/components/table/types';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import type { FormOption } from '@/components/form/types';
import { pageLoading } from '@/lib/pageLoading';

type Assignment = {
    id: string;
    role: string;
    role_key: string;
    territory: string;
    status: string;
};

const props = defineProps<{
    subject: { id: string; name: string; email: string; status: string };
    assignments: Assignment[];
    roles: FormOption[];
    territories: FormOption[];
    canManage: boolean;
}>();

const revokeAction: RowAction[] = [
    { id: 'revoke', label: 'Cabut', icon: 'ri-close-circle-line', destructive: true },
];

const columns: TableColumn[] = [
    { id: 'role', header: 'Peran' },
    { id: 'territory', header: 'Wilayah' },
    { id: 'status', header: 'Status' },
];

const open = ref(false);
const form = useForm({
    role: '',
    territory_id: '',
});

function save(): void {
    form
        .transform((data) => ({
            role: data.role,
            territory_id: Number(data.territory_id),
        }))
        .post(`/admin/pengguna/${props.subject.id}/penugasan`, {
            preserveScroll: true,
            onSuccess: () => {
                open.value = false;
                form.reset();
            },
        });
}

function revoke(id: string): void {
    if (pageLoading.mutating) {
        return;
    }

    router.delete(`/admin/penugasan/${id}`, { preserveScroll: true });
}

function extraError(): string {
    const errors = form.errors as Record<string, string | undefined>;

    return errors.user_id ?? '';
}
</script>

<template>
    <Head :title="subject.name" />
    <Link href="/admin/pengguna" class="adm-back"><i class="ri-arrow-left-line" aria-hidden="true" /> Kembali</Link>
    <h1>{{ subject.name }}</h1>
    <p>{{ subject.email }} · {{ subject.status }}</p>
    <button v-if="canManage" class="adm-btn" type="button" @click="open = true">
        Tambah penugasan
    </button>
    <Dialog v-model:open="open">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Penugasan role dan wilayah</DialogTitle>
                <DialogDescription>
                    Izin mengikuti role pada wilayah ini saja.
                </DialogDescription>
            </DialogHeader>
            <form class="suk-form" @submit.prevent="save">
                <SukField label="Peran" field-id="penugasan-peran" required :error="form.errors.role">
                    <SukCombobox
                        v-model="form.role"
                        :options="roles"
                        label="Peran"
                        in-modal
                        placeholder="Pilih peran"
                    />
                </SukField>
                <SukField label="Wilayah" field-id="penugasan-wilayah" required :error="form.errors.territory_id">
                    <SukCombobox
                        v-model="form.territory_id"
                        :options="territories"
                        label="Wilayah"
                        in-modal
                        placeholder="Pilih wilayah"
                    />
                </SukField>
                <p v-if="extraError()">{{ extraError() }}</p>
                <button class="adm-btn" type="submit" :disabled="form.processing">Simpan penugasan</button>
            </form>
        </DialogContent>
    </Dialog>
    <DataTable :columns="columns" :rows="assignments" :show-actions="canManage">
        <template #actions="{ row }">
            <RowActions
                v-if="row.status === 'Aktif'"
                variant="inline"
                :actions="revokeAction"
                menu-label="Aksi baris"
                @choose="revoke(row.id)"
            />
        </template>
    </DataTable>
</template>
