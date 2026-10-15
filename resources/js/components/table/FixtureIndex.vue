<script setup lang="ts" generic="T extends { id: string }">
import { computed, ref } from 'vue';
import BulkActions from '@/components/table/BulkActions.vue';
import ColumnVisibility from '@/components/table/ColumnVisibility.vue';
import DataTable from '@/components/table/DataTable.vue';
import TablePager from '@/components/table/TablePager.vue';
import TableToolbar from '@/components/table/TableToolbar.vue';
import { useFixtureIndex } from '@/components/table/useFixtureIndex';
import type { BulkFailure, TableColumn } from '@/components/table/types';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';

const props = withDefaults(
    defineProps<{
        rows: T[];
        columns: TableColumn[];
        optionalColumns: string[];
        storageKey: string;
        nameOf: (row: T) => string;
        searchOf: (row: T) => string;
        timeOf?: (row: T) => string;
        timeKey?: string;
        mode?: 'page' | 'cursor';
        searchLabel?: string;
        canMutate?: boolean;
        removeRow?: (id: string) => string | null;
        removeLabel?: string;
        selectionNote?: string;
        wide?: boolean;
        footer?: string;
    }>(),
    {
        mode: 'page',
        searchLabel: 'Cari nama',
        canMutate: false,
        removeLabel: 'Hapus demo',
        selectionNote: 'Daftar ini tidak memiliki tindakan massal.',
        wide: false,
        footer: '',
    },
);

const index = useFixtureIndex<T>({
    storageKey: props.storageKey,
    rows: () => props.rows,
    optionalColumns: props.optionalColumns,
    nameOf: props.nameOf,
    timeOf: props.timeOf,
    timeKey: props.timeKey,
    searchOf: props.searchOf,
    mode: props.mode,
});

const shown = computed(() =>
    props.columns.filter(
        (column) =>
            !props.optionalColumns.includes(column.id) ||
            index.visibleColumns.value.includes(column.id),
    ),
);
const optional = computed(() =>
    props.columns.filter((column) => props.optionalColumns.includes(column.id)),
);
const confirmOpen = ref(false);
const running = ref(false);
const done = ref(0);
const total = ref(0);
const failures = ref<BulkFailure[]>([]);

const pageSelection = computed(() =>
    index.selected.value.filter((id) =>
        index.pageRows.value.some((row) => row.id === id),
    ),
);

function cell(row: T, id: string): string {
    const value = (row as Record<string, unknown>)[id];

    return value === undefined || value === null ? '' : String(value);
}

async function runRemove(): Promise<void> {
    if (!props.removeRow) {
        return;
    }

    const ids = [...pageSelection.value];
    confirmOpen.value = false;
    running.value = true;
    done.value = 0;
    total.value = ids.length;
    failures.value = [];

    for (const id of ids) {
        const message = props.removeRow(id);

        if (message) {
            failures.value = [...failures.value, { id, message }];
        }

        done.value += 1;
        await new Promise((resolve) => window.setTimeout(resolve, 180));
    }

    running.value = false;
    index.clearSelection();
}
</script>

<template>
    <div>
        <div v-if="$slots.filters" class="adm-filters is-single">
            <slot name="filters" />
        </div>
        <TableToolbar
            :search="index.searchDraft.value"
            :page-size="index.query.value.pageSize"
            :search-label="searchLabel"
            @update:search="index.searchDraft.value = $event"
            @update:page-size="index.setPageSize"
        >
            <template #columns>
                <ColumnVisibility
                    v-if="optional.length"
                    :columns="optional"
                    :visible="index.visibleColumns.value"
                    @toggle="index.toggleColumn"
                />
            </template>
        </TableToolbar>
        <BulkActions
            v-if="removeRow"
            :count="pageSelection.length"
            :can-mutate="canMutate"
            :show-disable="false"
            :remove-label="removeLabel"
            :running="running"
            :done="done"
            :total="total"
            :failures="failures"
            @remove="confirmOpen = true"
        />
        <p v-else-if="pageSelection.length" class="suk-bulk">
            {{ pageSelection.length }} dipilih. Cakupan: baris halaman ini saja.
            {{
                canMutate
                    ? selectionNote
                    : 'Peran ini hanya membaca. Tidak ada aksi perubahan.'
            }}
        </p>
        <DataTable
            :columns="shown"
            :rows="index.pageRows.value"
            :sort="{
                field: index.query.value.sortField,
                direction: index.query.value.sortDir,
            }"
            :selectable="true"
            :selected-ids="index.selected.value"
            :show-actions="Boolean($slots.actions)"
            :wide="wide"
            :footer="footer"
            @sort="index.toggleSort"
            @toggle-row="index.toggleRow"
            @toggle-page="index.togglePage"
        >
            <template
                v-for="column in shown"
                :key="column.id"
                #[`cell-${column.id}`]="slotProps"
            >
                <slot :name="`cell-${column.id}`" v-bind="slotProps">
                    {{ cell(slotProps.row, column.id) }}
                </slot>
            </template>
            <template v-if="$slots.actions" #actions="slotProps">
                <slot name="actions" v-bind="slotProps" />
            </template>
        </DataTable>
        <TablePager
            :mode="mode"
            :page="index.safePage.value"
            :page-count="index.pageCount.value"
            :from="
                index.filtered.value.length === 0
                    ? 0
                    : (index.safePage.value - 1) * index.query.value.pageSize + 1
            "
            :to="
                Math.min(
                    index.safePage.value * index.query.value.pageSize,
                    index.filtered.value.length,
                )
            "
            :total="index.filtered.value.length"
            :page-rows="index.pageRows.value.length"
            :has-prev="
                mode === 'cursor'
                    ? index.cursorPage.value.prevCursor !== null
                    : index.safePage.value > 1
            "
            :has-next="
                mode === 'cursor'
                    ? index.cursorPage.value.nextCursor !== null
                    : index.safePage.value < index.pageCount.value
            "
            @first="index.goFirst"
            @prev="index.goPrev"
            @next="index.goNext"
            @last="index.goLast"
        />
        <Dialog :open="confirmOpen" @update:open="confirmOpen = $event">
            <DialogContent :show-close-button="false">
                <DialogHeader>
                    <DialogTitle>{{ removeLabel }}</DialogTitle>
                    <DialogDescription>
                        {{ pageSelection.length }} baris pada halaman ini.
                        Demo, tidak disimpan di server.
                    </DialogDescription>
                </DialogHeader>
                <DialogFooter>
                    <button type="button" class="adm-btn-soft" @click="confirmOpen = false">
                        Batal
                    </button>
                    <button type="button" class="adm-btn" @click="runRemove">
                        {{ removeLabel }}
                    </button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </div>
</template>
