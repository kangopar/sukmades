<script setup lang="ts">
import { computed } from 'vue';
import VChart from 'vue-echarts';
import type { EChartsCoreOption } from 'echarts/core';
import '@/components/analytics/registerCharts';
import { useChartTheme } from '@/components/analytics/useChartTheme';

const props = defineProps<{
    option: EChartsCoreOption;
}>();

const { reduced } = useChartTheme();
const resolved = computed(() => ({
    ...props.option,
    backgroundColor: 'transparent',
    animation: !reduced.value,
    animationDuration: reduced.value ? 0 : 450,
    animationDurationUpdate: reduced.value ? 0 : 300,
}));
</script>

<template>
    <VChart
        class="analytic-canvas"
        :option="resolved"
        autoresize
        :init-options="{ renderer: 'canvas' }"
    />
</template>
