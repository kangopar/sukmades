<script setup lang="ts">
import {
    type AnalyticFilters,
    type AnalyticScenario,
    ANALYTIC_YEARS,
    analyticPeriods,
    analyticScenarios,
} from '@/data/analyticDemo';

defineProps<{
    scenario: AnalyticScenario;
    draft: AnalyticFilters;
    districts: string[];
    units: string[];
    services: string[];
    configurations: string[];
}>();

const emit = defineEmits<{
    'update:scenario': [value: AnalyticScenario];
    'update:draft': [value: AnalyticFilters];
    apply: [];
    reset: [];
}>();

function patch(current: AnalyticFilters, key: keyof AnalyticFilters, value: string) {
    emit('update:draft', { ...current, [key]: value });
}
</script>

<template>
    <form class="analytic-filters" @submit.prevent="emit('apply')">
        <label>
            Kasus demo
            <select
                :value="scenario"
                @change="emit('update:scenario', ($event.target as HTMLSelectElement).value as AnalyticScenario)"
            >
                <option v-for="item in analyticScenarios" :key="item.id" :value="item.id">
                    {{ item.label }}
                </option>
            </select>
        </label>
        <label>
            Tahun
            <select
                :value="draft.year"
                @change="patch(draft, 'year', ($event.target as HTMLSelectElement).value)"
            >
                <option v-for="year in ANALYTIC_YEARS" :key="year" :value="year">{{ year }}</option>
            </select>
        </label>
        <label>
            Periode
            <select
                :value="draft.period"
                @change="patch(draft, 'period', ($event.target as HTMLSelectElement).value)"
            >
                <option v-for="item in analyticPeriods" :key="item.id || 'semua'" :value="item.id">
                    {{ item.label }}
                </option>
            </select>
        </label>
        <label>
            Kecamatan
            <select
                :value="draft.district"
                @change="patch(draft, 'district', ($event.target as HTMLSelectElement).value)"
            >
                <option value="">Semua</option>
                <option v-for="item in districts" :key="item" :value="item">{{ item }}</option>
            </select>
        </label>
        <label>
            Desa atau kelurahan
            <select
                :value="draft.unit"
                @change="patch(draft, 'unit', ($event.target as HTMLSelectElement).value)"
            >
                <option value="">Semua</option>
                <option v-for="item in units" :key="item" :value="item">{{ item }}</option>
            </select>
        </label>
        <label>
            Layanan
            <select
                :value="draft.service"
                @change="patch(draft, 'service', ($event.target as HTMLSelectElement).value)"
            >
                <option value="">Semua</option>
                <option v-for="item in services" :key="item" :value="item">{{ item }}</option>
            </select>
        </label>
        <label>
            Konfigurasi
            <select
                :value="draft.configuration"
                @change="patch(draft, 'configuration', ($event.target as HTMLSelectElement).value)"
            >
                <option value="">Semua</option>
                <option v-for="item in configurations" :key="item" :value="item">{{ item }}</option>
            </select>
        </label>
        <div class="analytic-filter-actions">
            <button type="submit" class="analytic-btn">Terapkan</button>
            <button type="button" class="analytic-btn-soft" @click="emit('reset')">
                Atur ulang
            </button>
        </div>
    </form>
</template>
