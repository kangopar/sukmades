# Audit menu setelah masuk

Waktu: 2026-10-12 09:20 WIB.

## Cakupan

Masuk dengan akun yang punya penugasan aktif membuka panel `/admin`, bukan dasbor bawaan. `/dashboard` pada akun itu ikut berpindah ke `/admin`. Akun tanpa penugasan tetap pada dasbor bawaan. Tahap 7 tidak dimulai.

## Kondisi yang diperiksa

- Pemicu keluhan: setelah masuk, menu hanya Dasbor dan Beranda. Bukti tampilan itu adalah halaman `Dashboard` dengan `AppSidebar`. Fortify mengarahkan ke `/dashboard`.
- Perbaikan: `OperationalRedirect` memilih `/admin` bila pengguna punya penugasan aktif. Respons masuk dan tantangan dua faktor memakai tujuan itu. Rute `/dashboard` mengalihkan akun yang sama.
- Tes `test_login_with_an_assignment_opens_the_operational_menu` lulus, 28 assertion. Super Admin memuat izin laporan, pengguna, peran, dan audit. Admin Desa memuat layanan dan tindak lanjut, tanpa laporan, pengguna, atau audit.
- Browser: `superadmin` membuka panel operasional dengan menu Dasbor, Laporan, Wilayah, Pengguna, Peran dan izin, Layanan, Standar, Konfigurasi, Instrumen, Tindak lanjut, Riwayat akses, dan Audit operasional. `admin_desa` membuka `/admin` dengan judul “Dasbor operasional”, label “Admin Desa · Desa Uji”, dan menu Dasbor, Wilayah, Layanan, Standar, Konfigurasi, Instrumen, serta Tindak lanjut. Kalimat “Angka laporan hanya tampil untuk izin membaca laporan.” tampil.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
