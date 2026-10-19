<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import SukEditor from '@/components/form/SukEditor.vue';
import SukField from '@/components/form/SukField.vue';
import SukInput from '@/components/form/SukInput.vue';
import DataTable from '@/components/table/DataTable.vue';
import TablePager from '@/components/table/TablePager.vue';
import TableToolbar from '@/components/table/TableToolbar.vue';
import type { FormOption } from '@/components/form/types';
import type { TableColumn } from '@/components/table/types';
import { useListQuery } from '@/composables/useListQuery';
import { pageLoading } from '@/lib/pageLoading';

type Row = { id: string; question: string; category: string; status: string; position: string };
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
    faqs: Pager;
    categories: FormOption[];
    filters: { q: string; status: string; kategori: string };
    canManage: boolean;
    canPublish: boolean;
}>();

const status = ref(props.filters.status);
const category = ref(props.filters.kategori);
const { search, pageSize, visit, queue } = useListQuery('/admin/faq', () => ({
    status: status.value,
    kategori: category.value,
}));
const columns: TableColumn[] = [
    { id: 'question', header: 'Pertanyaan' },
    { id: 'category', header: 'Kategori' },
    { id: 'status', header: 'Status' },
    { id: 'position', header: 'Urutan' },
];
const statuses: FormOption[] = [
    { id: '', label: 'Semua status' },
    { id: 'draft', label: 'Draf' },
    { id: 'published', label: 'Terbit' },
    { id: 'archived', label: 'Arsip' },
];
const categoryForm = useForm({ name: '', position: '0' });
const draft = useForm({ faq_category_id: '', question: '', answer: '', position: '0' });

function saveCategory(): void {
    categoryForm.post('/admin/faq/kategori', { preserveScroll: true, onSuccess: () => categoryForm.reset() });
}

function saveDraft(): void {
    draft.post('/admin/faq', { preserveScroll: true, onSuccess: () => draft.reset() });
}
</script>

<template>
    <Head title="FAQ" />
    <h1>FAQ</h1>
    <p>Contoh pertanyaan demo tidak disalin ke daftar ini. Halaman publik hanya membaca yang terbit.</p>
    <form class="mt-4 grid gap-3 md:grid-cols-3" @submit.prevent="visit({ halaman: 1, status, kategori: category })">
        <SukField label="Status" field-id="saring-status">
            <select id="saring-status" v-model="status" class="h-11 w-full rounded-md border px-3">
                <option v-for="option in statuses" :key="option.id" :value="option.id">{{ option.label }}</option>
            </select>
        </SukField>
        <SukField label="Kategori" field-id="saring-kategori">
            <select id="saring-kategori" v-model="category" class="h-11 w-full rounded-md border px-3">
                <option value="">Semua kategori</option>
                <option v-for="option in categories" :key="option.id" :value="option.id">{{ option.label }}</option>
            </select>
        </SukField>
        <button class="adm-btn self-end" type="submit" :disabled="pageLoading.mutating">Terapkan saringan</button>
    </form>
    <TableToolbar
        v-model:search="search"
        v-model:page-size="pageSize"
        search-label="Cari pertanyaan"
        @update:search="queue({ halaman: 1 })"
        @update:page-size="visit({ halaman: 1 })"
    />
    <DataTable :columns="columns" :rows="faqs.data" empty-label="Tidak ada FAQ untuk saringan ini.">
        <template #cell-question="{ row }">
            <Link :href="`/admin/faq/${row.id}`">{{ row.question }}</Link>
        </template>
    </DataTable>
    <TablePager
        mode="page"
        :page="faqs.current_page"
        :page-count="faqs.last_page"
        :from="faqs.from ?? 0"
        :to="faqs.to ?? 0"
        :total="faqs.total"
        :has-prev="faqs.prev_page_url !== null"
        :has-next="faqs.next_page_url !== null"
        :links="faqs"
    />
    <form v-if="canManage" class="mt-8 grid max-w-3xl gap-3" @submit.prevent="saveCategory">
        <h2>Kategori</h2>
        <SukField label="Nama kategori" field-id="nama-kategori" :error="categoryForm.errors.name">
            <SukInput id="nama-kategori" v-model="categoryForm.name" />
        </SukField>
        <SukField label="Urutan" field-id="urut-kategori" :error="categoryForm.errors.position">
            <SukInput id="urut-kategori" v-model="categoryForm.position" type="number" />
        </SukField>
        <button class="adm-btn" type="submit" :disabled="categoryForm.processing">Simpan kategori</button>
    </form>
    <form v-if="canManage" class="mt-8 grid max-w-3xl gap-3" @submit.prevent="saveDraft">
        <h2>Draf pertanyaan</h2>
        <SukField label="Kategori" field-id="kategori-draf">
            <select id="kategori-draf" v-model="draft.faq_category_id" class="h-11 w-full rounded-md border px-3">
                <option value="">Umum</option>
                <option v-for="option in categories" :key="option.id" :value="option.id">{{ option.label }}</option>
            </select>
        </SukField>
        <SukField label="Pertanyaan" field-id="pertanyaan" :error="draft.errors.question">
            <SukInput id="pertanyaan" v-model="draft.question" />
        </SukField>
        <SukField label="Jawaban" field-id="jawaban" :error="draft.errors.answer">
            <SukEditor v-model="draft.answer" />
        </SukField>
        <SukField label="Urutan" field-id="urut-draf" :error="draft.errors.position">
            <SukInput id="urut-draf" v-model="draft.position" type="number" />
        </SukField>
        <button class="adm-btn" type="submit" :disabled="draft.processing">Simpan draf</button>
    </form>
    <p v-if="!canPublish" class="mt-4 text-sm">Penerbitan membutuhkan izin terpisah.</p>
</template>
