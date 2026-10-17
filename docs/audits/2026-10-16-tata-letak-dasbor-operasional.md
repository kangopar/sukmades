# Audit tata letak dasbor operasional

Tanggal: 2026-10-16 11:12 WIB. Cakupan: `/admin`. Halaman demo tidak diubah. Tahap 9 tidak dimulai.

## Yang dibaca

Aturan inti, aturan audit, aturan frontend, `docs/progress.md`, cuplikan `docs/architecture.md`, `OperationalBoard.vue`, `AnalyticDashboard.vue`, `access/Dashboard.vue`, `ChartCard.vue`, `chartOptions.ts`, `ChartSeries.php`, dan `resources/css/app.css`. `AGENTS.md` tidak ada.

## Penyebab

Bukan karena jumlah data. Kartu grafik memakai kelas `span-8` dan `span-6`, sedangkan CSS hanya mengenal `analytic-span-8` dan `analytic-span-6`. Tanpa rentang kolom, dua belas kartu masuk satu baris dan tombol tabel menimpa grafik.

Grafik target memuat seluruh konfigurasi. Pada tinggi 280 piksel, ratusan batang tidak terbaca. Grafik kini memakai dua belas pencapaian terendah. Tabel tetap memuat seluruh konfigurasi. Angka 300.002 dan 300.001 tidak diubah.

## Bukti

Setelah aset dibangun ulang, `/admin` menampilkan volume selebar 627 piksel di samping komposisi layanan 302 piksel, lalu tren dan target dengan rasio yang sama, lalu pasangan kartu 464 piksel. Empat kartu metrik selebar 220 piksel mengisi satu baris. PHPUnit tidak dijalankan.

## Temuan

Tidak ada temuan terbuka. Komponen yang sama juga merapikan grafik di `/admin/laporan`. Demo tidak ikut berubah.

## Batas

Filter operasional tidak dipasang. Tampilan mobile tidak diperiksa. Suite tes tidak dijalankan. Tahap 9 belum dimulai.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
