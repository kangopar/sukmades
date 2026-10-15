<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AdminBars from '@/components/admin/AdminBars.vue';
import AdminCard from '@/components/admin/AdminCard.vue';
import AdminFilters from '@/components/admin/AdminFilters.vue';
import AdminState from '@/components/admin/AdminState.vue';
import DataTable from '@/components/table/DataTable.vue';
import type { TableColumn } from '@/components/table/types';
import { useAdminSession } from '@/composables/useAdminSession';
import { canOpen, elementSummary } from '@/data/adminDemo';

const { state, role, summary, configs } = useAdminSession();
const allowed = computed(() => canOpen(role.value, 'laporan'));
const family = ref<'skm' | 'ipkp' | 'ipak'>('skm');
const activeFamilies = computed(() => ({
    skm: configs.value.some((config) => config.skm),
    ipkp: configs.value.some((config) => config.spkp),
    ipak: configs.value.some((config) => config.spak),
}));
const items = computed(() =>
    family.value === 'ipkp'
        ? summary.value.spkp
        : family.value === 'ipak'
          ? summary.value.spak
          : summary.value.elements,
);
const reportColumns: TableColumn[] = [
    { id: 'label', header: 'Butir' },
    { id: 'count', header: 'Jawaban valid' },
    { id: 'average', header: 'Rata-rata persepsi' },
];
const reportRows = computed(() =>
    items.value.map((item) => ({
        id: item.label,
        label: item.label,
        count: String(item.count),
        average: item.average.toFixed(2),
    })),
);
const text = computed(() =>
    elementSummary(
        items.value,
        family.value === 'skm'
            ? 'SKM'
            : family.value === 'ipkp'
              ? 'IPKP'
              : 'IPAK',
    ),
);
</script>

<template>
    <Head title="Laporan demo" />
    <AdminState
        title="Laporan"
        :ready="state.ready"
        :error="state.showError"
        :allowed="allowed"
        @retry="state.showError = false"
    >
        <AdminFilters />
        <AdminCard
            :title="
                family === 'skm' ? 'SKM' : family === 'ipkp' ? 'IPKP' : 'IPAK'
            "
        >
            <template #actions>
                <button
                    type="button"
                    class="adm-btn-soft"
                    :aria-pressed="family === 'skm'"
                    @click="family = 'skm'"
                >
                    SKM
                </button>
                <button
                    type="button"
                    class="adm-btn-soft"
                    :aria-pressed="family === 'ipkp'"
                    @click="family = 'ipkp'"
                >
                    IPKP
                </button>
                <button
                    type="button"
                    class="adm-btn-soft"
                    :aria-pressed="family === 'ipak'"
                    @click="family = 'ipak'"
                >
                    IPAK
                </button>
            </template>
            <p v-if="family === 'skm' && !activeFamilies.skm">
                SKM tidak aktif pada saringan ini.
            </p>
            <p v-else-if="family === 'ipkp' && !activeFamilies.ipkp">
                SPKP tidak diaktifkan pada konfigurasi dalam saringan ini. IPKP
                tidak digabung ke IPAK atau IKM.
            </p>
            <p v-else-if="family === 'ipak' && !activeFamilies.ipak">
                SPAK tidak diaktifkan pada konfigurasi dalam saringan ini.
            </p>
            <template v-else>
                <AdminBars
                    :items="
                        items.map((item) => ({
                            label: item.label,
                            value: item.average,
                        }))
                    "
                    :max="4"
                />
                <DataTable
                    class="mt-3"
                    :columns="reportColumns"
                    :rows="reportRows"
                    footer="Ringkasan unsur pada saringan. Bukan daftar indeks yang dipaginasi."
                />
                <p class="mt-3">{{ text }}</p>
                <p class="adm-help">
                    Pengiriman valid {{ summary.valid }}, responden unik
                    {{ summary.unique }}, dibatalkan sah
                    {{ summary.cancelled }}. Metode: tautan publik dapat bias.
                    Angka ini agregat pengiriman, bukan rata-rata unik penduduk
                    dan bukan sampel acak yang representatif. IKM, IPKP, dan
                    IPAK resmi tidak dihitung.
                </p>
            </template>
        </AdminCard>
    </AdminState>
</template>
