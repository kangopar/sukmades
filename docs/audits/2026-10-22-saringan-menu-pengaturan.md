# Audit 22 Oktober 2026 — saringan, menu, dan pengaturan

## Cakupan

Halaman lokal `127.0.0.1:8000` untuk Admin Desa dan Admin Kecamatan. Situs hosting tidak dibuka.

## Hasil

- Admin Desa pada `/admin/layanan` hanya melihat saringan Status dan Keterisian. Kecamatan dan desa tidak tampil.
- Admin Desa pada `/admin/standar` tidak melihat saringan wilayah atau pencarian nama. Jumlah data tabel tetap ada.
- Admin Desa pada `/admin/konfigurasi` melihat Periode dan Kesesuaian target. Kecamatan dan desa tidak tampil.
- Admin Kecamatan tidak melihat saringan kecamatan. Saringan desa tetap ada pada layanan, standar, dan konfigurasi, bersama saringan status, keterisian, periode, atau kesesuaian yang memang milik halaman itu.
- Menu tidak memuat Instrumen atau Kelurahan/Desa untuk kedua peran. `/admin/instrumen` dan `/admin/wilayah` menolak dengan 403.
- Formulir konfigurasi baru tidak menanyakan metode sampling. Unit desa tetap wajib karena konfigurasi milik desa.
- `/settings/profile` memakai menu operasional yang sama dengan dasbor. Teksnya bahasa Indonesia. Tombol hapus akun tidak tampil untuk Admin Desa. Permintaan hapus dari pengguna yang bukan Super Admin ditolak di server.
- Migrasi `2026_10_22_190000_scope_instruments_and_survey_packages` dijalankan pada basis lokal aplikasi. Izin instrumen dan `territories.view` dicabut dari role selain Super Admin. Paket survei yang masih separuh ikut diperlebar. Jawaban tidak dihapus.

## Tes

- Pint pada berkas PHP yang diubah lulus.
- PHPUnit `AccessControlTest`, `InstrumentManagementTest`, `ProfileUpdateTest`, dan `OperationalPanelTest` pada `sukmades_testing`: 31 lulus, lalu 2 gagal karena variabel uji dan harapan hapus akun. Setelah koreksi, empat tes yang gagal atau terkait lulus (62 assertion).
- Peramban lokal: masuk sebagai Admin Desa Bomo dan Admin Kecamatan Blimbingsari. Layanan, standar, konfigurasi, formulir baru, instrumen, wilayah, dan profil diperiksa. Dasbor kecamatan masih menulis “Angka sedang disusun” sehingga saringan dasbor belum tampil pada kunjungan ini.
- PHPUnit penuh, `npm run typecheck`, dan situs hosting tidak dijalankan.

## Batas

D-012, D-013, dan D-014 tetap terbuka. D-040 dan D-041 berlaku. Pencarian nama tetap ada pada tabel layanan dan konfigurasi. Hapus akun Super Admin yang terakhir tetap ditolak oleh pelindung yang sudah ada.
