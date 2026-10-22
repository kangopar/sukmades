# Audit 22 Oktober 2026 — dokumen pemasangan shared hosting

## Cakupan

Dokumen `docs/deploy-shared-hosting.md` disusun ulang untuk basis kosong di cPanel. Perintah `survey:attach-official-package` memanggil pelebaran paket yang sudah ada. Tidak ada migrasi. Basis operasional tidak ditulis. Deploy tidak dijalankan.

## Isi prosedur

- Dump Laragon dan 300 ribu pengiriman sintetis tidak diimpor.
- Bobot indeks 1/n, tanpa bukti pemilik NIK, dan jeda hanya Super Admin.
- Setelah seeder desa, paket SPKP dan SPAK dipasang.
- Cron setiap menit: `schedule:run`, lalu `queue:work --queue=reports,default --stop-when-empty`.

## Pemeriksaan

- `php artisan survey:attach-official-package --help` menampilkan perintah.
- Pint pada berkas perintah lulus.
- PHPUnit tidak dijalankan. Perintah hanya memanggil `widenAnchorPackages`.
- Situs hosting tidak dibuka.

Tidak ada perubahan data pada pemeriksaan ini.
