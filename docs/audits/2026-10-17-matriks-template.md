# Matriks Excel mengikuti template pelaporan mandiri

Tanggal: 2026-10-17 14:43 WIB. Tahap 9 belum dimulai.

## Instruksi

Berkas matriks mengikuti template `Template Matriks Pelaporan Mandiri IKM RB 20260101-20260930.xlsx` pada lembar 1 sampai 3. Tombol Matriks hanya muncul pada level kabupaten, kecamatan, dan desa atau kelurahan.

## Perubahan

- Lembar Matriks memakai kolom No, Level 0, Level 1, Level 2, Jenis Layanan, enam belas pertanyaan, IKM, dan Jumlah Responden. Header Persyaratan dan Sistem, Mekanisme, dan Prosedur digabung seperti template.
- Dua kolom persyaratan diisi indeks unsur persyaratan yang sama. Dua kolom sistem diisi indeks unsur sistem yang sama. Lembar penyamaan pada template memetakan masing-masing pasangan ke satu pertanyaan IKM.
- Aduan dan sarana diisi menurut label unsur. Posisi tersimpan menaruh sarana di urutan 8 dan pengaduan di urutan 9, sedangkan template menaruh aduan sebelum sarana.
- Lima kolom terakhir diisi unsur anti korupsi. Kolom IKM adalah indeks SPKP, bukan gabungan dengan IPAK.
- Lembar Hasil Rekapitulasi memuat rata-rata pasangan persyaratan dan rata-rata pasangan sistem.
- Lembar Penyamaan Indikator Survei menyalin 16 baris pemetaan dari template.
- Kabupaten menghasilkan satu baris per kecamatan. Kecamatan menghasilkan satu baris per desa atau kelurahan. Desa menghasilkan satu baris per layanan.
- Tombol disembunyikan bila URL memuat layanan atau konfigurasi. Server menolak unduhan itu dengan 404. PDF tetap ada di semua level.
- Hanya konfigurasi yang targetnya tercapai yang masuk. Angka contoh pada berkas template tidak disalin.

## Bukti

- `test_pdf_and_indicator_matrix_keep_unmet_configurations_out` lulus: tiga nama lembar, indeks 66,67 pada kolom persyaratan dan IKM, responden 1, konfigurasi yang belum tercapai tidak masuk, URL layanan dan konfigurasi ditolak.
- Contoh Kecamatan Giri, 2026, selesai dalam 0,67 detik: dua baris, Grogol dan Jambesari, jenis layanan kosong. IKM Grogol 62,69, sama dengan kartu PDF yang sudah diperiksa.
- Contoh Desa Grogol menghasilkan satu baris layanan, 1.604 responden.
- Di peramban, menu Laporan pada Kecamatan Giri dan Desa Grogol memuat Matriks. Filter layanan hanya menyisakan SPKP dan SPAK.

## Temuan

Tidak ada temuan terbuka pada cakupan ini.

## Batas

Berkas template tidak disimpan di repositori. PHPUnit lain tidak dijalankan. D-012 tetap terbuka. Tahap 9 belum dimulai.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
