# Audit unduhan laporan dan halaman hasil

- Waktu: 19 Oktober 2026, 14:21 WIB
- Pemicu: berkas PDF dan Excel tidak tersimpan walaupun halaman Laporan menulis berkas dibuka di tab baru. Halaman `/hasil` diminta mengikuti susunan kartu, grafik, dan tabel hasil survei, dengan tab IPKP dan IPAK serta angka aplikasi ini.
- Cakupan: unduhan laporan, skor publik rinci, halaman hasil, serta catatan D-012, D-014, dan D-036.

## Pemeriksaan

- `php -l` pada `PublicScore.php`, `PublicBoard.php`, dan `PublicCatalogController.php` lulus. Pint pada ketiga berkas itu lulus.
- `npm run build` lulus dua kali, setelah halaman hasil dan setelah tautan unduh.
- PHPUnit tidak dijalankan.
- Cache skor rinci 2026 dihitung sekali: IPKP 62,47 dari 9 unsur, IPAK 62,51 dari 5 unsur, 187 konfigurasi dihitung, 24 kecamatan, 187 desa. Cache ringkas beranda tidak diganti.
- Peramban `/hasil`: tab IPKP menampilkan 62,47, 299.953 pengiriman, 299.952 responden, 187 konfigurasi, dan 2 yang belum mencapai target. Sembilan batang unsur tampil. Tabel kecamatan berisi 24 baris; baris pertama Genteng 62,77. Tabel desa menampilkan 1–15, lalu 16–30 setelah Selanjutnya. Tab IPAK menampilkan 62,51 dan lima unsur. Lebar 390 menyusun empat kartu selebar kolom.
- Peramban `/admin/laporan`: menu PDF SPKP tetap di halaman yang sama. Setelah job selesai, teks menjadi "Berkas siap." dan tautan `Unduh berkas` mengarah ke berkas 6. Respons unduh 200, `application/pdf`, 163.036 byte. Halaman tidak berpindah. Antrean `reports` menyelesaikan job itu dalam 2 detik.
- Situs pembanding tidak diambil ulang karena permintaan sebelumnya tertahan oleh pelindung situs itu. Susunan mengikuti judul, saringan tahun, kartu nilai, batang unsur, dan tabel wilayah, dengan keluarga IPKP/IPAK aplikasi ini.

## Temuan

Tidak ada temuan baru pada cakupan ini. Predikat mutu tidak ditampilkan karena D-012 tetap terbuka. D-014 tidak ditutup.

## Yang tidak dijalankan

PHPUnit penuh, UAT R2, sampel waktu 1,5 detik, dan snapshot dua koneksi tidak dijalankan. Tahap 12 dan deploy tidak dimulai.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
