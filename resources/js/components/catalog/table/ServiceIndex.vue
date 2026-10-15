<script setup lang="ts">
import { computed, ref } from 'vue';
import { useAdminSession } from '@/composables/useAdminSession';
import SukCombobox from '@/components/form/SukCombobox.vue';
import SukField from '@/components/form/SukField.vue';
import BulkActions from '@/components/table/BulkActions.vue';
import ColumnVisibility from '@/components/table/ColumnVisibility.vue';
import DataTable from '@/components/table/DataTable.vue';
import { formatJakarta } from '@/components/table/formatJakarta';
import RowActions from '@/components/table/RowActions.vue';
import TablePager from '@/components/table/TablePager.vue';
import TableToolbar from '@/components/table/TableToolbar.vue';
import type { BulkFailure, PageSize, RowAction, TableColumn } from '@/components/table/types';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { districts } from '@/data/demo';
import { useServiceIndex } from '@/components/catalog/table/useServiceIndex';
import type { ServiceIndexRow } from '@/components/catalog/table/serviceRows';

const { role } = useAdminSession();
const canMutate = computed(() =>
    ['kabupaten', 'kecamatan', 'desa'].includes(role.value.id),
);
const table = useServiceIndex();
const districtOptions = districts.map((item) => ({
    id: item.code,
    label: item.name,
}));
const optional: TableColumn[] = [
    { id: 'district', header: 'Kecamatan' },
    { id: 'village', header: 'Desa atau kelurahan' },
    { id: 'status', header: 'Status' },
    { id: 'updatedAt', header: 'Diperbarui' },
];
const columns = computed(() => {
    const all: TableColumn[] = [
        { id: 'name', header: 'Nama layanan', sortField: 'name' },
        ...optional.map((column) =>
            column.id === 'updatedAt'
                ? { ...column, sortField: 'updatedAt' }
                : column,
        ),
    ];

    return all.filter(
        (column) =>
            column.id === 'name' || table.visibleColumns.value.includes(column.id),
    );
});
const from = computed(() =>
    table.pageRows.value.length === 0
        ? 0
        : (table.safePage.value - 1) * table.query.value.pageSize + 1,
);
const to = computed(
    () =>
        (table.safePage.value - 1) * table.query.value.pageSize +
        table.pageRows.value.length,
);
const confirmOpen = ref(false);
const viewRow = ref<ServiceIndexRow | null>(null);
const editRow = ref<ServiceIndexRow | null>(null);
const editName = ref('');
const bulkRunning = ref(false);
const bulkDone = ref(0);
const bulkTotal = ref(0);
const bulkFailures = ref<BulkFailure[]>([]);

const inlineActions = computed<RowAction[]>(() => {
    const actions: RowAction[] = [
        { id: 'view', label: 'Lihat', icon: 'ri-eye-line' },
    ];

    if (canMutate.value) {
        actions.push({ id: 'edit', label: 'Edit', icon: 'ri-pencil-line' });
    }

    return actions;
});

const menuActions = computed<RowAction[]>(() => {
    const actions = [...inlineActions.value];

    if (canMutate.value) {
        actions.push({
            id: 'remove',
            label: 'Hapus demo',
            icon: 'ri-delete-bin-line',
            destructive: true,
        });
    }

    return actions;
});

function districtModel(): string | null {
    return table.query.value.district === '' ? null : table.query.value.district;
}

function setDistrict(value: string | string[] | null): void {
    table.changeQuery(
        { district: typeof value === 'string' ? value : '' },
        true,
    );
}

function wait(): Promise<void> {
    return new Promise((resolve) => {
        window.setTimeout(resolve, 180);
    });
}

async function runBulk(kind: 'disable' | 'remove'): Promise<void> {
    const ids = table.selected.value.filter((id) =>
        table.pageRows.value.some((row) => row.id === id),
    );
    bulkTotal.value = ids.length;
    bulkDone.value = 0;
    bulkFailures.value = [];
    bulkRunning.value = true;

    for (const id of ids) {
        await wait();
        const row = table.rows.value.find((item) => item.id === id);

        if (row && kind === 'remove' && row.bulkFails) {
            bulkFailures.value = [
                ...bulkFailures.value,
                { id, message: 'Contoh gagal sebagian.' },
            ];
        } else if (row && kind === 'remove') {
            table.rows.value = table.rows.value.filter((item) => item.id !== id);
        } else if (row) {
            row.active = false;
        }

        bulkDone.value += 1;
    }

    bulkRunning.value = false;
    table.clearSelection();
}

function choose(row: ServiceIndexRow, action: string): void {
    if (action === 'view') {
        viewRow.value = row;

        return;
    }

    if (action === 'edit' && canMutate.value) {
        editRow.value = row;
        editName.value = row.name;

        return;
    }

    if (action === 'remove' && canMutate.value) {
        table.selected.value = [row.id];
        confirmOpen.value = true;
    }
}

function saveEdit(): void {
    if (!editRow.value || editName.value.trim() === '') {
        return;
    }

    editRow.value.name = editName.value.trim();
    editRow.value = null;
}

function showLoading(): void {
    table.phase.value = 'loading';
    window.setTimeout(() => {
        if (table.phase.value === 'loading') {
            table.phase.value = 'ready';
        }
    }, 700);
}

function footerText(): string {
    if (table.phase.value !== 'ready' || table.forceEmpty.value) {
        return '';
    }

    return `Halaman ini memakai fixture demo. Urutan sama memakai id sebagai penentu.`;
}
</script>

<template>
    <section class="adm-card suk-block">
        <h2>Indeks layanan</h2>
        <p class="suk-table-note">
            Saringan, urutan, dan ukuran halaman berlaku sebelum nomor halaman.
            Pilihan hanya mencakup baris halaman aktif. Perubahan berlabel demo.
        </p>
        <div class="suk-inline" style="margin: 8px 0">
            <button type="button" class="adm-btn-soft" @click="showLoading">
                Contoh muat
            </button>
            <button type="button" class="adm-btn-soft" @click="table.phase.value = 'error'">
                Contoh gagal
            </button>
            <button type="button" class="adm-btn-soft" @click="table.forceEmpty.value = true">
                Contoh kosong
            </button>
        </div>
        <div class="adm-filters">
            <SukField label="Kecamatan" field-id="demo-kecamatan">
                <SukCombobox
                    :model-value="districtModel()"
                    :options="districtOptions"
                    label="Kecamatan"
                    clearable
                    placeholder="Semua kecamatan"
                    @update:model-value="setDistrict"
                />
            </SukField>
        </div>
        <TableToolbar
            :search="table.searchDraft.value"
            :page-size="table.query.value.pageSize"
            @update:search="table.searchDraft.value = $event"
            @update:page-size="table.changeQuery({ pageSize: $event }, true)"
        >
            <template #columns>
                <ColumnVisibility
                    :columns="optional"
                    :visible="table.visibleColumns.value"
                    @toggle="table.toggleColumn"
                />
            </template>
        </TableToolbar>
        <p class="suk-table-note">
            Kolom identitas tidak ada pada pemilih karena server tidak mengirim field itu.
        </p>
        <BulkActions
            :count="table.selected.value.length"
            :can-mutate="canMutate"
            :running="bulkRunning"
            :done="bulkDone"
            :total="bulkTotal"
            :failures="bulkFailures"
            @disable="runBulk('disable')"
            @remove="confirmOpen = true"
        />
        <DataTable
            :columns="columns"
            :rows="table.phase.value === 'ready' ? table.pageRows.value : []"
            :sort="{
                field: table.query.value.sortField,
                direction: table.query.value.sortDir,
            }"
            :loading="table.phase.value === 'loading'"
            :error="table.phase.value === 'error' ? 'Daftar gagal dimuat.' : null"
            selectable
            show-actions
            :selected-ids="table.selected.value"
            :footer="footerText()"
            @sort="table.toggleSort"
            @toggle-row="table.toggleRow"
            @toggle-page="table.togglePage"
            @retry="table.phase.value = 'ready'"
        >
            <template #cell-name="{ row }">{{ row.name }}</template>
            <template #cell-district="{ row }">{{ row.districtName }}</template>
            <template #cell-village="{ row }">{{ row.villageName }}</template>
            <template #cell-status="{ row }">
                <button
                    type="button"
                    class="suk-switch"
                    role="switch"
                    :aria-checked="row.active"
                    :aria-label="`${row.active ? 'Nonaktifkan' : 'Aktifkan'} ${row.name}`"
                    :disabled="!canMutate"
                    @click="row.active = !row.active"
                >
                    <span />
                </button>
            </template>
            <template #cell-updatedAt="{ row }">{{ formatJakarta(row.updatedAt) }}</template>
            <template #actions="{ row }">
                <div class="suk-inline">
                    <RowActions
                        variant="inline"
                        :actions="inlineActions"
                        menu-label="Aksi baris"
                        @choose="choose(row, $event)"
                    />
                    <RowActions
                        variant="menu"
                        :actions="menuActions"
                        :menu-label="`Menu aksi ${row.name}`"
                        @choose="choose(row, $event)"
                    />
                </div>
            </template>
        </DataTable>
        <TablePager
            v-if="table.phase.value === 'ready'"
            mode="page"
            :page="table.safePage.value"
            :page-count="table.pageCount.value"
            :from="from"
            :to="to"
            :total="table.forceEmpty.value ? 0 : table.filtered.value.length"
            :has-prev="table.safePage.value > 1 && !table.forceEmpty.value"
            :has-next="
                table.safePage.value < table.pageCount.value && !table.forceEmpty.value
            "
            @first="table.changeQuery({ page: 1 }, false)"
            @prev="table.changeQuery({ page: table.safePage.value - 1 }, false)"
            @next="table.changeQuery({ page: table.safePage.value + 1 }, false)"
            @last="table.changeQuery({ page: table.pageCount.value }, false)"
        />
    </section>

    <section class="adm-card suk-block">
        <h2>Mode kursor</h2>
        <p class="suk-table-note">
            Untuk daftar besar. Tidak menampilkan nomor halaman atau jumlah total.
            Ukuran tetap 15, 50, atau 100.
        </p>
        <div class="suk-toolbar-table">
            <label>
                <span class="sr-only">Jumlah baris kursor</span>
                <select
                    :value="table.cursorSize.value"
                    aria-label="Jumlah baris kursor"
                    @change="
                        table.cursorSize.value = Number(
                            ($event.target as HTMLSelectElement).value,
                        ) as PageSize;
                        table.cursor.value = null;
                    "
                >
                    <option value="15">15</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </label>
        </div>
        <DataTable
            :columns="[
                { id: 'name', header: 'Nama layanan' },
                { id: 'updatedAt', header: 'Diperbarui' },
            ]"
            :rows="table.cursorPage.value.rows"
            :footer="`${table.cursorPage.value.rows.length} baris pada jendela ini.`"
        >
            <template #cell-name="{ row }">{{ row.name }}</template>
            <template #cell-updatedAt="{ row }">{{ formatJakarta(row.updatedAt) }}</template>
        </DataTable>
        <TablePager
            mode="cursor"
            :page-rows="table.cursorPage.value.rows.length"
            :has-prev="table.cursorPage.value.prevCursor !== null"
            :has-next="table.cursorPage.value.nextCursor !== null"
            @prev="table.cursor.value = table.cursorPage.value.prevCursor"
            @next="table.cursor.value = table.cursorPage.value.nextCursor"
        />
    </section>

    <Dialog :open="confirmOpen" @update:open="confirmOpen = $event">
        <DialogContent :show-close-button="false">
            <DialogHeader>
                <DialogTitle>Hapus baris demo</DialogTitle>
                <DialogDescription>
                    {{ table.selected.value.length }} baris pada halaman ini akan
                    dihapus dari fixture. Demo, tidak disimpan di server.
                </DialogDescription>
            </DialogHeader>
            <DialogFooter>
                <button type="button" class="adm-btn-soft" @click="confirmOpen = false">
                    Batal
                </button>
                <button
                    type="button"
                    class="adm-btn"
                    @click="
                        confirmOpen = false;
                        runBulk('remove');
                    "
                >
                    Hapus demo
                </button>
            </DialogFooter>
        </DialogContent>
    </Dialog>

    <Dialog :open="viewRow !== null" @update:open="viewRow = $event ? viewRow : null">
        <DialogContent :show-close-button="false">
            <DialogHeader>
                <DialogTitle>Lihat layanan</DialogTitle>
                <DialogDescription>
                    {{ viewRow?.name }}. Diperbarui
                    {{ viewRow ? formatJakarta(viewRow.updatedAt) : '' }}. Demo,
                    tidak disimpan di server.
                </DialogDescription>
            </DialogHeader>
            <DialogFooter>
                <button type="button" class="adm-btn-soft" @click="viewRow = null">
                    Tutup
                </button>
            </DialogFooter>
        </DialogContent>
    </Dialog>

    <Dialog :open="editRow !== null" @update:open="editRow = $event ? editRow : null">
        <DialogContent :show-close-button="false">
            <DialogHeader>
                <DialogTitle>Edit nama demo</DialogTitle>
                <DialogDescription>
                    Perubahan hanya ada di fixture peramban.
                </DialogDescription>
            </DialogHeader>
            <input
                v-model="editName"
                class="suk-input"
                type="text"
                aria-label="Nama layanan"
                maxlength="150"
            />
            <DialogFooter>
                <button type="button" class="adm-btn-soft" @click="editRow = null">
                    Batal
                </button>
                <button type="button" class="adm-btn" @click="saveEdit">
                    Simpan demo
                </button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
