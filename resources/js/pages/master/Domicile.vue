<script setup lang="ts">
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import SukCombobox from '@/components/form/SukCombobox.vue';
import SukField from '@/components/form/SukField.vue';
import SukInput from '@/components/form/SukInput.vue';
import type { FormOption } from '@/components/form/types';
import DataTable from '@/components/table/DataTable.vue';
import RowActions from '@/components/table/RowActions.vue';
import TablePager from '@/components/table/TablePager.vue';
import TableToolbar from '@/components/table/TableToolbar.vue';
import type { PageSize, RowAction, TableColumn } from '@/components/table/types';
import { Dialog, DialogContent, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';

type Level = 'provinsi' | 'kabupaten' | 'kecamatan' | 'desa';
type Row = { code: string; name: string; province: string; regency: string; district: string };
type Pager = {
    data: Row[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};

const props = defineProps<{
    level: Level;
    parent: { code: string; name: string } | null;
    search: string;
    areas: Pager;
    canManage: boolean;
}>();

const levels: { id: Level; label: string; icon: string }[] = [
    { id: 'provinsi', label: 'Provinsi', icon: 'ri-government-line' },
    { id: 'kabupaten', label: 'Kabupaten', icon: 'ri-building-line' },
    { id: 'kecamatan', label: 'Kecamatan', icon: 'ri-community-line' },
    { id: 'desa', label: 'Kelurahan/Desa', icon: 'ri-home-4-line' },
];

const creating = ref(false);
const editing = ref<Row | null>(null);
const removing = ref<Row | null>(null);
const term = ref(props.search);
const rawSize = Number(new URL(usePage().url, 'http://127.0.0.1').searchParams.get('ukuran') ?? '15');
const pageSize = ref<PageSize>(rawSize === 50 || rawSize === 100 ? rawSize : 15);
const provinces = ref<FormOption[]>([]);
const regencies = ref<FormOption[]>([]);
const districts = ref<FormOption[]>([]);
const provinceId = ref<string | null>(null);
const regencyId = ref<string | null>(null);
const districtId = ref<string | null>(null);
const optionError = ref<string | null>(null);
const createForm = useForm({
    code: '',
    name: '',
    kind: props.level,
    parent_code: '',
});
const editForm = useForm({ name: '' });
const deleteForm = useForm({ name: '' });

const heading = computed(() => levels.find((item) => item.id === props.level)?.label ?? 'Wilayah administrasi');
const tableRows = computed(() => props.areas.data.map((row) => ({ ...row, id: row.code })));
const columns = computed<TableColumn[]>(() => {
    const fields: TableColumn[] = [];

    if (props.level !== 'provinsi') {
        fields.push({ id: 'province', header: 'Provinsi' });
    }

    if (props.level === 'kecamatan' || props.level === 'desa') {
        fields.push({ id: 'regency', header: 'Kabupaten' });
    }

    if (props.level === 'desa') {
        fields.push({ id: 'district', header: 'Kecamatan' });
    }

    fields.push({ id: 'name', header: 'Nama' });

    return fields;
});
const rowActions = computed<RowAction[]>(() => props.canManage
    ? [
        { id: 'edit', label: 'Ubah', icon: 'ri-pencil-line', tone: 'info' },
        { id: 'delete', label: 'Hapus', icon: 'ri-delete-bin-line', tone: 'danger', destructive: true },
    ]
    : []);

let timer = 0;

function query(extra: Record<string, string> = {}): Record<string, string> {
    return {
        tingkat: props.level,
        induk: props.parent?.code ?? '',
        q: term.value,
        ukuran: String(pageSize.value),
        ...extra,
    };
}

function blocked(value: string): boolean {
    return /^\d{16}$/.test(value) || /^(\+62|0)\d{8,15}$/.test(value);
}

function onSearch(value: string): void {
    term.value = value;
    window.clearTimeout(timer);

    if (blocked(value)) {
        return;
    }

    timer = window.setTimeout(() => {
        router.get('/admin/master/wilayah-administrasi', query({ page: '1' }), {
            preserveState: true,
            replace: true,
        });
    }, 300);
}

async function loadChildren(parent: string | null): Promise<FormOption[]> {
    const url = parent === null ? '/domisili' : `/domisili?induk=${encodeURIComponent(parent)}`;
    const response = await fetch(url, { headers: { Accept: 'application/json' } });

    if (!response.ok) {
        optionError.value = 'Pilihan wilayah tidak dapat dimuat.';

        return [];
    }

    const body = await response.json() as { data?: FormOption[] };
    optionError.value = null;

    return body.data ?? [];
}

async function openCreate(): Promise<void> {
    createForm.reset();
    createForm.clearErrors();
    createForm.kind = props.level;
    provinceId.value = null;
    regencyId.value = null;
    districtId.value = null;
    regencies.value = [];
    districts.value = [];
    optionError.value = null;
    creating.value = true;

    if (props.level !== 'provinsi') {
        provinces.value = await loadChildren(null);
    }
}

function openEdit(row: Row): void {
    editing.value = row;
    editForm.clearErrors();
    editForm.name = row.name;
}

function submitCreate(): void {
    if (props.level === 'kabupaten') {
        createForm.parent_code = provinceId.value ?? '';
    } else if (props.level === 'kecamatan') {
        createForm.parent_code = regencyId.value ?? '';
    } else if (props.level === 'desa') {
        createForm.parent_code = districtId.value ?? '';
    } else {
        createForm.parent_code = '';
    }

    createForm.kind = props.level;
    createForm.post('/admin/master/wilayah-administrasi', {
        preserveScroll: true,
        onSuccess: () => {
            creating.value = false;
            createForm.reset('code', 'name');
        },
    });
}

function submitEdit(): void {
    if (editing.value === null) {
        return;
    }

    editForm.post(`/admin/master/wilayah-administrasi/${editing.value.code}`, {
        preserveScroll: true,
        onSuccess: () => {
            editing.value = null;
        },
    });
}

function submitDelete(): void {
    if (removing.value === null) {
        return;
    }

    deleteForm.post(`/admin/master/wilayah-administrasi/${removing.value.code}/hapus`, {
        preserveScroll: true,
        onSuccess: () => {
            removing.value = null;
        },
    });
}

function choose(row: Row, action: string): void {
    if (action === 'edit') {
        openEdit(row);
    } else if (action === 'delete') {
        deleteForm.clearErrors();
        removing.value = row;
    }
}

watch(provinceId, async (id) => {
    regencyId.value = null;
    districtId.value = null;
    districts.value = [];

    if (id && (props.level === 'kecamatan' || props.level === 'desa')) {
        regencies.value = await loadChildren(id);
    } else {
        regencies.value = [];
    }
});

watch(regencyId, async (id) => {
    districtId.value = null;

    if (id && props.level === 'desa') {
        districts.value = await loadChildren(id);
    } else {
        districts.value = [];
    }
});
</script>

<template>
    <Head :title="heading" />
    <div class="admin-page-head">
        <div>
            <p class="adm-crumbs">Wilayah administrasi / {{ heading }} / Daftar</p>
            <h1>{{ heading }}</h1>
        </div>
        <button v-if="canManage" class="adm-btn" type="button" @click="openCreate">Buat {{ heading }}</button>
    </div>
    <p v-if="parent" class="adm-note">
        Disaring menurut {{ parent.name }}.
        <Link :href="`/admin/master/wilayah-administrasi?tingkat=${level}`">Tampilkan semua</Link>
    </p>
    <div class="adm-domicile">
        <nav class="adm-level-nav" aria-label="Tingkat wilayah">
            <Link
                v-for="item in levels"
                :key="item.id"
                :href="`/admin/master/wilayah-administrasi?tingkat=${item.id}`"
                :class="{ 'is-current': level === item.id }"
                :aria-current="level === item.id ? 'page' : undefined"
            >
                <i :class="item.icon" aria-hidden="true" />
                {{ item.label }}
            </Link>
        </nav>
        <div>
            <TableToolbar
                :search="term"
                :page-size="pageSize"
                @update:search="onSearch"
                @update:page-size="pageSize = $event; onSearch(term)"
            />
            <DataTable :columns="columns" :rows="tableRows" :show-actions="rowActions.length > 0" empty-label="Tidak ada wilayah pada tingkat ini.">
                <template #cell-name="{ row }">
                    <button v-if="canManage" class="adm-row-link" type="button" @click="openEdit(row)">{{ row.name }}</button>
                    <template v-else>{{ row.name }}</template>
                </template>
                <template #actions="{ row }">
                    <RowActions variant="inline" :actions="rowActions" menu-label="Aksi baris" @choose="choose(row, $event)" />
                </template>
            </DataTable>
            <TablePager
                mode="page"
                :page="areas.current_page"
                :page-count="areas.last_page"
                :from="areas.from ?? 0"
                :to="areas.to ?? 0"
                :total="areas.total"
                :has-prev="areas.prev_page_url !== null"
                :has-next="areas.next_page_url !== null"
                :links="areas"
            />
        </div>
    </div>

    <Dialog :open="creating" @update:open="creating = $event">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Buat {{ heading }}</DialogTitle>
            </DialogHeader>
            <form class="suk-form" @submit.prevent="submitCreate">
                <SukField v-if="level !== 'provinsi'" label="Provinsi" field-id="domisili-provinsi" required :error="level === 'kabupaten' ? createForm.errors.parent_code : optionError || undefined">
                    <SukCombobox
                        id="domisili-provinsi"
                        :model-value="provinceId"
                        :options="provinces"
                        label="Provinsi"
                        in-modal
                        placeholder="Pilih provinsi"
                        @update:model-value="provinceId = typeof $event === 'string' ? $event : null"
                    />
                </SukField>
                <SukField v-if="level === 'kecamatan' || level === 'desa'" label="Kabupaten" field-id="domisili-kabupaten" required :error="level === 'kecamatan' ? createForm.errors.parent_code : undefined">
                    <SukCombobox
                        id="domisili-kabupaten"
                        :model-value="regencyId"
                        :options="regencies"
                        label="Kabupaten"
                        in-modal
                        placeholder="Pilih kabupaten"
                        :disabled="provinceId === null"
                        @update:model-value="regencyId = typeof $event === 'string' ? $event : null"
                    />
                </SukField>
                <SukField v-if="level === 'desa'" label="Kecamatan" field-id="domisili-kecamatan" required :error="createForm.errors.parent_code">
                    <SukCombobox
                        id="domisili-kecamatan"
                        :model-value="districtId"
                        :options="districts"
                        label="Kecamatan"
                        in-modal
                        placeholder="Pilih kecamatan"
                        :disabled="regencyId === null"
                        @update:model-value="districtId = typeof $event === 'string' ? $event : null"
                    />
                </SukField>
                <SukField label="Kode" field-id="domisili-kode" required :error="createForm.errors.code">
                    <SukInput id="domisili-kode" v-model="createForm.code" :maxlength="16" :invalid="Boolean(createForm.errors.code)" />
                </SukField>
                <SukField label="Nama" field-id="domisili-nama" required :error="createForm.errors.name">
                    <SukInput id="domisili-nama" v-model="createForm.name" :maxlength="150" :invalid="Boolean(createForm.errors.name)" />
                </SukField>
                <DialogFooter>
                    <button class="adm-btn-soft" type="button" @click="creating = false">Batal</button>
                    <button class="adm-btn" type="submit" :disabled="createForm.processing">Buat</button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>

    <Dialog :open="editing !== null" @update:open="editing = $event ? editing : null">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Ubah {{ heading }}</DialogTitle>
            </DialogHeader>
            <form class="suk-form" @submit.prevent="submitEdit">
                <SukField label="Nama" field-id="ubah-domisili-nama" required :error="editForm.errors.name">
                    <SukInput id="ubah-domisili-nama" v-model="editForm.name" :maxlength="150" :invalid="Boolean(editForm.errors.name)" />
                </SukField>
                <DialogFooter>
                    <button class="adm-btn-soft" type="button" @click="editing = null">Batal</button>
                    <button class="adm-btn" type="submit" :disabled="editForm.processing">Simpan</button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>

    <Dialog :open="removing !== null" @update:open="removing = $event ? removing : null">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Hapus {{ heading }}</DialogTitle>
            </DialogHeader>
            <p v-if="removing">Yakin menghapus {{ removing.name }}?</p>
            <p v-if="deleteForm.errors.name" class="adm-alert" role="alert">{{ deleteForm.errors.name }}</p>
            <DialogFooter>
                <button class="adm-btn-soft" type="button" @click="removing = null">Batal</button>
                <button class="adm-btn" type="button" :disabled="deleteForm.processing" @click="submitDelete">Hapus</button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
