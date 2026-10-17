<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import SukField from '@/components/form/SukField.vue';
import SukInput from '@/components/form/SukInput.vue';
import DataTable from '@/components/table/DataTable.vue';
import type { TableColumn } from '@/components/table/types';
import { pageLoading } from '@/lib/pageLoading';

type Row = { id: string; name: string; kind: string; code: string };

defineProps<{
    territory: Row;
    children: Row[];
    canManage: boolean;
}>();

const source = ref({ source: 'internal', source_code: '' });

const columns: TableColumn[] = [
    { id: 'name', header: 'Nama' },
    { id: 'kind', header: 'Jenis' },
    { id: 'code', header: 'Kode' },
];
</script>

<template>
    <Head :title="territory.name" />
    <Link href="/admin/wilayah" class="adm-back"><i class="ri-arrow-left-line" aria-hidden="true" /> Kembali</Link>
    <h1>{{ territory.name }}</h1>
    <p>{{ territory.kind }} · {{ territory.code }}</p>
    <h2>Unit di bawahnya</h2>
    <DataTable :columns="columns" :rows="children" empty-label="Tidak ada unit dalam cakupan." />
    <form
        v-if="canManage"
        class="suk-form mt-4"
        @submit.prevent="router.post(`/admin/wilayah/${territory.id}/kode-sumber`, source)"
    >
        <h2>Kode sumber</h2>
        <SukField label="Sumber" field-id="kode-sumber" required>
            <SukInput id="kode-sumber" v-model="source.source" :maxlength="40" />
        </SukField>
        <SukField label="Kode pada sumber" field-id="kode-sumber-kode" required>
            <SukInput id="kode-sumber-kode" v-model="source.source_code" :maxlength="64" />
        </SukField>
        <button class="adm-btn" type="submit" :disabled="pageLoading.mutating">Simpan kode</button>
    </form>
</template>
