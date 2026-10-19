<script setup lang="ts">
import AnalyticLoading from '@/components/analytics/AnalyticLoading.vue';
import BoardChunkError from '@/components/analytics/BoardChunkError.vue';
import type { OperationalCharts } from '@/components/analytics/OperationalBoard.vue';
import { useChunkRecovery } from '@/components/analytics/useChunkRecovery';

defineProps<{
    charts: OperationalCharts | null;
    presentation?: 'grid' | 'tabs';
    drill?: boolean;
}>();

const { view, component, retry } = useChunkRecovery(() => import('@/components/analytics/OperationalBoard.vue'));
</script>

<template>
    <component :is="component" v-if="view === 'ready' && component && charts" :charts="charts" :presentation="presentation" :drill="drill" />
    <AnalyticLoading v-else-if="view === 'loading'" />
    <BoardChunkError v-else @retry="retry" />
</template>
