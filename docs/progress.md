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
| 7A. Aturan dan pengamanan tes | selesai | Penjaga menolak basis operasional sebelum migrasi. Audit ada di `docs/audits/2026-10-15-tahap-7a.md`. |
| 7B. Integritas survei, versi, dan arsip | selesai | Paket versi dibekukan, arsip tetap terhitung, dan retry terikat konteks. Audit ada di `docs/audits/2026-10-15-tahap-7b.md`. |
| 7C. Laporan, snapshot, dan ekspor | selesai | Filter, agregat SQL, cuplikan, dan CSV as-of. Audit ada di `docs/audits/2026-10-15-tahap-7c.md`. |
| 7D. SPA dan loading | selesai | Tab laporan dan layar muat memakai Inertia 3.8. Audit ada di `docs/audits/2026-10-15-tahap-7d.md`. |
| 7E. Kontrak grafik dan mockup | selesai | Mockup demo memakai ECharts dan satu fixture. Revisi periode, demografi, dan daftar dasbor tercatat di audit yang sama. |
| 7F. Dashboard dan laporan terintegrasi | selesai | Grafik operasional membaca agregat 7C. Fixture tetap di `/demo/admin`. Audit ada di `docs/audits/2026-10-15-tahap-7f.md`. |
| 8A. Performa dan pemulihan | selesai | Generasi proyeksi, indeks, dan antrean terukur sampai 1 juta pengiriman sintetis. Tanpa cache, 1 juta melewati target 1,5 detik. Audit ada di `docs/audits/2026-10-15-tahap-8a.md`. |
| 8B. UAT semua peran | sebagian | Menu dan akses enam role diuji di basis terisolasi. Angka layar masih fixture. Survei, 168 jam, dan unduhan CSV belum dijalankan. Audit ada di `docs/audits/2026-10-15-tahap-8b.md`. |
| 9. Kesiapan rilis | belum mulai | Menyusul 8B. |

## Rencana Tahap 5

- Menyimpan banyak pengiriman untuk satu responden pada satu konfigurasi.
- Guard unik hanya untuk cooldown dan responden unik.
- Menghitung pengiriman ulang setelah 168 jam, termasuk saat layanan dalam konfigurasi itu berbeda.
- Menolak retry kunci yang sama dan retry worker lewat receipt agregasi.
- Lookup: basis data, lalu Smartkampung bila belum tersimpan, lalu pelengkapan manual untuk field yang tidak terverifikasi.
- Tidak mengirim HTTP Smartkampung sebelum kontrak wire D-015 lengkap. Butir rencana ini historis. D-027 kemudian mengirim GET bila kredensial ada. Riwayat rencana tidak dihapus.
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
6. Paket `docs/reviews/2026-10-15/` untuk pekerjaan setelah tahap 6

## Butir yang masih menghalangi bagian tertentu

- D-012 bobot IKM dan tabel mutu, sebelum pengali dikodekan. Keputusan ini tidak membatalkan IPKP dan IPAK pada D-033.
- D-013 pembuktian pemilik NIK, sebelum ada kanal pembuktian.
- D-014, sebelum tombol jeda dan penerbitan hasil diberi wewenang.
- D-027, sebelum server penduduk menerima aplikasi. Bentuk tidak ditemukan belum teramati.
- Lampiran SE 5/2026, sebelum lima pernyataan SPAK dicocokkan ke naskah lampiran. Pemilik sudah menetapkan pernyataan itu resmi pada D-033. Sembilan pertanyaan SPKP adalah teks Lampiran III.
- Naskah Berita Negara 2014/615 dan 2017/708, sebelum konstanta mutu dikunci.
- Master pendidikan dan pekerjaan untuk dropdown mengikuti D-018. Pencocokan ke lampiran kuesioner resmi tetap belum dilakukan.

## Rencana setelah tahap 6

- 7A selesai: dokumen aktif mengikuti D-023 sampai D-034, dan tes destruktif hanya boleh menyentuh `sukmades_testing`.
- 7B selesai: paket versi, jawaban lengkap, dan sejarah konfigurasi yang diarsipkan.
- 7C selesai: laporan, cuplikan, dan ekspor membaca filter serta watermark yang sama.
- 7D selesai: navigasi internal memakai Inertia, dan layar muat hanya untuk perpindahan halaman.
- 7E selesai: kontrak grafik terkunci pada mockup demo. 7F menampilkan dashboard dan laporan operasional.
- 8A selesai: pengukuran sampai 1 juta pengiriman sintetis. Target hangat lewat cache terpenuhi; pemindaian tanpa cache pada 1 juta tidak memenuhi 1,5 detik. 8B menjalankan UAT. 9 menilai kesiapan rilis.
- 8B sebagian: akses menu enam role lulus di basis uji. Angka dasbor masih fixture demo. D-014 dan `standards.publish` tetap tanpa izin. Survei produksi, cooldown, dan isi ekspor belum diuji. Tahap 9 belum dimulai.
- Tahap berikutnya hanya dimulai jika diminta.

## Riwayat

- 2026-10-17 14:43 WIB: Matriks Excel memakai tiga lembar template pelaporan mandiri. Tombolnya hanya pada kabupaten, kecamatan, dan desa atau kelurahan. Tahap 9 belum dimulai.
- 2026-10-17 14:28 WIB: Tabel responden memakai huruf lebih kecil dan teks turun baris tanpa dipotong. Kop PDF memakai huruf kapital. Tahap 9 belum dimulai.
- 2026-10-17 14:12 WIB: PDF konfigurasi 1.604 responden tidak lagi memutus sambungan. Baris digambar di kanvas, 24 halaman, puncak memori 64 MB. Tahap 9 belum dimulai.
- 2026-10-17 13:23 WIB: Header PDF berbingkai tanpa isi warna, teks rata tengah, kecamatan digabung desa, layanan digabung konfigurasi. Pendidikan, usia, dan pekerjaan satu baris. Tahap 9 belum dimulai.
- 2026-10-17 13:09 WIB: Header PDF tanpa latar, judul berjenjang, dan lambang dekat teks. Kartu indeks memuat huruf mutu. Usia menjadi garis, pekerjaan menjadi batang. Tahap 9 belum dimulai.
- 2026-10-17 12:49 WIB: Header PDF hijau, rata tengah, dan memakai lambang Banyuwangi. Kartu indeks memuat predikat salinan. Pendidikan di atas usia di kiri, pekerjaan di kanan selebar unsur. Tahap 9 belum dimulai.
- 2026-10-17 12:19 WIB: Judul PDF memakai kepanjangan indeks, jenjang wilayah, dan triwulan. Kartu unsur naik ke kanan. Tabel konfigurasi memuat seluruh responden plus kaki jumlah. Tahap 9 belum dimulai.
- 2026-10-17 11:54 WIB: Tabel bawah PDF mengikuti filter, dari kecamatan sampai responden terakhir pada level konfigurasi. PDF kabupaten tanpa filter tetap tabel kecamatan. Tahap 9 belum dimulai.
- 2026-10-17 11:23 WIB: Semua halaman dari beranda sampai admin diukur. Dasbor kabupaten 76–87 detik dan laporan kabupaten 85–86 detik karena agregat penuh. Demo tetap cepat. Tahap 9 belum dimulai.
- 2026-10-16 16:48 WIB: Kartu PDF disusun seperti poster, pada halaman putih. Demo tidak diubah. Tahap 9 belum dimulai.
- 2026-10-16 16:25 WIB: PDF laporan menjadi satu halaman putih. Setengah lingkaran dan donat tampil. Halaman sampul kosong dihilangkan. Demo tidak diubah. Tahap 9 belum dimulai.
- 2026-10-16 16:14 WIB: PDF kabupaten tidak lagi memindai ulang seluruh agregat pada setiap unduhan. Klik berikutnya sekitar 1,4 detik. Demo tidak diubah. Tahap 9 belum dimulai.
- 2026-10-16 15:50 WIB: Menu Laporan mengunduh PDF SPKP, PDF SPAK, atau satu matriks Excel. PDF memakai susunan poster tanpa menggabungkan indeks dan tanpa kategori mutu. Tabel kecamatan hanya pada cakupan kabupaten. Demo tidak diubah. Tahap 9 belum dimulai.
- 2026-10-16 15:35 WIB: Halaman laporan dapat mengunduh PDF dengan batang NRR dan distribusi skor, serta Excel matriks per unsur. Berkas mengikuti filter dan D-036. Identitas responden tidak ikut. Demo tidak diubah. Tahap 9 belum dimulai.
- 2026-10-16 14:28 WIB: Laporan operasional disusun ulang dan hanya menghitung konfigurasi yang target responden uniknya tercapai. Dua konfigurasi di bawah target, 49 pengiriman, keluar dari angka. Pengiriman kabupaten menjadi 299.953. Demo tidak diubah. Tahap 9 belum dimulai.
- 2026-10-16 13:44 WIB: Dasbor operasional menambah tombol laporan dan lima belas responden terakhir. Laporan memakai dua kelompok tab dan penelusuran kecamatan sampai konfigurasi. Penelusuran kabupaten masih sekitar 10 detik. Demo tidak diubah. Tahap 9 belum dimulai.
- 2026-10-16 12:49 WIB: Filter operasional berjenjang dan langsung memuat data. Indeks demografi turun dari 128 detik menjadi sekitar 5 detik. Layar atas masih sekitar 20–30 detik karena ringkasan unsur harian. Demo tidak diubah. Tahap 9 belum dimulai.
- 2026-10-16 12:21 WIB: Dasbor operasional mendapat filter tahun dan periode, butir bulanan atau mingguan, dua belas target terbaru, indeks NRR, lima belas desa, serta gauge dan pie demografi. Demografi kabupaten masih 128 detik. Demo tidak diubah. Tahap 9 belum dimulai.
- 2026-10-16 11:12 WIB: Dasbor operasional memakai rentang kolom grafik yang sama dengan mockup. Penyebabnya kelas CSS yang tidak terpasang, bukan jumlah data. Demo tidak diubah. Tahap 9 belum dimulai.
- 2026-10-16 11:00 WIB: Tampilan `/demo/admin` dan `/demo/admin/laporan` dikembalikan ke mockup fixture. Dasbor operasional tetap membaca basis data. Tahap 9 belum dimulai.
- 2026-10-16 08:49 WIB: NIK sintetis diisi 16 digit dengan status proven, profil menjadi satu lawan satu, dan demo yang sudah masuk menampilkan angka basis data yang sama dengan dasbor operasional. Tahap 9 belum dimulai.
- 2026-10-16 08:01 WIB: Audit pengiriman sintetis menemukan generasi yang bisa diterbitkan sebelum ringkasannya selesai. Status sementara diubah. Angka yang sudah tersimpan tetap cocok. Tahap 9 belum dimulai.
- 2026-10-15 15:25 WIB: 300.000 pengiriman sintetis masuk ke basis aplikasi. Dasbor dan laporan operasional membaca agregat itu. Dua konfigurasi berada di bawah target. Tahap 9 belum dimulai.
- 2026-10-15 14:38 WIB: Tahap 8B menguji menu dan URL enam role pada `sukmades_testing`. Akses terlarang menjawab 403. Angka dasbor tetap fixture demo. Survei, 168 jam, dan CSV belum dijalankan. Tahap 9 belum dimulai.
- 2026-10-15 14:07 WIB: Tahap 8A mengukur 1 juta pengiriman sintetis di basis uji. Rebuild berganti generasi. Compose tanpa cache pada skala itu 53,6 detik. Tahap 8B belum dimulai.
- 2026-10-15 13:15 WIB: Dasbor dan laporan operasional menampilkan mockup grafik yang sama dengan demo. Angka layar adalah fixture sintetis. Tahap 8A belum dimulai.
- 2026-10-15 13:06 WIB: Tahap 7F menghubungkan dasbor dan laporan operasional ke agregat server. Fixture demo tidak dipindah ke `/admin`. Tahap 8A belum dimulai.
- 2026-10-15 12:30 WIB: Penutup sintaks survei, laporan, dan konfigurasi dipulihkan. Aset nama unik dibangun ulang dan daftar 15 diperiksa di peramban. Tahap 7F belum dimulai.
- 2026-10-15 12:22 WIB: Audit filter tahun demo memperbaiki nama fiktif yang bentrok. Pembangunan aset gagal pada berkas di luar cakupan. Tahap 7F belum dimulai.
- 2026-10-15 12:15 WIB: Filter mockup memakai tahun dan periode Semua atau triwulan tanpa tanggal. Demografi disusun dua baris. Lima belas survei terakhir menampilkan nama fiktif, waktu WIB, serta IPKP dan IPAK. Tahap 7F belum dimulai.
- 2026-10-15 11:52 WIB: Mockup 7E direvisi. Periode kosong menampilkan satu tahun, pilihan triwulan ditambahkan, demografi memuat jenis kelamin, usia, pendidikan, dan pekerjaan, serta dasbor memuat lima unit dan lima belas survei terakhir. Tahap 7F belum dimulai.
- 2026-10-15 11:20 WIB: Tahap 7E selesai. Mockup dasbor dan laporan demo memakai ECharts dari satu fixture sintetis. Tahap 7F belum dimulai.
- 2026-10-15 10:49 WIB: Tahap 7D selesai. Navigasi internal memakai Inertia dan layar muat menutup area isi. Tahap 7E belum dimulai.
- 2026-10-15 10:23 WIB: Tahap 7C selesai. Laporan, cuplikan, dan ekspor memakai filter serta watermark yang sama. Tahap 7D belum dimulai.
- 2026-10-15 09:51 WIB: Tahap 7B selesai. Paket instrumen dibekukan per konfigurasi, penghapusan lunak tetap menyimpan agregat, dan retry terikat konteks. Tahap 7C belum dimulai.
- 2026-10-15 09:01 WIB: Tahap 7A selesai. Dokumen aktif mengikuti keputusan yang berlaku, dan penjaga tes menolak basis operasional sebelum migrasi. Tahap 7B belum dimulai.
- 2026-10-15 08:47 WIB: Aturan kerja 15 Oktober disimpan. Paket referensi diarsipkan. Urutan 7A sampai 9 dicatat dan belum dimulai.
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
