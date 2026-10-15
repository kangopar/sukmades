<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Kebijakan privasi" />
    <h1 class="text-3xl font-semibold">Kebijakan privasi</h1>
    <div class="mt-4 max-w-3xl space-y-4 text-sm leading-6">
        <p>
            Teks ini penjelasan produk untuk mockup, bukan opini hukum yang
            sudah ditinjau.
        </p>
        <p>
            NIK diperlakukan sebagai string 16 digit. NIK tidak ditempatkan pada
            URL, log, analytics, kode QR, penyimpanan peramban, atau data
            bersama antarhalaman. Pada mockup ini NIK juga tidak dikirim ke
            server atau ke API kependudukan.
        </p>
        <p>
            Nama, telepon, dan alamat tidak ditampilkan pada daftar publik atau
            ringkasan hasil. Komentar dan skor rendah tidak digabung dengan
            identitas pada halaman publik.
        </p>
        <p>
            Lookup yang berhasil hanya menandai sumber data. Itu tidak
            membuktikan bahwa pengisi adalah pemilik NIK. Field yang dilengkapi
            sendiri berstatus belum terverifikasi.
        </p>
    </div>
</template>
