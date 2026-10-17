# Audit NIK, profil responden, dan demo operasional

Tanggal: 2026-10-16 08:49 WIB. Cakupan: perintah perbaikan seeder responden dan survei. Tahap 9 tidak dimulai.

## Yang dibaca

Aturan audit, `docs/decisions.md` (D-013 dan keputusan baru D-035), `docs/erd.md`, `docs/progress.md`, `CHANGELOG.md`, penulis pengiriman, brankas NIK, rute demo, pengontrol dasbor dan laporan, serta perintah penyemaian. `AGENTS.md` tidak ada di root. Spesifikasi produk, arsitektur, dan referensi instrumen tidak dibaca ulang pada putaran ini.

## Perubahan

- 300.000 baris penanda `sintetis` diganti NIK acak 16 digit yang diawali `00`, disimpan sebagai ciphertext, dengan kunci pencarian HMAC. Status kolom `proven`. Kolom tidak dihapus.
- Profil baru 300.000 baris. Jumlah profil sama dengan jumlah responden: 300.001. Satu profil lama tidak ditimpa.
- Nama, telepon, dan alamat sintetis terenkripsi. Pendidikan, pekerjaan, kelamin, dan usia mengikuti snapshot pengiriman. Wilayah diambil dari katalog domisili.
- Pengiriman berikutnya yang menyimpan NIK menulis `proven` dan tidak mengembalikan status ke `unproven`. Lookup publik tetap `tidak_dibuktikan`.
- Pengunjung yang sudah masuk pada `/demo/admin` dan `/demo/admin/laporan` memakai pengontrol operasional. Pengunjung tanpa sesi tetap fixture.

## Bukti data

Perintah `survey:backfill-profiles` selesai dengan kode 0. Responden 300.001, profil 300.001, penanda NIK tersisa 0, bukan proven 0, kunci pencarian bukan 64 karakter 0, profil sintetis belum lengkap 0. Dua belas NIK acak terdekripsi sepanjang 16 digit, seluruhnya angka, dan diawali `00`. Nilai NIK tidak dicatat. Nama terdekripsi berawalan penanda sintetis. Telepon berawalan `0800` dan panjang 12. Tidak ada responden tanpa profil.

Katalog domisili cocok pada 211 dari 217 desa atau kelurahan. Enam nama wilayah berbeda ejaan dengan katalog: Stail/Setail, Kemendung/Kumendung, Pengantigan/Pengatigan, Seneporejo/Sineporejo, Sumberbuluh/Sumberbulu, dan Kalipahit/Kalipait. Profil pada enam unit itu kemudian diarahkan ke nama katalog. Masing-masing 1.604 profil.

## Bukti halaman

Tanpa sesi, `/demo/admin` dan `/demo/admin/laporan` memakai komponen fixture. Peramban menampilkan 63 pengiriman, IPKP 71,42, dan IPAK 71,77, dengan banner demo.

Dengan sesi Super Admin, kedua URL demo memakai panel operasional. Dasbor menampilkan 300.002 pengiriman valid, 300.001 responden unik, IPKP 62,47, dan IPAK 62,51. Laporan demo menampilkan 300.002, 300.001, dan IPKP 62,47. Hash grafik dasbor demo sama dengan `/admin`. Hash grafik laporan demo sama dengan `/admin/laporan`.

## Tes

`test_submission_validates_answers_profile_idempotency_cooldown_and_snapshot` lulus. `test_manual_formula_unique_count_scope_and_regional_sum` gagal pada percobaan pertama karena sesi uji masih aktif, lalu lulus setelah permintaan anonim dikeluarkan dari sesi. Keduanya memakai basis uji, bukan basis aplikasi. Suite lengkap tidak dijalankan.

## Temuan

Tidak ada temuan terbuka pada cakupan ini.

Saran, bukan bug: pengunjung tanpa sesi tetap melihat fixture agar angka operasional tidak tampil di halaman demo publik. Perbedaan itu hilang setelah masuk.

## Batas

API kependudukan tidak dipanggil. Tidak ada `migrate:fresh`, penghapusan pengiriman, atau penyemaian ulang 300.000 baris. PHPUnit penuh, unduhan CSV, dan cooldown 168 jam tidak dijalankan. D-012, D-013, dan D-014 tetap terbuka. Tahap 9 belum dimulai.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
