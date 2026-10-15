<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import AdminState from '@/components/admin/AdminState.vue';
import NestedTerritory from '@/components/catalog/table/NestedTerritory.vue';
import ServiceIndex from '@/components/catalog/table/ServiceIndex.vue';
import TableSamples from '@/components/catalog/table/TableSamples.vue';
import { useAdminSession } from '@/composables/useAdminSession';
import { canOpen } from '@/data/adminDemo';

const { state, role } = useAdminSession();
const allowed = computed(() => canOpen(role.value, 'komponen'));
</script>

<template>
    <Head title="Tabel" />
    <AdminState
        title="Tabel"
        :ready="state.ready"
        :error="state.showError"
        :allowed="allowed"
        @retry="state.showError = false"
    >
        <p class="adm-card">
            Contoh komponen tabel. Mutasi hanya mengubah fixture di peramban dan
            berlabel demo.
        </p>
        <TableSamples />
        <section class="adm-card suk-block">
            <h2>Tabel bersarang</h2>
            <p class="suk-table-note">
                Kecamatan membuka desa, lalu desa membuka layanan. Tingkat bawah
                tidak dimuat sebelum baris dibuka.
            </p>
            <NestedTerritory />
        </section>
        <ServiceIndex />
    </AdminState>
</template>
