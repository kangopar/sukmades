<script setup lang="ts">
import { computed } from 'vue';
import MetricCard from '@/components/analytics/MetricCard.vue';
import { useAdminSession } from '@/composables/useAdminSession';

defineProps<{
    report?: boolean;
}>();

const { role, configs, state } = useAdminSession();
const followOpen = computed(
    () => state.followUps.filter((item) => item.status === 'terbuka').length,
);
const revisions = computed(
    () => state.revisions.filter((item) => item.status === 'diajukan').length,
);
</script>

<template>
    <section class="analytic-page">
        <p class="analytic-demo-flag">Demo. Bukan data operasional.</p>
        <header class="analytic-heading">
            <h1>Ringkasan operasional</h1>
            <p>{{ role.scopeLabel }}</p>
        </header>
        <p v-if="report" class="analytic-note">
            Laporan skor tidak ditampilkan untuk peran ini.
        </p>
        <p class="analytic-definition">
            IPKP, IPAK, dan grafik skor tidak dimuat untuk peran demo ini.
        </p>
        <div class="analytic-grid">
            <div class="analytic-kpi">
                <MetricCard
                    label="Konfigurasi pada cakupan demo"
                    :value="String(configs.length)"
                    hint="Hitungan konfigurasi tampilan, bukan skor."
                />
            </div>
            <div class="analytic-kpi">
                <MetricCard
                    label="Tindak lanjut terbuka"
                    :value="String(followOpen)"
                    hint="Jumlah tugas. Teks alasan tidak ditampilkan."
                />
            </div>
            <div class="analytic-kpi">
                <MetricCard
                    label="Revisi standar diajukan"
                    :value="String(revisions)"
                    hint="Antrean tinjauan standar pada demo."
                />
            </div>
        </div>
    </section>
</template>
