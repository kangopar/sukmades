<script setup lang="ts">
import DataTable from '@/components/table/DataTable.vue';

const wideRows = [
    {
        id: 'DEMO-LEBAR-1',
        code: 'DEMO-LAY-SKU',
        name: 'Surat keterangan usaha',
        village: 'Mulyosari',
        district: 'Kecamatan Sumberejo',
        summary: 'Surat keterangan untuk usaha mikro di wilayah demo.',
        status: 'Aktif',
    },
    {
        id: 'DEMO-LEBAR-2',
        code: 'DEMO-LAY-DOM',
        name: 'Surat keterangan domisili',
        village: 'Mulyosari',
        district: 'Kecamatan Sumberejo',
        summary: 'Keterangan tempat tinggal untuk keperluan demo.',
        status: 'Aktif',
    },
    {
        id: 'DEMO-LEBAR-3',
        code: 'DEMO-LAY-ADM',
        name: 'Administrasi kependudukan',
        village: 'Krajan',
        district: 'Kecamatan Sumberejo',
        summary: 'Pengantar dokumen kependudukan pada kelurahan demo.',
        status: 'Aktif',
    },
];

const columns = [
    { id: 'code', header: 'Kode' },
    { id: 'name', header: 'Nama' },
    { id: 'village', header: 'Desa atau kelurahan' },
    { id: 'district', header: 'Kecamatan' },
    { id: 'summary', header: 'Ringkasan' },
    { id: 'status', header: 'Status' },
];
</script>

<template>
    <section class="adm-card suk-block">
        <h2>Tabel responsif</h2>
        <p class="suk-table-note">
            Gulir horizontal terjadi di dalam kartu, bukan pada halaman.
        </p>
        <DataTable
            :columns="columns"
            :rows="wideRows"
            wide
            :bordered="false"
            hover
            footer="Kepala, isi, dan kaki. Baris berubah saat kursor berada di atasnya."
        />
    </section>
    <section class="adm-card suk-block">
        <h2>Tabel berbatas penuh</h2>
        <p class="suk-table-note">
            Batas luar tabel dan batas setiap sel.
        </p>
        <DataTable
            :columns="[
                { id: 'name', header: 'Nama' },
                { id: 'village', header: 'Unit' },
                { id: 'status', header: 'Status' },
            ]"
            :rows="wideRows"
            footer="Tiga baris contoh fixture."
        />
    </section>
</template>
