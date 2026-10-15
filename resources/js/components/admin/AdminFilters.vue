<script setup lang="ts">
import { computed } from 'vue';
import SukCombobox from '@/components/form/SukCombobox.vue';
import AdminCard from '@/components/admin/AdminCard.vue';
import { useAdminSession } from '@/composables/useAdminSession';
import {
    matchingConfigurations,
    villageName,
    visibleDistricts,
    visibleServices,
    visibleVillages,
} from '@/data/adminDemo';

const { state, role } = useAdminSession();

const districtOptions = computed(() =>
    visibleDistricts(role.value).map((district) => ({
        id: district.code,
        label: district.name,
    })),
);
const villageOptions = computed(() =>
    visibleVillages(role.value)
        .filter(
            (village) =>
                state.filters.district === '' ||
                village.districtCode === state.filters.district,
        )
        .map((village) => ({ id: village.code, label: village.name })),
);
const serviceOptions = computed(() =>
    visibleServices(role.value, state.filters.village).map((service) => ({
        id: service.code,
        label: service.name,
    })),
);
const configurationOptions = computed(() =>
    matchingConfigurations(
        role.value,
        { ...state.filters, configuration: '', service: '' },
        state.extraConfigurations,
    ).map((config) => ({ id: config.token, label: config.name })),
);
const periodOptions = [
    { id: 'all', label: 'Semua periode demo' },
    { id: '2026-09', label: 'September 2026' },
    { id: '2026-10', label: 'Oktober 2026' },
];
const unitNames = computed(() =>
    visibleVillages(role.value)
        .filter(
            (village) =>
                state.filters.district === '' ||
                village.districtCode === state.filters.district,
        )
        .map((village) => villageName(village.code))
        .join(', '),
);

function assign(key: 'period' | 'district' | 'village' | 'service' | 'configuration', value: string | string[] | null): void {
    const next = typeof value === 'string' ? value : '';

    if (key === 'district') {
        state.filters.district = next;
        state.filters.village = '';
        state.filters.service = '';
        state.filters.configuration = '';

        return;
    }

    if (key === 'village') {
        state.filters.village = next;
        state.filters.service = '';
        state.filters.configuration = '';

        return;
    }

    if (key === 'period') {
        state.filters.period =
            next === '2026-09' || next === '2026-10' ? next : 'all';

        return;
    }

    state.filters[key] = next;
}
</script>

<template>
    <AdminCard title="Saringan">
        <form class="adm-filters" @submit.prevent>
            <SukCombobox
                :model-value="state.filters.period"
                :options="periodOptions"
                label="Periode"
                @update:model-value="assign('period', $event)"
            />
            <SukCombobox
                :model-value="state.filters.district || null"
                :options="districtOptions"
                label="Kecamatan"
                clearable
                placeholder="Semua dalam cakupan"
                @update:model-value="assign('district', $event)"
            />
            <SukCombobox
                :model-value="state.filters.village || null"
                :options="villageOptions"
                label="Desa atau kelurahan"
                clearable
                placeholder="Semua dalam cakupan"
                @update:model-value="assign('village', $event)"
            />
            <SukCombobox
                :model-value="state.filters.service || null"
                :options="serviceOptions"
                label="Layanan"
                clearable
                placeholder="Semua layanan"
                @update:model-value="assign('service', $event)"
            />
            <SukCombobox
                :model-value="state.filters.configuration || null"
                :options="configurationOptions"
                label="Konfigurasi"
                clearable
                placeholder="Semua konfigurasi"
                @update:model-value="assign('configuration', $event)"
            />
        </form>
        <p class="adm-help">Unit pada saringan: {{ unitNames }}.</p>
    </AdminCard>
</template>
