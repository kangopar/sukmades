# Progres SUKMADES

## Tahap

| Tahap                                        | Status      | Catatan                                                                                                                                                                                       |
| -------------------------------------------- | ----------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 0. Spesifikasi, aturan, audit, dan changelog | selesai     | Audit awal ada di `docs/audits/stage-00.md`. D-011 sudah diganti setelah tahap ini ditutup.                                                                                                   |
| 1. Implementasi aplikasi                     | selesai     | Laravel 13.35.0, Vue 3, dan Inertia terpasang. Beranda, masuk, dasbor, dan halaman 404 diperiksa pada 8 Oktober 2026. Redis belum terhubung. Kelas identitas tetap ada dan tidak diganti.     |
| 2. Mockup interaktif halaman publik          | selesai     | Halaman publik dan fixture demo diperiksa pada 8 Oktober 2026. Audit ada di `docs/audits/stage-02.md`. Tampilan terang, gelap, dan sistem ditambahkan pada 12:51 WIB. Jawaban tidak disimpan. |
| 3. Mockup interaktif admin                   | selesai     | Panel demo diperiksa pada 8 Oktober 2026. Audit ada di `docs/audits/stage-03.md`. Tiga ratus respons sintetis dihitung di peramban. Jawaban tidak disimpan.                                   |
| 3A. UI dasar                                 | selesai     | Katalog di `/admin/komponen/ui` diperiksa pada 9 Oktober 2026. Audit ada di `docs/audits/stage-03a.md`. Inventaris ada di `docs/ui/component-inventory.md`.                                    |
| 3B. Form lengkap                             | selesai     | Katalog di `/admin/komponen/form` diperiksa pada 9 Oktober 2026. Audit ada di `docs/audits/stage-03b.md`. Inventaris ada di `docs/ui/form-inventory.md`. Kirim Demo tidak menyimpan data.     |
| 3C. Tabel indeks                             | selesai     | Katalog di `/admin/komponen/tabel` diperiksa pada 9 Oktober 2026. Audit ada di `docs/audits/stage-03c.md`. Kontrak ada di `docs/ui/table-contract.md`. Mutasi fixture berlabel demo.          |
| 3D. Komponen pada mockup                     | selesai     | Indeks, saringan, editor, dan profil survei memakai komponen bersama. Audit ada di `docs/audits/stage-03d.md`. Homepage dan slider tetap.                                                   |
| 3E. Survei bertahap                          | selesai     | Mockup survei membuka pertanyaan satu per satu dengan kartu wajah. Audit ada di `docs/audits/stage-03e.md`. Pengiriman demo tidak disimpan.                                                  |
| 4A. Autentikasi dan RBAC | selesai | Role, permission, dan penugasan wilayah ditegakkan di server. Audit ada di `docs/audits/stage-04a.md`. Matrix ada di `docs/access-control.md`. Demo ada di `/demo/admin`. |
| 4B. Master, standar, instrumen, dan konfigurasi | selesai | Indeks operasional membaca MySQL. Audit ada di `docs/audits/stage-04b.md`. Skema master ada di `docs/erd.md`. |
| 5A. Profil dan pengiriman survei | selesai | Audit ada di `docs/audits/stage-05a.md`. Pemetaan penduduk ada di D-027. Server masih menolak aplikasi. |
| 5B. Agregasi pengiriman valid | selesai | Audit ada di `docs/audits/stage-05b.md`. Laporan dilanjutkan pada Tahap 6. |
| 5. Pengiriman, identitas, dan agregasi       | selesai | Tahap 5A dan 5B selesai. Laporan ada pada Tahap 6.                            |
| 6. Laporan                                   | selesai | Audit ada di `docs/audits/stage-06.md`. Indeks resmi tetap tertunda karena D-012. |
| 7                                            | belum mulai | Ruang lingkup belum ditulis pada instruksi 9 Oktober 2026.                                                                                                                                   |
| 8                                            | belum mulai | Ruang lingkup belum ditulis pada instruksi 9 Oktober 2026.                                                                                                                                   |

## Rencana Tahap 5

- Menyimpan banyak pengiriman untuk satu responden pada satu konfigurasi.
- Guard unik hanya untuk cooldown dan responden unik.
- Menghitung pengiriman ulang setelah 168 jam, termasuk saat layanan dalam konfigurasi itu berbeda.
- Menolak retry kunci yang sama dan retry worker lewat receipt agregasi.
- Lookup: basis data, lalu Smartkampung bila belum tersimpan, lalu pelengkapan manual untuk field yang tidak terverifikasi.
- Tidak mengirim HTTP Smartkampung sebelum kontrak wire D-015 lengkap.
- Memisahkan domisili dari unit layanan.
- Tahap 5A menyimpan profil, pengiriman, jawaban, guard, idempotency, dan outbox.
- Tahap 5B mengagregasi seluruh pengiriman valid. Tampilan laporan dikerjakan pada Tahap 6.
- Skenario ada di `docs/survey-methodology.md`.

## Rencana Tahap 6

- Menampilkan pengiriman valid, responden unik, jawaban valid per unsur, dan pembatalan sah.
- Denominator unsur memakai seluruh jawaban valid dalam cakupan.
- Jawaban tidak relevan tidak menjadi skor nol.
- Laporan menyatakan agregat pengiriman, bukan rata-rata unik penduduk dan bukan sampel acak representatif.
- Pembatalan dan pemulihan mengubah agregat tepat satu kali tanpa menghapus riwayat.
- Identitas tidak ikut ke laporan publik, grafik, atau ekspor umum.
- Pengali mutu tetap menunggu D-012. Tahap 6 hanya menampilkan simulasi bila bobot eksplisit tersimpan.

## Yang harus dibaca sebelum instruksi berikutnya

1. `.cursor/rules/sukmades-core.mdc`
2. Aturan frontend, backend, survei, atau audit sesuai jenis pekerjaan
3. `AGENTS.md` hanya jika berkas itu sudah ada
4. `docs/progress.md` dan `docs/decisions.md`
5. Bagian terkait di `docs/product-spec.md`, `docs/architecture.md`, `docs/survey-methodology.md`, dan `docs/references.md`

## Butir yang masih menghalangi bagian tertentu

- D-012 bobot IKM, sebelum pengali dikodekan.
- D-013 pembuktian pemilik NIK, sebelum ada kanal pembuktian.
- D-014, sebelum tombol jeda dan penerbitan hasil diberi wewenang.
- D-027, sebelum server penduduk menerima aplikasi. Bentuk tidak ditemukan belum teramati.
- Lampiran SE 5/2026, sebelum lima pernyataan SPAK dicocokkan ke naskah lampiran. Pemilik sudah menetapkan pernyataan itu resmi pada D-033. Sembilan pertanyaan SPKP adalah teks Lampiran III.
- Naskah Berita Negara 2014/615 dan 2017/708, sebelum konstanta mutu dikunci.
- Master pendidikan dan pekerjaan untuk dropdown mengikuti D-018. Pencocokan ke lampiran kuesioner resmi tetap belum dilakukan.

## Riwayat

- 2026-10-08 10:55 WIB: Tahap 0 dikerjakan, diaudit, lalu ditandai selesai. Aplikasi belum dipasang.
- 2026-10-08 11:21 WIB: D-011 diubah menjadi seluruh pengiriman valid. Profil, rancangan agregasi, dan kerangka Smartkampung ditambahkan. Tahap 5 dan Tahap 6 dicatat sebagai rencana, belum dikerjakan.
- 2026-10-08 12:05 WIB: Tahap 1 dipasang, diaudit, lalu ditandai selesai. Redis, PHP-FPM, scheduler, dan queue worker belum diuji. Tahap 2 belum dimulai.
- 2026-10-08 12:25 WIB: Tahap 2 ditandai selesai. Halaman publik memakai fixture demo. Penyimpanan jawaban, validasi server, HTTP Smartkampung, naskah resmi, dan IKM masih mock. Tahap 3 belum dimulai.
- 2026-10-08 12:51 WIB: Tampilan publik mendapat pilihan Terang, Gelap, dan Sistem. Tahap 3 belum dimulai.
- 2026-10-08 13:37 WIB: Font, warna, ikon, grid, dan jarak halaman publik disamakan dengan ukuran landing rujukan. Tahap 3 belum dimulai.
- 2026-10-08 13:58 WIB: Header publik diselaraskan dengan landing rujukan dan beranda mendapat slider layanan informasi publik. Tahap 3 belum dimulai.
- 2026-10-08 14:10 WIB: Logo produk dipasang. Timer slider dan menu seluler diperbaiki. Tahap 3 belum dimulai.
- 2026-10-08 14:34 WIB: Tahap 3 ditandai selesai. Panel admin memakai fixture 300 baris. Penyimpanan, Policy server, IKM, dan Tahap 4 belum dikerjakan.
- 2026-10-08 14:57 WIB: Panel demo mendapat menu Komponen dan kartu pembungkus pada isi halaman. Tahap 3 tetap selesai. Tahap 4 belum dimulai.
- 2026-10-09 11:29 WIB: Tahap 3A ditandai selesai. Katalog UI dasar ada di `/admin/komponen/ui`. Tahap 3B belum dimulai.
- 2026-10-09 12:45 WIB: Tahap 3B ditandai selesai. Katalog form ada di `/admin/komponen/form`. Tahap 3C belum dimulai.
- 2026-10-09 12:58 WIB: Select katalog form dan toolbar ikon editor diperbaiki. Tahap 3B tetap selesai. Tahap 3C belum dimulai.
- 2026-10-09 13:58 WIB: Tahap 3C ditandai selesai. Katalog tabel ada di `/admin/komponen/tabel`. Tahap 3D belum dimulai.
- 2026-10-09 14:51 WIB: Tahap 3D ditandai selesai. Komponen tabel dan form dipakai pada mockup yang sudah ada. Tahap 4 belum dimulai.
- 2026-10-09 17:22 WIB: Tahap 3E ditandai selesai. Survei demo memakai pengungkapan bertahap dan pilihan wajah. Tahap 4 belum dimulai.
- 2026-10-09 18:29 WIB: Tahap 4A ditandai selesai. Akses operasional memakai penugasan role dan wilayah. Tahap 4B belum dimulai.
- 2026-10-11 10:57 WIB: Tahap 4B ditandai selesai. Master, standar, instrumen, dan konfigurasi tersimpan di MySQL. Tahap 5 belum dimulai.
- 2026-10-11 11:29 WIB: Tahap 5A ditandai selesai. Pengiriman produksi tersimpan. Integrasi Smartkampung belum mengirim HTTP. Worker agregasi belum dimulai.
- 2026-10-11 12:36 WIB: Tahap 5B ditandai selesai. Agregasi pengiriman valid tersimpan. Tampilan laporan belum dimulai.
- 2026-10-11 13:00 WIB: Tahap 6 ditandai selesai. Laporan hitungan dan simulasi ber-RBAC tersimpan. Indeks resmi tetap tertunda. Tahap 7 belum dimulai.
- 2026-10-12 08:23 WIB: Halaman masuk disederhanakan. Daftar dan lupa kata sandi ditutup. Dokumen uji situs ada di `docs/pengujian-website.md`. Tahap 7 belum dimulai.
- 2026-10-12 08:46 WIB: Akun lokal `admin` diganti enam akun uji, satu untuk setiap role. Langkah uji situs diperbarui di `docs/pengujian-website.md`. Tahap 7 belum dimulai.
- 2026-10-12 09:20 WIB: Masuk untuk akun yang punya penugasan membuka `/admin` beserta menu peran. Tahap 7 belum dimulai.
- 2026-10-12 10:56 WIB: Katalog biodata, kategori layanan, berkas layanan, serta akun kecamatan dan desa Kabupaten Banyuwangi ditambahkan. Tahap 7 belum dimulai.
- 2026-10-12 11:44 WIB: Menu panel dikelompokkan dan isi halaman operasional dibungkus kartu. Katalog master, kategori pelayanan, serta kelola pengguna dan desa dibuka dari menu itu. Tahap 7 belum dimulai.
- 2026-10-12 11:59 WIB: Tabel dan formulir panel operasional memakai komponen katalog mockup. Tahap 7 belum dimulai.
- 2026-10-12 12:20 WIB: Menu panel dapat digulir, submenu berikon, kolom aksi menyesuaikan isi, dan status boolean memakai sakelar. Tahap 7 belum dimulai.
- 2026-10-12 12:34 WIB: Wilayah administrasi dipisah menjadi provinsi, kabupaten, kecamatan, dan kelurahan/desa, dengan kolom induk. Tahap 7 belum dimulai.
- 2026-10-12 12:47 WIB: Form modal memakai latar diam, badan yang dapat digulir, dan bidang yang tersusun. Tahap 7 belum dimulai.
- 2026-10-12 13:10 WIB: Aksi panel menampilkan toast berhasil, peringatan, bahaya, dan gagal. Tahap 7 belum dimulai.
- 2026-10-12 13:34 WIB: Menu Jenis Layanan memuat Kategori, Layanan, dan Standar. Indeks layanan memakai modal, saringan, badge keterisian, dan sakelar status. Tahap 7 belum dimulai.
- 2026-10-12 14:01 WIB: Toolbar tabel meletakkan jumlah data di kiri dan cari nama di kanan. Paginasi memakai ikon. Petugas dan berkas layanan diisi pada halaman standar. Tahap 7 belum dimulai.
- 2026-10-13 11:34 WIB: Pilihan formulir diseragamkan, menu Kelurahan/Desa, kategori pelayanan desa berikon, dan formulir standar dapat diisi. Tahap 7 belum dimulai.
- 2026-10-13 12:00 WIB: Pratinjau editor, tombol status standar, dan kembali ke layanan diperbaiki. Skema tiga tabel ditetapkan di D-022. Formulir konfigurasi survei belum ditambahkan. Tahap 7 belum dimulai.
- 2026-10-13 12:26 WIB: Keterisian layanan memakai persentase 18 bagian. Formulir konfigurasi dapat diisi sampai survei yang sudah terbit dibuka. Izin terbit, jeda, dan publikasi hasil tidak ditambahkan. Tahap 7 belum dimulai.
- 2026-10-13 12:51 WIB: Konfigurasi survei langsung dapat diakses. Super Admin membuat, mengubah, dan menghapus secara lunak. Admin Desa hanya membuat. Peran lain hanya melihat. Tahap 7 belum dimulai.
- 2026-10-13 13:19 WIB: Konfigurasi yang sedang berlangsung mendapat tautan dan kode QR. Halaman survei produksi menampilkan sembilan pertanyaan Lampiran III sekaligus, tanpa menu beranda. Indeks resmi tetap tertunda. Tahap 7 belum dimulai.
- 2026-10-13 13:45 WIB: Profil survei tampil sekaligus dan hanya NIK yang aktif di awal. Data tersimpan ditampilkan tersensor. Teks SPKP dan SPAK belum dimasukkan. Tahap 7 belum dimulai.
- 2026-10-13 14:04 WIB: Kependudukan yang belum terhubung membuka isian profil manual. Brankas NIK lokal diisi di lingkungan mesin. Tahap 7 belum dimulai.
- 2026-10-13 14:40 WIB: Pertanyaan tampil setelah profil manual lengkap. Kunci API kependudukan ada, tetapi bentuk permintaan resmi masih kosong sehingga API belum dipanggil. Tahap 7 belum dimulai.
- 2026-10-13 15:23 WIB: Respons sukses penduduk dipetakan ke kolom profil. Permintaan GET terkirim dan server menolak aplikasi, sehingga isian manual terbuka dengan status `unauthorized`. Tahap 7 belum dimulai.
- 2026-10-14 08:39 WIB: Kode kelamin 1 dan 2 diterjemahkan. Wilayah tersimpan dimuat lagi. Telepon dan usia diperiksa saat diketik. Kirim berhasil menampilkan ucapan terima kasih lalu beranda. Teks SPKP dan SPAK tetap belum diisi. Tahap 7 belum dimulai.
- 2026-10-14 08:51 WIB: NIK yang masih dalam jeda 168 jam menampilkan pemberitahuan dan hitungan mundur. Pertanyaan tetap tersembunyi sampai jeda selesai. Tahap 7 belum dimulai.
- 2026-10-14 09:21 WIB: Data uji dan pengisian survei dihapus. Kabupaten Banyuwangi menjadi territory id 1. SPKP id 1 dan SPAK id 2 memakai lima pernyataan pemilik. SKM id 4 tetap. Tahap 7 belum dimulai.
- 2026-10-14 09:58 WIB: Katalog instrumen diisi ulang. Hanya SPKP id 1, dengan sembilan pertanyaan yang sebelumnya pada SKM, dan SPAK id 2. Kirim berhasil menampilkan modal terima kasih, lalu beranda setelah 3 detik. Tahap 7 belum dimulai.
- 2026-10-14 10:09 WIB: 189 desa mendapat layanan administrasi kependudukan, 14 komponen standar umum, dan konfigurasi survei 1 Januari 2026 sampai 30 November 2026. Kelurahan tidak diisi. Tahap 7 belum dimulai.
- 2026-10-14 11:15 WIB: Formulir konfigurasi memasang seluruh instrumen resmi, membuat kode sendiri, dan memilih satu layanan aktif. Dua pengiriman yang sudah ada tampil pada laporan IPKP dan IPAK. Tahap 7 belum dimulai.
- 2026-10-14 10:51 WIB: Modal QR diperbesar dan judulnya hanya nama survei. Ucapan terima kasih memakai ilustrasi tanpa tombol. Empat belas pertanyaan SPKP dan SPAK ditetapkan resmi dengan bobot unsur yang sama. Kategori mutu belum dikunci. Tahap 7 belum dimulai.
- 2026-10-14 10:35 WIB: Daftar standar dapat disaring menurut kecamatan dan desa. Tautan konfigurasi membuka survei di tab baru. Modal QR memuat dua tombol di bawah kode. Halaman survei menampilkan 9 pertanyaan SPKP dan 5 pernyataan SPAK. Tahap 7 belum dimulai.
