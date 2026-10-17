# Audit tata letak laporan dan konfigurasi tercapai

Tanggal: 2026-10-16 14:28 WIB. Cakupan: dasbor operasional `/admin` dan laporan `/admin/laporan`. Halaman demo tidak diubah. Tahap 9 tidak dimulai.

## Yang dibaca

Aturan inti, aturan audit, cuplikan aturan frontend dan survei, `docs/progress.md`, `docs/decisions.md` (D-011 dan D-035), `docs/survey-methodology.md`, `CHANGELOG.md`, `ReportComposer.php`, `ChartSeries.php`, `OperationalBoard.vue`, dan `ReportFoundationTest.php`.

## Hasil

Tombol Buka laporan setinggi 36px, padding 12px, radius 4px, dan kursor pointer. Tabel responden terakhir menaruh NRR di antara Total skor dan Indeks.

Laporan tidak lagi menukar enam kartu lewat satu tab. Volume dan tren sejajar. Target lebih lebar daripada komposisi layanan. Kedua grafik NRR tetap sejajar, dan label unsur terbungkus utuh, termasuk “Kecurangan Prosedur / Pelayanan di Luar Ketentuan” serta “Penanganan pengaduan, saran, dan masukan”. Kelompok bawah hanya Distribusi jawaban dan Demografi. Demografi menampilkan kelamin di kiri dan usia di kanan, lalu pekerjaan di kiri dan pendidikan di kanan. Pada lebar 390px kartu tersusun satu kolom.

Tabel penelusuran menambah Jumlah responden. Tombol Detail setinggi 30px, kursor pointer, dan tooltip “Lihat rincian …”.

D-036: hanya konfigurasi yang responden unik terhitungnya mencapai `target_unique` yang masuk angka. Target nol tidak tercapai. Gerbang itu seumur hidup, bukan per periode. D-011 tidak diubah.

| Tempat | Hasil |
| --- | --- |
| Kabupaten | 299.953 pengiriman, 299.952 unik, IPKP 62,47, IPAK 62,51, target 299.953/7.480 |
| Songgon, Bayu, layanan 151 | 1.604 pengiriman. Satu baris konfigurasi, 1.604 responden, NRR 2,4987, indeks 62,47 |
| Wongsorejo, Watukebo, layanan 193 | 0 pengiriman. Tabel konfigurasi kosong. Target desa itu 40 dan unik terhitung 18 |

Dua konfigurasi belum tercapai: Watukebo 18 dari 40 (18 pengiriman) dan Wongsorejo 31 dari 40 (31 pengiriman). Keduanya keluar dari agregat. Bayu tetap tampil karena 1.604 sudah melewati target 40.

## Pemeriksaan

`ReportFoundationTest` dan `SurveyReportTest` lulus, 8 uji, 402 asersi. Uji arsip `test_soft_delete_keeps_history_for_the_worker_and_report` lulus setelah target uji diturunkan menjadi 1 agar satu responden memenuhi gerbang. Berkas uji lain tidak dijalankan.

Aset depan dibangun tanpa `public/hot`.

## Temuan

Tidak ada temuan baru pada cakupan ini. F-2026-10-16-02 dan F-2026-10-16-03 dari audit sebelumnya tetap terbuka. Layar atas dan penelusuran kabupaten tidak diukur ulang.

## Batas

Daftar filter Konfigurasi tetap memuat konfigurasi yang belum tercapai. Memilihnya menghasilkan angka kosong. Cache agregat paling lama 30 detik, sehingga konfigurasi yang baru saja mencapai target dapat tertinggal satu jendela cache. Pembatalan yang menjatuhkan unik di bawah target mengeluarkan seluruh konfigurasi dari laporan, termasuk hitungan dibatalkan. Peran kecamatan dan desa tidak dibuka sebagai sesi terpisah.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
