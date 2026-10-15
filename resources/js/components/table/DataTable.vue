<script setup lang="ts" generic="T extends { id: string }">
import { computed, ref, watch } from 'vue';
import type { TableColumn, TableSort } from '@/components/table/types';

const props = withDefaults(
    defineProps<{
        columns: TableColumn[];
        rows: T[];
        sort?: TableSort | null;
        loading?: boolean;
        error?: string | null;
        emptyLabel?: string;
        selectable?: boolean;
        selectedIds?: string[];
        expandable?: boolean;
        expandedIds?: string[];
        showActions?: boolean;
        bordered?: boolean;
        hover?: boolean;
        wide?: boolean;
        footer?: string;
    }>(),
    {
        sort: null,
        loading: false,
        error: null,
        emptyLabel: 'Tidak ada data untuk saringan ini.',
        selectable: false,
        selectedIds: () => [],
        expandable: false,
        expandedIds: () => [],
        showActions: false,
        bordered: true,
        hover: true,
        wide: false,
        footer: '',
    },
);

const emit = defineEmits<{
    sort: [field: string];
    'toggle-row': [id: string, on: boolean];
    'toggle-page': [on: boolean];
    'toggle-expand': [id: string];
    retry: [];
}>();

const pageBox = ref<HTMLInputElement | null>(null);
const pageIds = computed(() => props.rows.map((row) => row.id));
const allSelected = computed(
    () =>
        pageIds.value.length > 0 &&
        pageIds.value.every((id) => props.selectedIds.includes(id)),
);
const someSelected = computed(() =>
    pageIds.value.some((id) => props.selectedIds.includes(id)),
);
const colspan = computed(
    () =>
        props.columns.length +
        (props.selectable ? 1 : 0) +
        (props.expandable ? 1 : 0) +
        (props.showActions ? 1 : 0),
);

watch([allSelected, someSelected, pageBox], () => {
    if (pageBox.value) {
        pageBox.value.indeterminate =
            someSelected.value && !allSelected.value;
    }
});

function cellText(row: T, id: string): string {
    const value = (row as Record<string, unknown>)[id];

    if (value === undefined || value === null) {
        return '';
    }

    return String(value);
}

function ariaSort(field: string | undefined): 'ascending' | 'descending' | 'none' {
    if (!field || props.sort?.field !== field) {
        return 'none';
    }

    return props.sort.direction === 'asc' ? 'ascending' : 'descending';
}
</script>

<template>
    <div class="suk-table-scroll">
        <table
            class="suk-table"
            :class="{
                'is-bordered': bordered,
                'is-hover': hover,
                'is-wide': wide,
            }"
        >
            <thead>
                <tr>
                    <th v-if="expandable" style="width: 40px">
                        <span class="sr-only">Buka</span>
                    </th>
                    <th v-if="selectable" style="width: 40px">
                        <input
                            ref="pageBox"
                            class="suk-check"
                            type="checkbox"
                            :checked="allSelected"
                            :disabled="loading || rows.length === 0"
                            aria-label="Pilih semua baris di halaman ini"
                            @change="
                                emit(
                                    'toggle-page',
                                    ($event.target as HTMLInputElement).checked,
                                )
                            "
                        />
                    </th>
                    <th
                        v-for="column in columns"
                        :key="column.id"
                        :aria-sort="ariaSort(column.sortField)"
                    >
                        <button
                            v-if="column.sortField"
                            type="button"
                            class="suk-sort"
                            @click="emit('sort', column.sortField)"
                        >
                            {{ column.header }}
                            <i
                                :class="
                                    sort?.field === column.sortField
                                        ? sort.direction === 'asc'
                                            ? 'ri-arrow-up-line'
                                            : 'ri-arrow-down-line'
                                        : 'ri-arrow-up-down-line'
                                "
                                aria-hidden="true"
                            />
                        </button>
                        <template v-else>{{ column.header }}</template>
                    </th>
                    <th v-if="showActions" class="is-actions">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr v-if="loading">
                    <td :colspan="colspan">
                        <div
                            v-for="line in 3"
                            :key="line"
                            class="suk-skel"
                            aria-hidden="true"
                        />
                        <span class="sr-only">Memuat</span>
                    </td>
                </tr>
                <tr v-else-if="error">
                    <td :colspan="colspan">
                        <p role="alert">{{ error }}</p>
                        <button type="button" class="adm-btn mt-2" @click="emit('retry')">
                            Coba lagi
                        </button>
                    </td>
                </tr>
                <tr v-else-if="rows.length === 0">
                    <td :colspan="colspan" role="status">{{ emptyLabel }}</td>
                </tr>
                <template v-else>
                    <template v-for="row in rows" :key="row.id">
                        <tr>
                            <td v-if="expandable">
                                <button
                                    type="button"
                                    class="suk-icon-btn"
                                    :aria-expanded="expandedIds.includes(row.id)"
                                    :aria-label="
                                        expandedIds.includes(row.id)
                                            ? `Tutup ${row.id}`
                                            : `Buka ${row.id}`
                                    "
                                    @click="emit('toggle-expand', row.id)"
                                >
                                    <i
                                        :class="
                                            expandedIds.includes(row.id)
                                                ? 'ri-arrow-down-s-line'
                                                : 'ri-arrow-right-s-line'
                                        "
                                        aria-hidden="true"
                                    />
                                </button>
                            </td>
                            <td v-if="selectable">
                                <input
                                    class="suk-check"
                                    type="checkbox"
                                    :checked="selectedIds.includes(row.id)"
                                    :aria-label="`Pilih ${row.id}`"
                                    @change="
                                        emit(
                                            'toggle-row',
                                            row.id,
                                            ($event.target as HTMLInputElement)
                                                .checked,
                                        )
                                    "
                                />
                            </td>
                            <td v-for="column in columns" :key="column.id">
                                <slot
                                    :name="`cell-${column.id}`"
                                    :row="row"
                                    :column="column"
                                >
                                    {{ cellText(row, column.id) }}
                                </slot>
                            </td>
                            <td v-if="showActions" class="is-actions">
                                <slot name="actions" :row="row" />
                            </td>
                        </tr>
                        <tr v-if="expandable && expandedIds.includes(row.id)">
                            <td class="suk-expand-cell" :colspan="colspan">
                                <slot
                                    name="expand"
                                    :row="row"
                                    :colspan="colspan"
                                />
                            </td>
                        </tr>
                    </template>
                </template>
            </tbody>
            <tfoot v-if="footer && !loading && !error">
                <tr>
                    <td :colspan="colspan">{{ footer }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</template>
