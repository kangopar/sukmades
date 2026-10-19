# Audit — menu sidebar dan kunci papan, 19 Oktober 2026 pukul 12:29 WIB

Perbaikan tata letak panel operasional. Bukan tahap 12A, 12B, atau deploy.

## Berkas yang dibaca

Aturan inti, frontend, dan audit. `docs/progress.md` serta bagian papan di `docs/architecture.md`. `docs/product-spec.md` tidak memuat urutan sidebar. `AGENTS.md` di root tidak ada.

## Pilihan kunci halaman

Isi dasbor dan laporan menahan filter, unduhan, dan tautan laporan selama angka belum berstatus siap. Sidebar dan header tetap dapat dipakai, supaya pengguna tidak terkunci di dalam pekerjaan yang berjalan puluhan detik. Antrean berkas PDF tidak menutup halaman yang angkanya sudah siap; tombol unduhan tetap nonaktif hanya selama berkas itu disusun.

## Menu

Label “Panel operasional” dan teks peran di header dihapus. Urutan menu: Dasbor, pemisah, Jenis Layanan, Survey, pemisah, Laporan, Pengaduan dan Tindak Lanjut, Statistik Pengunjung, pemisah, FAQ, pemisah, lalu Manajemen Pengguna, Masterdata, dan Audit. Profil dan Keluar ada di bawahnya. Tombol Menu menutup dan membuka sidebar. Sakelar terang, gelap, dan sistem berada di kanan header.

## Verifikasi

- `vue-tsc --noEmit` lulus. `npm run build` lulus.
- Peramban pada `http://127.0.0.1:8000/admin`, lebar 1366: sidebar tersembunyi saat Menu ditutup (`translateX(-250px)`, margin isi 0) dan kembali saat dibuka. Teks peran dan “Panel operasional” tidak ada. Saat angka belum siap, filter tidak tampil. Setelah angka siap, filter tampil.
- PHPUnit tidak dijalankan. Tidak ada migrasi.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
