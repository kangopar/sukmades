<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, defineAsyncComponent } from 'vue';
import AnalyticLoading from '@/components/analytics/AnalyticLoading.vue';
import OperationalSummary from '@/components/analytics/OperationalSummary.vue';
import { useAdminSession } from '@/composables/useAdminSession';
import { demoMayViewScores } from '@/data/analyticAccess';

const AnalyticDashboard = defineAsyncComponent({
    loader: () => import('@/components/analytics/AnalyticDashboard.vue'),
    loadingComponent: AnalyticLoading,
    delay: 200,
    timeout: 30000,
});

const { role } = useAdminSession();
const scores = computed(() => demoMayViewScores(role.value.id));
</script>

<template>
    <Head title="Dasbor demo" />
    <OperationalSummary v-if="!scores" />
    <AnalyticDashboard v-else />
</template>
