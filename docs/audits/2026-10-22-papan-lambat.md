# Audit 22 Oktober 2026 — papan dasbor dan laporan yang lambat

## Cakupan

Dasbor operasional dan laporan di `http://127.0.0.1:8000`. Susunan kartu, grafik, dan saringan tidak diubah. Situs hosting tidak dibuka. Worker antrean tidak dinyalakan. Isi tabel `jobs` dan `failed_jobs` tidak dihapus.

## Penyebab

`ReportFlight` mengirim papan ke antrean `reports` begitu pengiriman counted pada cakupan melewati 40. Admin Desa Bomo punya 1.604 pengiriman counted dan Admin Kecamatan Blimbingsari 16.040. Tidak ada worker yang mengerjakan antrean itu, jadi permintaan kembali dengan keadaan `menunggu` dan layar tetap menulis “Angka sedang disusun.” Penyusunan desa sendiri sekitar seperempat sampai setengah detik, dan kecamatan sekitar satu sampai dua detik, setelah angka dihitung pada permintaan yang sama.

## Perbaikan

- `survey.board_inline_limit` sekarang 500000. Di bawah atau sama dengan batas itu, angka disusun pada permintaan HTTP lalu disimpan di cache papan. Di atas batas, papan tetap masuk antrean `reports`.
- Penghitungan ambang berhenti setelah melewati batas, bukan menghitung seluruh tabel hanya untuk memutuskan antrean.
- Bila tidak ada saringan layanan atau tanggal dan tidak ada cakupan jawaban parsial, jumlah pengiriman valid serta responden unik dibaca dari `survey_report_respondents`. Responden unik tetap `COUNT DISTINCT` pada seluruh filter, sesuai D-036.
- Volume grafik memakai tren laporan yang sudah disusun bila himpunan konfigurasinya sama, sehingga pemindaian pengiriman harian tidak diulang.
- Agregat ringkasan unsur dengan banyak konfigurasi memakai indeks `element_daily_generation_read_index`. Pemeriksaan `exists` yang menolak jalur cepat dan memakan sekitar dua detik dihapus.

## Hasil peramban

Sesi yang terbuka adalah Admin Kecamatan Blimbingsari.

- `/admin` menampilkan pengiriman valid 16.040, responden unik 16.040, IPKP 62,44, dan IPAK 62,39. Grafik selesai dimuat. Teks “Angka sedang disusun” tidak tinggal.
- `/admin/laporan` menampilkan angka yang sama dan judul grafik yang sudah ada: volume, komposisi layanan, tren IPKP dan IPAK, target, NRR SPKP, NRR SPAK, distribusi, dan desa atau kelurahan.
- Saringan tahun 2026 menghitung ulang. Dalam delapan detik keadaan “Memuat data” hilang dan angka yang sama tampil. Papan tidak kembali ke “Angka sedang disusun.”

Admin Desa tidak dimasuki ulang pada pemeriksaan ini. Jalur penerbangannya sama, dan cakupannya lebih kecil dari kecamatan.

## Tes

- Pint pada `ReportFlight`, `ReportComposer`, `ChartSeries`, `config/survey.php`, dan `ReportFoundationTest` lulus. Pint merapikan pemisah atribut di `ReportComposer`.
- PHPUnit pada `sukmades_testing`: `test_board_shell_stays_separate_from_the_heavy_payload` dan `test_board_flight_keeps_finished_numbers_and_an_owned_lease` lulus, 101 assertion. Tes sewa memaksa batas 40 dan 41 pengiriman, lalu tetap masuk antrean. Tes cangkang pada data kecil sekarang mengharapkan keadaan `siap` dan tidak mengirim `WarmReportBoard`.
- `test_empty_board_is_ready_without_queueing_a_job` lulus, 3 assertion. Papan tanpa pengiriman kembali `siap` dan tidak mengirim job.
- PHPUnit penuh, `npm run typecheck`, dan `npm run build` tidak dijalankan. Tidak ada perubahan Vue.

## Batas

Target 1,5 detik untuk kabupaten tanpa cache tetap terbuka. Super Admin pada seluruh kabupaten masih di bawah batas 500000, jadi permintaan pertama tetap menyusun angka pada utas `php artisan serve` dan dapat memakan puluhan detik. Muatan berikut memakai cache 300 detik. D-036 tidak diubah. D-012, D-013, dan D-014 tetap terbuka. D-042 mencatat ambang baru.
