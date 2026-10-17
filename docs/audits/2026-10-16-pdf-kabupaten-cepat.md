# Audit PDF kabupaten yang terlalu lama

Tanggal: 2026-10-16 16:14 WIB. Cakupan: unduhan `/admin/laporan/pdf?keluarga=spkp` tanpa filter wilayah. Halaman demo tidak diubah. Tahap 9 tidak dimulai.

## Yang dibaca

Aturan inti, aturan audit, aturan survei, `docs/progress.md`, `docs/survey-methodology.md`, `ReportController.php`, `ReportComposer.php`, `ChartSeries.php`, dan log server `php artisan serve`. `AGENTS.md` tidak ada.

## Hasil

Permintaan PDF kabupaten sebelumnya selesai dalam 17–61 detik. Server bawaan PHP hanya melayani satu permintaan, sehingga klik ulang memutus koneksi (`ERR_CONNECTION_RESET`).

Waktu itu terpakai untuk menyusun tiga keluarga laporan (sekitar 23 detik saat simpanan agregat dingin), komposisi responden (sekitar 5 detik), dan penelusuran wilayah (sekitar 11 detik). PDF hanya membutuhkan jumlah responden, indeks satu keluarga, komposisi, dan tabel kecamatan.

Jalur PDF sekarang membaca konfigurasi tercapai, satu agregat unsur, dan komposisi, lalu menyimpan hasilnya sampai watermark proyeksi berubah. Klik berikutnya tidak mengulang pindaian.

Pada data kabupaten, simpanan SPKP memuat 299.952 responden unik, IPKP 62,47, sembilan unsur, dan 24 kecamatan. SPAK memuat IPAK 62,51 dan lima unsur. Kategori mutu tidak dicetak.

## Pemeriksaan

`php artisan test --filter=test_pdf_and_indicator_matrix_keep_unmet_configurations_out` lulus, 29 asersi. Uji lain tidak dijalankan. Migrasi indeks baca berjalan; indeks pada basis operasional sudah ada sehingga migrasi hanya mencatatnya.

Penyusunan pertama SPKP 13,0 detik (15 kueri) dan SPAK 11,3 detik. Setelah tersimpan, pembacaan 5 milidetik. Dari peramban yang sudah masuk, PDF SPKP selesai 1,4 detik (34.608 byte) dan PDF SPAK 1,4 detik (34.327 byte). Keduanya berstatus 200 dan berawalan `%PDF`. Teks PDF SPKP memuat IPKP, 62,47, dan Kecamatan. Kata kategori mutu dan nama lembaga lain tidak ada.

## Temuan

Tidak ada temuan terbuka pada cakupan ini.

## Batas

Penyusunan pertama setelah watermark proyeksi berubah masih sekitar 11–13 detik. Layar penelusuran kabupaten tidak diubah dan tetap memakai jalur yang sebelumnya sekitar 10 detik. Excel kabupaten masih memakai penyusunan laporan penuh. Cache agregat layar tetap paling lama 30 detik.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
