# Audit Tahap 5B

Tanggal pemeriksaan: 2026-10-11 12:36 WIB.

## Cakupan

Agregasi seluruh pengiriman valid dari outbox yang sudah commit. Mencakup ringkasan harian, responden laporan, receipt proyeksi, pembatalan, pemulihan, retry, dan rebuild. Tampilan laporan tidak dikerjakan.

## Yang diubah

- Tiap pengiriman valid menambah kontribusi sendiri pada grain tanggal bisnis WIB, konfigurasi, unit, layanan, versi instrumen, dan unsur.
- Responden yang masih punya pengiriman valid disimpan terpisah dari peserta kuota. Pembatalan tidak mengosongkan `counted_at`.
- Pembatalan dan pemulihan memakai permission terpisah, cakupan wilayah, alasan wajib, dan audit. Nilai rendah ditolak sebagai alasan. Pengiriman tidak dihapus.
- Receipt, state, dan delta diperbarui dalam satu transaksi. Event lama tidak menimpa state baru. Event yang mendahului penerimaan tidak menghasilkan angka negatif.
- Antrean development memakai database. Produksi menargetkan Redis. Job hanya membawa id peristiwa.

## Pemeriksaan

- `php artisan test --filter=SurveyAggregationTest`: 7 tes lulus, 98 assertion. Mencakup sumber agregasi, pengiriman ulang, urutan peristiwa, pembatalan dan pemulihan, dispatch gagal, crash, antrean database, deadlock, batas tanggal WIB, jawaban tidak relevan, kuota, izin, dan rebuild.
- `php artisan test --filter=SurveySubmissionTest`: 9 tes lulus, 106 assertion.
- Migrasi lokal `2026_10_11_130000_create_survey_aggregation_tables` diterapkan.
- Tidak ada halaman baru, sehingga pemeriksaan browser tidak dijalankan.

## Perbaikan selama audit

Pemicu: indeks unik `survey_submission_id` dipakai foreign key. Dampak: migrasi gagal saat indeks itu dihapus. Bukti: MySQL 1553 pada `sukmades_testing`. Lokasi: `database/migrations/2026_10_11_130000_create_survey_aggregation_tables.php`. Perbaikan: foreign key dilepas dahulu, lalu diganti indeks unik pasangan pengiriman dan urutan. Verifikasi ulang: migrasi lulus dan `SurveyAggregationTest` lulus.

Pemicu: satu-satunya pilihan pada pertanyaan tidak relevan berharga 0, sehingga menjadi skor terendah. Dampak: jawaban tidak relevan ditolak karena alasan kosong. Bukti: pengiriman uji mengembalikan 422. Lokasi: `app/Domain/Survey/SubmissionWriter.php`. Perbaikan: alasan skor terendah tidak diminta untuk pilihan tidak relevan. Verifikasi ulang: tes tanggal dan jawaban tidak relevan lulus.

## Temuan tersisa

Tampilan laporan belum dibuat. Itu batas Tahap 6. D-014 tetap terbuka, sehingga permission pembatalan dan pemulihan tidak dipasang pada role bawaan.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
