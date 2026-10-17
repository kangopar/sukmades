<script setup lang="ts">
export type AnalyticColumn = {
    key: string;
    label: string;
};

defineProps<{
    caption: string;
    columns: AnalyticColumn[];
    rows: Record<string, string>[];
}>();
</script>

<template>
    <div class="analytic-table-wrap" tabindex="0">
        <table class="analytic-table">
            <caption class="sr-only">
                {{ caption }}
            </caption>
            <thead>
                <tr>
                    <th v-for="column in columns" :key="column.key" scope="col">
                        {{ column.label }}
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr v-if="rows.length === 0">
                    <td :colspan="columns.length">Tidak ada baris pada filter ini.</td>
                </tr>
                <tr v-for="(row, index) in rows" :key="`${caption}-${index}`">
                    <td v-for="column in columns" :key="column.key">
                        {{ row[column.key] }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
