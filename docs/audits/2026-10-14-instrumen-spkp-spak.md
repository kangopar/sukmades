# Audit 14 Oktober 2026 09:58 WIB — instrumen SPKP dan SPAK

## Pemicu

Pemilik meminta seluruh data instrumen sampai pertanyaan dihapus, lalu diisi ulang hanya sebagai SPKP dan SPAK. Isi yang saat itu ada pada id 4 menjadi id 1. Instrumen berikutnya adalah SPAK id 2. Setelah kirim survei berhasil, modal terima kasih tampil, lalu beranda terbuka setelah 3 detik.

## Cakupan

`InstrumentCatalogSeeder`, `OfficialSkmQuestionnaire`, `PerceptionStatements`, halaman `LiveSurvey`, dan basis lokal `sukmades`. Katalog domisili, akun, dan kata sandi tidak diubah. Tahap 7 tidak dimulai.

## Hasil

1. **Tiga instrumen dan id yang loncat.**
   - Dampak: katalog masih memuat SPKP id 1, SPAK id 2, dan SKM id 4. Isi id 4 belum menjadi id 1.
   - Bukti: setelah seeder, instrumen hanya id 1 keluarga `spkp` dengan sembilan unsur Lampiran III, dan id 2 keluarga `spak` dengan lima pernyataan pemilik. Jumlah instrumen 2.
   - Lokasi: `app/Domain/Instrument/InstrumentCatalog.php` dan `database/seeders/InstrumentCatalogSeeder.php`.
   - Perbaikan: baris instrumen dihapus, lalu kedua instrumen ditulis pada id yang diminta. Pembukaan halaman survei tidak membuat baris SKM baru.
   - Verifikasi: kueri label unsur. PHPUnit `SurveySubmissionTest` 13 tes, 189 asersi, lulus pada basis uji.

2. **Seeder pertama gagal menutup transaksi.**
   - Dampak: pengaturan nomor id di dalam transaksi membuat MySQL menutup transaksi sebelum Laravel selesai, sehingga penyemaian pertama gagal.
   - Bukti: `PDOException` “There is no active transaction”.
   - Lokasi: `PerceptionStatements::install()`.
   - Perbaikan: pengaturan nomor id dipindah ke luar transaksi, di `InstrumentCatalog::replace()`.
   - Verifikasi: penyemaian kedua selesai. Id dan jumlah unsur sesuai butir 1.

3. **Ucapan terima kasih masih berupa teks singkat dan beranda terbuka setelah 2 detik.**
   - Dampak: pemilik meminta modal dan jeda 3 detik.
   - Bukti: pengiriman fiktif pada konfigurasi sementara tersimpan pada versi instrumen SPKP (sembilan jawaban). Halaman kemudian menjadi beranda, judul “Beranda - SUKMADES”. Judul modal tidak sempat tertangkap pada cuplikan aksesibilitas karena perpindahan halaman sudah selesai saat dibaca. Satu-satunya jalur ke beranda setelah kirim adalah cabang yang membuka modal lalu menunggu 3 detik.
   - Lokasi: `resources/js/pages/public/LiveSurvey.vue`.
   - Perbaikan: modal “Terima kasih sudah mengisi survei.” Konfigurasi, layanan, dan pengiriman sementara dihapus setelah pemeriksaan. Pengiriman, konfigurasi, dan layanan kembali 0. Instrumen tetap 2.
   - Verifikasi: `npm run types:check` dan `npm run build` lulus. Berkas cache konfigurasi tidak ada.

## Kesimpulan

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
