# Audit 22 Oktober 2026 — persiapan deploy

## Cakupan

Keputusan D-012, D-013, dan D-014, plus antrean pekerjaan pada cron shared hosting. Basis operasional tidak dikosongkan. Tiga ratus ribu pengiriman sintetis tidak dihapus dan tidak disalin ke produksi. Situs hosting tidak dibuka.

## Yang berubah

- Indeks satu versi adalah rata-rata NRR. Bobotnya 1 dibagi jumlah unsur: 9 untuk IPKP, 5 untuk IPAK, dan n untuk instrumen lain. Konversi tetap dikali 25.
- Mutu memakai tabel D-012. Celah cetak ditutup sampai batas bawah pita berikutnya.
- Data responden survei tidak membutuhkan bukti bahwa pengisi adalah pemilik NIK.
- Super Admin dapat menjeda dan melanjutkan survei. Peran lain ditolak. URL survei tetap. Jawaban baru berhenti selama `paused_at` terisi.
- Pekerjaan masukan, ekspor, agregasi kunjungan, dan peristiwa survei masuk antrean `reports`. Cron memakai `--queue=reports,default`.

## Tes

- Pint pada berkas PHP yang diubah lulus.
- PHPUnit `SurveyReportTest`, `ReportFoundationTest`, dan alur master jeda pada `sukmades_testing`: 21 lulus, 850 assertion.
- `npm run build` lulus.
- PHPUnit penuh, `npm run typecheck`, dan UAT peramban survei tidak dijalankan pada catatan ini.

## Batas

Target 1,5 detik untuk kabupaten tanpa cache pada 300 ribu baris lokal tidak dikejar lagi. Permintaan dingin itu sekitar 9 detik, lalu cache 300 detik. Basis produksi mulai tanpa kumpulan itu. UAT survei, cooldown 168 jam, dan bukti unggah belum dijalankan.

Tidak ditemukan salah hitung pada tes yang dijalankan.
