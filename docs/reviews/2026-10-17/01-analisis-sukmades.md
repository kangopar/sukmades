# Analisis lanjutan SUKMADES — 17 Oktober 2026

## Kesimpulan

Sistem sudah memiliki autentikasi dan scope wilayah, pengiriman survei, paket instrumen berversi, outbox agregasi, laporan, grafik, dan ekspor. Pekerjaan berikutnya adalah memperbaiki konsistensi perhitungan dan izin, menurunkan waktu respons, lalu melengkapi modul operasional. Tidak perlu mengulang instalasi atau tahap 0–7.

Loading sudah mempunyai implementasi pada tahap 7D, tetapi cakupannya belum memenuhi permintaan loading di semua halaman. Instrumen dan tindak lanjut juga sudah mempunyai fondasi kode; keduanya perlu dikembangkan, bukan dibuat paralel sebagai modul baru yang menduplikasi tabel lama.

## Dasar dan batas pemeriksaan

- Inventaris dokumentasi berisi 83 berkas audit, CHANGELOG, serta dokumen produk, arsitektur, keputusan, matriks keputusan, akses, ERD, integrasi, metodologi, referensi, setup, progress, keselamatan tes, dan pengujian website.
- Riwayat sebelum 15 Oktober dibandingkan dengan paket review sebelumnya. Perubahan 15–17 Oktober dan kode jalur terkait ditelusuri untuk membedakan temuan lama yang selesai dari masalah saat ini.
- Pemeriksaan kode bersifat terarah: laporan, cache, demografi, izin dashboard/unduhan, instrumen, tindak lanjut, audit, loading, sidebar, dan FAQ.
- Tidak menjalankan aplikasi, PHPUnit, migrasi, benchmark baru, API kependudukan, atau mengubah basis data. Waktu respons di bawah adalah hasil audit proyek, bukan pengukuran baru saya.
- Dokumen regulasi tidak diverifikasi ulang melalui internet pada pemeriksaan ini. Status sumber dan keputusan metodologi mengikuti catatan proyek; penetapan pemilik tidak dianggap verifikasi regulator.
- Tidak menyatakan seluruh kode bebas bug. Dugaan eksploitasi dan dampak yang memerlukan data tertentu harus dibuktikan dengan tes terisolasi.

## Status pekerjaan yang harus dipertahankan

Tahap 7A–7F tercatat selesai. Tahap 8A sudah menghasilkan benchmark dan fondasi pemulihan, tetapi target performa belum terpenuhi dan latihan pemulihan lengkap belum terbukti. Tahap 8B sebagian; pemeriksaan lama masih menemukan fixture sehingga bukan bukti UAT untuk keadaan operasional terbaru. Tahap 9 belum dimulai.

Jangan mengulang perbaikan lama sebagai bug baru: paket 9+5, larangan mutasi katalog saat GET, pengikatan retry ke konteks, arsip yang tetap terhitung, dan ekspor CSV berbasis snapshot telah ditangani pada 7B/7C. Jadikan semuanya tes regresi.

Keputusan yang tetap berlaku:

1. D-011: seluruh pengiriman valid dihitung; NIK yang sama dapat mengirim lagi tepat setelah 168 jam dalam konfigurasi yang sama. Responden unik adalah metrik terpisah.
2. D-033/D-034: paket dan bobot historis dibekukan. Jangan mengganti instrumen lama dengan versi terbaru ketika membaca laporan.
3. D-035: status penyimpanan NIK tidak membuktikan kepemilikan NIK. Jangan menambahkan klaim identitas terverifikasi.
4. D-036: laporan/dasbor operasional hanya memasukkan konfigurasi dengan target positif yang tercapai oleh responden unik valid sepanjang umur konfigurasi. Rentang tanggal laporan bukan rentang penentuan ketercapaian. Target nol tidak memenuhi syarat.
5. D-012 belum selesai. Predikat PDF yang menggunakan tabel salinan harus dibedakan dari kategori mutu yang telah diverifikasi. IPKP, IPAK, dan IKM tidak boleh dicampur.
6. Permintaan terbaru memberi Super Admin seluruh akses fitur. Catat sebagai keputusan baru yang menggantikan pembatasan lama, termasuk keputusan kewenangan D-014 yang terkait. Validasi dan keutuhan riwayat tetap berlaku.

## Temuan yang perlu ditangani

P1 berarti hasil salah, akses tidak konsisten/berisiko, atau alur utama terganggu. P2 berarti masalah terbatas atau kebutuhan operasional penting. Tidak ada klaim insiden P0 yang sedang berlangsung.

| ID | Prioritas dan status | Bukti / pemicu | Dampak dan tindakan |
|---|---|---|---|
| N01 | P1, terkonfirmasi pada rumus kode | `ChartSeries.php:650–726,916` menjumlahkan `answer_score_sum/scored_answer_count` dari submission; `SubmissionWriter.php:169–190` menyimpannya untuk seluruh paket | Nilai `index` demografi merupakan gabungan semua keluarga, bukan indeks IPKP atau IPAK. Pisahkan agregat keluarga/versi/unsur dan gunakan kebijakan bobot yang sama dengan laporan utama. Komposisi jumlah orang/pengiriman harus diberi label denominator tersendiri. |
| N02 | P1, bug bersyarat terkonfirmasi | `SubmissionWriter.php:181` menambah `scoredAnswers` untuk setiap jawaban sebelum memeriksa skor null | Ketika opsi tidak relevan menghasilkan null, denominator materialisasi tetap naik; skor turun seolah jawaban nol. Perbaiki writer, backfill, dan rekonsiliasi. Jangan mengklaim sudah ada data terdampak sebelum menghitungnya. |
| N03 | P1, bottleneck tercatat | Audit `2026-10-17-performa-halaman.md`: dashboard kabupaten 76–87 detik, laporan 85–86 detik; audit 8A: compose 1 juta sekitar 53,563 detik tanpa cache | Loading tidak menyelesaikan query berat. Pisahkan shell halaman dari data grafik, profilkan SQL, gunakan ringkasan yang sesuai filter, dan ukur permintaan HTTP penuh. |
| N04 | P1, risiko stampede pada kode | `ReportComposer.php:67–80`: lock 10 detik, tunggu 3 detik, timeout menjalankan compose berat lagi; TTL default 30 detik | Banyak pengguna pada cache kosong dapat menjalankan pekerjaan mahal bersamaan. Gunakan single-flight/antrean refresh, lease sesuai durasi, serta respons stale yang ditandai bila semantiknya aman. Jangan melakukan compose tak terbatas ketika lock gagal. |
| N05 | P1, ketidakkonsistenan izin terkonfirmasi | `ReportController::pdf/excel` memeriksa `reports.view`; CSV mempunyai izin ekspor berbeda | Pengguna yang hanya boleh membaca bisa mencapai jalur unduh tertentu. Samakan permission semua format, proses background, dan download; Super Admin memperoleh semua izin sesuai permintaan terbaru. |
| N06 | P1, risiko scope multi-role | `BoardAudience.php:67–85`: adanya role admin_desa di mana pun mengaktifkan seluruh scope `dashboard.view` bila tidak ada `reports.view` | Akun Admin Desa A + Reviewer B berpotensi menerima metrik B melalui penggabungan izin lintas penugasan. Buktikan dengan fixture dua wilayah; evaluasi permission dan scope dari penugasan yang sama. |
| N07 | P1, penyimpanan sensitif terkonfirmasi; kebocoran belum dibuktikan | `PosterBundle::forPdf` menyimpan seluruh bundle 86400 detik, termasuk responden ketika reveal aktif | Nama/telepon yang sudah dibuka ikut cache umum server. Cache hanya bagian non-identitas; ambil identitas setelah pemeriksaan izin, audit pembukaan dan ekspor, gunakan berkas privat. `no-store` HTTP tidak menghapus cache server. |
| N08 | P1, risiko kebocoran log | `FollowUpController::audits` dan `AccessAuditController` memasukkan `territory_id IS NULL` bersama scope wilayah | Tidak semua log tanpa wilayah boleh dibaca auditor wilayah. Tetapkan klasifikasi global/teritorial dan izin khusus log global; uji akun lintas wilayah. |
| N09 | P2, modul belum lengkap | `InstrumentController` hanya index, detail, update pertanyaan; izin memakai `standards.view`/`integrations.manage` | Belum ada pengelolaan instrumen, versi, unsur, pertanyaan, opsi, metadata, review dan aktivasi yang utuh. Buat permission domain instrumen, dengan clone/revisi untuk versi beku. |
| N10 | P1, risiko partial write | `InstrumentController::updateQuestion` mengubah pertanyaan, menghapus opsi, lalu membuat opsi tanpa transaksi | Kegagalan di tengah dapat menyisakan pertanyaan tanpa opsi lengkap. Transaksi, lock versi, validasi ulang status beku di dalam transaksi, dan tes benturan aktivasi/edit diperlukan. |
| N11 | P2, modul tindak lanjut belum utuh | `FollowUpController`: index, store, close; close massal belum transaksi dan input jumlah ID belum dibatasi | Belum ada detail sumber masalah, PIC, tenggat, progres, bukti, verifikasi, pembukaan ulang. Hubungkan dengan kritik/saran dan alasan rendah; jangan mengubah jawaban asli. |
| N12 | P2, loading belum menyeluruh | `pageLoading.ts:42–62`: preserveState dianggap partial, overlay hanya navigasi GET tertentu; keterkaitan layout terbatas | Pergantian halaman dengan preserveState dapat tidak memperoleh overlay; first load/auth/settings harus diperiksa. Perbaiki satu pengelola loading global, bukan spinner berbeda pada tiap menu. |
| N13 | P2, belum ada CMS FAQ/visitor yang ditemukan | `/faq` memakai `Route::inertia`; `Faq.vue` dan `Home.vue` membaca `faqItems` demo | FAQ belum operasional. Belum ditemukan modul statistik kunjungan pada rute/controller yang ditelusuri. Tambahkan konten terpublikasi dan statistik anonim, tanpa biodata/URL token survei. |
| N14 | P2, dokumen tidak selaras | decision-matrix masih membawa temuan lama terbuka; architecture/UAT/progress memuat keadaan fixture atau pembatasan lama | Dokumen historis jangan dihapus, tetapi beri label digantikan dan buat matriks keadaan aktual. Baris tahap 6 yang mengatakan semua indeks tertunda perlu diselaraskan dengan D-033. |
| N15 | P1, risiko cache stale | Key laporan/poster berisi filter, watermark dan generasi, tetapi tidak secara eksplisit membawa revisi target/ketercapaian/metadata | Perubahan target tanpa event jawaban bisa meninggalkan hasil lama. Telusuri invalidasi yang ada, lalu buktikan tes edit target tanpa submission baru; tambah revision key/invalidation bila belum ada. |
| N16 | P2, batas skalabilitas ekspor | PDF canvas memperbaiki OOM 1.604 responden, tetapi `ChartSeries::recent(..., null)` masih mengambil seluruh baris untuk bundle | Perbaikan rendering bukan jaminan ekspor ratusan ribu baris aman. Export besar perlu job, batch/keyset, penyimpanan privat dan paginasi rendering; uji hasil akhir setelah perubahan wrap/font. |
| N17 | P2, rumus tabel perlu disatukan | `ChartSeries::familyScores` rata-rata jawaban sederhana dan lebar 9/5; skor utama memakai bobot versi | Untuk versi dengan bobot/jumlah pertanyaan berbeda hasil dapat tidak cocok. Definisikan NRR deskriptif versus indeks berbobot; metadata menjadi sumber kolom. Template Excel tetap adaptor terpisah. |
| N18 | P1, risiko salah tafsir dataset | Audit 15–16 Oktober menyebut 300 ribu pengiriman sintetis pada basis lokal operasional | Bukan bug penjumlahan otomatis. Pisahkan provenance/batch dan mode demo/operasional; jangan menghapus data tersebut tanpa instruksi. Produksi harus dapat mengecualikan data sintetis secara eksplisit. |

Catatan 17 Oktober 2026, Tahap 9A: N05, N06, N07, dan N08 ditutup dengan bukti di `docs/decision-matrix.md` dan `docs/audits/2026-10-17-tahap-9a.md`. Baris temuan di atas tetap sebagai catatan pemeriksaan awal.

Catatan 17 Oktober 2026, Tahap 9B.1: N01, N02, N15, dan N17 ditutup dengan bukti di `docs/audits/2026-10-17-tahap-9b1.md`. N03, N04, serta N09 sampai N14, N16, dan N18 belum ditutup.

### Contoh uji matematis yang mengungkap N01/N02

SPKP berisi sembilan skor 1 dan SPAK lima skor 4. Dengan bobot masing-masing keluarga berjumlah 1, IPKP adalah 25 dan IPAK 100. Rata-rata gabungan 14 jawaban menghasilkan 51,79: angka ini bukan salah satu indeks tersebut. Untuk satu jawaban 4 dan satu jawaban null, rata-rata jawaban yang mempunyai skor adalah 4, bukan 2. Kasus uji ini harus mencapai jalur writer, agregat, grafik dan PDF, bukan hanya fungsi rumus terisolasi.

## Rekomendasi performa

1. Ukur terpisah waktu server, SQL, transfer, render grafik, antrean, cold cache dan warm cache. Nilai cache-get 2,6 ms bukan waktu muat dashboard.
2. Jangan memindai ringkasan seluruh tahun berkali-kali untuk kartu, grafik, dan tiga keluarga. Gunakan query bersama dan ringkasan sesuai grain: konfigurasi, keluarga, versi, unsur, periode; agregat demografi dipisah sesuai dimensi yang didukung.
3. Simpan sum dan count, bukan rata-rata yang kemudian dirata-ratakan. Unique lintas hari tetap exact distinct/membership dengan desain terukur, tidak dijumlahkan dari unique harian.
4. Ringkasan bulanan boleh dipakai untuk bulan penuh dan ringkasan harian untuk tepi tanggal. Hindari tabel kubus semua kombinasi dimensi tanpa ukuran kebutuhan.
5. Ketercapaian D-036 memiliki revision/invalidation sendiri. Pembatalan yang menurunkan unique di bawah target harus mengeluarkan konfigurasi dari laporan secara konsisten.
6. Pastikan retry worker, rebuild generasi dan backfill idempotent. Beri checkpoint, bounded batch, dry-run dan rekonsiliasi sebelum pindah pointer.
7. Grafik dimuat setelah shell cepat, per bagian dengan izin server dan pembatalan request lama. Pilih lazy loading ECharts serta impor jenis chart yang dipakai.
8. MySQL buffer pool 128 MB pada benchmark perlu dievaluasi terhadap RAM dan beban lain. Jangan menetapkan konfigurasi produksi hanya dari spesifikasi laptop; tuning bukan pengganti perbaikan query.
9. Target usulan: shell p95 <=1,5 detik, API grafik cached p95 <=2 detik, uncached bounded query p95 <=5 detik; operasi lebih berat menjadi job. Laporkan bila belum tercapai, jangan menyamarkan dengan loading.
10. Uji 1 juta submission/sekitar 14 juta jawaban hanya pada DB testing yang dijaga, dengan skenario 20 pembaca dan 5 submit/detik. Benchmark existing adalah baseline, bukan bukti target ini sudah lulus.

## Bentuk perubahan sepuluh permintaan

| Permintaan | Tahap baru | Hasil |
|---|---|---|
| Loading semua halaman | 9C | Initial loader dan loading navigasi global; skeleton per blok, error/retry |
| Survey > Instrumen, Konfigurasi | 9C | Grup mengikuti izin, status aktif dan mobile |
| Hapus Lainnya | 9C | Label dihapus, menu tetap tersusun |
| Kelola instrumen lengkap | 9D | Versi, unsur, pertanyaan, opsi, bobot, pratinjau, review, aktivasi |
| Fungsikan tindak lanjut | 9E | Sumber, PIC, tenggat, progres, bukti, verifikasi |
| Mutakhirkan riwayat akses/audit | 9F | Penelusuran, filter, detail aman, ekspor berizin; log tidak diedit |
| FAQ, kritik/saran, alasan rendah | 9E dan 9G | Case operasional dan CMS FAQ |
| Jumlah pengunjung | 9H | Pageview, sesi kunjungan, tren dan halaman populer |
| Super Admin semua akses | 9A | Permission server/UI/unduh konsisten; global seluruh unit |
| Homepage | 9G–9H | FAQ terbit, statistik aman, layanan/survei nyata, hasil yang disetujui |

## Urutan penggunaan paket

Salin empat dokumen paket ini ke `C:\laragon\www\2026\sukmades\docs\reviews\2026-10-17\`. Di Cursor buka proyek SUKMADES dan sertakan dokumen tersebut menggunakan pemilih konteks berkas, atau minta Agent membaca path proyek yang lengkap. Jalankan prompt 9A dari dokumen 02, lalu tahap berikutnya satu per satu. Jangan menjalankan lagi paket 12/15 Oktober sebagai instruksi aktif. Riwayat dan bukti lama tetap dipertahankan.

Paket ini hanya menambahkan dokumen analisis/prompt di folder keluaran Codex. Aplikasi SUKMADES belum diubah oleh review ini.
