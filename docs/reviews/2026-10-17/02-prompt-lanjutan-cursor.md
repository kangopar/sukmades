# Prompt lanjutan Cursor — SUKMADES, 17 Oktober 2026

## Cara memakai

Paket ini menggantikan **rencana lanjutan yang belum dijalankan**, bukan membatalkan perubahan pengguna yang sudah selesai. Jangan mengulang tahap 0–7. Tahap 8B dilanjutkan sebagai UAT baru pada 10A. Tahap 9 kesiapan rilis lama dipindah ke tahap 11 sesudah pekerjaan baru.

1. Salin keempat berkas paket ke `C:\laragon\www\2026\sukmades\docs\reviews\2026-10-17\` dengan nama berkas tetap.
2. Buka folder proyek tersebut di Cursor. Dalam konteks percakapan sertakan `01-analisis-sukmades.md`, `03-spesifikasi-modul-dan-rbac.md` dan `04-panduan-uat-web.md`. Bisa juga minta Agent membaca keempat berkas pada folder itu secara langsung; jangan menganggap lampiran chat sebelumnya otomatis terbawa ke chat baru.
3. Jalankan **9A saja** terlebih dahulu. Setelah laporan implementasi dan audit selesai, jalankan 9B.1, kemudian 9B.2 dan seterusnya.
4. Teks dalam setiap blok di bawah adalah prompt yang disalin. Jangan kirim semua tahap sekaligus.
5. Bila ada pekerjaan sudah selesai di antara review dan eksekusi, verifikasi pada kode dan tes, lalu kerjakan gap saja. Jangan overwrite perubahan lokal.

Urutan: **9A → 9B.1 → 9B.2 → 9C → 9D → 9E.1 → 9E.2 → 9F → 9G → 9H → 10A → 10B → 11**.

## Tahap 9A — aturan aktif, keputusan terbaru, dan RBAC

```text
Kerjakan hanya tahap 9A SUKMADES. Baca aturan proyek sebelum melakukan tindakan.

Baca .cursor/rules/sukmades-core.mdc, aturan backend/frontend/survey/audit yang relevan, AGENTS.md jika ada, docs/progress.md, decisions.md, decision-matrix.md, access-control.md, testing-safety.md, serta semua berkas paket docs/reviews/2026-10-17/. Periksa kode dan perubahan lokal. Nyatakan berkas yang benar-benar terbaca. Jika paket belum tersedia, nyatakan berkas yang hilang dan jangan mengarang isinya.

Tujuan: menetapkan baseline terbaru dan menerapkan permintaan pemilik bahwa Super Admin mempunyai seluruh akses fitur tanpa pembatasan role lama. Perubahan ini sudah diminta pemilik; jangan meminta konfirmasi ulang karena D-014 atau matriks lama belum memberi izin.

1. Mutakhirkan aturan core alwaysApply agar SEBELUM SETIAP PERINTAH, termasuk audit, perbaikan kecil, dan chat baru, Agent membaca ulang core, aturan terkait, progress, keputusan aktif, serta bagian dokumen yang relevan. Aturan menyebut paket 17 Oktober sebagai rencana aktif. Ingatan percakapan tidak menggantikan pembacaan. Jangan menghapus riwayat paket lama.
2. Buat keputusan baru dengan ID berikutnya yang tersedia, jangan menimpa ID. Catat kewenangan Super Admin seluruh wilayah: CRUD yang sah, review, publish, pause/resume, snapshot, ekspor semua format, identitas, instrumen, feedback, FAQ, statistik dan audit. Nyatakan butir D-014/pembatasan lama yang digantikan. D-011/D-033/D-034/D-035/D-036 dan status sumber D-012 dipertahankan.
3. Implementasikan matriks default pada dokumen 03. Gunakan EffectiveAccess, RoleCatalog, penugasan wilayah dan policy existing secara konsisten. Jangan hanya memasang Gate::before atau menyembunyikan tombol. Izin role non-Super Admin harus diperoleh pada penugasan yang sama dengan scope yang sedang diakses.
4. Perbaiki potensi perluasan scope BoardAudience untuk akun Admin Desa A + Reviewer B. Berikan izin laporan unit secara eksplisit sesuai matriks baru, bukan bypass lewat dashboard.view. Semua filter, endpoint grafik, detail, PDF, Excel, CSV, job dan download memakai izin yang sama dengan UI.
5. Super Admin aktif menerima seluruh permission terdaftar; permission baru harus ikut mekanisme yang sama. Akun nonaktif tetap ditolak. Self-approval hanya Super Admin melalui override beralasan dan diaudit. Non-Super Admin tetap mengikuti pemisahan pengaju/penyetuju. Tidak mengizinkan merusak FK, mengedit versi beku, mengubah jawaban historis atau mengedit isi audit.
6. Pisahkan reports.view, reports.export dan izin identitas view/export. Audit pembukaan identitas. Hapus identitas terdekripsi dari bundle cache umum PosterBundle; cache agregat saja, ambil identitas setelah pemeriksaan izin. Pastikan berkas privat dan pencabutan izin memblokir download.
7. Perbaiki akses log territory_id null: klasifikasikan global dan butuhkan izin global. Scope wilayah tidak otomatis memberi semua event tanpa territory.
8. Mutakhirkan decision-matrix dan bagian status terkini dokumen. Tandai temuan lama yang selesai dengan bukti, bukan tetap open. Jangan hapus catatan historis. Ubah status hasil UAT lama menjadi riwayat yang perlu diuji ulang bila perilakunya berubah.

Tambahkan kontrak selesai tahap ke aturan audit: implementasi → pemeriksaan → audit diff/alur/regresi → perbaikan → retest → dokumen audit → CHANGELOG → progress. Setiap pelaksanaan perubahan dan setiap audit mendapat entri changelog tersendiri. Changelog bukan pengganti progress, dan progress bukan pengganti changelog. Tanggal/jam WIB aktual, dampak, migrasi/dependensi, hasil tes nyata, hal belum diuji dan tautan audit wajib dicatat. Audit saja tidak boleh mengaku mengubah aplikasi.

Verifikasi: tes semua permission Super Admin, akun nonaktif, multi-role lintas scope, ID objek wilayah lain, PDF/Excel/CSV tanpa izin, pencabutan izin saat job berjalan, kebersihan cache identitas dan klasifikasi log global. Jalankan tes hanya setelah guard DB uji lolos; jangan reset basis operasional atau memakai API penduduk nyata. Build/typecheck jika UI berubah.

Lakukan audit, perbaiki regresi, retest, tulis docs/audits/<tanggal>-tahap-9a.md, entri CHANGELOG implementasi dan audit, lalu progress. Laporkan bukti, sisa risiko dan berkas berubah. Jangan lanjut 9B otomatis.
```

## Tahap 9B.1 — ketepatan angka seluruh output

```text
Kerjakan hanya tahap 9B.1. Sebelum mulai, baca ulang aturan core dan backend/survey/audit, AGENTS.md jika ada, progress, decisions, survey-methodology, testing-safety dan paket review 17 Oktober. Pastikan 9A sudah diterapkan. Verifikasi temuan N01/N02/N15/N17 pada kode terbaru, jangan mengandalkan analisis sebagai bukti runtime.

Tujuan: dashboard, demografi, laporan dan ekspor memakai definisi perhitungan yang konsisten.

1. Telusuri SubmissionWriter, ChartSeries, ScoreMath, ReportComposer, PosterBundle, backfill, worker dan template ekspor. Hilangkan indeks demografi campuran semua keluarga. Agregat harus menyimpan keluarga, versi, unsur, sum skor dan count jawaban yang mempunyai skor. Null/N/A tidak menambah count skor.
2. Pisahkan statistik distribusi pengiriman/responden dari indeks keluarga. Setiap chart menyebut denominator. Gunakan bobot eksplisit versi untuk indeks, bukan rata-rata rata-rata atau rata-rata 14 jawaban. Tidak menghitung kembali riwayat dengan versi aktif terbaru.
3. Pertahankan D-011: semua submission valid terhitung; unique exact terpisah. Pertahankan D-036: eligibility berdasarkan unique valid sepanjang umur konfigurasi, target positif, independen dari filter tanggal laporan. Invalidasi yang membuat target tak tercapai mengeluarkan konfigurasi secara konsisten.
4. Audit invalidasi cache ketika target, versi kebijakan, atau eligibility berubah tanpa event submission baru. Tambahkan revision key/invalidasi yang diperlukan pada seluruh cache terkait; sertakan scope/izin dan mode data sintetis.
5. Samakan hasil layar, grafik, PDF, CSV dan Excel. Lebar 9/5 tidak menjadi sumber kebenaran untuk instrumen baru. Template Excel 16 kolom tetap adaptor berversi dengan mapping terdokumentasi; jangan menjadikannya 16 pertanyaan baru atau menyebut IPKP sebagai IKM tanpa keterangan pemetaan.
6. Kategori mutu yang belum diverifikasi tetap ditandai. Sentralisasikan metadata kategori/predikat; jangan menyelesaikan D-012 dengan menebak regulasi atau mengubah bobot historis.
7. Jika materialisasi lama perlu dibetulkan, buat dry-run dan backfill bounded, idempotent, resume/checkpoint serta rekonsiliasi. Uji di DB testing terlebih dahulu. Jangan menulis ulang basis operasional dalam tahap analisis atau menghapus dataset sintetis existing.

Tes wajib: SPKP semua 1 dan SPAK semua 4 menghasilkan 25 vs 100, bukan 51,79; jawaban null dikecualikan; bobot tidak seragam; unique lintas hari; pengiriman ulang setelah 168 jam; histori sembilan jawaban; versi campuran yang tak boleh digabung; target 0/belum/tercapai; perubahan target tanpa kiriman baru; pembatalan dan worker retry. Bandingkan output melalui jalur integrasi, bukan unit rumus saja.

Jalankan audit dan retest sesuai aturan 9A. Buat audit tahap-9b1, changelog implementasi serta audit, dan progress. Laporkan kemungkinan data terdampak terpisah dari dampak yang telah dibuktikan. Jangan lanjut tahap lain.
```

## Tahap 9B.2 — performa dashboard, laporan dan ekspor

```text
Kerjakan hanya tahap 9B.2. Baca ulang aturan, progress, keputusan aktif, arsitektur, metodologi, testing-safety, audit 8A dan 2026-10-17-performa-halaman, serta paket review terbaru. Pertahankan hasil matematika 9B.1.

Tujuan: mengatasi dashboard 76–87 detik dan laporan 85–86 detik yang tercatat dalam audit, tanpa menyembunyikannya dengan spinner.

1. Ambil baseline aman HTTP end-to-end, SQL/query plan, query count, memory, bytes, render browser, cache dan queue lag. Bedakan data audit lama dari pengukuran sekarang. Jangan menjalankan benchmark besar pada DB operasional.
2. Pecah render shell halaman dari data grafik/tabel berat dengan fasilitas Inertia versi terpasang. Setiap request bagian tetap memeriksa scope dan izin. Hindari compose tiga keluarga dan scan sama berulang; ambil hanya keluarga/section yang diminta. Respons request lama tidak menimpa filter baru.
3. Desain ringkasan berdasarkan grain yang benar: konfigurasi/keluarga/versi/unsur/periode dan dimensi demografi yang diperlukan. Simpan sum/count, bukan average. Unique lintas periode tidak boleh dijumlahkan. Pertimbangkan monthly summary untuk bulan penuh + daily untuk tepi rentang; ukur dahulu dan hindari kubus semua kombinasi dimensi.
4. Atasi cache stampede: lock 10 detik/tunggu 3 detik lalu compose ulang tidak cocok untuk query puluhan detik. Gunakan single-flight/refresh job dengan lease yang sesuai; respons pending atau stale berlabel bila aman. Stale tidak boleh melewati perubahan izin, eligibility, mode data atau publikasi. Key memasukkan seluruh faktor semantik dan scope. Tidak ada PII di cache bersama.
5. Tabel besar memakai pagination server, urutan stabil dan indeks hasil query plan. Dropdown wilayah berjenjang remote/searchable; tidak mengirim seluruh data ke browser. Lazy-load library/chart yang diperlukan menggunakan ECharts existing.
6. PDF besar/ekspor besar menjadi background job privat dengan status queued/running/completed/failed, cutoff/snapshot konsisten, timeout/retry terukur dan izin diperiksa kembali. Batch/keyset pemrosesan, jangan get seluruh jawaban atau membangun array jutaan baris. Pertahankan perbaikan canvas PDF dan periksa font/wrap/header/footer.
7. Review tuning MySQL/worker/webserver berdasarkan lingkungan; jangan menyamakan benchmark artisan serve dengan produksi. Dokumentasikan usulan konfigurasi, jangan mengubah layanan produksi otomatis.

Target awal untuk diuji: shell p95 <=1,5 detik; endpoint grafik cached <=2 detik; query bounded uncached <=5 detik; pekerjaan lebih berat menjadi job. Uji cold/warm dan concurrent secukupnya pada dataset terisolasi. Jika target belum tercapai, laporkan bottleneck dan status belum memenuhi, bukan selesai karena cache hit cepat.

Audit memastikan angka sebelum/sesudah identik, scope tidak bocor, job retry tidak menggandakan hasil dan memory bounded. Catat benchmark lengkap, query plan utama, audit tahap-9b2, changelog implementasi/audit dan progress. Jangan lanjut otomatis.
```

## Tahap 9C — loading semua halaman dan sidebar

```text
Kerjakan hanya tahap 9C. Baca ulang core/frontend/audit, progress, decisions, arsitektur, spesifikasi 03 serta pageLoading.ts, app bootstrap, Blade root, seluruh layout dan navigasi aktual.

1. Kembangkan loader existing menjadi satu pengelola global untuk halaman publik, admin, auth, profil/settings, error dan demo yang masih tersedia. Tambahkan initial shell loader sampai Vue siap. Jelaskan batas bahwa loader baru bisa terlihat setelah HTML diterima; jangan mempertahankan backend blocking lalu mengklaim first-load selesai.
2. Navigasi internal menggunakan Inertia Link/router. Navigasi halaman memperlihatkan overlay ringan segera; filter/pagination menggunakan indikator lokal; mutasi tombol busy; grafik skeleton. Tidak ada timer durasi minimum buatan. PreserveState bukan satu-satunya penentu partial request. Bedakan mutation sebelum klasifikasi partial bila diperlukan.
3. Tangani start/finish/error/exception/cancel/redirect, request bersamaan, offline dan retry. Request lama tidak mengakhiri loader kunjungan baru. Prefetch tidak memunculkan overlay. Boot gagal tidak menutup halaman selamanya; siapkan fallback/error yang dapat dibaca. Beri aria-busy dan reduced motion.
4. Buat grup sidebar bernama persis Survey dengan anak Instrumen dan Konfigurasi. Hilangkan duplikat kedua menu dari posisi lama. Hapus teks Lainnya. Susun modul baru sesuai spesifikasi 03; menu yang backend-nya belum ada jangan dipasang sebagai tautan mati.
5. Grup mengikuti permission; kosong disembunyikan. Active route mencakup detail/edit, mobile/collapse tetap bekerja. Membuka submenu tanpa navigasi tidak memerlukan loading palsu. Download menggunakan status persiapan terpisah dan tidak meninggalkan overlay.

Uji kunjungan langsung, antarhalaman, preserveState lintas halaman, filter, pagination, submit validation gagal, cancel, redirect login/logout, back/forward, jaringan lambat dan keyboard/mobile. Periksa Network untuk membedakan Inertia visit dari document reload yang tidak diperlukan. Full reload sah akibat asset-version mismatch tidak perlu dipaksa dihilangkan.

Build/typecheck, audit regresi, retest; audit tahap-9c, changelog implementasi/audit dan progress. Jangan lanjut otomatis.
```

## Tahap 9D — pengelolaan instrumen sampai pertanyaan

```text
Kerjakan hanya tahap 9D. Baca ulang semua aturan relevan, progress, decisions, ERD, metodologi, akses, testing-safety serta spesifikasi 03 bagian instrumen. Periksa model/controller/UI/paket instrumen existing dan hasil 9B.1.

Bangun pengelolaan instrumen lengkap dengan memperluas struktur existing: katalog/keluarga, versi, unsur, pertanyaan, pilihan/emote, urutan, bobot, arah skor, kebijakan N/A, kewajiban alasan, sumber dan status verifikasi. Gunakan permission domain instrumen dari 9A, bukan integrations.manage sebagai hak editor.

Sediakan daftar dengan search/filter/pagination 15/50/100, detail hierarkis, tambah/edit draft, reorder, clone versi, comparison, preview survei, review/perlu revisi, aktivasi dan arsip. Gunakan komponen searchable select/richtext/validation existing. Validasi server semua relasi, opsi, urutan, bobot, skala dan kelengkapan. Emote mempunyai label yang dapat dibaca.

Transaksi dan lock diperlukan untuk edit pertanyaan/opsi serta pergantian versi aktif. Cek ulang frozen di dalam transaksi. Hanya satu release aktif per slot; constraint menjadi pelindung concurrency. Instrumen yang sudah digunakan tidak diedit atau dihapus permanen: buat revisi. Konfigurasi lama tetap menunjuk paket lama, konfigurasi baru memilih release aktif sesuai keputusan existing.

Status disetujui pemilik tidak otomatis memverifikasi sumber regulator. Jangan membuat pertanyaan resmi baru dari tebakan. Jika mendukung beberapa pertanyaan per unsur, perlukan kebijakan scoring berversi yang disepakati; jangan mengaktifkan struktur yang mesin hitung belum dukung. Template Excel tetap adaptor metadata yang diuji, bukan pembatas jumlah pertanyaan katalog.

Tes CRUD draft, opsi gagal di tengah rollback utuh, edit/aktivasi paralel, clone beku, dua aktivasi bersamaan, preview alasan rendah/N/A, izin reviewer vs admin, arsip referensi historis dan skor laporan sebelum/sesudah versi baru. Tambahkan scenario UAT web.

Audit dan retest, perbarui ERD/metodologi/akses bila berubah, audit tahap-9d, changelog implementasi/audit dan progress. Jangan lanjut otomatis.
```

## Tahap 9E.1 — kritik/saran dan alasan nilai rendah

```text
Kerjakan hanya tahap 9E.1. Baca ulang aturan, progress, keputusan, ERD, akses, metodologi dan spesifikasi 03 bagian feedback. Periksa source comment/reason existing dan hindari menduplikasi jawaban survei.

Buat dua menu operasional: Kritik dan Saran, serta Alasan Nilai Rendah. Gunakan case yang mereferensikan submission/answer asli, wilayah layanan, konfigurasi, keluarga, versi dan pertanyaan. Original text immutable; hanya metadata penanganan yang dapat diubah. Jawaban normal tanpa alasan bukan case alasan rendah.

Case tersedia meskipun konfigurasi belum mencapai target D-036. Scope selalu berdasarkan unit layanan, bukan domisili responden. Teks di-escape/sanitized dan identitas tersensor kecuali permission khusus. Pengarsipan/penutupan case tidak mengubah status submission atau nilai indeks. Sumber yang dibatalkan diberi tanda, bukan dihapus diam-diam.

Sediakan list/search/filter status/kategori/prioritas/wilayah/periode/pertanyaan, pagination, detail sumber, triase, penugasan dan tautan tindak lanjut. PIC harus berada di scope yang sah. Bulk action dibatasi jumlah item, diverifikasi semua sebelum perubahan, dan hasilnya jelas. Tambahkan chart jumlah/status/kategori tanpa identitas.

Ingest setelah submission tersimpan melalui mekanisme event/outbox yang aman dan idempotent. Constraint memastikan satu case per sumber dan jenis. Sediakan backfill dry-run, batch/checkpoint untuk histori; uji di DB testing dahulu dan jangan menjalankan backfill operasional massal otomatis. Retry tidak menggandakan case.

Uji komentar kosong/berisi, banyak alasan pada satu submission, retry/backfill ulang, XSS, referensi lintas wilayah, konfigurasi belum tercapai, source dibatalkan dan perlindungan teks asli. Audit, retest, ERD, audit tahap-9e1, changelog implementasi/audit dan progress. Jangan lanjut otomatis.
```

## Tahap 9E.2 — tindak lanjut yang berfungsi

```text
Kerjakan hanya tahap 9E.2. Baca ulang aturan dan dokumen aktif, khususnya akses, ERD, spesifikasi 03 dan hasil 9E.1. Perluas FollowUp existing, jangan membuat modul paralel.

Implementasikan detail tugas, relasi satu/banyak case, PIC, tenggat WIB, prioritas, status terbuka/ditugaskan/diproses/menunggu verifikasi/selesai/dibuka kembali, catatan progres, bukti, verifikator dan alasan pembukaan ulang. Migrasikan status lama secara eksplisit tanpa kehilangan histori.

Super Admin dapat semua operasi. Admin Kecamatan koordinasi scope, Admin Desa menangani tugas unit, Reviewer memverifikasi yang ditugaskan, Pimpinan/Auditor membaca sesuai matriks. Non-Super Admin tidak memverifikasi pekerjaannya sendiri. Override Super Admin dicatat dengan alasan.

Bukti disimpan privat dengan validasi jenis/ukuran dan izin unduh. Cegah mass assignment, path traversal dan akses objek unit lain. Tutup/verifikasi/reopen memakai transaksi dan pemeriksaan transisi. Bulk close lama tidak boleh melewati bukti/verifikasi yang diwajibkan. Tambahkan optimistic lock atau row lock agar dua perubahan status tidak saling menimpa.

Sediakan list, detail, form, timeline, filter PIC/status/jatuh tempo dan chart tugas selesai/terlambat. Notifikasi internal saja. Menutup tugas tidak menghapus kritik, alasan atau kontribusi skor. Closure case terkait harus mengikuti transisi yang jelas.

Uji alur lengkap dari case sampai selesai/buka kembali, PIC beda scope, dua update paralel, file tidak sah, download tanpa izin, tugas terlambat dan peran baca-saja. Audit, retest, panduan web, audit tahap-9e2, changelog implementasi/audit dan progress. Jangan lanjut otomatis.
```

## Tahap 9F — riwayat akses dan audit operasional

```text
Kerjakan hanya tahap 9F. Baca ulang aturan, keputusan, akses, arsitektur, testing-safety dan spesifikasi 03 bagian audit. Periksa event logger dan menu existing. Jangan mengartikan pengelolaan audit sebagai edit/hapus isi log.

Bedakan riwayat akses (login/logout/denied/identity read/export) dari audit operasional (perubahan record/status/review/publish/jeda/tugas/override). Lengkapi event yang belum dicatat tanpa logging rahasia. Gunakan allowlist before/after; jangan merekam credential, NIK, profil mentah atau token URL. Correlation ID tidak berisi data sensitif.

Tambahkan kolom dan filter aktor/modul/aktivitas/hasil/wilayah/tanggal, pagination server-side, detail aman dan ekspor berizin. Objek terkait hanya dapat dibuka bila actor punya izin. Log global tetap memakai izin global dari 9A. Tidak ada bulk delete atau edit log dari halaman.

Tambahkan indeks sesuai query plan; batasi rentang ekspor dan antrekan yang besar. Dokumentasikan retensi, akses, backup dan pembersihan terkontrol tanpa menjalankan purge operasional sekarang. Audit log tidak boleh memicu loop event audit tanpa akhir.

Tes event sukses/gagal, login gagal tidak mengungkap akun, audit tepat satu kali pada transaksi/retry, field terlarang tak muncul, log wilayah/null/global, ekspor tanpa izin dan pencarian pada dataset besar. Audit, retest, audit tahap-9f, changelog implementasi/audit serta progress. Jangan lanjut otomatis.
```

## Tahap 9G — CMS FAQ dan homepage

```text
Kerjakan hanya tahap 9G. Baca ulang aturan frontend/backend/audit, progress, keputusan, akses, product-spec dan spesifikasi 03. Pertahankan desain publik existing.

Bangun modul FAQ: kategori, pertanyaan, jawaban rich text tersanitasi, urutan, draft/published/archived, preview, publish, arsip, search/filter/pagination. Super Admin dapat mengelola semuanya. Kebijakan sanitasi server menolak script/event handler/URL berbahaya. Role tanpa hak tidak dapat menulis lewat endpoint langsung.

Hubungkan halaman FAQ dan potongan homepage ke database published, bukan faqItems fixture. Cache publik hanya konten aman dan invalidasi saat publikasi/arsip. Jangan memindahkan fixture menjadi data resmi tanpa label/penetapan yang jelas.

Sesuaikan homepage dengan layanan terpublikasi, direktori, survei aktif, FAQ dan tautan relevan. Hasil agregat hanya dari snapshot yang sudah disetujui publikasi, bukan sekadar konfigurasi tercapai. Kritik/saran, alasan rendah, tindak lanjut dan identitas tidak ditampilkan mentah. Siapkan slot ringkasan kunjungan yang baru diaktifkan setelah 9H; jangan menampilkan angka dummy seolah nyata.

Uji draft tidak terbuka, publish/unpublish invalidasi cache, XSS richtext, mobile/keyboard, loading, SEO dasar title/description, link survei aktif/tutup, dan tidak ada PII/shared props berlebih. Audit, retest, audit tahap-9g, changelog implementasi/audit dan progress. Jangan lanjut otomatis.
```

## Tahap 9H — statistik pengunjung website

```text
Kerjakan hanya tahap 9H. Baca ulang aturan, progress, keputusan, akses, arsitektur dan spesifikasi 03 bagian statistik. Buat keputusan metrik/retensi dengan ID berikutnya; jangan menyebut visitor sebagai responden atau orang unik pasti.

Implementasikan pageview publik yang valid, sesi kunjungan, tren harian/bulanan dan halaman populer. Unique browser hanya estimasi bila identifier tersedia. Sesi first-party acak berakhir setelah idle 30 menit; jika cookie tidak tersedia, jangan mengklaim unique akurat. Selaraskan pemberitahuan privasi/persetujuan proyek.

Satu event ID untuk satu kunjungan sukses, mencakup initial load dan navigasi Inertia tanpa hit ganda hydration. Exclude prefetch, asset, API, admin, demo, healthcheck dan bot yang dikenali. Simpan route name/kategori yang diizinkan, bukan URL lengkap. Token survei/query/NIK/biodata/form/IP mentah/fingerprint tidak boleh masuk telemetry.

Endpoint kecil dengan schema allowlist, dedupe, rate limit dan origin check. Kegagalan analytics tidak boleh memblokir halaman/survei. Gunakan worker/agregat idempotent, retention configurable dengan usulan raw 30 hari/agregat 13 bulan. Jangan memasang layanan eksternal tanpa kebutuhan.

Dashboard pengunjung memuat kartu metrik, line trend, bar halaman populer, tabel dan filter. Statistik scope wilayah hanya dari halaman milik wilayah tersebut; traffic homepage global tidak disalin ke setiap desa. Super Admin seluruh statistik, role lain sesuai matriks. Homepage hanya ringkasan aman bila diaktifkan, tanpa angka palsu ketika belum ada data.

Uji initial/navigation/back-forward sesuai definisi, retry event, prefetch, cookie ditolak, analytics gagal, token URL dan payload PII tidak tercatat, izin lintas unit serta agregat cocok event fixture. Audit, retest, docs privasi/ERD/arsitektur, audit tahap-9h, changelog implementasi/audit dan progress. Jangan lanjut otomatis.
```

## Tahap 10A — UAT semua peran dan menu

```text
Kerjakan hanya tahap 10A. Baca ulang aturan, progress, keputusan, akses, testing-safety dan docs/reviews/2026-10-17/04-panduan-uat-web.md. Ini melanjutkan gap 8B dan menguji keadaan terbaru, bukan menyalin hasil UAT lama.

Inventaris semua route/menu/aksi aktual dan buat matriks role × menu × operasi. Siapkan akun fiktif enam role, kelurahan, dua kecamatan dan multi-role lintas scope pada DB terisolasi yang guard-nya sudah lolos. Jangan tulis credential dalam dokumen.

Jalankan pengujian browser pada semua menu setiap role berdasarkan panduan: bukan hanya GET 200, melainkan simpan, edit, validasi gagal, review, publish, pause/resume, upload/download, filter, bulk action, grafik, loader, feedback sampai verifikasi, FAQ dan analytics. Uji URL/request langsung untuk akses terlarang dan izin dicabut setelah ekspor dibuat.

Jalankan regresi survei, cooldown tepat 168 jam melalui clock fixture UAT, idempotency, skor keluarga/null/bobot, D-036, kasus belum tercapai yang tetap muncul di feedback, snapshot/ekspor, scope multi-role dan cache identitas. API kependudukan memakai fake.

Perbaiki bug yang ditemukan lalu ulangi kasus terdampak. Jika kemampuan browser tidak tersedia, tulis manual steps dan NOT RUN; jangan mengganti bukti web dengan klaim PHPUnit setara UAT.

Hasil utama: docs/pengujian-website.md menjadi panduan langkah demi langkah sekaligus matriks hasil aktual seluruh role/menu. Sertakan build, role/scope, expected/actual, bukti tersensor, PASS/FAIL/BLOCKED/NOT RUN dan retest. Audit tahap-10a, changelog implementasi bila ada fix, entri audit tersendiri, progress. Jangan lanjut otomatis.
```

## Tahap 10B — kapasitas dan pemulihan

```text
Kerjakan hanya tahap 10B. Baca ulang aturan, testing-safety, setup, arsitektur, audit 8A/9B.2 dan keputusan. Semua load test/rebuild/restore dilakukan pada lingkungan uji khusus, bukan basis operasional.

1. Verifikasi disk/memory dan hak DB. Gunakan dataset sintetis bertahap 100 ribu hingga 1 juta submission/sekitar 14 juta jawaban jika kapasitas cukup. Tunjukkan parameter/hardware; jangan mengulang seed jika dataset sah sudah tersedia.
2. Ukur cold/warm HTTP p50/p95 untuk seluruh hierarchy, filter berjenjang, dashboard/chart, tabel, audit, case, statistik serta PDF/Excel/CSV. Ukur concurrency 20 pembaca dan 5 submit/detik, antrian, memory, error rate dan cache stampede. Laporkan angka aktual, bukan perkiraan.
3. Uji retry/double-delivery/out-of-order, crash setelah commit, checkpoint backfill, rebuild generasi, perpindahan pointer dan rekonsiliasi. Pastikan 300 ribu dataset sintetis existing tidak dihapus/diperlakukan sebagai data warga. Mode provenance diuji.
4. Lakukan backup/restore drill ke database uji baru yang ditentukan dan terisolasi. Buktikan aplikasi dapat membaca hasil restore serta count/checksum/agregat cocok. Ukur RPO/RTO aktual; jangan mengaku disaster recovery selesai hanya karena file backup ada.
5. Uji ekspor besar tanpa get seluruh data, izin dicabut dan retry job, seluruh baris/halaman/font PDF terbaca. Perbaiki bottleneck yang terbukti dan retest terkait.

Jika resource/tool tidak cukup, catat NOT RUN beserta kebutuhan konkret dan jangan menandai tahap lulus penuh. Dokumentasikan benchmark, recovery runbook, audit tahap-10b, changelog implementasi/audit dan progress. Jangan lanjut otomatis.
```

## Tahap 11 — kesiapan rilis

```text
Kerjakan hanya tahap 11. Baca ulang aturan, progress, keputusan, seluruh audit tahap baru, setup, metodologi, testing-safety, hasil UAT dan recovery. Tahap ini menyiapkan rilis yang dapat ditinjau, bukan otomatis deploy ke server produksi.

1. Susun daftar perubahan final, migrasi aman, dry-run/backfill, dependensi, konfigurasi environment tanpa rahasia, scheduler/worker/cache/storage privat dan monitoring. Gunakan versi terkunci proyek; tidak upgrade stack tanpa kebutuhan.
2. Pastikan P1 hasil salah/akses bocor/kehilangan data tertutup dengan bukti. Tunjukkan hasil 10A/10B, apa yang belum diuji dan keputusan metodologi yang masih terbuka. Tidak menyatakan kategori mutu terverifikasi bila sumber belum lengkap.
3. Buat runbook deploy bertahap, backup, smoke test, rollback aplikasi yang kompatibel dengan skema, recovery dan rencana pemisahan dataset sintetis. Jangan memakai rollback destruktif atau menghapus data lokal existing.
4. Verifikasi integrasi penduduk melalui status kontrak/konfigurasi dan tes fake. Jika akses provider masih ditolak, tulis sebagai dependensi eksternal; jangan memanggil API nyata memakai NIK warga untuk pembuktian otomatis.
5. Rapikan progress, decision-matrix, arsitektur, ERD, access-control, panduan uji dan CHANGELOG. Audit riwayat tetap disimpan, status aktif jelas, tidak ada klaim test/benchmark palsu.

Output: catatan kesiapan rilis dengan GO/NO-GO beralasan, release checklist, runbook dan risiko tersisa. Audit tahap-11 serta entri changelog audit/dokumentasi terpisah dari progress. Jangan deploy, purge, restore atau mengubah layanan produksi tanpa instruksi deploy tersendiri.
```

## Prompt audit ulang setelah instruksi tambahan

Gunakan untuk revisi kecil di luar tahapan di atas. Setiap tahap utama sendiri sudah mencakup audit; tidak perlu mengulang semua tes tanpa alasan.

```text
Audit perubahan terakhir SUKMADES. Sebelum mulai baca ulang aturan core/audit dan aturan domain terkait, progress, keputusan aktif serta dokumentasi yang tersentuh. Periksa diff/daftar perubahan aktual dan jangan membatalkan perubahan pengguna.

Telusuri happy path, kondisi gagal, izin/scope server, transaksi/idempotency, rumus dan denominator jika terkait, loading/error/empty, cache, performa dan PII sesuai risiko perubahan. Bedakan bug yang terbukti, dugaan yang memerlukan reproduksi dan saran. Jalankan tes yang bermakna hanya dengan guard DB uji; tidak memakai API nyata.

Perbaiki bug yang diperkenalkan perubahan tersebut, retest, tulis bukti audit dengan file/lokasi/pemicu/expected/actual/perbaikan/hasil. Temuan lebih luas di luar perubahan dicatat untuk tahap terkait. Jangan mengaku bebas bug.

Tambahkan entri CHANGELOG khusus audit dengan waktu WIB aktual, cakupan, hasil, tes NOT RUN dan tautan audit; jika ada fix, tambahkan entri perubahan/fix yang jelas. Perbarui progress secara terpisah. Laporan akhir menyebut apa yang berubah, diuji, belum diuji, serta risiko tersisa. Jangan otomatis masuk tahap selanjutnya.
```
