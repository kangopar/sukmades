# Header hijau dan susunan kartu PDF

Tanggal: 2026-10-17 12:49 WIB. Tahap 9 belum dimulai.

## Instruksi

Header PDF rata tengah dan memuat lambang Kabupaten Banyuwangi. Kepala kartu selain total responden, indeks, dan kelamin memakai latar hijau dan teks rata tengah. Kepala tabel memakai hijau yang sama. Kartu total responden hanya memuat label dan jumlah. Kartu indeks memuat Nilai IPKP atau Nilai IPAK, angka indeks, dan predikat. Unsur pelayanan menambah kolom indeks setelah nilai. Usia menjadi batang. Pendidikan di kiri atas, usia di kiri bawah, pekerjaan di kanan kedua kartu itu dengan lebar sama seperti unsur pelayanan. Teks “Rincian responden SPKP” dihapus.

## Perubahan

- Header hijau `#157a32`, judul di tengah, lambang dari `public/images/lambang-banyuwangi.png` disisipkan sebagai data URI karena Dompdf tidak memuat berkas jauh.
- Kepala unsur, pendidikan, usia, pekerjaan, tabel, dan kaki halaman memakai hijau yang sama. Kartu total responden, nilai indeks, dan kelamin tetap putih.
- Kartu kiri atas: Total Responden dan jumlah unik. Kartu indeks: Nilai IPKP atau Nilai IPAK, angka, lalu predikat.
- Predikat membaca interval salinan di `docs/survey-methodology.md`: Sangat baik dari 88,31, Baik dari 76,61, Kurang baik dari 65,00, Tidak baik dari 25,00. D-012 tetap terbuka. Predikat ini bukan persetujuan publikasi.
- Unsur menambah kolom Indeks, yaitu NRR kali 25, dua angka di belakang koma. Nilai tetap NRR skala 1–4.
- Usia digambar sebagai batang mendatar. Pendidikan tetap donat. Kelamin tetap setengah lingkaran.
- Kolom kiri bawah: pendidikan di atas usia. Kolom kanan, selebar unsur pelayanan: pekerjaan.
- Kalimat “Rincian responden” tidak lagi dicetak.

## Bukti

- PDF kecamatan Songgon, 1 Januari–31 Desember 2026, satu halaman. Judul di tengah, lambang tampil, kepala kartu dan tabel hijau. Total responden 14.436 tanpa baris pengiriman. Nilai IPKP 62,39 dengan predikat Tidak baik. Unsur memuat Nilai dan Indeks. Pendidikan di atas usia. Pekerjaan di kanan, selebar unsur. “Rincian responden” tidak ada. Tabel desa tetap satu judul.
- PHPUnit `test_pdf_breakdown_follows_the_open_filter` dan `test_pdf_and_indicator_matrix_keep_unmet_configurations_out`: 2 tes, 45 asersi, lulus.
- `vendor/bin/pint` pada `app/Domain/Reporting/SurveyReportPdf.php` lulus.

## Temuan

Tidak ada temuan terbuka pada cakupan ini.

## Batas

PDF kabupaten penuh dan PDF konfigurasi 1.604 baris tidak dirender ulang pada putaran ini. Nama responden super admin tidak dibuka. Uji PHPUnit lain tidak dijalankan. Excel dan dasbor tidak diubah. Predikat memakai salinan interval dan tidak menutup D-012.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
