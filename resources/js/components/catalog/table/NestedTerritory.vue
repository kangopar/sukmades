<script setup lang="ts">
import { ref } from 'vue';
import DataTable from '@/components/table/DataTable.vue';
import { districts, services, villages } from '@/data/demo';

type DistrictRow = { id: string; name: string; code: string };
type VillageRow = { id: string; name: string; kind: string };
type ServiceRow = { id: string; name: string; summary: string };

const districtRows: DistrictRow[] = [
    ...districts.map((item) => ({
        id: item.code,
        name: item.name,
        code: item.code,
    })),
    {
        id: 'DEMO-KEC-KOSONG',
        name: 'Contoh kosong',
        code: 'DEMO-KEC-KOSONG',
    },
];

const expanded = ref<string[]>([]);
const villageState = ref<
    Record<string, 'loading' | 'error' | VillageRow[] | undefined>
>({});
const serviceState = ref<
    Record<string, 'loading' | 'error' | ServiceRow[] | undefined>
>({});
const openVillage = ref<string[]>([]);
const failNext = ref(false);

function wait<T>(value: T): Promise<T> {
    return new Promise((resolve, reject) => {
        window.setTimeout(() => {
            if (failNext.value) {
                failNext.value = false;
                reject(new Error('gagal'));

                return;
            }

            resolve(value);
        }, 400);
    });
}

async function loadVillages(code: string): Promise<void> {
    villageState.value = { ...villageState.value, [code]: 'loading' };

    try {
        const list = await wait(
            villages
                .filter((item) => item.districtCode === code)
                .map((item) => ({
                    id: item.code,
                    name: item.name,
                    kind: item.kind === 'kelurahan' ? 'Kelurahan' : 'Desa',
                })),
        );
        villageState.value = { ...villageState.value, [code]: list };
    } catch {
        villageState.value = { ...villageState.value, [code]: 'error' };
    }
}

async function loadServices(code: string): Promise<void> {
    serviceState.value = { ...serviceState.value, [code]: 'loading' };

    try {
        const list = await wait(
            services
                .filter((item) => item.villageCode === code)
                .map((item) => ({
                    id: item.code,
                    name: item.name,
                    summary: item.summary,
                })),
        );
        serviceState.value = { ...serviceState.value, [code]: list };
    } catch {
        serviceState.value = { ...serviceState.value, [code]: 'error' };
    }
}

function toggleDistrict(id: string): void {
    if (expanded.value.includes(id)) {
        expanded.value = expanded.value.filter((item) => item !== id);

        return;
    }

    expanded.value = [...expanded.value, id];

    if (villageState.value[id] === undefined) {
        void loadVillages(id);
    }
}

function villagesOf(id: string): VillageRow[] {
    const value = villageState.value[id];

    return Array.isArray(value) ? value : [];
}

function servicesOf(id: string): ServiceRow[] {
    const value = serviceState.value[id];

    return Array.isArray(value) ? value : [];
}

function toggleVillage(id: string): void {
    if (openVillage.value.includes(id)) {
        openVillage.value = openVillage.value.filter((item) => item !== id);

        return;
    }

    openVillage.value = [...openVillage.value, id];

    if (serviceState.value[id] === undefined) {
        void loadServices(id);
    }
}
</script>

<template>
    <div class="suk-inline" style="margin-bottom: 8px">
        <button type="button" class="adm-btn-soft" @click="failNext = true">
            Contoh gagal muat berikutnya
        </button>
        <span v-if="failNext" class="suk-table-note">Muatan berikutnya gagal.</span>
    </div>
    <DataTable
        :columns="[
            { id: 'name', header: 'Kecamatan' },
            { id: 'code', header: 'Kode' },
        ]"
        :rows="districtRows"
        expandable
        :expanded-ids="expanded"
        footer="Hierarki dimuat per tingkat. Demo, tidak disimpan di server."
        @toggle-expand="toggleDistrict"
    >
        <template #cell-name="{ row }">{{ row.name }}</template>
        <template #cell-code="{ row }">{{ row.code }}</template>
        <template #expand="{ row }">
            <div
                v-if="villageState[row.id] === 'loading'"
                aria-busy="true"
            >
                <div class="suk-skel" />
                <div class="suk-skel" />
                <span class="sr-only">Memuat desa</span>
            </div>
            <p v-else-if="villageState[row.id] === 'error'" role="alert">
                Desa gagal dimuat.
                <button
                    type="button"
                    class="adm-btn-soft"
                    @click="loadVillages(row.id)"
                >
                    Coba lagi
                </button>
            </p>
            <p
                v-else-if="
                    Array.isArray(villageState[row.id]) &&
                    villagesOf(row.id).length === 0
                "
                role="status"
            >
                Tidak ada desa pada kecamatan ini.
            </p>
            <table
                v-else-if="villagesOf(row.id).length > 0"
                class="suk-table is-bordered is-hover suk-nested"
            >
                <thead>
                    <tr>
                        <th style="width: 40px"><span class="sr-only">Buka</span></th>
                        <th>Desa atau kelurahan</th>
                        <th>Jenis</th>
                    </tr>
                </thead>
                <tbody>
                    <template
                        v-for="village in villagesOf(row.id)"
                        :key="village.id"
                    >
                        <tr>
                            <td>
                                <button
                                    type="button"
                                    class="suk-icon-btn"
                                    :aria-expanded="openVillage.includes(village.id)"
                                    :aria-label="`Buka layanan ${village.name}`"
                                    @click="toggleVillage(village.id)"
                                >
                                    <i
                                        :class="
                                            openVillage.includes(village.id)
                                                ? 'ri-arrow-down-s-line'
                                                : 'ri-arrow-right-s-line'
                                        "
                                        aria-hidden="true"
                                    />
                                </button>
                            </td>
                            <td>{{ village.name }}</td>
                            <td>{{ village.kind }}</td>
                        </tr>
                        <tr v-if="openVillage.includes(village.id)">
                            <td class="suk-expand-cell" colspan="3">
                                <div
                                    v-if="serviceState[village.id] === 'loading'"
                                    aria-busy="true"
                                >
                                    <div class="suk-skel" />
                                    <span class="sr-only">Memuat layanan</span>
                                </div>
                                <p
                                    v-else-if="serviceState[village.id] === 'error'"
                                    role="alert"
                                >
                                    Layanan gagal dimuat.
                                    <button
                                        type="button"
                                        class="adm-btn-soft"
                                        @click="loadServices(village.id)"
                                    >
                                        Coba lagi
                                    </button>
                                </p>
                                <p
                                    v-else-if="
                                        Array.isArray(serviceState[village.id]) &&
                                        servicesOf(village.id).length === 0
                                    "
                                    role="status"
                                >
                                    Tidak ada layanan demo pada unit ini.
                                </p>
                                <table
                                    v-else-if="servicesOf(village.id).length > 0"
                                    class="suk-table is-bordered suk-nested"
                                >
                                    <thead>
                                        <tr>
                                            <th>Layanan</th>
                                            <th>Ringkasan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-for="service in servicesOf(village.id)"
                                            :key="service.id"
                                        >
                                            <td>{{ service.name }}</td>
                                            <td>{{ service.summary }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </template>
    </DataTable>
</template>
