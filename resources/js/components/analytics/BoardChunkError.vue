<script setup lang="ts">
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import MetricCard from '@/components/analytics/MetricCard.vue';
import { formatCount } from '@/data/analyticTypes';

const emit = defineEmits<{ retry: [] }>();

type Family = { index_name?: string; valid_submissions?: number; conversion?: string | null };
type Summary = { deduped_submissions?: number | null; unique_respondents?: number | null; ipkp?: string | null; ipak?: string | null };

const page = usePage();
const payload = computed(() => {
    const board = page.props.papan as { payload?: { families?: Family[]; summary?: Summary } } | undefined;

    return board?.payload ?? null;
});

function shown(value: string | null | undefined): string {
    return value === null || value === undefined || value === '' ? 'tidak tersedia' : value.replace('.', ',');
}
</script>

<template>
    <div>
        <div v-if="payload?.families?.length" class="analytic-grid">
            <div v-for="family in payload.families" :key="family.index_name" class="analytic-span-3">
                <MetricCard :label="family.index_name || 'Indeks'" :value="shown(family.conversion)" :hint="`${formatCount(family.valid_submissions ?? 0)} pengiriman`" />
            </div>
        </div>
        <div v-else-if="payload?.summary" class="analytic-grid">
            <div class="analytic-span-3">
                <MetricCard label="Pengiriman valid" :value="formatCount(payload.summary.deduped_submissions ?? 0)" hint="Setiap pengiriman dihitung sekali." />
            </div>
            <div class="analytic-span-3">
                <MetricCard label="Responden unik" :value="formatCount(payload.summary.unique_respondents ?? 0)" hint="Unik pada filter, bukan jumlah unik harian." />
            </div>
            <div class="analytic-span-3">
                <MetricCard label="IPKP" :value="shown(payload.summary.ipkp)" hint="Nilai yang sudah dimuat tetap tampil." />
            </div>
            <div class="analytic-span-3">
                <MetricCard label="IPAK" :value="shown(payload.summary.ipak)" hint="Nilai yang sudah dimuat tetap tampil." />
            </div>
        </div>
        <p role="alert">Grafik belum dapat dimuat. Angka yang sudah tampil tetap berlaku.</p>
        <button type="button" class="analytic-btn analytic-compact-btn" @click="emit('retry')">Coba lagi</button>
    </div>
</template>
