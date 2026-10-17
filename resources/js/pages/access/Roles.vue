<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import { pageLoading } from '@/lib/pageLoading';

type RoleRow = {
    id: string;
    key: string;
    label: string;
    permissions: string[];
};

type PermissionRow = {
    name: string;
    label: string;
    held: boolean;
};

const props = defineProps<{
    roles: RoleRow[];
    permissions: PermissionRow[];
}>();

const selected = reactive<Record<string, string[]>>(
    Object.fromEntries(
        props.roles.map((role) => [
            role.id,
            role.permissions.filter(
                (name) => !props.permissions.find((item) => item.name === name)?.held,
            ),
        ]),
    ),
);

function checked(roleId: string, name: string): boolean {
    return selected[roleId]?.includes(name) ?? false;
}

function toggle(roleId: string, name: string, on: boolean): void {
    const current = selected[roleId] ?? [];
    selected[roleId] = on
        ? [...current, name]
        : current.filter((item) => item !== name);
}

function save(role: RoleRow): void {
    router.put(`/admin/peran/${role.id}`, {
        permissions: selected[role.id] ?? [],
    });
}
</script>

<template>
    <Head title="Matrix izin" />
    <h1>Peran dan matrix izin</h1>
    <p>
        Role adalah template. Izin jeda, publikasi hasil, serta pembatalan jawaban
        tersedia di katalog tetapi belum dipasang.
    </p>
    <div class="suk-table-scroll">
        <table class="suk-table is-bordered is-hover is-wide">
            <thead>
                <tr>
                    <th>Izin</th>
                    <th v-for="role in roles" :key="role.id">{{ role.label }}</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="permission in permissions" :key="permission.name">
                    <th scope="row">
                        {{ permission.label }}
                        <span v-if="permission.held"> · menunggu keputusan</span>
                    </th>
                    <td v-for="role in roles" :key="`${role.id}-${permission.name}`">
                        <button
                            type="button"
                            class="suk-switch"
                            role="switch"
                            :aria-checked="checked(role.id, permission.name)"
                            :disabled="permission.held"
                            :aria-label="`${permission.label} untuk ${role.label}`"
                            @click="toggle(role.id, permission.name, !checked(role.id, permission.name))"
                        >
                            <span />
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="mt-3 flex flex-wrap gap-2">
        <button
            v-for="role in roles"
            :key="role.id"
            class="adm-btn-soft"
            type="button"
            :disabled="pageLoading.mutating"
            @click="save(role)"
        >
            Simpan {{ role.label }}
        </button>
    </div>
</template>
