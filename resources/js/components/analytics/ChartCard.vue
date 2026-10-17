<script setup lang="ts">
import { ref } from 'vue';
import ChartDataTable, {
    type AnalyticColumn,
} from '@/components/analytics/ChartDataTable.vue';
import ChartState from '@/components/analytics/ChartState.vue';

defineProps<{
    title: string;
    definition: string;
    loading?: boolean;
    error?: boolean;
    empty?: boolean;
    stale?: boolean;
    caption: string;
    columns: AnalyticColumn[];
    rows: Record<string, string>[];
}>();

const emit = defineEmits<{
    retry: [];
}>();

const showTable = ref(false);
</script>

<template>
    <article class="analytic-card">
        <header class="analytic-card-head">
            <div class="min-w-0">
                <h2>{{ title }}</h2>
                <p class="analytic-definition">{{ definition }}</p>
            </div>
            <div class="analytic-card-actions">
                <p v-if="stale" class="analytic-stale">Tertunda</p>
                <slot name="actions" />
                <button
                    type="button"
                    class="analytic-btn-soft"
                    :aria-pressed="showTable"
                    :disabled="loading || error"
                    @click="showTable = !showTable"
                >
                    {{ showTable ? 'Tampilkan grafik' : 'Tampilkan tabel angka' }}
                </button>
            </div>
        </header>
        <div class="analytic-card-body">
            <ChartState v-if="loading" kind="loading" />
            <ChartState v-else-if="error" kind="error" @retry="emit('retry')" />
            <template v-else>
                <div
                    v-show="!showTable"
                    class="analytic-plot"
                    role="img"
                    :aria-label="`${title}. ${definition} Tabel angka tersedia pada tombol di kartu ini.`"
                >
                    <ChartState v-if="empty" kind="empty" />
                    <slot v-else />
                </div>
                <ChartDataTable
                    v-show="showTable"
                    :caption="caption"
                    :columns="columns"
                    :rows="rows"
                />
            </template>
        </div>
    </article>
</template>
