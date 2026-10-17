<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, defineAsyncComponent } from 'vue';
import AnalyticLoading from '@/components/analytics/AnalyticLoading.vue';
import OperationalSummary from '@/components/analytics/OperationalSummary.vue';
import { useAdminSession } from '@/composables/useAdminSession';
import { canOpen } from '@/data/adminDemo';
import { demoMayViewScores } from '@/data/analyticAccess';

const AnalyticReport = defineAsyncComponent({
    loader: () => import('@/components/analytics/AnalyticReport.vue'),
    loadingComponent: AnalyticLoading,
    delay: 200,
    timeout: 30000,
});

const { role } = useAdminSession();
const allowed = computed(() => canOpen(role.value, 'laporan'));
const scores = computed(() => demoMayViewScores(role.value.id));
</script>

<template>
    <Head title="Laporan demo" />
    <p v-if="!allowed" class="adm-card" role="status">
        Peran demo ini tidak membuka halaman tersebut. Ini batas tampilan, bukan Policy server.
    </p>
    <OperationalSummary v-else-if="!scores" report />
    <AnalyticReport v-else />
</template>
