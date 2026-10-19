# Audit R1 — pemulihan dasbor dan laporan

Tanggal: 2026-10-19 09:44 WIB. Tahap R1 saja. R2 tidak dikerjakan.

## Yang dibaca

Aturan inti, audit, backend, frontend, dan survei. `docs/progress.md`, `docs/decisions.md`, `docs/architecture.md`, `docs/survey-methodology.md`, `docs/testing-safety.md`, audit 9B.2, dan diagnosis `01-diagnosis-dan-urutan.md`. Kode papan dibaca ulang sebelum diubah. `AGENTS.md` tidak ada di root.

## Baseline sebelum perbaikan

Diukur pada aplikasi lokal, tanpa mencetak rahasia. `bootstrap/cache/config.php` tidak ada, jadi HTTP dan pekerja membaca berkas yang sama.

| Butir | Nilai |
| --- | --- |
| Antrean | `database` |
| Cache | `database`, prefiks `sukmades-cache-` |
| Cache agregat | nyala |
| Mode data | `operasional` |
| `retry_after` database | 90 detik |
| Sewa papan | 120 detik |
| Timeout pekerjaan papan | 180 detik |
| Job tertahan | 25, tidak ada yang direservasi, percobaan 0 |
| Kelas | 19 `WarmReportBoard` dan 6 `ApplySurveyOutboxEvent`, semua di antrean `default` |
| Umur job tertua | 499.231 detik |
| Job gagal | 0 |
| Kunci cache | 0 |

Tidak ada pekerja yang sedang memegang job. Penyebab layar “angka sedang disusun” terbukti: permintaan HTTP hanya mengantri `WarmReportBoard`, dan tidak ada pekerja yang mengambilnya. Dua job yang selesai dalam puluhan milidetik setelah pekerja `reports` dinyalakan adalah sewa yang sudah kedaluwarsa; pekerjaan itu berhenti tanpa menulis angka baru.

## Perbaikan

- State papan: `menunggu`, `berjalan`, `siap`, `usang`, dan `gagal`. Angka nol yang sah tetap berada di payload `siap`.
- Kunci cache melepas watermark, tetapi tetap memuat filter, zona waktu, generasi proyeksi, versi skor, dan stempel kelayakan. Bila watermark bergerak, angka terakhir tetap tampil dengan waktu WIB dan satu penyegaran diantrekan.
- Sewa menyimpan token pemilik. Pekerjaan lama tidak menghapus sewa pemilik baru. `retry_after` bawaan database dan Redis serta sewa papan menjadi 210 detik. Timeout tetap 180 detik. Backoff 10 detik lalu 30 detik.
- Pekerjaan baru masuk antrean `reports`. Pekerja umum tidak dijalankan. Enam job outbox di `default` tidak disentuh. Dua puluh satu job papan lama di `default` dihapus karena kuncinya sudah tidak dipakai.
- Kartu disusun lebih dahulu, lalu grafik dan 15 pengiriman terakhir, pada cutoff yang sama. Menu tidak ditutup overlay.
- Polling membatalkan token kunjungannya sendiri, berhenti saat lepas pasang, selesai, gagal, atau 50 kali (sekitar 200 detik), menolak token filter yang berubah, dan mengulang hanya lewat header sekali dari keadaan gagal.

Rumus, denominator, responden unik eksak, D-011, D-033, D-036, dan pemisahan identitas tidak diubah.

## Biaya satu sampel

Bukan p95. Tiga pekerjaan pada basis aplikasi, pekerja `reports`, cache dingin:

| Mode | Susun | Grafik | Terbaru | Pekerja |
| --- | --- | --- | --- | --- |
| laporan, tanpa saringan tanggal | 23.057 ms | 19.300 ms | 0 | sekitar 43 detik |
| dasbor, tanpa saringan tanggal | 22.443 ms | 19.368 ms | 5.062 ms | sekitar 46 detik |
| dasbor, 1 Januari–31 Maret 2026 | 37.011 ms | 28.282 ms | 4.230 ms | 1 menit 9 detik |

Bottleneck ada di penyusunan agregat dan rangkaian grafik, bukan di cangkang HTTP. Target lama cangkang 1,5 detik dan cache 2 detik belum terpenuhi untuk hitungan dingin kabupaten. Cache hangat mengembalikan angka yang sudah tersimpan tanpa menyusun ulang; satu kembali ke `/admin` menampilkan 299.953 dalam jendela pengamatan 15 detik.

Satu assertion cangkang PHPUnit mengukur 1,70 detik lalu lulus pada ulangan di bawah 1,5 detik. Itu satu sampel, bukan p95.

## Peramban

Server `127.0.0.1:8000`. Akun superadmin kabupaten. Pekerja hanya `--queue=reports`.

- `/admin` tanpa saringan tanggal: pengiriman valid 299.953, responden unik 299.952, IPKP 62,47, IPAK 62,51. Grafik volume dan komposisi layanan ter-render. Menu tetap bisa dipilih.
- `/admin/laporan`: empat kartu yang sama, bagian volume, tren, target, NRR, distribusi, dan demografi tampil.
- Pekerja dihentikan, filter diubah ke Triwulan I (`dari=2026-01-01&sampai=2026-03-31`): teks menjadi “Angka sedang disusun.” Menu tetap ada. Dua job masuk antrean `reports`; enam job `default` tidak berkurang.
- Pekerja `reports` dinyalakan lagi: kartu menjadi 93.780 pengiriman valid, IPKP 62,46, IPAK 62,47, dan grafik tampil.

Pekerja `reports` dan server 8000 dibiarkan berjalan setelah bukti ini. Keduanya proses pengembangan, bukan layanan produksi. Menghentikan pekerja membuat filter baru kembali ke “sedang disusun” sampai pekerja yang sama dijalankan:

`php artisan queue:work database --queue=reports --sleep=1 --timeout=180 --tries=3`

## Tes

- `php artisan test --filter=test_board_flight_keeps_finished_numbers_and_an_owned_lease`: lulus, 22 assertion. Mencakup satu dispatch saat sewa dipegang, payload usang saat watermark berbeda, sewa baru yang tidak dihapus pemilik lama, dan satu retry dari keadaan gagal.
- `php artisan test --filter=test_board_shell_stays_separate_from_the_heavy_payload`: ulangan lulus, 79 assertion. Sampel pertama 1,70 detik gagal pada batas 1,5 detik.
- `npm run types:check`: lulus.
- `npm run build`: lulus.

Basis uji memakai penjaga `sukmades_testing`. Basis aplikasi tidak di-reset dan tidak di-seed.

## NOT RUN

- Dua tab bersamaan.
- Filter cepat A-B-A. Yang diuji hanya Semua, lalu Triwulan I.
- Menunggu batas 200 detik di peramban sampai teks batas tunggu.
- Sesi berakhir, cabut akses, data kosong, dan konfigurasi yang belum mencapai target di peramban.
- Kegagalan paksa pekerjaan di peramban. Keadaan gagal dan sewa berpemilik diuji di PHPUnit.
- p95. Angka di atas adalah satu sampel tiap jalur.

## Berkas R1

- `app/Domain/Reporting/ReportFlight.php`
- `app/Jobs/WarmReportBoard.php`
- `app/Http/Controllers/Access/DashboardController.php`
- `app/Http/Controllers/Access/ReportController.php`
- `config/survey.php`
- `config/queue.php`
- `.env.example`
- `resources/js/components/analytics/BoardWait.vue`
- `resources/js/components/analytics/BoardSkeleton.vue`
- `resources/js/pages/access/Dashboard.vue`
- `resources/js/pages/access/Report.vue`
- `resources/css/app.css`
- `tests/Feature/ReportFoundationTest.php`

`vendor/bin/pint --dirty` juga merapikan akhir baris pada berkas yang sudah kotor sebelum R1. Itu bukan perubahan perilaku R1.
