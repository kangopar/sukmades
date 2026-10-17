# Spesifikasi modul dan RBAC — paket 17 Oktober 2026

Dokumen ini adalah rancangan implementasi untuk permintaan terbaru, bukan klaim fitur sudah selesai. Cocokkan nama route/model/permission dengan kode; gunakan struktur existing bila setara. Instruksi pengguna terbaru mendahului pembatasan dokumen lama.

## 1. Hak akses

Super Admin aktif memperoleh seluruh operasi yang tersedia, seluruh wilayah, seluruh laporan dan unduhan, pembukaan identitas, review, penerbitan, jeda/lanjut, semua modul baru dan pengaturan. Penolakan karena belum diberikan permission lama harus dihapus. Tidak cukup menampilkan tombol atau menambahkan `Gate::before` bila controller memakai EffectiveAccess dan query scope sendiri.

Tetap tolak akun nonaktif, sesi tidak sah, input tidak valid dan perubahan yang merusak riwayat. Tidak menyediakan fitur mengubah jawaban historis atau mengedit log. Super Admin tetap dapat membuat revisi instrumen beku, bukan mengganti arti jawaban lama. Self-approval Super Admin boleh melalui override eksplisit dengan alasan dan audit; pembatasan pemisahan pengaju/penyetuju tetap berlaku bagi role lain. Lindungi keberadaan minimal satu Super Admin aktif agar sistem tidak terkunci.

Matriks bawaan berikut memperjelas penyesuaian role lain. `Scope` berarti wilayah penugasan yang memberi permission tersebut, bukan gabungan seluruh wilayah dari role lain.

| Modul | Super Admin | Admin Kecamatan | Admin Desa/Kelurahan | Reviewer | Pimpinan | Auditor |
|---|---|---|---|---|---|---|
| Dashboard dan laporan | Semua | Baca scope | Baca scope unit | Ringkasan pekerjaan review | Baca scope | Baca scope |
| Ekspor agregat | Semua | Scope | Scope unit | Tidak | Scope | Scope untuk audit, tercatat |
| Identitas dan ekspor identitas | Semua, diaudit | Tidak bawaan | Tidak bawaan | Tidak | Tidak | Tidak bawaan |
| Pengguna, role, master global, integrasi | Semua | Tidak | Tidak | Tidak | Tidak | Tidak |
| Layanan/standar | Semua | Baca scope | Kelola/ajukan scope | Review scope | Baca scope | Baca scope |
| Instrumen global | Semua | Baca versi tersedia | Baca versi tersedia | Baca/review yang ditugaskan | Baca | Baca |
| Buat versi/unsur/pertanyaan instrumen | Semua | Tidak | Tidak | Komentar review, bukan edit isi | Tidak | Tidak |
| Aktivasi instrumen/publikasi hasil/standar | Semua | Tidak bawaan | Tidak bawaan | Persetujuan review, bukan terbit | Tidak bawaan | Tidak |
| Konfigurasi | Semua | Baca scope | Buat scope, pertahankan batas edit existing | Baca/review scope | Baca scope | Baca scope |
| Jeda/lanjut survei | Semua | Tidak bawaan | Tidak bawaan | Tidak | Tidak | Tidak |
| Kritik/saran dan alasan rendah | Semua | Triase/penugasan scope | Baca/tangani scope | Baca terkait tugas verifikasi | Ringkasan scope | Baca tersensor scope |
| Tindak lanjut | Semua | Koordinasi scope | Kerjakan scope | Verifikasi tugas yang diberikan | Baca scope | Baca scope |
| FAQ global | Semua | Baca publik | Baca publik | Baca publik | Baca publik | Baca publik |
| Statistik pengunjung | Semua | Statistik halaman unit scope | Statistik halaman unit scope | Tidak | Agregat scope | Agregat scope |
| Riwayat akses/audit operasional | Semua termasuk global | Tidak bawaan | Tidak bawaan | Tidak bawaan | Tidak bawaan | Scope, global hanya izin terpisah |

Matriks adalah default implementasi baru; perubahan izin bawaan Auditor untuk ekspor dan Admin Desa untuk laporan harus dicatat, diuji dan tidak diterapkan sebagai bypass dashboard. Penugasan reviewer instrumen global membawa hak review katalog yang eksplisit, bukan menyimpulkan scope global dari akses desa. Delegasi permission identitas tidak otomatis mengikuti role; hanya melalui mekanisme pemberian izin yang tercatat bila kemudian dibutuhkan.

Kelompok permission yang disarankan: `instruments.view/create/update/review/activate/archive`, `feedback.view/triage/assign`, `followups.view/create/update/verify/reopen`, `faqs.view/manage/publish`, `analytics.view`, `access_audits.view/export`, `operational_audits.view/export`, `audits.global.view`. Pakai nama existing untuk permission yang sudah setara. Izin identitas view/export dan laporan view/export/publish tetap terpisah.

## 2. Struktur sidebar

- Dasbor.
- Jenis Layanan: Kategori, Layanan, Standar.
- **Survey: Instrumen, Konfigurasi.**
- Laporan.
- Pengaduan dan Tindak Lanjut: Kritik dan Saran, Alasan Nilai Rendah, Tindak Lanjut.
- Konten Publik: FAQ.
- Statistik Pengunjung.
- Manajemen Pengguna: Pengguna, Peran dan Izin.
- Masterdata: menu existing yang berizin.
- Audit: Riwayat Akses, Audit Operasional.

Hapus teks `Lainnya`, bukan fitur di bawahnya. Grup tanpa anak berizin tidak tampil. Tombol membuka submenu tanpa navigasi tidak perlu memicu request atau loading palsu. Pertahankan ikon, collapse mobile, active state untuk halaman detail/edit, dan komponen desain existing.

## 3. Loading dan SPA

Satu pengelola global mencakup publik, admin, autentikasi, pengaturan profil, error page dan demo jika masih tersedia. First load menggunakan shell loader pada HTML sampai Vue siap; tidak mungkin menggambar loader sebelum HTML pertama diterima. Jika backend masih menghitung dashboard puluhan detik sebelum mengirim HTML, benahi shell/deferred data terlebih dahulu.

Navigasi Inertia menggunakan Link/router; jangan mengganti seluruh navigasi dengan fetch atau Vue Router baru. Overlay ringan segera menunjukkan navigasi halaman; tidak memaksakan durasi minimum. Pada request cepat boleh sangat singkat. Filter/pagination memakai indikator lokal, mutasi memakai tombol busy, grafik memakai skeleton. PreserveState sendiri bukan bukti sebuah request adalah partial.

Finish/error/exception/cancel/redirect wajib membersihkan state; request lama tidak boleh mematikan loader request baru. Prefetch tidak memicu overlay. Back/forward bekerja; logout dan halaman identitas tetap menjaga kebijakan history/no-store. Pengunduhan bukan navigasi HTML; tampilkan status persiapan tersendiri. Sediakan pesan kegagalan, retry yang aman dan aksesibilitas `aria-busy`, reduced motion, serta fallback bila boot gagal.

## 4. Instrumen lengkap

Gunakan model instrumen, versi, unsur, pertanyaan dan pilihan yang sudah ada. Tambahan data minimum: kode/nama keluarga, versi, sumber/metode verifikasi, status, release slot, urutan, bobot unsur, arah skor, kebijakan null/tidak relevan, label dan icon key opsi, skor normalisasi, batas alasan serta catatan review.

Alur: draft -> review -> disetujui -> aktif -> diarsipkan; ditolak/perlu revisi kembali ke draft. Status verifikasi sumber terpisah dari status lifecycle. Aktif untuk konfigurasi baru tidak mengubah paket konfigurasi lama. Arsip tidak memutus FK jawaban. Revisi dibuat dengan clone dan relasi asal.

Fitur: daftar/search/filter/pagination, detail hierarkis, CRUD draft, urutkan unsur/pertanyaan/opsi, pratinjau survei dengan emote dan alasan terendah, validasi kelengkapan, perbandingan versi, review, aktivasi atomik per slot. Penghapusan permanen hanya draft yang tidak direferensikan; versi terpakai diarsipkan.

Bobot, normalisasi, skala dan kategori bersumber versi. Jangan mengubah bobot historis atau menambahkan pertanyaan secara otomatis. Dukung struktur pertanyaan dari metadata. Jika banyak pertanyaan per unsur belum mempunyai kebijakan agregasi yang disepakati, simpan sebagai draft dan blok aktivasi dengan pesan jelas; jangan diam-diam merata-ratakan dengan rumus baru. Template Excel 16 kolom adalah adaptor pemetaan, bukan jumlah pertanyaan wajib.

Transaksi dan lock mencakup edit opsi serta aktivasi; cek ulang frozen setelah lock. Dua aktivasi bersamaan tidak boleh menghasilkan dua versi aktif pada slot yang sama. Semua perubahan diaudit.

## 5. Kritik/saran, alasan rendah, dan tindak lanjut

Teks survei asli tetap immutable pada submission/answer. Buat lapisan case operasional yang mereferensikan sumber, jenis, unit layanan, konfigurasi, pertanyaan/versi, tanggal, kategori, prioritas, PIC dan status. Kritik/saran dan alasan rendah mempunyai menu berbeda dengan komponen bersama. Jangan menganggap kritik sebagai alasan nilai rendah atau sebaliknya.

Case masuk juga ketika konfigurasi belum mencapai target D-036; ambang pelaporan indeks tidak boleh menyembunyikan masalah pelayanan. Tetap ikuti scope wilayah. Pengiriman dibatalkan diberi penanda sumber, tidak menghilangkan jejak tindak lanjut secara diam-diam. Teks ditampilkan escaped/sanitized dan nama/telepon tersensor bagi role tanpa izin.

Ingest idempotent: satu case per komentar submission dan satu case per alasan answer, dijaga constraint. Worker/retry/backfill tidak membuat duplikat. Beberapa case boleh ditautkan ke satu tindak lanjut, dengan relasi sumber tetap jelas.

Status case: baru, ditriase, ditautkan, selesai, diarsipkan. Status tugas: terbuka, ditugaskan, diproses, menunggu verifikasi, selesai, dibuka kembali. Penyelesaian case mengikuti keputusan verifikasi, tidak sekadar tombol bulk close. PIC harus aktif dan mempunyai scope unit yang sesuai.

Tugas memuat judul, uraian, tenggat WIB, PIC, catatan progres, bukti privat, verifikator, hasil dan alasan buka kembali. Lampiran dibatasi jenis/ukuran, nama aman, otorisasi unduh dan pembersihan orphan. Aktivitas sistem masuk audit; notifikasi bawaan hanya di dalam aplikasi, tanpa mengirim email/WhatsApp otomatis.

Chart operasional: case baru/selesai per periode, status tugas, lewat tenggat, kategori masalah. Tidak menjadikan pengarsipan case sebagai pembatalan nilai survei. Peringkat masalah tidak menampilkan identitas publik.

## 6. Riwayat akses dan audit operasional

Riwayat akses: login berhasil/gagal, logout, penolakan akses, pembukaan identitas, permintaan/unduhan ekspor sensitif. Audit operasional: perubahan data dan status, review/aktivasi, penugasan, publish, jeda, pembatalan sah, rebuild dan override Super Admin.

Layar memuat waktu WIB, aktor yang boleh dilihat, jenis aktivitas, modul, objek, wilayah, hasil dan correlation ID. Detail perubahan sebelum/sesudah menggunakan allowlist field; rahasia, NIK lengkap, credential dan biodata mentah tidak dicatat. Log login gagal tidak mengungkap credential atau identitas akun yang tidak ada.

Fitur: search/filter aktor/modul/tanggal/hasil/wilayah, pagination, detail, ekspor aman, tautan objek bila berizin. Tidak ada edit/hapus baris audit biasa. Retensi dikendalikan kebijakan sistem yang terdokumentasi dan diaudit. Event tanpa wilayah diberi kategori global yang eksplisit; bukan otomatis boleh dibaca semua auditor.

## 7. FAQ dan homepage

FAQ memuat kategori, pertanyaan, jawaban rich text tersanitasi, urutan, status draft/published/archived dan timestamp. Super Admin mengelola dan menerbitkan. Halaman FAQ dan potongan FAQ homepage membaca record published; perubahan publikasi menginvalidasi cache. Jangan menyamarkan fixture menjadi konten nyata.

Homepage mempertahankan identitas/desain SUKMADES yang ada, menampilkan direktori, layanan terpublikasi, survei aktif, FAQ terbit, kontak dan ringkasan pengunjung bila tersedia. Hasil survei hanya dari snapshot yang disetujui publikasi terpisah; D-036 bukan izin publikasi. Kritik, alasan, tindak lanjut dan identitas tidak muncul mentah ke publik.

## 8. Statistik pengunjung

Metrik minimum: pageview valid, sesi kunjungan, tren harian/bulanan, halaman populer. Bedakan pengunjung website dari responden survei. Jika menampilkan unique browser, label sebagai estimasi browser/perangkat, bukan orang/NIK unik.

Pageview dihitung pada kunjungan awal dan navigasi publik yang berhasil, satu event ID per kejadian. Prefetch, asset, API, panel admin, healthcheck, bot yang dikenali dan demo tidak dihitung. Back/forward dihitung hanya bila menghasilkan kunjungan halaman baru sesuai definisi yang dicatat. Hindari dua hit dari SSR dan event Inertia untuk kunjungan yang sama.

Gunakan nama rute/kategori halaman yang diizinkan; URL survei diturunkan menjadi kategori tanpa token. Jangan simpan querystring, NIK, payload form, IP mentah atau fingerprint invasif. Sesi dapat memakai identifier acak first-party dengan kedaluwarsa idle 30 menit; perilaku jika cookie ditolak harus jelas: pageview tetap tersedia, unique/sesi tidak diklaim akurat. Selaraskan pemberitahuan privasi dan mekanisme persetujuan yang dipilih proyek.

Event endpoint memakai schema allowlist, ukuran kecil, dedupe, rate limit dan pembatasan origin; statistik tetap estimasi, bukan bukti pasti kunjungan manusia. Kegagalan pencatatan tidak memblokir survei atau navigasi. Queue melakukan agregasi idempotent. Usulan retensi awal: event rinci 30 hari, agregat 13 bulan; konfigurabel dan dicatat sebagai keputusan produk, bukan ketentuan hukum.

Scope kecamatan/desa hanya untuk halaman yang benar-benar mempunyai pemilik unit; trafik global homepage tidak dibagikan seolah trafik masing-masing desa. Tidak perlu layanan analytics eksternal.

## 9. Kontrak tabel, grafik dan dokumentasi

Semua indeks modul memakai search server-side dengan debounce, filter select searchable, 15/50/100 baris, sort nama/timestamp yang relevan dengan tie-breaker ID, show/hide kolom, action icon ber-tooltip, dan bulk action hanya ketika operasi masuk akal serta berizin. Untuk log audit, bulk selection boleh untuk ekspor; tidak menambah bulk delete. Nested table hanya jika ada hierarki nyata.

Gunakan ECharts dan komponen tabel/form existing. Grafik mempunyai judul, unit, denominator, filter, waktu data, legenda, empty/error/loading dan tabel alternatif aksesibel. Untuk 168 jam: pengiriman naik dua, responden unik tetap satu. Donat tidak cocok untuk angka yang bukan bagian dari total; line untuk waktu, bar untuk perbandingan, donat untuk komposisi.

Setiap implementasi dan audit mempunyai dokumentasi audit dan entri changelog terpisah dari progress. Tulis bukti aktual, bukan klaim sukses karena halaman hanya terbuka.
