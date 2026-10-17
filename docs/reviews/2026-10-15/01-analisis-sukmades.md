# Analisis SUKMA DES — 15 Oktober 2026

## Kesimpulan

Fondasi aplikasi sudah melampaui mockup: RBAC berscope, master operasional, standar berversi, survei, outbox, agregasi, dan laporan sudah tersedia. Namun, dashboard dan laporan belum layak dinyatakan siap jutaan pengiriman. Prioritasnya adalah memperbaiki integritas data dan cara mengambil agregat sebelum menambahkan banyak grafik.

Paket ini **menggantikan rencana yang belum dijalankan pada `outputs/02-prompt-lanjutan-sukmades.md` tanggal 12 Oktober**. Jangan menjalankan keduanya bersamaan. Riwayat tahap 0–6 dan audit lama tetap dipertahankan.

## Dasar dan batas pemeriksaan

Ditelaah: 49 berkas audit Markdown yang dilampirkan, sebelas dokumen utama (access-control, architecture, decisions, erd, integrations, pengujian-website, product-spec, progress, references, setup, survey-methodology), CHANGELOG, aturan Cursor, prompt lama, dan bagian kode yang terkait survei, laporan, ekspor, agregasi, akses, navigasi, serta pengujian. Kedua gambar dashboard diperiksa sebagai rujukan visual.

Ini **review statis dokumen dan kode**, bukan hasil pengujian aplikasi berjalan. Tidak menjalankan PHPUnit, migrasi, seeder, benchmark, atau API penduduk. Tidak mengubah proyek/database. Angka 189 konfigurasi, 243 akun, serta dua pengiriman adalah catatan audit sebelumnya, bukan hasil hitung database pada review ini. Pernyataan tes lulus pada audit lama hanya berlaku untuk cakupan dan waktu audit tersebut.

Lokasi kode di bawah relatif terhadap `C:/laragon/www/2026/sukmades`. Nomor baris merujuk keadaan saat dibaca dan dapat bergeser.

## Perubahan yang harus dipertahankan

| Keputusan | Perilaku yang berlaku |
|---|---|
| D-011 | Semua pengiriman valid dihitung; NIK yang sama dapat mengirim kembali setelah 168 jam pada konfigurasi yang sama; target memakai responden unik |
| D-023 | Konfigurasi langsung dapat diakses setelah disimpan. Super Admin CRUD sesuai scope; Admin Desa hanya membuat; lainnya melihat. Hapus berupa soft delete |
| D-025, D-028, D-032 | Produksi: profil lebih dahulu, lookup otomatis setelah 16 digit, lalu seluruh 14 pertanyaan setelah gerbang profil. Demo bertahap tetap berbeda |
| D-027 | Smartkampung GET backend dengan NIK pada path; 401 membuka input manual belum terverifikasi, tetap berstatus unauthorized. Timeout/invalid response tidak dianggap not_found |
| D-028 | Usia 15–122; telepon angka 08 sepanjang 10–12 digit; countdown 168 jam; biodata tersimpan tersensor |
| D-030, D-033 | Katalog kini SPKP sembilan unsur dan SPAK lima unsur. Pemilik menetapkan keduanya resmi dalam aplikasi, bobot tersimpan berjumlah satu per keluarga; konversi ×25; mutu belum ditetapkan |
| D-034 | Satu layanan aktif dengan revisi standar terbit; instrumen resmi dipasang otomatis; kode dibuat server; konfigurasi baru mode pemantauan |

Penetapan resmi oleh pemilik aplikasi **berbeda dari verifikasi kesesuaian redaksi dengan lampiran regulator**. Dokumen references masih menyatakan teks SPKP hasil pemindahan sembilan pertanyaan SKM dan SPAK belum dicocokkan dengan lampiran sumber. Pertahankan D-033, tetapi tampilkan asal instrumen dan batas verifikasinya. Review ini tidak mengesahkan kepatuhan regulasi atau membuat kategori mutu baru.

## Temuan utama

Prioritas P1: integritas, hasil salah, perlindungan data. P2: performa, kegagalan terbatas, kelengkapan. “Terkonfirmasi statis” berarti jalur kode terlihat; reproduksi runtime tetap harus dilakukan di database uji terisolasi.

### F01 — P1: pengamanan database pengujian belum memadai

**Bukti:** audit `2026-10-13-pertanyaan-profil-manual.md` mencatat RefreshDatabase menjatuhkan tabel lokal karena cache konfigurasi mengarah ke `sukmades`. `tests/TestCase.php` belum memiliki penjaga koneksi sebelum refresh; phpunit.xml hanya menetapkan nama database uji.

**Dampak:** menjalankan tes lagi dengan cache/lingkungan yang salah dapat merusak data operasional. Ini insiden historis yang dilaporkan sudah dipulihkan, bukan klaim kehilangan data sedang berlangsung.

**Perbaikan:** guard fail-closed sebelum hook migrasi/refresh; verifikasi koneksi efektif, bukan hanya nilai environment. Kredensial uji hanya memiliki hak pada database uji, lokasi config cache uji terpisah, dan bukti restore backup. Uji penjaga dengan koneksi yang ditolak tanpa menjalankan SQL destruktif.

### F02 — P1: server masih menerima sembilan jawaban

**Bukti:** `app/Domain/Survey/SubmissionWriter.php:315` masih menerima `officialIds` sembilan pertanyaan; alternatif empat belas bukan satu-satunya payload yang diterima.

**Dampak:** untuk konfigurasi yang semestinya berisi 9+5, pengiriman langsung dapat melewati SPAK. Laporan IPAK menghitung jumlah pengiriman konfigurasi SPKP, sehingga angka pengiriman bisa mencakup respons tanpa jawaban SPAK.

**Perbaikan:** kontrak pertanyaan berasal dari paket versi yang dibekukan pada konfigurasi. Untuk konfigurasi 9+5, payload sembilan harus ditolak 422. Data historis sembilan jawaban tetap disimpan dan diberi klasifikasi cakupan instrumen; jangan mengarang lima jawaban pelengkap.

### F03 — P1: membaca survei dapat menulis/mengubah katalog instrumen

**Bukti:** `PublicSurveyController.php:46` → `PublicQuestionnaire::payload()` → `versions()` → `OfficialSkmQuestionnaire::ensure()` dan `PerceptionStatements::ensure()`. Keduanya bisa membuat data; `EqualElementWeights::accept()` menulis status verified, membekukan draft dan menyimpan bobot. Jalur ini juga digunakan ketika mempersiapkan submit.

**Dampak:** GET publik memiliki efek tulis; status verifikasi bisa dipulihkan otomatis tanpa aksi admin; request membaca katalog menjalankan banyak query dan transaksi. Makna versi beku menjadi lemah.

**Perbaikan:** instalasi/penetapan versi harus berupa operasi admin atau migrasi data eksplisit. GET dan submit hanya membaca paket immutable yang tersedia. Katalog tidak lengkap menghasilkan status aman, bukan melakukan repair/seeding diam-diam.

### F04 — P1: hubungan konfigurasi dengan dua versi instrumen belum eksplisit

**Bukti:** konfigurasi menyimpan satu `instrument_version_id`; `ConfigurationWorkflow::anchor()` memilih satu versi. Survei mengambil dua versi global melalui `PublicQuestionnaire`, sedangkan `ReportComposer::elements()` mengambil versi SPAK pertama global. Identitas resmi juga dikenali melalui nama instrumen.

**Dampak:** penambahan versi baru/perubahan nama dapat menyebabkan pertanyaan, validasi, dan laporan tidak membaca pasangan versi yang sama. Validasi alasan SPAK saat submit memakai pengaturan versi utama SPKP.

**Perbaikan:** simpan keanggotaan paket versi per konfigurasi dan per pengiriman; simpan aturan skor berversi. Backfill hanya dengan bukti relasi jawaban, bukan menebak dari ID 1/2. Pisahkan versi tidak sebanding dalam laporan. Jangan mengubah teks/bobot historis.

### F05 — P1: soft delete konfigurasi memengaruhi sejarah dan worker

**Bukti:** `ReportComposer.php:28` memakai query model SoftDeletes tanpa `withTrashed()`, sehingga konfigurasi terhapus tidak ikut laporan. `SurveySubmission::configuration()` juga tidak memuat yang terhapus; `SubmissionDelta.php:39` mengakses `configuration->territory_id`.

**Dampak:** hasil historis dapat turun hanya karena konfigurasi dihapus. Event pending/rebuild untuk konfigurasi itu dapat gagal atau kehilangan territory yang benar. Ditambah pemrosesan global berurutan, satu event bermasalah berpotensi menahan event lain.

**Perbaikan:** bedakan arsip operasional dari pembatalan jawaban. Pembacaan historis dan worker harus dapat mengakses konfigurasi terarsip secara terotorisasi; halaman publik tetap menolak submit baru. Uji hapus setelah submit sebelum worker, sesudah agregasi, serta rebuild.

### F06 — P1/P2: laporan memuat seluruh pengiriman ke memori

**Bukti:** `ReportComposer.php:59` memakai get seluruh submission; unik dihitung melalui Collection, tren melalui groupBy PHP. `DashboardController` memanggil compose untuk tiga keluarga.

**Dampak:** beban waktu/memori naik dengan jumlah respons. Penambahan grafik melalui panggilan compose berulang akan memperbesar masalah. Belum ada benchmark yang membuktikan kapasitas jutaan data.

**Perbaikan:** agregasi SQL/proyeksi harian, indeks sesuai query, distinct tepat untuk rentang waktu, payload grafik terbatas. Satu respons 14 jawaban bukan dua pengiriman hanya karena masuk IPKP dan IPAK. Cache berscope setelah perhitungan benar; cache bukan pengganti query yang baik.

### F07 — P1: cutoff ekspor tidak mengikat isinya

**Bukti:** `ExportController::store()` menyimpan cutoff, tetapi `BuildScopedExport.php:86` menghitung ulang compose saat job berjalan tanpa cutoff, filter periode/layanan/keluarga. Semua keluarga diekspor.

**Dampak:** file yang selesai kemudian bisa berbeda dari laporan saat diminta. Penambahan event atau invalidasi setelah request dapat mengubah isi.

**Perbaikan:** ekspor dari snapshot immutable dengan filter, scope, versi dan watermark yang jelas; atau materialisasi kondisi as-of yang benar. Sekadar menambahkan batas ID pada tabel keadaan terbaru tidak cukup untuk membatalkan efek invalidasi yang terjadi setelah cutoff. Periksa ulang izin saat job dan download; streaming file tanpa memuat seluruh isi ke memori.

### F08 — P1: snapshot wilayah induk tidak mencakup anak

**Bukti:** `ReportController.php:97` memanggil compose dengan satu ID kabupaten/kecamatan. Konfigurasi berada pada desa/kelurahan.

**Dampak:** snapshot bisa kosong meskipun laporan wilayah yang sama berisi data.

**Perbaikan:** gunakan irisan seluruh turunan dengan izin aktor, serta filter yang sama dengan laporan. Simpan cakupan eksplisit di snapshot.

### F09 — P1: konsistensi pembacaan laporan belum dijamin

**Bukti:** submission, ringkasan, cursor dan jumlah pending dibaca dalam query terpisah tanpa satu snapshot pembacaan. `freshness=final` ditentukan oleh pending global dan cursor ada.

**Dampak:** worker yang berjalan di antaranya dapat menghasilkan kartu dan unsur berbeda cutoff. “Final” dapat disalahartikan sebagai final periode/publikasi, padahal hanya antrean terlihat kosong saat dibaca.

**Perbaikan:** pembacaan agregat konsisten terhadap satu versi proyeksi/watermark; bedakan “mutakhir sampai …”, “pemrosesan tertunda”, “periode selesai”, dan “disetujui untuk publikasi”. Batasi status operasional antrean global kepada pihak yang tepat; pengguna scope kecil cukup mendapat status datanya.

### F10 — P1: retry dan kepemilikan idempotency

**Bukti:** `SubmissionWriter.php:90` assertOpen sebelum membaca receipt; `hash():471` tidak memuat konfigurasi atau lookup identitas; kunci dicari secara global. Konteks lookup/prepare juga dievaluasi sebelum receipt.

**Dampak:** retry setelah tutup/expiry konteks bisa ditolak walaupun commit awal sukses. Penggunaan kunci sama pada konteks lain dapat konflik atau mengembalikan receipt yang tidak tepat bila payload kanonis cocok. Ini bukan bukti pencurian identitas yang sudah terjadi.

**Perbaikan:** receipt hanya dapat diakses konteks pemilik yang sah, fingerprint mengikat konfigurasi+identitas internal aman+versi+layanan+payload. Retry sah mengembalikan hasil lama, sedangkan pengiriman baru tetap melalui gate waktu/cooldown.

### F11 — P2: bottleneck worker dan rebuild besar

**Bukti:** worker mengunci satu cursor global dan menahan event bila ada ID lebih kecil pending. Rebuilder memuat seluruh ID, menghapus proyeksi aktif, dan replay di satu transaksi besar.

**Dampak:** menambah worker tidak otomatis menambah throughput; error satu event menahan barisan. Rebuild besar menyebabkan lock panjang dan tekanan memori/undo log.

**Perbaikan:** ukur dahulu; proyeksi generasi baru, replay bertahap/checkpoint, rekonsiliasi, lalu pergantian pointer atomik. Bila dipartisi, jaga urutan per submission dan contiguous watermark; jangan menggunakan max(id) sebagai bukti semua event sebelumnya selesai.

### F12 — P2: pemanggilan akses berulang dan traversal wilayah N+1

**Bukti:** `EffectiveAccess::activeAssignments()` query ulang per pemanggilan; `Territory::selfAndDescendantIds()` query rekursif per node.

**Dampak:** biaya query membesar bahkan sebelum membaca respons survei.

**Perbaikan:** memoization dalam satu request dan pembacaan hierarki terbatasi/CTE sesuai hasil EXPLAIN. Cache lintas request wajib memiliki invalidasi saat izin/wilayah berubah; jangan meminjam scope izin dari penugasan lain.

### F13 — P2: alasan/komentar tanpa pagination

**Bukti:** `ReportController::reasons():54` get tanpa limit; komentar submission digabung ke setiap jawaban.

**Dampak:** komentar dapat tampil 14 kali dan respons endpoint membesar. Komentar bebas juga bisa berisi identitas yang diketik responden.

**Perbaikan:** pisahkan komentar per pengiriman dari alasan per jawaban; paginasi server dan filter sama dengan laporan; escape teks; izin responses.view tetap terpisah dari reports.view. Jangan tampilkan komentar bebas pada grafik/publik.

### F14 — P2: validasi tanggal laporan belum tegas

**Bukti:** `ReportController::show()` meneruskan string dari/sampai; `ReportComposer::bounds()` Carbon::parse tanpa validasi format/order/rentang.

**Dampak:** tanggal rusak dapat memicu error, periode terbalik membingungkan, rentang tak terbatas membebani query. whereDate pada business_date juga perlu diperiksa query plan-nya.

**Perbaikan:** request validator tanggal Y-m-d, dari≤sampai, cakupan dan batas rentang sinkron; tanggal WIB menjadi batas UTC eksklusif untuk submission. Kolom DATE dibandingkan langsung bila sesuai indeks.

### F15 — P2: navigasi internal masih memiliki reload nyata

**Bukti:** `resources/js/pages/access/Report.vue:67` dst memakai anchor biasa pada tab; `LiveSurvey.vue:664` window.location.assign('/') setelah sukses. AccessLayout sudah memakai Inertia Link dan app.ts sudah mengaktifkan progress dasar.

**Perbaikan:** perbaiki navigasi internal yang relevan dengan Link/router, tambah loading screen yang terikat lifecycle request. Jangan mengganti semua anchor: download, tautan eksternal dan QR tab baru memang berbeda. Menu expand/collapse lokal tidak memerlukan loading palsu. Laravel/Inertia sudah fondasi SPA; tidak perlu Vue Router kedua.

### F16 — P1/P2: kontrol akses/operasional belum lengkap

- Route self-delete di `Settings/ProfileController::destroy()` langsung menghapus user, tanpa layanan penjaga Super Admin terakhir. Keberhasilan penghapusan pada akun tertentu bergantung FK; jangan mengandalkan FK sebagai aturan bisnis. Tutup jalur bypass secara konsisten dan uji semua jalur penghapusan/nonaktif/cabut akses.
- Route publik lookup/submit belum memiliki throttle khusus (routes/public.php); domisili justru sudah memilikinya. Tambahkan pembatas berlapis tanpa menyimpan NIK mentah di key/log dan tanpa menghalangi semua warga satu jaringan secara berlebihan.
- RoleCatalog belum memberi standards.publish kepada role mana pun; Super Admin juga belum reports.export. Ini batas izin/kebijakan, bukan alasan memberi semua izin. D-014 masih terbuka. Dashboard grafik tidak boleh membuat Admin Desa/Reviewer mendapat reports.view secara terselubung.
- Panel operasional belum menyediakan tombol Keluar menurut panduan saat ini; tambahkan POST logout.
- Panduan lokal memuat password bersama. Hapus nilai credential dari dokumentasi aktif, sediakan melalui kanal aman dan rencanakan reset individual sebelum rilis. Jangan menyalin nilai tersebut ke prompt/fixture.

### F17 — P2: exception pada simulasi crash salah namespace

`AggregationWorker.php` memakai `new RuntimeException` pada chaos crash tanpa import RuntimeException. Jalur ini akan mencari kelas dalam namespace Reporting. Tambahkan import atau nama penuh dan pastikan tes menguji jenis kegagalan yang dimaksud, bukan hanya menangkap Throwable apa pun.

### F18 — P2: dokumentasi dan panduan uji saling bertentangan

Aturan survey masih meminta review/publish konfigurasi dan manual hanya not_found; backend menyatakan provider belum boleh HTTP. Metodologi awal masih menunda semua indeks dan mengizinkan draft, sedangkan D-033/034 sudah mengubahnya. Panduan uji masih memakai akun yang dihapus, menyebut instrumen draf pada detail, dan menampilkan angka nol pada dasbor namun dua pada laporan. Arsitektur menyebut outbox setelah commit, sementara kode benar membuat outbox dalam transaksi dan dispatch setelah commit.

**Perbaikan:** dokumen aktif merujuk keputusan terbaru per topik; riwayat keputusan tidak dihapus. Bedakan status instrumen di aplikasi dari verifikasi sumber. Changelog wajib juga mencatat audit tanpa perubahan aplikasi sebagai dokumentasi sesuai instruksi pengguna, menggantikan aturan audit lama yang melarangnya.

### F19 — P2: data demografi historis belum lengkap untuk grafik tambahan

Submission sudah menyimpan sex/age/education/occupation snapshot. Domisili dan sumber profil per submission belum tampak pada field yang disimpan, walaupun spesifikasi menyebut domisili snapshot.

**Perbaikan:** grafik pendidikan/usia dapat memakai snapshot yang ada; grafik domisili/sumber profil jangan dibangun dari profil terkini yang berubah. Tambahkan snapshot minimum ke pengiriman baru dan tandai sejarah tidak tersedia; jangan backfill seolah kondisi lama diketahui.

## Bagian yang sudah membaik sejak analisis lama

- Watcher NIK kini membersihkan profil, komentar, jawaban dan menaikkan generation; lookup lama diabaikan. Tetap perlu regresi A→B→A serta request submit yang terlambat.
- Profil wilayah, usia/telepon, countdown, QR dan modal sukses sudah dikerjakan.
- CRUD konfigurasi dan pengaturan akun/master sudah jauh lebih lengkap. Jangan mengulang instalasi, mockup 3A–3D, atau membuat workflow review konfigurasi lagi.
- SPAK kini masuk laporan konfigurasi SPKP; masalah baru adalah konsistensi paket versi dan kelengkapan jawaban, bukan semata “IPAK selalu kosong”.
- Standar, sanitasi teks, outbox transactional, receipt proyeksi, dan scope permission merupakan fondasi yang patut dipertahankan.

## Rencana pengganti

**7A** sinkronisasi aturan + pengamanan tes → **7B** integritas survei/versi/arsip → **7C** laporan/snapshot/ekspor → **7D** SPA/loading → **7E** kontrak grafik + mockup → **7F** dashboard/laporan terintegrasi → **8A** performa/recovery → **8B** UAT semua peran → **9** kesiapan rilis.

Setiap tahap meliputi audit, perbaikan, retest, dokumentasi audit, CHANGELOG dan progress. Nomor 7 dst yang lama digantikan oleh urutan ini; tahap 0–6 tidak dijalankan ulang. Prompt lengkap ada pada berkas 02, desain dan definisi angka pada berkas 03, panduan uji web pada berkas 04.

## Rekomendasi visual dan teknologi grafik

Gunakan kartu putih, ruang yang cukup, judul navy dan aksen biru/emerald dari gambar. Pertahankan komponen tabel/form serta identitas aplikasi yang sudah ada. Jangan menyalin skala bintang 5, angka contoh, atau donut yang disebut tingkat partisipasi tanpa denominator.

Rekomendasi: Apache ECharts dengan vue-echarts; implementasi mengunci versi yang kompatibel setelah memeriksa lockfile. Repositori resmi wrapper menyediakan integrasi Vue dan impor komponen seperlunya; Apache juga menyediakan pola impor modular agar tidak membawa seluruh grafik dalam bundle. Ini rekomendasi, belum paket yang terpasang. [Vue ECharts](https://github.com/ecomfe/vue-echarts), [impor modular ECharts](https://echarts.apache.org/handbook/en/basics/import/).

Tidak ada klaim performa “pasti cepat”. Sasaran benchmark pada prompt adalah kriteria penerimaan yang harus dibuktikan pada mesin dan data uji yang dicatat.
