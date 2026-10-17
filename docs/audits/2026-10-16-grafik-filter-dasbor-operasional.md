# Audit grafik, filter, dan performa dasbor operasional

Tanggal: 2026-10-16 12:21 WIB. Cakupan: `/admin` dan `/admin/laporan`. Halaman demo tidak diubah. Tahap 9 tidak dimulai.

## Yang dibaca

Aturan audit, `docs/progress.md`, `CHANGELOG.md`, audit tata letak 11:12, `ChartSeries.php`, `ReportQuery.php`, `ReportScope.php`, `OperationalBoard.vue`, `OperationalPeriodBar.vue`, `access/Dashboard.vue`, dan `access/Report.vue`. Aturan frontend, backend, dan survei tidak dibaca ulang pada putaran ini.

## Yang berubah

- Volume dan tren punya tombol Bulanan dan Mingguan. Kedua seri dihitung sekali di server.
- Grafik dan tabel target sama-sama dua belas konfigurasi terbaru. Agregat 300.002/7.560 tetap untuk seluruh konfigurasi.
- Tabel NRR SPKP, NRR SPAK, dan distribusi jawaban memakai kolom Unsur, NRR, dan Indeks (NRR kali 25). Jawaban valid dan tidak berlaku tidak lagi ada di tabel.
- Distribusi punya tombol SPKP dan SPAK.
- Perbandingan unit menjadi Desa/Kelurahan Terbaik, lima belas baris IPKP tertinggi, bukan peringkat resmi.
- Jenis kelamin memakai dua gauge. Usia memakai pie. Pendidikan dan pekerjaan tetap batang. Keempat tabel menambah kolom indeks.
- Filter Tahun, Periode, Kecamatan, Desa atau kelurahan, Layanan, dan Konfigurasi ada di dasbor dan laporan.

## Performa

Diukur pada cakupan kabupaten, 243 wilayah, sekitar 300.002 pengiriman, tanpa cache halaman.

| Bagian | Waktu |
| --- | --- |
| Compose tiga keluarga | 43,3 detik |
| Grafik, termasuk bulanan dan mingguan | 18,3 detik |
| Lima belas desa | 11,9 detik |
| Demografi plus indeks, seluruh rentang | 128,4 detik |
| Demografi plus indeks, Triwulan I | 40,6 detik |

Layar pertama menunggu compose dan grafik, sekitar satu menit. Kartu bawah menunggu demografi. Triwulan lebih cepat, tetapi belum terasa langsung.

Penyebab demografi: indeks kelompok tidak ada di ringkasan unsur harian, karena ringkasan itu tidak terpisah menurut jenis kelamin, usia, pendidikan, atau pekerjaan. Skor ada di `survey_answers` (sekitar 4,2 juta baris). Percobaan pertama menggerakkan kueri dari jawaban dengan `COUNT(DISTINCT)`. Kueri itu masih berjalan setelah lima menit, lalu dihentikan. Versi yang dipakai menggerakkan kueri dari `survey_submissions`, menjumlahkan skor per pengiriman, lalu mengelompokkan demografi. Itu yang menghasilkan 128,4 detik. Indeks contoh jenis kelamin 62,49, selaras dengan IPKP 62,47.

Bagian ini belum optimal pada skala kabupaten. Ringkasan harian per kelompok demografi akan membuat indeks sebesar NRR unsur. Itu belum dibuat pada putaran ini.

## Bukti peramban

`/admin` menampilkan filter tahun 2026 dan periode. Mingguan volume 42 baris, mingguan tren 42 baris, target 12 baris, NRR SPKP 9 baris dan SPAK 5 baris dengan kolom Unsur, NRR, Indeks. Distribusi SPAK 5 baris. Jenis kelamin dua gauge dan indeks 62,49 serta 62,48. Usia pie. Pendidikan dan pekerjaan punya kolom indeks. Desa/Kelurahan Terbaik 15 baris.

Terapkan Triwulan I mengubah alamat menjadi `dari=2026-01-01&sampai=2026-03-31` dan pengiriman menjadi 93.780. Halaman laporan dengan kueri yang sama menampilkan filter Triwulan I, pengiriman 93.780, dan tabel desa dengan header Desa/Kelurahan serta 15 baris.

PHPUnit tidak dijalankan. Tampilan mobile tidak diperiksa.

## Temuan

### F-2026-10-16-01 — Demografi operasional masih lambat

- Prioritas: P2
- Status: terbuka
- Pemicu: kolom indeks demografi membutuhkan skor jawaban, bukan hanya jumlah pengiriman.
- Dampak: kartu jenis kelamin, usia, pendidikan, dan pekerjaan menunggu sekitar dua menit pada cakupan kabupaten, atau sekitar 41 detik pada satu triwulan. Layar atas tetap sekitar satu menit karena compose tanpa cache.
- Bukti: waktu pada tabel di atas. Kueri jawaban-dahulu dihentikan setelah lebih dari lima menit.
- Lokasi: `ChartSeries::demographicGroups`.
- Perbaikan pada putaran ini: arah join dibalik agar pemindaian berangkat dari pengiriman. Ringkasan demografi belum ditambahkan.
- Uji ulang: pengukuran 128,4 detik dan 40,6 detik setelah perbaikan arah join.
- Batas: bukan tahap 9 dan bukan pengulangan target 8A.

## Batas

Demo tidak diubah. Tidak ada migrasi. Tidak ada penyemaian ulang. Nama layanan dan konfigurasi pada filter banyak yang sama, jadi pembeda utamanya identitas di server, bukan label.
