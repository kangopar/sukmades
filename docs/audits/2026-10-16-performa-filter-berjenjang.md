# Audit performa dan filter berjenjang

Tanggal: 2026-10-16 12:49 WIB. Cakupan: `/admin` dan `/admin/laporan`. Halaman demo tidak diubah. Tahap 9 tidak dimulai.

## Yang dibaca

Aturan inti, audit, cuplikan aturan backend, frontend, dan survei, `docs/progress.md`, judul D-030 sampai D-035, cuplikan `docs/architecture.md`, audit grafik 12:21, `ReportComposer.php`, `ChartSeries.php`, `ReportQuery.php`, dan `OperationalPeriodBar.vue`.

## Performa

Indeks demografi tidak lagi menggabungkan 4,2 juta baris jawaban pada setiap tampilan. Jumlah skor dan jumlah jawaban disimpan di pengiriman, lalu diisi untuk data yang sudah ada. Laporan tiga keluarga memakai satu agregat unsur, dan tren bulanan serta mingguan dijumlahkan sekali per butir.

| Bagian | Sebelum | Sesudah |
| --- | ---: | ---: |
| Compose tiga keluarga | 43,3 detik | 18,4 detik, ulangan 30,4 detik |
| Grafik | 18,3 detik | 18,9 detik, ulangan 20,7 detik |
| Demografi plus indeks | 128,4 detik | 4,1 detik, ulangan 5,0 detik |
| Lima belas desa | 11,9 detik | 12,9 detik, ulangan 13,6 detik |

IPKP kabupaten tetap 62,47 pada 300.002 pengiriman. Indeks jenis kelamin sekitar 62,48. Pengiriman yang terhitung dan belum punya jumlah skor: 0.

Sisa waktu ada pada ringkasan unsur harian, sekitar 755 ribu baris. Satu pengelompokan butuh sekitar 6 detik. Grafik dan desa masing-masing masih membaca tabel itu. Pemindaian pengiriman untuk hitungan harian dan unik berada di bawah 1 detik.

## Filter

Tombol Terapkan dan Atur ulang dihapus. Memilih tahun, periode, kecamatan, desa, layanan, atau konfigurasi langsung memuat data.

Desa mengikuti kecamatan. Layanan mengikuti desa, atau seluruh desa pada kecamatan bila desa masih Semua. Konfigurasi mengikuti layanan. Di Genteng, pilihan desa menjadi 5. Setelah Genteng Wetan dipilih, layanan dan konfigurasi masing-masing tersisa satu, dan pengiriman menjadi 1.604.

## Temuan

### F-2026-10-16-02 — Agregat unsur harian masih sekitar 6 detik

- Prioritas: P2
- Status: terbuka
- Pemicu: grafik tren dan peringkat desa membaca `survey_element_daily_summaries`.
- Dampak: layar atas masih sekitar 20–30 detik pada cakupan kabupaten. Kartu demografi sudah sekitar 5 detik.
- Bukti: waktu pada tabel di atas, dan pengelompokan SQL unsur harian 6,0 detik.
- Lokasi: `ChartSeries::dailyElementSums` dan `ChartSeries::units`.
- Perbaikan pada putaran ini: indeks baca generasi ditambahkan dan kueri desa tidak lagi menggabung konfigurasi. Ringkasan per konfigurasi tanpa butir harian belum dibuat.
- Uji ulang: pengukuran ulang setelah indeks ada.
- Batas: bukan pengulangan target tahap 8A.

F-2026-10-16-01, yaitu demografi 128 detik, tidak lagi terjadi pada jalur yang dipakai.

## Batas

PHPUnit tidak dijalankan. Tampilan mobile tidak diperiksa. Nama layanan pada satu desa tetap sama bila hanya ada satu layanan. Demo tidak diubah.
