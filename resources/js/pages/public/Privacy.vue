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
            bersama antarhalaman. Pengisian survei mengirim NIK ke server untuk
            pemrosesan survei. NIK itu tidak masuk statistik kunjungan.
        </p>
        <h2 id="kunjungan" class="text-xl font-semibold">Kunjungan situs</h2>
        <p>
            Tayangan halaman publik dicatat terpisah dari responden survei.
            Catatan itu memuat kategori halaman, waktu, dan wilayah pemilik
            halaman bila ada. Beranda tidak dihitung sebagai kunjungan tiap
            desa. Penanda sesi first-party acak berakhir setelah 30 menit tidak
            dipakai. Penanda estimasi peramban juga acak. Keduanya bukan orang
            unik dan bukan NIK.
        </p>
        <p>
            Jika peramban menolak cookie, tayangan tetap dapat dihitung, tetapi
            sesi dan estimasi peramban tidak diklaim akurat. Jejak rinci
            disimpan 30 hari dan agregat 13 bulan, keduanya dapat diubah di
            konfigurasi. Itu keputusan produk, bukan ketentuan hukum. Tidak ada
            layanan analitik pihak ketiga. Token survei, query, biodata, isi
            formulir, IP mentah, dan sidik perangkat tidak disimpan.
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
