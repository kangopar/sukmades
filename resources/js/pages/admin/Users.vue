<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, reactive, ref } from 'vue';
import { toast } from 'vue-sonner';
import AdminCard from '@/components/admin/AdminCard.vue';
import AdminState from '@/components/admin/AdminState.vue';
import SukCombobox from '@/components/form/SukCombobox.vue';
import SukField from '@/components/form/SukField.vue';
import SukInput from '@/components/form/SukInput.vue';
import FixtureIndex from '@/components/table/FixtureIndex.vue';
import RowActions from '@/components/table/RowActions.vue';
import type { RowAction, TableColumn } from '@/components/table/types';
import { useAdminSession } from '@/composables/useAdminSession';
import { canMutateDemo, canOpen, demoRoles } from '@/data/adminDemo';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';

type UserRow = {
    id: string;
    name: string;
    role: string;
    scope: string;
    identity: string;
    draft: boolean;
};

const { state, role, log } = useAdminSession();
const allowed = computed(() => canOpen(role.value, 'pengguna'));
const name = ref('');
const roleFilter = ref<string | null>(null);
const nameError = ref('');
const viewed = ref<UserRow | null>(null);
const drafts = reactive<UserRow[]>([]);
let draftSequence = 1;
const columns: TableColumn[] = [
    { id: 'name', header: 'Nama', sortField: 'name' },
    { id: 'role', header: 'Peran' },
    { id: 'scope', header: 'Cakupan' },
    { id: 'identity', header: 'Identitas responden' },
];
const actions: RowAction[] = [
    { id: 'view', label: 'Lihat', icon: 'ri-eye-line' },
];
const allRows = computed<UserRow[]>(() => [
    ...demoRoles.map((user) => ({
        id: user.userId,
        name: user.userName,
        role: user.label,
        scope: user.scopeLabel,
        identity: user.identity ? 'Boleh membuka tampilan demo' : 'Tidak',
        draft: false,
    })),
    ...drafts,
]);
const rows = computed(() =>
    allRows.value.filter(
        (row) => roleFilter.value === null || row.role === roleFilter.value,
    ),
);
const roleOptions = computed(() =>
    [...new Set(allRows.value.map((row) => row.role))].map((label) => ({
        id: label,
        label,
    })),
);

function nameOf(row: UserRow): string {
    return row.name;
}

function searchOf(row: UserRow): string {
    return `${row.name} ${row.role}`;
}

function addUser(): void {
    if (name.value.trim().length < 3) {
        nameError.value = 'Nama demo sedikitnya 3 karakter.';

        return;
    }

    nameError.value = '';
    drafts.unshift({
        id: `demo-user-baru-${draftSequence}`,
        name: name.value.trim(),
        role: 'Belum ditetapkan',
        scope: 'Belum ditetapkan',
        identity: 'Tidak',
        draft: true,
    });
    draftSequence += 1;
    log(role.value.userName, 'Pengguna demo dicatat', 'Tanpa menyimpan akun.');
    toast.success('Catatan pengguna ada di peramban. Akun tidak dibuat.', {
        closeButton: true,
    });
    name.value = '';
}

function removeRow(id: string): string | null {
    const index = drafts.findIndex((row) => row.id === id);

    if (index < 0) {
        return 'Akun peran demo tidak dihapus.';
    }

    drafts.splice(index, 1);

    return null;
}
</script>

<template>
    <Head title="Pengguna demo" />
    <AdminState
        title="Pengguna, peran, dan cakupan"
        :ready="state.ready"
        :error="state.showError"
        :allowed="allowed"
        @retry="state.showError = false"
    >
        <AdminCard title="Akun demo">
            <FixtureIndex
                :rows="rows"
                :columns="columns"
                :optional-columns="['role', 'scope', 'identity']"
                storage-key="sukmades-table-columns:pengguna"
                :name-of="nameOf"
                :search-of="searchOf"
                :can-mutate="canMutateDemo(role.id)"
                :remove-row="removeRow"
                footer="Catatan baru hanya ada di peramban."
            >
                <template #filters>
                    <SukField label="Peran" field-id="demo-peran">
                        <SukCombobox
                            :model-value="roleFilter"
                            :options="roleOptions"
                            label="Peran"
                            clearable
                            placeholder="Semua peran"
                            @update:model-value="
                                roleFilter = typeof $event === 'string' ? $event : null
                            "
                        />
                    </SukField>
                </template>
                <template #actions="{ row }">
                    <RowActions
                        variant="inline"
                        :actions="actions"
                        menu-label="Menu pengguna"
                        @choose="viewed = row"
                    />
                </template>
            </FixtureIndex>
        </AdminCard>
        <form class="adm-card" @submit.prevent="addUser">
            <h2>Catatan pengguna demo</h2>
            <label class="adm-field" for="nama-pengguna">Nama</label>
            <SukInput
                id="nama-pengguna"
                v-model="name"
                :invalid="nameError !== ''"
                :maxlength="150"
            />
            <p v-if="nameError" class="adm-error" role="alert">{{ nameError }}</p>
            <button type="submit" class="adm-btn mt-3">Simpan catatan</button>
        </form>
        <Dialog :open="viewed !== null" @update:open="viewed = $event ? viewed : null">
            <DialogContent :show-close-button="false">
                <DialogHeader>
                    <DialogTitle>{{ viewed?.name }}</DialogTitle>
                    <DialogDescription>
                        {{ viewed?.role }}. {{ viewed?.scope }}. Identitas:
                        {{ viewed?.identity }}.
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
