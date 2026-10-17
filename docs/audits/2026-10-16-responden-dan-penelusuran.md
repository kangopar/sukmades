# Audit responden terakhir dan penelusuran laporan

Tanggal: 2026-10-16 13:44 WIB. Cakupan: dasbor operasional `/admin` dan laporan `/admin/laporan`. Halaman demo tidak diubah. Tahap 9 tidak dimulai.

## Yang dibaca

Aturan inti, cuplikan aturan frontend, survei, dan audit, `docs/progress.md`, `RoleCatalog.php`, `Dashboard.vue`, `Report.vue`, `OperationalBoard.vue`, `ChartSeries.php`, dan `CHANGELOG.md`.

## Hasil

Tombol Buka laporan berwarna biru dan berisi ikon. Lima belas pengiriman terbaru tampil di baris terakhir dasbor, dengan SPKP (U1–U9) dan SPAK (U1–U5). Tanggal memakai dua baris, contoh `15 Okt 2026` dan `17:00`, pada zona `Asia/Jakarta`.

Nama dan nomor HP hanya dikirim bila peran aktif adalah superadmin. Probe dengan bendera tersembunyi mengembalikan nama dan nomor kosong. Probe superadmin mengembalikan teks tanpa dicetak di audit ini.

Kartu laporan sama dengan dasbor: 300.002 pengiriman, 300.001 responden unik, IPKP 62,47, IPAK 62,51. Enam kartu volume sampai NRR menjadi satu kelompok tab. Distribusi jawaban dan empat komposisi demografi menjadi kelompok kedua. Kartu desa terbaik disembunyikan pada laporan karena diganti penelusuran.

Penelusuran superadmin diuji di peramban:

| Langkah | Filter | Tabel bawah | Angka |
| --- | --- | --- | --- |
| Awal | Semua | 24 kecamatan, tombol Detail | 300.002 / 62,47 / 62,51 |
| Detail kecamatan | Glenmore | Desa atau kelurahan | 11.228 / 62,66 / 62,23 |
| Detail desa | Tegalharjo | Layanan | 1.604 / 62,87 / 61,96 |
| Detail layanan | Layanan Administrasi Kependudukan | Konfigurasi | filter layanan terpasang |
| Detail konfigurasi | Survei Layanan Administrasi Kependudukan | satu baris, tanpa tombol lanjut | `konfigurasi=55` |

Peran kecamatan dan desa tidak dibuka sebagai sesi terpisah. Server menentukan tingkat awal dari jenis wilayah penugasan. Admin desa yang tidak punya `reports.view` tetap menerima dasbor pada `dashboard.view`. Peran lain tanpa laporan tidak menerima angka.

## Performa

| Kueri | Waktu |
| --- | ---: |
| Lima belas responden, identitas disembunyikan | 1.988 ms |
| Lima belas responden, superadmin | 890 ms |
| Penelusuran kecamatan, kueri pertama dengan banyak gabungan | 16.609 ms |
| Penelusuran kecamatan setelah gabungan dihilangkan | 9.856 ms |
| Penelusuran desa pada satu kecamatan | 541 ms |

Lima belas responden ikut pada permintaan dasbor. Penelusuran dimuat terpisah dan tidak menahan kartu atas.

## Temuan

### F-2026-10-16-03 — Penelusuran kabupaten masih membaca ringkasan harian

- Prioritas: P2
- Status: terbuka
- Pemicu: NRR kecamatan menjumlahkan `survey_element_daily_summaries` untuk seluruh kabupaten.
- Dampak: kartu wilayah di bawah laporan kabupaten menunggu sekitar 10 detik setelah kartu lain. Ini lanjutan F-2026-10-16-02.
- Bukti: 9.856 ms setelah gabungan instrumen dihilangkan. Sebelumnya 16.609 ms.
- Lokasi: `ChartSeries::places`.
- Perbaikan pada putaran ini: unsur SPKP disaring dulu, lalu kecamatan dijumlahkan di PHP dari wilayah. Ringkasan per konfigurasi tanpa butir harian belum dibuat.
- Verifikasi: ulangan tidak dijalankan. PHPUnit tidak dijalankan.

## Batas

Peramban hanya memakai superadmin. Tampilan mobile diperiksa pada lebar 390: tab kelompok kedua turun ke baris baru dan satu grafik tetap tampil. Tidak ada migrasi baru.
