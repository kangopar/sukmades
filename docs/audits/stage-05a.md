# Audit Tahap 5A

Tanggal pemeriksaan: 2026-10-11 11:29 WIB.

## Cakupan

Profil responden dan pengiriman survei produksi. Lookup memakai basis data, lalu provider hanya jika belum tersimpan, lalu pelengkapan manual untuk `not_found`. Kontrak wire D-015 belum lengkap, jadi produksi tidak mengirim HTTP. Worker agregasi tidak dikerjakan.

## Yang diubah

- NIK disimpan terenkripsi. Kunci lookup memakai HMAC dan unik. Kunci identitas dibaca dari environment dan tidak memakai `APP_KEY`.
- Profil terpisah dari pengiriman. Snapshot demografi minimum disimpan saat pengiriman berhasil.
- Konteks profil terikat session dan konfigurasi. Permintaan dari peramban tidak memakai `respondent_id` sebagai bukti identitas.
- Respons lookup publik hanya memuat status, bukti `tidak_dibuktikan`, nama field yang kosong, izin manual, dan generasi. Biodata tidak dikembalikan.
- Seluruh pertanyaan aktif wajib. Skor normalisasi terendah wajib beralasan. Kritik dan saran plain text.
- Pengiriman final dibuat setelah form terkirim. Kunci idempotency yang sama dengan payload sama mengembalikan tanda terima yang sama. Payload berbeda ditolak.
- Guard unik konfigurasi dan responden hanya untuk cooldown dan partisipasi. Cooldown 168 jam. Kuota keras menolak peserta unik baru. Peserta yang sudah terhitung boleh mengirim lagi setelah cooldown.
- Outbox ditulis saat pengiriman diterima dan belum diproses.
- Halaman produksi mengikuti pengungkapan bertahap. Halaman demo tetap fixture.
- Integrasi produksi ditandai belum siap di `docs/integrations.md`.

## Pemeriksaan

- `php artisan test --filter=SurveySubmissionTest`: 9 tes lulus, 106 assertion. Mencakup penolakan HTTP, lookup basis data, permintaan yang melewati UI, alasan kosong, opsi tidak sah, pertanyaan hilang atau duplikat, field manual, idempotency, cooldown lintas layanan, batas 168 jam, kuota, mode pantau, batas periode, jeda, dan kunci baris MySQL.
- `php artisan test --filter=PublicPagesTest`: 2 tes lulus, 123 assertion, setelah rute demo dipisah dari rute produksi.
- `npm run types:check` lulus. `npm run build` lulus.
- Browser: survei produksi menampilkan bukti `tidak_dibuktikan` dan pemberitahuan bahwa integrasi kependudukan belum siap. Profil yang sudah lengkap tidak ditampilkan ulang. Pertanyaan berikutnya dan tombol kirim muncul setelah jawaban lengkap. Tanda terima tampil setelah kirim. `localStorage` hanya berisi `appearance`. `sessionStorage` kosong pada halaman itu.
- `/survei/demo-7f3a9c-mulyosari` menampilkan formulir fixture. Lebar 390 piksel pada halaman produksi dan halaman demo memiliki `scrollWidth` 390.
- Log aplikasi tidak memuat NIK atau nama profil yang dipakai pada pemeriksaan browser.
- Server pemeriksaan dihentikan setelah itu.

## Perbaikan selama audit

Pemicu: dua rute GET memakai pola URI yang sama. Dampak: rute demo tertimpa, sehingga `/survei/demo-7f3a9c-mulyosari` mengembalikan 404. Bukti: `route:list` hanya memuat `surveys.live`, dan permintaan ke token demo mengembalikan 404. Lokasi: `routes/public.php`. Perbaikan: rute fixture memakai parameter `fixture` dengan pola `demo-[a-z0-9-]+`, terpisah dari token produksi. Verifikasi ulang: kedua rute membalas 200, `PublicPagesTest` lulus, dan browser menampilkan formulir demo.

## Temuan tersisa

Integrasi Smartkampung produksi belum siap. Itu batas D-015, bukan cacat penyimpanan. Worker agregasi belum memproses outbox.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
