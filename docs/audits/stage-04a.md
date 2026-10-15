# Audit Tahap 4A

Tanggal pemeriksaan: 2026-10-09 18:29 WIB.

## Cakupan

Autentikasi operasional, katalog role Spatie Laravel Permission 8.3, penugasan wilayah, Policy, dan halaman pengelolaan akses. Demo dipindah ke `/demo/admin`. Tahap 4B tidak dikerjakan.

## Yang diubah

- Katalog permission dan enam role template. Permission jeda, publikasi hasil, serta pembatalan jawaban ada di katalog tetapi tidak dipasang.
- Penugasan `access_assignments` mengikat role dan wilayah pada baris yang sama. Policy tidak menggabungkan seluruh izin dengan seluruh wilayah.
- `/admin` menolak tamu dan pengguna tanpa penugasan aktif. Registrasi publik serta profil tidak menerima role.
- Halaman pengguna, detail penugasan, matrix peran, dan riwayat akses memakai tabel, combobox, dan dialog yang sudah ada.
- Ekspor memeriksa izin lagi saat job berjalan dan saat berkas diunduh.

## Pemeriksaan

- `php artisan test --filter=AccessControlTest|AdminPagesTest`: 15 tes lulus, 455 assertion. Tes verifikasi surel akun operasional diulang setelah perbaikan dan lulus.
- `npm run types:check` lulus. `npm run build` lulus.
- Browser: tamu ke `/admin` diarahkan ke masuk. Super Admin membuka dasbor, pengguna, dialog penugasan, matrix, dan riwayat. Kotak jeda pada matrix nonaktif. `/demo/admin` menampilkan fixture sintetis. Mengubah peran demo ke Auditor tidak mengubah penugasan operasional. Lebar 390 piksel pada halaman pengguna tidak melebar dari viewport.
- Server pemeriksaan dihentikan setelah itu.

## Perbaikan selama audit

Pemicu: membuat akun lewat bootstrap atau formulir pengguna. Dampak: `email_verified_at` diabaikan karena tidak masuk fillable, sehingga akun baru tidak lolos middleware verified. Bukti: masuk browser berhenti di halaman verifikasi surel. Lokasi: `app/Console/Commands/BootstrapSuperAdminCommand.php` dan `app/Http/Controllers/Access/UserAccessController.php`. Perbaikan: waktu verifikasi diisi dengan `forceFill` setelah akun dibuat. Verifikasi ulang: tes payload pengguna memastikan akun operasional terverifikasi dan registrasi publik tetap belum terverifikasi. Dasbor operasional terbuka setelah akun lokal ditandai terverifikasi.

## Temuan tersisa

Tidak ada.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
