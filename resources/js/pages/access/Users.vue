<script setup lang="ts">
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';
import SukCombobox from '@/components/form/SukCombobox.vue';
import SukField from '@/components/form/SukField.vue';
import SukInput from '@/components/form/SukInput.vue';
import DataTable from '@/components/table/DataTable.vue';
import RowActions from '@/components/table/RowActions.vue';
import TablePager from '@/components/table/TablePager.vue';
import TableToolbar from '@/components/table/TableToolbar.vue';
import type { RowAction, TableColumn } from '@/components/table/types';
import { useListQuery } from '@/composables/useListQuery';
import { pageLoading } from '@/lib/pageLoading';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import type { FormOption } from '@/components/form/types';

type Row = { id: string; name: string; username: string; email: string; active: boolean };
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
    users: Pager;
    canDisable: boolean;
    canCreate: boolean;
    canUpdate: boolean;
    roles: FormOption[];
    territories: FormOption[];
}>();

const page = usePage<{ errors: Record<string, string> }>();
const { search, pageSize, visit, queue } = useListQuery('/admin/pengguna');
const creating = ref(false);
const editing = ref<Row | null>(null);
const resetting = ref<Row | null>(null);
const confirming = ref<Row | null>(null);

const columns: TableColumn[] = [
    { id: 'name', header: 'Nama' },
    { id: 'username', header: 'Username' },
    { id: 'status', header: 'Status' },
];

const createForm = useForm({
    name: '',
    username: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: '',
    territory_id: '',
});
const editForm = useForm({ name: '', username: '', email: '' });
const passwordForm = useForm({ password: '', password_confirmation: '' });

function userActions(): RowAction[] {
    const actions: RowAction[] = [];

    if (props.canUpdate) {
        actions.push(
            { id: 'reset', label: 'Reset sandi', icon: 'ri-lock-password-line' },
            { id: 'edit', label: 'Ubah', icon: 'ri-pencil-line' },
        );
    }

    actions.push({ id: 'detail', label: 'Detail', icon: 'ri-eye-line' });

    return actions;
}

function choose(row: Row, action: string): void {
    if (action === 'reset') {
        openReset(row);
    } else if (action === 'edit') {
        openEdit(row);
    } else if (action === 'detail') {
        router.visit(`/admin/pengguna/${row.id}`);
    }
}

function assign(field: 'role' | 'territory_id', value: string | string[] | null): void {
    createForm[field] = typeof value === 'string' ? value : '';
}

function submitCreate(): void {
    createForm
        .transform((data) => ({ ...data, territory_id: Number(data.territory_id) }))
        .post('/admin/pengguna', {
            preserveScroll: true,
            onSuccess: () => {
                creating.value = false;
                createForm.reset();
            },
        });
}

function openEdit(row: Row): void {
    editing.value = row;
    editForm.clearErrors();
    editForm.name = row.name;
    editForm.username = row.username;
    editForm.email = row.email;
}

function submitEdit(): void {
    if (editing.value === null) {
        return;
    }

    editForm.post(`/admin/pengguna/${editing.value.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editing.value = null;
        },
    });
}

function openReset(row: Row): void {
    resetting.value = row;
    passwordForm.reset();
    passwordForm.clearErrors();
}

function submitReset(): void {
    if (resetting.value === null) {
        return;
    }

    passwordForm.post(`/admin/pengguna/${resetting.value.id}/sandi`, {
        preserveScroll: true,
        onSuccess: () => {
            resetting.value = null;
            passwordForm.reset();
        },
    });
}

function confirmStatus(): void {
    if (confirming.value === null) {
        return;
    }

    router.post(
        `/admin/pengguna/${confirming.value.id}/status`,
        { active: confirming.value.active ? 0 : 1 },
        {
            preserveScroll: true,
            onFinish: () => {
                confirming.value = null;
            },
        },
    );
}
</script>

<template>
    <Head title="Pengguna" />
    <div class="admin-page-head">
        <h1>Pengguna</h1>
        <button v-if="canCreate" class="adm-btn" type="button" @click="creating = true">Tambah data</button>
    </div>
    <p v-if="page.props.errors.status" class="adm-alert">{{ page.props.errors.status }}</p>
    <TableToolbar
        v-model:search="search"
        v-model:page-size="pageSize"
        @update:search="queue({ halaman: 1 })"
        @update:page-size="visit({ halaman: 1 })"
    />
    <DataTable :columns="columns" :rows="users.data" show-actions>
        <template #cell-status="{ row }">
            <button
                type="button"
                class="suk-switch"
                role="switch"
                :aria-checked="row.active"
                :aria-label="`Status ${row.name}`"
                :disabled="!canDisable"
                @click="confirming = row"
            >
                <span />
            </button>
        </template>
        <template #actions="{ row }">
            <RowActions
                variant="inline"
                :actions="userActions()"
                :menu-label="`Aksi ${row.name}`"
                @choose="choose(row, $event)"
            />
        </template>
    </DataTable>
    <TablePager
        mode="page"
        :page="users.current_page"
        :page-count="users.last_page"
        :from="users.from ?? 0"
        :to="users.to ?? 0"
        :total="users.total"
        :has-prev="users.prev_page_url !== null"
        :has-next="users.next_page_url !== null"
        :links="users"
    />

    <Dialog :open="creating" @update:open="creating = $event">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Tambah data</DialogTitle>
                <DialogDescription>Akun baru sekaligus peran dan wilayahnya.</DialogDescription>
            </DialogHeader>
            <form class="suk-form" @submit.prevent="submitCreate">
                <SukField label="Nama" field-id="user-name" required :error="createForm.errors.name">
                    <SukInput id="user-name" v-model="createForm.name" :maxlength="150" :invalid="Boolean(createForm.errors.name)" />
                </SukField>
                <SukField label="Username" field-id="user-username" required :error="createForm.errors.username">
                    <SukInput id="user-username" v-model="createForm.username" :maxlength="50" :invalid="Boolean(createForm.errors.username)" />
                </SukField>
                <SukField label="Surel" field-id="user-email" required :error="createForm.errors.email">
                    <SukInput id="user-email" v-model="createForm.email" type="email" :invalid="Boolean(createForm.errors.email)" />
                </SukField>
                <SukField label="Kata sandi" field-id="user-password" required :error="createForm.errors.password">
                    <SukInput id="user-password" v-model="createForm.password" type="password" autocomplete="new-password" :invalid="Boolean(createForm.errors.password)" />
                </SukField>
                <SukField label="Ulangi kata sandi" field-id="user-password-confirmation" required>
                    <SukInput id="user-password-confirmation" v-model="createForm.password_confirmation" type="password" autocomplete="new-password" />
                </SukField>
                <SukField label="Peran" field-id="user-peran" required :error="createForm.errors.role">
                    <SukCombobox
                        :model-value="createForm.role || null"
                        :options="roles"
                        label="Peran"
                        in-modal
                        placeholder="Pilih peran"
                        @update:model-value="assign('role', $event)"
                    />
                </SukField>
                <SukField label="Wilayah" field-id="user-wilayah" required :error="createForm.errors.territory_id">
                    <SukCombobox
                        :model-value="createForm.territory_id || null"
                        :options="territories"
                        label="Wilayah"
                        in-modal
                        placeholder="Pilih wilayah"
                        @update:model-value="assign('territory_id', $event)"
                    />
                </SukField>
                <DialogFooter>
                    <button class="adm-btn-soft" type="button" @click="creating = false">Batal</button>
                    <button class="adm-btn" type="submit" :disabled="createForm.processing">Simpan</button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>

    <Dialog :open="editing !== null" @update:open="editing = $event ? editing : null">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Ubah pengguna</DialogTitle>
                <DialogDescription>Nama, username, dan surel.</DialogDescription>
            </DialogHeader>
            <form class="suk-form" @submit.prevent="submitEdit">
                <SukField label="Nama" field-id="edit-name" required :error="editForm.errors.name">
                    <SukInput id="edit-name" v-model="editForm.name" :maxlength="150" :invalid="Boolean(editForm.errors.name)" />
                </SukField>
                <SukField label="Username" field-id="edit-username" required :error="editForm.errors.username">
                    <SukInput id="edit-username" v-model="editForm.username" :maxlength="50" :invalid="Boolean(editForm.errors.username)" />
                </SukField>
                <SukField label="Surel" field-id="edit-email" required :error="editForm.errors.email">
                    <SukInput id="edit-email" v-model="editForm.email" type="email" :invalid="Boolean(editForm.errors.email)" />
                </SukField>
                <DialogFooter>
                    <button class="adm-btn-soft" type="button" @click="editing = null">Batal</button>
                    <button class="adm-btn" type="submit" :disabled="editForm.processing">Simpan</button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>

    <Dialog :open="resetting !== null" @update:open="resetting = $event ? resetting : null">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Reset sandi</DialogTitle>
                <DialogDescription v-if="resetting">Kata sandi baru untuk {{ resetting.name }}.</DialogDescription>
            </DialogHeader>
            <form class="suk-form" @submit.prevent="submitReset">
                <SukField label="Kata sandi baru" field-id="reset-password" required :error="passwordForm.errors.password">
                    <SukInput id="reset-password" v-model="passwordForm.password" type="password" autocomplete="new-password" :invalid="Boolean(passwordForm.errors.password)" />
                </SukField>
                <SukField label="Ulangi kata sandi" field-id="reset-password-confirmation" required>
                    <SukInput id="reset-password-confirmation" v-model="passwordForm.password_confirmation" type="password" autocomplete="new-password" />
                </SukField>
                <DialogFooter>
                    <button class="adm-btn-soft" type="button" @click="resetting = null">Batal</button>
                    <button class="adm-btn" type="submit" :disabled="passwordForm.processing">Simpan</button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>

    <Dialog :open="confirming !== null" @update:open="confirming = $event ? confirming : null">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Ubah status</DialogTitle>
                <DialogDescription v-if="confirming">
                    Yakin mengubah status {{ confirming.name }} menjadi {{ confirming.active ? 'nonaktif' : 'aktif' }}?
                </DialogDescription>
            </DialogHeader>
            <DialogFooter>
                <button class="adm-btn-soft" type="button" @click="confirming = null">Batal</button>
                <button class="adm-btn" type="button" :disabled="pageLoading.mutating" @click="confirmStatus">Ya, ubah</button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
