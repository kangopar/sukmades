# Proposal Penawaran Teknis

**Pekerjaan:** Pembangunan Sistem Survei Kepuasan Masyarakat Desa (SUKMADES), Kabupaten Banyuwangi

**Dasar:** Kerangka Acuan Kerja (KAK)

**Lokasi pekerjaan:** Kabupaten Banyuwangi

**Jangka waktu pelaksanaan:** 1 November 2026 sampai 1 Desember 2026

Kami mengajukan proposal pembangunan SUKMADES, yaitu sistem survei kepuasan masyarakat atas layanan pemerintahan desa dan kelurahan di Kabupaten Banyuwangi. Hasil akhir pekerjaan adalah satu aplikasi yang siap dipakai warga untuk menilai layanan, dan siap dipakai perangkat daerah untuk menyiapkan standar pelayanan, membuka survei, membaca indeks, menindaklanjuti masukan, serta menyimpan jejak.

---

## Pendekatan Teknis dan Metodologi

### Pemahaman Lingkup Pekerjaan

Pemahaman kami atas lingkup pekerjaan yang tercantum dalam KAK adalah membangun sistem survei kepuasan masyarakat untuk layanan desa dan kelurahan se-Kabupaten Banyuwangi. Satu aplikasi melayani dua sisi. Warga mengisi survei lewat tautan atau kode QR. Perangkat daerah mengelola standar pelayanan, konfigurasi survei, laporan, dan tindak lanjut sesuai wilayah tugasnya.

Hasil akhir yang kami serahkan mencakup kemampuan berikut.

**Wilayah dan pengguna.** Kabupaten membawahi kecamatan. Kecamatan membawahi desa dan kelurahan sebagai dua jenis unit. Sistem menyediakan enam peran: Super Admin Kabupaten, Admin Kecamatan, Admin Desa, Reviewer, Pimpinan, dan Auditor. Peran tidak otomatis membuka seluruh wilayah. Setiap penugasan mengikat satu peran ke kabupaten, satu atau lebih kecamatan, atau satu atau lebih desa/kelurahan. Pemeriksaan izin dan saringan data berjalan di server.

**Standar pelayanan.** Setiap layanan memiliki versi standar dengan 14 komponen Pasal 21 Undang-Undang Nomor 25 Tahun 2009: dasar hukum; persyaratan; sistem, mekanisme, dan prosedur; jangka waktu penyelesaian; biaya/tarif; produk pelayanan; sarana, prasarana, dan/atau fasilitas; kompetensi pelaksana; pengawasan internal; penanganan pengaduan, saran, dan masukan; jumlah pelaksana; jaminan pelayanan; jaminan keamanan dan keselamatan pelayanan; evaluasi kinerja pelaksana. Alur versinya berjalan dari draf, diajukan, disetujui atau perlu revisi, dipublikasikan, sampai diarsipkan. Versi yang sudah terbit tidak diubah di tempat. Perubahan membuat revisi baru.

**Survei.** Satu konfigurasi milik satu desa atau kelurahan dan menilai satu layanan aktif pada unit itu. Instrumen resmi yang aktif dipasang otomatis. Halaman survei menampilkan sembilan pertanyaan SPKP lalu lima pernyataan SPAK, yaitu 14 butir pada paket yang dibekukan saat konfigurasi disimpan. Setelah profil lolos, warga mengisi pertanyaan, alasan bila skor ternormalisasi terendah, lalu kritik dan saran. Tautan memakai token acak. Kode QR memuat URL survei dan tidak memuat NIK.

**Identitas.** Urutan pencarian penduduk: basis data SUKMADES, lalu API kependudukan daerah bila responden belum tersimpan dan kredensial tersedia, lalu isian manual pada kondisi yang diizinkan. NIK disimpan terenkripsi. Pencarian memakai HMAC yang kuncinya terpisah dari kunci enkripsi dan dari kunci aplikasi. NIK tidak masuk URL, log, analytics, QR, penyimpanan peramban, atau data bersama antarmuka. Keberhasilan pencarian menunjukkan sumber data, bukan bukti bahwa pengisi adalah pemilik NIK.

**Indeks dan laporan.** Tiga keluarga instrumen tidak dicampur: SKM menghasilkan IKM, SPKP menghasilkan IPKP, dan SPAK menghasilkan IPAK. Konfigurasi yang berjalan memasang SPKP dan SPAK. Laporan IPKP dan IPAK terpisah. Dasbor dan laporan hanya memasukkan konfigurasi yang responden uniknya telah mencapai target. Identitas responden tidak ikut ke laporan publik, grafik, atau ekspor umum.

#### Hasil akhir pada situs publik

| Fitur | Wujud pada sistem yang diserahkan |
| --- | --- |
| Beranda | Halaman depan memuat data kecamatan, layanan, dan hasil survei. Tersedia tampilan terang, gelap, dan mengikuti sistem perangkat. |
| Direktori wilayah | Kecamatan, lalu desa atau kelurahan, lalu profil unit dan daftar layanannya. |
| Standar pelayanan publik | Detail layanan memuat 14 komponen standar yang sedang dipublikasikan, beserta berkas yang diizinkan. |
| Katalog layanan dan hasil | Halaman layanan dan halaman hasil agregat IPKP serta IPAK. |
| Survei bertoken | Formulir pada URL acak. Di luar syarat penerimaan, halaman menampilkan status. |
| Pencarian profil | NIK 16 digit memicu pencarian. Data yang sudah tersimpan ditampilkan tersensor dan terkunci. |
| Pengiriman jawaban | Jawaban, alasan nilai terendah, serta kritik dan saran. Setelah berhasil, layar menampilkan ucapan terima kasih, lalu kembali ke beranda. |
| Jeda pengiriman ulang | Satu NIK tidak dapat mengirim lagi pada konfigurasi yang sama sebelum 168 jam. Halaman menampilkan hitungan mundur zona WIB. |
| Informasi umum | Halaman Tentang, FAQ dari catatan yang diterbitkan, Kontak, dan Kebijakan Privasi. |
| Kunjungan situs | Tayangan dicatat terpisah dari responden survei. Token, NIK, dan IP mentah tidak disimpan. |

#### Hasil akhir pada panel operasional

Menu mengikuti izin peran. Urutannya: Dasbor, Jenis Layanan, Survey, Laporan, FAQ, Statistik Pengunjung, Pengaduan dan Tindak Lanjut, Manajemen Pengguna, Masterdata, dan Audit.

| Kelompok | Hasil akhir yang diserahkan |
| --- | --- |
| Dasbor | Saringan tahun, periode, kecamatan, desa atau kelurahan, layanan, dan konfigurasi. Kartu indeks, grafik unsur, demografi, dan responden terakhir. Angka berasal dari agregat di server. |
| Jenis layanan | Kategori pelayanan, daftar layanan, dan standar 14 komponen beserta alur revisi, tinjauan, dan terbit. |
| Instrumen | Draf, tinjauan, rilis, dan arsip versi SPKP serta SPAK sampai tingkat pertanyaan. Versi aktif dibekukan. Konfigurasi yang sudah berjalan tetap pada paket pertanyaannya. |
| Konfigurasi survei | Unit, satu layanan aktif, periode, target responden unik, jeda, dan token. Tautan serta QR tersedia saat periode berlangsung. Jeda, lanjut, dan penerbitan hasil dipegang Super Admin. |
| Laporan | Tab IPKP dan IPAK. Penelusuran dari kabupaten sampai konfigurasi. Unduh PDF tiap keluarga indeks dan matriks Excel pada level kabupaten, kecamatan, serta desa atau kelurahan. Cuplikan dan ekspor mengikuti saringan yang sama. |
| FAQ | Kategori, draf, terbit, turun, dan arsip. Halaman publik hanya membaca yang terbit. |
| Statistik pengunjung | Agregat kunjungan sesuai wilayah penugasan, terpisah dari angka responden survei. |
| Pengaduan | Kasus kritik dan saran serta alasan nilai rendah pada unit layanan. Teks asli tetap tersimpan pada pengiriman. |
| Tindak lanjut | Penugasan, progres, bukti privat, verifikasi, dan pembukaan ulang. Menutup tugas tidak mengubah skor indeks. |
| Pengguna | Akun, peran, penugasan wilayah, nonaktif, dan atur ulang sandi. |
| Master | Wilayah administrasi, pendidikan, pekerjaan, dan katalog domisili untuk isian profil. |
| Audit | Riwayat akses dan audit operasional terpisah. Saringan, detail, dan ekspor sesuai izin. Isi jejak tidak diubah dari halaman. |

**Pengamanan yang menjadi bagian hasil akhir**

- Kebijakan akses ditegakkan di server. Menyembunyikan menu tidak menjadi satu-satunya pengaman.
- Hak melihat identitas responden terpisah dari hak membaca laporan. Pembukaan identitas menulis jejak tanpa menyimpan NIK di pesan log.
- Pengaju yang bukan Super Admin tidak menyetujui pengajuannya sendiri.
- Pengiriman ulang permintaan yang sama mengembalikan tanda terima yang sudah ada dan tidak menambah agregat dua kali.
- Pembatalan yang sah mengeluarkan kontribusi dari angka valid tanpa menghapus riwayat. Nilai rendah bukan alasan pembatalan.
- Data percobaan berkode DEMO tidak masuk laporan resmi.

### Metodologi

#### Analisa dan Langkah Pemecahan

Analisa berikut menjadi dasar rancangan yang akan dibangun.

| Kondisi pada lingkup pekerjaan | Langkah pemecahan yang ditawarkan |
| --- | --- |
| Banyak desa dan kelurahan mengadakan survei layanan yang sama, dengan hak yang berbeda-beda. | Satu aplikasi, enam peran, dan penugasan wilayah. Kueri panel menambahkan cakupan petugas sebelum data dihitung atau ditampilkan. |
| Standar pelayanan dan kuesioner mudah tertukar. | Empat belas komponen UU 25/2009 menjadi isi maklumat layanan. Pertanyaan survei menjadi instrumen SPKP dan SPAK. Keduanya modul terpisah. |
| Jawaban lama dapat tertimpa bila warga mengisi lagi, atau angka menjadi ganda bila permintaan terkirim dua kali. | Satu responden dapat memiliki banyak pengiriman setelah jeda 168 jam. Kunci idempotensi menolak muatan ganda. Agregasi memakai antrean peristiwa dan tanda terima unik, sehingga percobaan ulang tidak menambah angka. |
| Target responden dan responden unik laporan mudah dicampur. | Target dan kuota memakai responden unik. Pengiriman ulang setelah jeda tetap dihitung pada indeks, tetapi tidak menambah pencapaian target. Mode bawaan adalah pemantauan: target tercapai tidak menutup survei. |
| Indeks kualitas pelayanan dan indeks antikorupsi perlu dibaca sendiri-sendiri. | IPKP dan IPAK dihitung, ditampilkan, diunduh, dan dipublikasikan secara terpisah. |
| Nilai “tidak relevan” bila dijadikan nol akan menekan indeks. | Jawaban tidak relevan keluar dari penyebut unsur dan tidak disimpan sebagai skor nol. |
| NIK dan biodata berisiko ikut ke tautan, grafik, atau berkas unduhan. | NIK terenkripsi, dicari lewat HMAC, dan tidak masuk URL, QR, log, atau ekspor umum. Laporan publik hanya agregat. |
| Gangguan layanan kependudukan tidak boleh dianggap penduduk tidak terdaftar. | Status tidak ditemukan membuka isian manual. Habis waktu dan respons rusak menolak simpan. Akses yang ditolak membuka isian manual yang belum terverifikasi dan tetap berstatus tidak berwenang. |
| Laporan kabupaten menjadi berat bila seluruh agregat disusun pada satu permintaan. | Cangkang halaman terpisah dari angka berat. Penyusunan papan masuk antrean laporan bila perlu. PDF dan matriks mengikuti saringan yang sama. |
| Masukan warga dapat hilang di dalam skor. | Kritik, saran, dan alasan nilai rendah menjadi kasus pada unit layanan. Penyelesaian tindak lanjut tidak mengubah indeks. |
| Kunjungan situs dapat disangka jumlah responden. | Statistik pengunjung disimpan terpisah dan diberi label yang berbeda dari responden survei. |

Langkah pemecahan pada perhitungan indeks:

1. Tiap unsur punya nilai rata-rata sendiri: jumlah skor jawaban valid dibagi jumlah jawaban valid unsur itu.
2. Bila tidak ada jawaban valid, nilai unsur tidak tersedia. Hasil itu bukan nol.
3. Indeks pada satu versi adalah rata-rata nilai unsur. Bobot tiap unsur 1 dibagi jumlah unsur.
4. Indeks dikalikan 25 sehingga berada pada skala 25–100.
5. Mutu dibaca dari tabel interval: A sangat baik, B baik, C kurang baik, D tidak baik.
6. Gabungan wilayah menjumlahkan skor dan jumlah jawaban, lalu membagi. Rata-rata indeks desa tidak dipakai.
7. Pengiriman lama tetap pada versi instrumen saat dikirim. Perubahan katalog tidak menghitung ulang jawaban lama.

Laporan menampilkan empat angka sekaligus: pengiriman valid, responden unik, jawaban valid per unsur, dan pembatalan yang sah. Unit analisis adalah pengiriman. Satu orang dapat mengisi lagi setelah 168 jam. Hasil dilaporkan sebagai agregat pengiriman. Tautan publik adalah responden yang memilih sendiri, sehingga laporan menyatakan kemungkinan bias terhadap warga yang mampu membuka tautan.

#### Inovasi

Inovasi berikut menjadi bagian rancangan sistem yang ditawarkan.

1. **Survei desa satu pintu, indeks tetap terpisah.** Warga mengisi satu halaman untuk layanan desanya. Perangkat daerah membaca IPKP dan IPAK pada dasbor, PDF, dan Excel tanpa menggabungkan keduanya.
2. **Paket pertanyaan dibekukan per konfigurasi.** Perubahan instrumen setelah survei dibuka tidak mengubah pertanyaan yang sedang dijawab warga dan tidak mengubah angka lama.
3. **Tautan dan QR tanpa identitas.** Token acak tidak dapat ditebak dan tidak berisi NIK. Di luar periode, pada saat jeda, atau saat kuota keras penuh, URL yang sama menjelaskan statusnya.
4. **Profil berlapis.** Pencarian berurutan dari basis lokal, API kependudukan, lalu isian manual. Tidak ada pencarian publik yang mengembalikan biodata lengkap hanya dari NIK. Bidang yang sudah tersimpan tidak diminta ulang.
5. **Jeda 168 jam yang terlihat warga.** Hitung mundur memakai waktu Jakarta. Pengiriman yang ditolak tidak menggeser waktu jeda.
6. **Agregasi yang tahan kiriman ganda.** Peristiwa dan perubahan angka ditulis bersama tanda terima. Pembaca memakai generasi angka yang sedang berlaku. Percobaan ulang tidak menambah agregat kedua kali.
7. **Laporan yang tetap dapat dibuka saat angka sedang disusun.** Halaman membuka cangkang lebih dulu. Angka berat menjadi pekerjaan antrean bila cache hidup, dan tetap dihitung dari basis data bila cache kosong. Konfigurasi yang belum mencapai target tidak masuk papan.
8. **Berkas laporan yang mengikuti saringan.** PDF memuat jumlah responden, indeks, komposisi, unsur, pendidikan, usia, dan pekerjaan untuk satu keluarga indeks. Matriks Excel memakai tiga lembar pelaporan mandiri pada level wilayah. Identitas tidak masuk Excel.
9. **Masukan menjadi pekerjaan unit.** Kasus dapat ditriase, ditugaskan, dilampiri bukti, diverifikasi, dan dibuka kembali. Skor survei tidak berubah saat tugas ditutup.
10. **Jejak yang terjaga.** Riwayat akses dan audit operasional dibaca dan diekspor sesuai izin. Sandi, NIK, token, dan profil mentah dipotong sebelum ditulis.

#### Dukungan Data

Metodologi bersandar pada ketentuan dan rumus berikut.

| Dasar | Pemakaian pada sistem | Penerapan |
| --- | --- | --- |
| Undang-Undang Nomor 25 Tahun 2009 Pasal 21 | 14 komponen standar pelayanan | Menjadi isi maklumat layanan pada tiap versi standar |
| PermenPANRB Nomor 15 Tahun 2014 | Pedoman standar pelayanan | Menjadi acuan penyusunan dan penerbitan versi standar |
| PermenPANRB Nomor 14 Tahun 2017 | Sembilan unsur, skala 1–4, bobot sama, konversi dikali 25 | Menjadi pola perhitungan nilai unsur dan indeks |
| Instrumen SPKP dan SPAK | Sembilan pertanyaan SPKP dan lima pernyataan SPAK | Dipasang pada konfigurasi survei. IPKP dan IPAK dihitung terpisah |
| Wilayah Kabupaten Banyuwangi | Kabupaten, kecamatan, desa, dan kelurahan | Menjadi master wilayah dan cakupan penugasan |
| Aturan pelaporan | Hanya konfigurasi yang target responden uniknya tercapai masuk dasbor dan laporan operasional | Pengiriman pada konfigurasi yang belum mencapai target tetap tersimpan |
| Perlindungan identitas | Enkripsi NIK, HMAC pencarian, dan pemisahan hak identitas | Identitas tidak masuk tautan, QR, log, grafik, atau ekspor umum |

Rumus yang dihitung sistem untuk tiap unsur:

- jumlah skor jawaban valid dibagi jumlah jawaban valid;
- indeks = rata-rata nilai unsur dengan bobot 1/n;
- nilai konversi = indeks × 25.

Tabel mutu yang dipakai:

| Nilai persepsi | Interval nilai | Interval konversi | Mutu | Kinerja |
| --- | --- | --- | --- | --- |
| 1 | 1,00 sampai sebelum 2,60 | 25,00–64,99 | D | Tidak baik |
| 2 | 2,60 sampai sebelum 3,0644 | 65,00–76,60 | C | Kurang baik |
| 3 | 3,0644 sampai sebelum 3,5324 | 76,61–88,30 | B | Baik |
| 4 | 3,5324–4,00 | 88,31–100,00 | A | Sangat baik |

---

## Rencana Kerja

Pelaksanaan dimulai 1 November 2026 dan selesai pada penyerahan 1 Desember 2026. Urutan di bawah ini menyusun pembangunan dari rancangan sampai sistem sesuai lingkup pekerjaan siap diserahkan.

### Program Kerja

| Program | Keluaran |
| --- | --- |
| 1. Rancangan dan aplikasi dasar | Batas modul, peran, beranda, masuk, dan kerangka panel |
| 2. Antarmuka publik | Direktori wilayah, standar pelayanan, halaman informasi, dan tampilan hasil |
| 3. Akses dan master | Enam peran, penugasan wilayah, katalog pendidikan, pekerjaan, dan domisili |
| 4. Standar, instrumen, dan konfigurasi | Versi 14 komponen, SPKP, SPAK, periode survei, token, dan QR |
| 5. Pengiriman survei | Profil, pencarian penduduk, jeda 168 jam, jawaban, dan agregasi |
| 6. Dasbor dan laporan | IPKP, IPAK, grafik, PDF, Excel, cuplikan, dan ekspor agregat |
| 7. Operasi lanjutan | Masukan, tindak lanjut, FAQ, statistik kunjungan, dan jejak audit |
| 8. Uji dan penyerahan | Uji alur utama keenam peran, perbaikan, dan serah terima sistem |

### Jadwal Kerja

| Periode | Pekerjaan | Keluaran |
| --- | --- | --- |
| 1–3 November 2026 | Pemahaman lingkup, rancangan modul, peran, dan alur survei | Rancangan sistem yang menjadi acuan pembangunan |
| 4–7 November 2026 | Aplikasi dasar serta kerangka situs publik dan panel | Beranda, masuk, dan kerangka halaman |
| 8–11 November 2026 | Akses, wilayah, dan master | Peran, penugasan wilayah, dan katalog isian |
| 12–14 November 2026 | Standar pelayanan, instrumen, dan konfigurasi survei | 14 komponen, 14 butir SPKP dan SPAK, token, dan QR |
| 15–18 November 2026 | Halaman survei dan identitas responden | Profil, pencarian penduduk, jeda 168 jam, dan pengiriman jawaban |
| 19–21 November 2026 | Agregasi dan dasbor | Empat angka laporan, indeks, dan grafik |
| 22–25 November 2026 | Laporan dan berkas | PDF IPKP, PDF IPAK, matriks Excel, cuplikan, dan ekspor |
| 26–28 November 2026 | Masukan, tindak lanjut, FAQ, kunjungan, dan jejak | Modul operasi dan audit |
| 29–30 November 2026 | Uji alur utama dan perbaikan | Hasil uji peran, survei, laporan, dan berkas |
| 1 Desember 2026 | Penyerahan | Sistem SUKMADES sesuai lingkup pekerjaan |

### Jangka Waktu Pelaksanaan

Jangka waktu pelaksanaan adalah **1 November 2026 sampai 1 Desember 2026**.

Minggu pertama menutup rancangan dan kerangka aplikasi. Minggu kedua menutup akses, standar, instrumen, dan konfigurasi survei. Minggu ketiga menutup pengiriman, agregasi, dan dasbor. Minggu keempat menutup laporan, masukan, tindak lanjut, serta jejak. Dua hari terakhir dipakai untuk uji dan perbaikan. Penyerahan dilakukan pada 1 Desember 2026.

---

## Organisasi dan Rencana Penggunaan Tenaga Ahli

### Uraian Tugas

| Posisi | Uraian tugas |
| --- | --- |
| Ketua tim | Menjaga lingkup, urutan kerja, dan kesesuaian hasil akhir dengan lingkup pekerjaan |
| Analis metodologi survei | Memisahkan standar pelayanan, SPKP, dan SPAK. Menetapkan rumus nilai unsur, bobot 1/n, konversi 25, empat angka laporan, dan pernyataan bias tautan publik |
| Analis sistem | Menyusun batas modul, alur konfigurasi, penerimaan jawaban, agregasi, dan kontrak laporan |
| Pengembang aplikasi | Membangun penyimpanan, kebijakan akses, survei, agregasi, antrean, ekspor, dan integrasi kependudukan |
| Pengembang antarmuka | Membangun situs publik bahasa Indonesia dan panel sesuai izin peran, termasuk dasbor, laporan, dan formulir survei |
| Analis keamanan data | Menjaga pemisahan NIK dari URL, log, QR, dan ekspor. Memisahkan hak identitas dari hak laporan. Menjaga jejak audit |
| Penguji | Menyusun dan menjalankan pengujian peran, survei, laporan, dan pemulihan pada basis uji yang terpisah dari data operasional |

### Organisasi

```text
Ketua tim
├── Analis metodologi survei
├── Analis sistem
│   ├── Pengembang aplikasi
│   └── Analis keamanan data
├── Pengembang antarmuka
└── Penguji
```

Ketua tim menerima hasil tiap posisi. Analis metodologi menetapkan cara angka dihitung. Pengembang aplikasi menerapkan aturan akses di server. Penguji memakai basis uji terpisah.

Di dalam sistem yang diserahkan, organisasi pengguna pemerintah terpasang sebagai berikut.

| Peran di aplikasi | Tugas operasional |
| --- | --- |
| Super Admin Kabupaten | Konfigurasi kabupaten, instrumen, pengguna, jeda survei, dan penerbitan hasil |
| Admin Kecamatan | Pemantauan, laporan, dan koordinasi tindak lanjut pada kecamatan yang ditugaskan |
| Admin Desa | Layanan, standar, dan pembuatan konfigurasi pada desa atau kelurahan yang ditugaskan |
| Reviewer | Antrean tinjauan pada wilayah yang ditugaskan |
| Pimpinan | Dasbor, laporan, dan ekspor agregat pada wilayah yang ditugaskan |
| Auditor | Jejak audit dan laporan pada wilayah yang ditugaskan |

### Fasilitas Penunjang

| Fasilitas | Kegunaan |
| --- | --- |
| PHP 8.4 dan Laravel | Aplikasi server dan aturan bisnis |
| MySQL 8 | Data wilayah, survei, agregat, antrean, dan jejak |
| Vue 3, Inertia, dan Tailwind | Antarmuka publik dan panel |
| ECharts | Grafik dasbor dan laporan |
| Antrean aplikasi | Agregasi, penyusunan papan laporan, PDF, dan Excel |
| Penjadwal aplikasi | Agregasi tertunda dan ringkasan kunjungan, serta pembersihan berkas ekspor |
| Disk privat | Berkas ekspor, bukti tindak lanjut, dan unduhan audit. Masa berkas ekspor tujuh hari |
| Brankas kunci | Kunci aplikasi, kunci basis data, kunci API penduduk, kunci sandi NIK, dan kunci HMAC terpisah |
| Basis uji terpisah | Pengujian yang menyegarkan skema hanya menyentuh basis uji |

### Jadwal Penugasan

Satu posisi dapat berlanjut ke minggu berikutnya. Volume orang-bulan mengikuti kebutuhan tiap minggu pada jangka waktu 1 November 2026 sampai 1 Desember 2026.

| Posisi | 1–7 Nov | 8–14 Nov | 15–21 Nov | 22–28 Nov | 29 Nov–1 Des |
| --- | --- | --- | --- | --- | --- |
| Ketua tim | Lingkup dan rancangan | Kendali master dan instrumen | Kendali alur survei | Kendali laporan | Uji dan penyerahan |
| Analis metodologi | Metodologi indeks | Instrumen SPKP dan SPAK | Rumus, target, dan jeda | Isi laporan IPKP dan IPAK | Tinjauan hasil uji |
| Analis sistem | Arsitektur modul | Skema standar dan konfigurasi | Agregasi dan identitas | Papan laporan dan antrean | Perbaikan temuan |
| Pengembang aplikasi | Kerangka aplikasi | Peran, standar, dan instrumen | Survei, profil, dan agregasi | Laporan, masukan, dan audit | Perbaikan dan pemasangan |
| Pengembang antarmuka | Kerangka halaman | Formulir standar dan konfigurasi | Halaman survei dan dasbor | Laporan, FAQ, dan grafik | Penyesuaian tampilan |
| Analis keamanan data | Rancangan perlindungan NIK | Izin dan jejak | Sensor profil dan QR | Ekspor tanpa identitas | Uji akses |
| Penguji | Rencana uji | Uji master dan akses | Uji survei dan jeda | Uji laporan dan berkas | Uji penerimaan |

---

## Kualifikasi Tenaga Ahli

Riwayat hidup, ijazah, dan sertifikat tenaga ahli dilampirkan pada dokumen personel.

### Tingkat Pendidikan

| Posisi | Pendidikan yang sesuai dengan tugas | Bukti pendidikan |
| --- | --- | --- |
| Ketua tim | Sistem informasi, ilmu komputer, atau manajemen proyek teknologi | Terlampir |
| Analis metodologi survei | Statistika, kebijakan publik, administrasi negara, atau bidang setara untuk metodologi survei layanan | Terlampir |
| Analis sistem | Sistem informasi atau ilmu komputer | Terlampir |
| Pengembang aplikasi | Sistem informasi, ilmu komputer, atau rekayasa perangkat lunak | Terlampir |
| Pengembang antarmuka | Sistem informasi, desain interaksi, atau ilmu komputer | Terlampir |
| Analis keamanan data | Sistem informasi, ilmu komputer, atau keamanan informasi | Terlampir |
| Penguji | Sistem informasi, ilmu komputer, atau penjaminan mutu perangkat lunak | Terlampir |

### Pengalaman Profesional

| Posisi | Pengalaman yang dibutuhkan | Peran pada pekerjaan ini | Riwayat |
| --- | --- | --- | --- |
| Ketua tim | Memimpin pembangunan sistem layanan publik sampai serah terima | Menjaga lingkup dan jadwal 1 November sampai 1 Desember 2026 | Terlampir |
| Analis metodologi survei | Menyusun indeks survei layanan dengan keluarga kuesioner yang terpisah | Menetapkan IPKP, IPAK, bobot 1/n, dan empat angka laporan | Terlampir |
| Analis sistem | Merancang alur data survei yang tahan pengiriman ganda | Menyusun agregasi, paket instrumen beku, dan saringan target | Terlampir |
| Pengembang aplikasi | Membangun aplikasi web dengan basis data relasional dan antrean | Membangun peran, survei, laporan, dan antrean laporan | Terlampir |
| Pengembang antarmuka | Membangun antarmuka bahasa Indonesia untuk warga dan petugas | Membangun situs publik, panel, formulir survei, dan grafik | Terlampir |
| Analis keamanan data | Melindungi identitas pada sistem survei | Menerapkan enkripsi NIK, HMAC, jejak audit, dan ekspor tanpa identitas | Terlampir |
| Penguji | Menguji peran dan alur bisnis pada basis yang terpisah dari data operasional | Menguji survei, jeda 168 jam, laporan, dan unggah bukti | Terlampir |

### Sertifikasi Profesional

Sertifikat dilampirkan bila dimiliki dan masih berlaku.

| Posisi | Sertifikasi yang dilampirkan bila ada | Nomor dan masa berlaku |
| --- | --- | --- |
| Ketua tim | Manajemen proyek atau tata kelola layanan teknologi | Terlampir |
| Analis metodologi survei | Statistika terapan atau manajemen survei | Terlampir |
| Pengembang aplikasi | Bahasa atau kerangka yang dipakai pada pekerjaan ini | Terlampir |
| Analis keamanan data | Keamanan informasi | Terlampir |
| Posisi lain | Sertifikat yang relevan dengan tugasnya | Terlampir |

### Penguasaan Bahasa Asing

Bahasa kerja pengguna adalah Indonesia. Bahasa Inggris dipakai untuk membaca dokumentasi kerangka teknis, bukan untuk kuesioner warga.

| Posisi | Penguasaan pada pekerjaan ini | Bukti |
| --- | --- | --- |
| Pengembang aplikasi dan analis sistem | Membaca dokumentasi teknis PHP, Laravel, MySQL, Vue, dan Inertia | Terlampir |
| Pengembang antarmuka | Menyusun seluruh antarmuka warga dan petugas dalam bahasa Indonesia | Terlampir |
| Analis metodologi survei | Menyajikan istilah indeks dan laporan dalam bahasa Indonesia | Terlampir |

### Penguasaan Bahasa Setempat

Bahasa antarmuka, label mutu, dan penjelasan survei memakai bahasa Indonesia. Waktu yang dilihat pengguna memakai zona Jakarta. Label unit membedakan desa dan kelurahan.

| Posisi | Bahasa pada sistem | Penguasaan personal |
| --- | --- | --- |
| Seluruh posisi yang berhadapan dengan naskah pengguna | Indonesia | Terlampir |
| Analis metodologi dan pengembang antarmuka | Istilah layanan desa, kecamatan, dan kelurahan dalam bahasa Indonesia | Terlampir |

### Pengenalan Situasi dan Kondisi di Lokasi Pekerjaan

Lokasi pekerjaan adalah layanan pemerintahan desa dan kelurahan di Kabupaten Banyuwangi. Rancangan sistem menjawab kondisi berikut.

| Situasi di lokasi | Tanggapan pada sistem |
| --- | --- |
| Layanan tersebar di banyak desa dan kelurahan di bawah kecamatan | Direktori wilayah, penugasan berjenjang, dan laporan dari kabupaten sampai konfigurasi |
| Warga mengisi lewat tautan atau QR | Token acak, pernyataan bias pada laporan, dan target sebagai sasaran operasional |
| Sebagian identitas dapat diambil dari layanan kependudukan daerah | Pencarian lokal dahulu, lalu API kependudukan, lalu isian manual yang statusnya belum terverifikasi |
| Satu warga dapat menilai layanan yang sama pada kunjungan berikutnya | Jeda 168 jam, riwayat tetap disimpan, dan pengiriman ulang tidak menambah responden unik target |
| Perangkat daerah membaca kualitas pelayanan dan persepsi antikorupsi secara terpisah | IPKP dan IPAK terpisah pada layar, PDF, dan Excel |
| Masukan dan nilai rendah perlu ditindaklanjuti di unit layanan | Kasus dan tugas pada cakupan wilayah petugas, tanpa mengubah indeks |
| Identitas penduduk perlu tetap pada lingkup yang berhak | Hak identitas terpisah, sensor pada daftar, dan ekspor agregat tanpa NIK |

---

## Penutup

Kami mengajukan pembangunan SUKMADES untuk Kabupaten Banyuwangi. Hasil akhir pekerjaan adalah situs publik, survei SPKP dan SPAK, standar pelayanan 14 komponen, dasbor dan laporan IPKP serta IPAK, masukan dan tindak lanjut, FAQ, statistik kunjungan, serta kendali akses berwilayah.

Pelaksanaan berlangsung dari 1 November 2026 sampai penyerahan pada 1 Desember 2026. Riwayat hidup tenaga ahli dilampirkan pada dokumen personel.
