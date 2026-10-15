# Audit 14 Oktober 2026 — formulir konfigurasi dan laporan dua pengiriman

- Waktu: 2026-10-14 11:15 WIB.
- Pemicu: formulir konfigurasi disederhanakan, ikon selamat pada modal sukses dibuat bergerak, dan dua survei yang sudah terkirim diperiksa terhadap laporan.
- Perubahan: penyimpanan konfigurasi, formulir, laporan bawaan, ilustrasi terima kasih, dan pemrosesan dua peristiwa outbox yang tertahan.
- Dampak: konfigurasi baru memasang instrumen SPKP resmi, memakai mode pemantauan, dan menyimpan satu layanan. Laporan IPKP dan IPAK menghitung dua pengiriman itu. Indeks SKM tetap tertunda. Kategori mutu belum dikunci.
- Bukti: `MasterDataTest` dan `SurveyReportTest` lulus, 7 pengujian dan 489 asersi. Setelah `survey:aggregate-pending`, IPKP 3,5000 dari 9 unsur dan IPAK 3,7000 dari 5 unsur, masing-masing 2 pengiriman valid dan 1 responden unik. Peramban: formulir baru tidak memuat instrumen, kode, atau mode target, dan select layanan terisi Layanan Administrasi Kependudukan. Laporan SPKP menampilkan sembilan unsur dan indeks 3,5000.
- Lokasi: `app/Domain/Survey/ConfigurationWorkflow.php`, `resources/js/pages/master/ConfigurationForm.vue`, `app/Http/Controllers/Access/ReportController.php`, `resources/js/components/survey/CelebrationMark.vue`.
- Perbaikan: pratinjau draf pada pengujian master memilih instrumen contoh yang masih draf, karena halaman survei ikut menyiapkan instrumen resmi.
- Verifikasi ulang: pengujian yang gagal karena pratinjau draf dijalankan lagi dan lulus. Laporan dibuka ulang setelah aset depan dibangun.
- Sisa: modal terima kasih tidak dibuka di peramban karena itu hanya muncul setelah kirim. Animasi ada pada komponen ilustrasi. Penjadwal agregasi tidak berjalan bersama `php artisan serve`, jadi pengiriman baru tetap perlu `survey:aggregate-pending` atau pekerja antrean.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
