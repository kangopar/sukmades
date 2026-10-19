# Metodologi survei SUKMADES

Dokumen ini memisahkan standar pelayanan, tiga instrumen survei, dan cara angka dihitung. Status verifikasi sumber ada di `docs/references.md`. Keputusan yang masih terbuka ada di `docs/decisions.md`.

## Tiga produk ukur

| Keluarga | Hasil | Konteks yang sudah dikenali                     | Pemakaian di SUKMADES                            |
| -------- | ----- | ----------------------------------------------- | ------------------------------------------------ |
| SKM      | IKM   | PermenPANRB 14/2017, pelaksana pelayanan publik | Dihitung hanya jika instrumen SKM diaktifkan     |
| SPKP     | IPKP  | Survei mandiri Zona Integritas                  | Laporan sendiri, tidak digabung ke IPAK atau IKM |
| SPAK     | IPAK  | Survei mandiri Zona Integritas                  | Laporan sendiri                                  |

Empat belas komponen standar pelayanan pada UU 25/2009 Pasal 21 adalah isi maklumat layanan. Jumlah itu bukan jumlah pertanyaan SKM, SPKP, atau SPAK.

Sembilan unsur SKM pada lampiran PermenPANRB 14/2017 yang terbaca dari salinan naskah:

1. Persyaratan.
2. Sistem, mekanisme, dan prosedur.
3. Waktu penyelesaian.
4. Biaya/tarif.
5. Produk spesifikasi jenis pelayanan.
6. Kompetensi pelaksana.
7. Perilaku pelaksana.
8. Penanganan pengaduan, saran, dan masukan.
9. Sarana dan prasarana.

Unsur 4 boleh diganti jika peraturan menyatakan layanan tanpa biaya. Unsur 6 dan 7 boleh diganti pada layanan berbasis situs. Penggantian itu adalah perubahan instrumen, bukan jawaban "tidak relevan" per responden. Instrumen pengganti tetap menyimpan sumber dan status verifikasi.

Ketentuan Zona Integritas tidak otomatis wajib bagi setiap survei desa. Konfigurasi baru memasang seluruh instrumen resmi yang aktif, yaitu SPKP dan SPAK pada D-033, tanpa pilihan manual. Lima pernyataan SPAK tetap belum dicocokkan ke lampiran SE Menteri PANRB Nomor 5 Tahun 2026 yang belum terbaca. Penetapan pemilik pada D-033 bukan verifikasi lampiran regulator.

## Status instrumen

Setiap instrumen menyimpan sumber, versi, status verifikasi, pertanyaan, pilihan, arah skor, bobot, dan kebijakan jawaban tidak relevan.

Pertanyaan adaptasi yang belum dicocokkan ke naskah resmi berstatus `draft`. Instrumen draft dapat dipasang pada konfigurasi. Instrumen draft tidak menjadi dasar indeks resmi. Membuka halaman survei dan menerbitkan hasil agregat adalah dua peristiwa yang berbeda. Lihat D-023.

Skor dinormalisasi ke arah yang sama sebelum ambang "terendah" diuji. Normalisasi dilakukan sekali menurut arah pada metadata. Jika responden memilih skor normalisasi terendah, alasan wajib diisi. Pada mockup, alasan paling panjang 500 karakter dan tidak sah bila hanya spasi. Bila pilihan berubah, alasan itu tidak masuk payload. Kritik dan saran berada setelah seluruh pertanyaan tertutup, paling panjang 1000 karakter, dan opsional.

Pada mockup, pertanyaan dibuka bertahap di halaman yang sama. Pertanyaan berikutnya tampil hanya setelah pertanyaan sebelumnya lengkap. Jawaban yang disembunyikan tidak dihitung selesai. Teks pertanyaan demo berstatus draft. Kelompok SPKP dan SPAK pada mockup bukan naskah resmi.

Halaman survei produksi membaca paket yang sudah dibekukan pada konfigurasi. Konfigurasi baru membekukan slot resmi `spkp` dan `spak` yang aktif, sehingga halaman menampilkan 14 pertanyaan: nomor 1–9 SPKP dan nomor 10–14 SPAK. Konfigurasi historis yang hanya terbukti sembilan jawaban tetap pada sembilan pertanyaan itu dan tidak diberi jawaban palsu. Membuka halaman atau mengirim jawaban tidak membuat katalog, tidak menetapkan verified, dan tidak menulis ulang bobot. Bobot tersimpan, termasuk pembulatan 0,1111 dan sisa 0,1112, tetap. D-033 tidak diubah. Kategori mutu belum dikunci. Lihat D-032, D-033, dan D-034.

## Penerimaan jawaban

Satu pengiriman menilai satu layanan pada satu konfigurasi. Konfigurasi itu milik satu desa atau satu kelurahan dan boleh memuat beberapa layanan unit tersebut.

Jawaban diterima hanya jika semua syarat ini benar:

- konfigurasi tidak dihapus;
- operasional tidak dijeda;
- waktu UTC sekarang berada pada `[mulai, akhir eksklusif)`;
- cooldown 168 jam sejak pengiriman berhasil terakhir sudah lewat;
- bila mode kuota keras aktif dan responden belum terhitung, jumlah responden unik belum mencapai target.

Mode bawaan adalah pemantauan. Tercapainya target pemantauan tidak mengubah status menjadi selesai. URL dan QR tetap dapat dibuka; di luar syarat di atas, halaman menampilkan status.

Akhir eksklusif adalah 00.00 `Asia/Jakarta` pada hari setelah tanggal selesai. Cooldown bawaan 168 jam dihitung dari stempel UTC pengiriman berhasil terakhir. Cooldown berlaku lintas layanan dalam konfigurasi yang sama. Halaman survei menampilkan sisa jeda sebagai hitungan mundur sampai stempel itu ditambah 168 jam. Pengiriman yang ditolak, termasuk karena cooldown, tidak menggeser cooldown dan tidak masuk angka pembatalan sah.

Retry dengan kunci idempotency yang sama, pada konfigurasi, identitas HMAC, paket, dan layanan yang sama, mengembalikan receipt yang sudah tersimpan walaupun periode sudah berakhir. Konteks lain pada kunci yang sama ditolak. Dua kiriman paralel untuk kunci yang sama menghasilkan satu pengiriman, satu peristiwa outbox, dan satu efek agregat. Pengiriman baru sebelum 168 jam ditolak. Tepat 168 jam diizinkan dan dihitung lagi tanpa menambah responden unik. Pencarian NIK menaikkan generasi sesi. Respons pencarian atau kirim dari generasi lama tidak menimpa konteks NIK yang lebih baru. NIK tidak disimpan pada hash, log, atau storage peramban.

Dua permintaan berbeda setelah cooldown sama-sama disimpan dan sama-sama dihitung. Kuota keras hanya menahan responden unik yang belum terhitung. Pembatalan pengiriman tidak mengosongkan `counted_at`, sehingga slot peserta yang sudah diterima tetap terpakai. Peserta itu masih dapat mengirim lagi setelah cooldown. Responden unik pada laporan dihitung dari pengiriman yang masih valid, bukan dari peserta yang pernah diterima dan bukan dari penjumlahan unik harian.

Gerbang manual produksi memakai daftar yang sama di halaman dan di server: nama, pendidikan, pekerjaan, jenis kelamin, usia, telepon, alamat, RT, RW, serta kode provinsi, kabupaten, kecamatan, dan desa. Sebelum tahap 7B, server hanya mewajibkan lima bidang pertama sementara halaman sudah mewajibkan seluruh daftar itu. Telepon tidak ada pada respons API kependudukan; warga tetap mengetikannya pada jalur manual dan setelah data API terbuka. Bidang yang server sudah simpan, termasuk yang ditampilkan tersensor, tidak diminta ulang. Daftar `missing` pada lookup tetap lima bidang inti untuk profil yang sebagian terisi. `timeout` tetap menolak simpan. `unauthorized` tetap membuka isian manual yang belum terverifikasi.

Alasan skor terendah dan pilihan tidak relevan mengikuti versi pertanyaan itu sendiri, bukan versi jangkar konfigurasi. Pilihan tidak relevan tidak mewajibkan alasan. Alasan yang kosong atau hanya spasi ditolak bila alasan wajib. Jumlah jawaban harus tepat sama dengan pertanyaan paket: konfigurasi 9+5 menolak sembilan saja, tiga belas, lima belas, duplikat, dan opsi milik pertanyaan lain. Metadata halaman, termasuk skor ternormalisasi, status draf, dan panjang alasan, berasal dari paket yang sama.

Penghapusan lunak menghentikan submit baru. Kontribusi yang sudah tersimpan tetap dihitung. Worker dan laporan membaca konfigurasi arsip hanya lewat lingkup proyeksi atau lingkup riwayat yang sudah lolos izin wilayah.

## Lookup identitas

Urutan: basis data responden, lalu API Smartkampung bila responden belum tersimpan, lalu input manual.

Manual hanya sah setelah provider mengembalikan `not_found`, atau saat respons `found` tidak memuat sebagian field. Field yang dilengkapi responden bersumber manual dan tidak berlabel terverifikasi. `timeout`, `unavailable`, `unauthorized`, dan respons tidak valid menghentikan alur tanpa menandai penduduk sebagai tidak ditemukan. Pengecualian D-026: provider produksi yang belum mengirim HTTP membuka isian manual dengan status `unavailable`, bukan `not_found`. D-027 menambah pengecualian `unauthorized`: akses API yang ditolak membuka isian manual yang belum terverifikasi, dan tetap bukan `not_found`.

Provider produksi mengirim `GET` sesuai D-027. Usia boleh dihitung dari tanggal lahir pada respons itu tanpa menyimpan tanggalnya. D-028 menyimpan jenis kelamin dari kode 1 dan 2, memuat ulang kode wilayah yang sudah tersimpan, dan menolak usia di luar 15–122 serta telepon yang bukan angka `08` sepanjang 10–12 digit. D-030 menyimpan sembilan pertanyaan Lampiran III pada SPKP id 1 dan lima pernyataan pemilik pada SPAK id 2. Tidak ada baris instrumen SKM. D-032 menampilkan keempat belas pertanyaan itu pada halaman survei. Setelah kirim berhasil, modal ucapan terima kasih tampil, lalu beranda terbuka setelah 3 detik. Pengujian memakai mock dan `Http::fake` dengan data fiktif.

Layar pengiriman dapat menampilkan field profil. Tidak ada lookup publik yang mengembalikan biodata lengkap hanya dari NIK. Keberhasilan lookup menunjukkan sumber data, bukan kepemilikan NIK. Data manual disimpan sebagai belum terverifikasi.

Domisili pada profil tidak mengganti desa atau kelurahan layanan pada konfigurasi.

## Angka yang wajib terpisah

Setiap laporan menampilkan sekaligus:

- jumlah pengiriman valid;
- jumlah responden unik;
- jumlah jawaban valid per unsur;
- jumlah pengiriman yang dibatalkan secara sah.

Unit analisis adalah pengiriman survei. Satu orang dapat berkontribusi beberapa kali setelah cooldown 168 jam. Semua riwayat tetap disimpan. Laporan tidak menyebut hasilnya sebagai rata-rata unik penduduk atau sampel acak yang representatif.

Denominator satu unsur adalah jumlah jawaban valid unsur itu pada seluruh pengiriman valid dalam cakupan laporan. Jawaban tidak relevan keluar dari denominator unsur itu sesuai kebijakan instrumen dan tidak diberi skor nol. Pembatalan sah mengurangi kontribusi pengiriman tersebut tepat satu kali.

IKM, IPKP, dan IPAK direkonsiliasi terhadap angka di atas. Perubahan versi instrumen atau revisi standar tidak menghitung ulang pengiriman lama dengan definisi baru. Tiap pengiriman menyimpan versi yang berlaku saat dikirim.

## Perhitungan laporan

Sejak Tahap 6, laporan operasional membaca agregasi server. Unit analisis tetap pengiriman valid. Sejak D-036, dasbor dan laporan operasional hanya memasukkan konfigurasi yang responden unik terhitungnya sudah mencapai `target_unique`. Target kosong atau nol tidak tercapai. Pengiriman pada konfigurasi yang belum tercapai tetap tersimpan, tetapi tidak masuk agregat, grafik, responden terakhir, maupun tabel konfigurasi. Menu Laporan mengunduh PDF SPKP dan PDF SPAK. Matriks Excel tersedia pada level kabupaten, kecamatan, dan desa atau kelurahan, dan ditolak bila filter sudah masuk layanan atau konfigurasi. PDF satu keluarga memuat jumlah responden, indeks keluarga itu, komposisi kelamin, unsur pelayanan, pendidikan, usia, dan pekerjaan. Kartu demografi menghitung pengiriman, bukan indeks campuran keluarga. Kelamin digambar sebagai setengah lingkaran, pendidikan sebagai donat, usia sebagai garis, dan pekerjaan sebagai batang. Kartu indeks menampilkan skor dan predikat huruf dari tabel interval salinan di bagian perhitungan IKM, misalnya D (Tidak Baik). Tabel itu belum dicocokkan ke Berita Negara, jadi predikat pada PDF bukan penutupan D-012. Judul PDF memakai kepanjangan indeks: Indeks Persepsi Kualitas Pelayanan untuk SPKP dan Indeks Persepsi Anti Korupsi untuk SPAK. Di bawahnya tertulis Kabupaten Banyuwangi. Kecamatan dan desa atau kelurahan berada pada satu baris, dipisah tanda hubung bila keduanya terbuka. Layanan dan konfigurasi juga satu baris. Tahun tertulis sendiri; triwulan yang dipilih tertulis sebagai Tahun 2026 - Tribulan Pertama, Kedua, Ketiga, atau Keempat. Header hanya berbingkai, tanpa warna isi. Pendidikan, usia, dan pekerjaan berada pada satu baris. Halaman berwarna putih, tanpa sampul kosong. Tabel paling bawah PDF mengikuti filter yang sedang terbuka dan judul kolomnya tidak diulang. Kabupaten tanpa filter menampilkan kecamatan. Filter kecamatan, atau beranda kecamatan, menampilkan desa atau kelurahan. Filter desa menampilkan layanan. Filter layanan menampilkan konfigurasi. Filter konfigurasi menampilkan seluruh pengiriman keluarga itu, bukan hanya lima belas, dengan kolom nama, tanggal, nomor, unit, layanan, unsur, dan total skor. Baris itu digambar langsung pada halaman PDF supaya berkas tetap dapat diunduh ketika respondennya banyak. Huruf tabel lebih kecil dan turun baris sehingga kata tidak dipotong. Header kop memakai huruf kapital. NRR dan indeks per baris tidak dicetak. Kaki tabel memuat jumlah, NRR rata-rata, NRR terbilang, dan indeks. Nama dan nomor terisi hanya untuk super admin, sama seperti dasbor. Peran lain melihat penanda tersembunyi. NIK tidak dicetak. Excel tetap tanpa identitas. Hitungan poster disimpan sampai watermark proyeksi berubah, supaya unduhan berikutnya tidak memindai ringkasan harian dari awal. Excel mengikuti tiga lembar template pelaporan mandiri: Matriks, Hasil Rekapitulasi, dan Penyamaan Indikator Survei. Dua pertanyaan persyaratan memakai indeks unsur persyaratan yang sama, dan dua pertanyaan sistem memakai indeks unsur sistem yang sama, karena lembar penyamaan memetakan keduanya ke satu pertanyaan IKM. Aduan dan sarana mengikuti label unsur, bukan urutan posisi 8 dan 9. Kolom IKM adalah indeks SPKP. Lima kolom anti korupsi tetap terpisah. IPKP dan IPAK tidak digabung. Kartu indeks mencetak predikat dari interval salinan; itu bukan penetapan mutu resmi.

Untuk tiap unsur:

- `S_e` adalah jumlah skor normalisasi jawaban valid.
- `C_e` adalah jumlah jawaban valid.
- `NRR_e = S_e / C_e`.
- `C_e` nol membuat `NRR_e` tidak tersedia. Hasil itu bukan nol.
- Jawaban tidak relevan mengikuti instrumen dan tidak masuk `S_e` maupun `C_e`.
- Pertanyaan masuk unsur menurut metadata instrumen.

Indeks mengikuti kebijakan skor berversi: `I = Σ(w_e × NRR_e)`. D-012 belum mengunci 0,11 atau 1/n. Mesin hanya memakai bobot eksplisit yang tersimpan, dan hanya pada blok yang berlabel simulasi. Bobot, konversi, pembulatan, dan kategori mutu tetap terpisah. Konversi simulasi mengalikan indeks dengan 25. Kategori mutu resmi tidak dikodekan dan berstatus tidak tersedia. Kebijakan yang dapat diaktifkan adalah `one-question-per-element`: tiap unsur punya tepat satu pertanyaan, bobot unsur berjumlah 1, dan arah skor semakin tinggi semakin baik. Beberapa pertanyaan pada satu unsur tetap boleh disimpan sebagai draf, tetapi tidak mengambil slot rilis karena penyebut unsur akan menjumlahkan jawaban itu tanpa kebijakan rata-rata yang disepakati. Template Excel tetap pemetaan metadata, bukan batas jumlah pertanyaan katalog.

Gabungan wilayah menjumlahkan `S_e` dan `C_e`, lalu membagi. Rata-rata indeks desa tidak dipakai. Dua jawaban bernilai 1 dan satu jawaban bernilai 4 menghasilkan 6/3 = 2, bukan rata-rata 2,5.

SKM/IKM, SPKP/IPKP, dan SPAK/IPAK dihitung terpisah. Instrumen yang masih draf tidak masuk laporan resmi. IPKP dan IPAK pada instrumen yang ditetapkan D-033 berstatus resmi. Indeks SKM tetap tertunda. Kategori mutu tetap terbuka pada D-012. Kalimat lama bahwa seluruh indeks resmi tertunda selama D-012 tidak berlaku lagi untuk IPKP dan IPAK.

Pengiriman keluarga hanya menghitung submission yang cakupan keluarganya lengkap. Pengiriman lama tanpa status cakupan tetap dihitung pada keluarga yang ada di paketnya. Pengiriman historis yang tidak menjawab SPAK tidak dihitung sebagai SPAK lengkap. Total lintas keluarga menghitung tiap `submission_id` sekali. Responden unik memakai `COUNT DISTINCT` pada rentang filter, bukan jumlah unik harian.

Kesegaran `mutakhir` berarti watermark proyeksi sudah menyusul. `tertunda` berarti masih ada peristiwa yang belum diproses, dan angka yang tampil adalah data sementara sampai waktu watermark. `usang` berarti proyeksi belum punya watermark. Ketiganya bukan persetujuan publikasi. `published_at` pada cuplikan tetap jalur terbit yang terpisah. Null, nol, tertunda, dan usang tidak disamakan.

Filter wilayah, kecamatan, unit, layanan, konfigurasi, keluarga, versi, tanggal, zona waktu, dan status arsip divalidasi di server. Tanggal rusak dan rentang terbalik ditolak. Cuplikan menyimpan payload beserta cakupan, filter, versi, watermark, dan definisi metrik. Payload itu tidak diubah ketika data kemudian berubah. Ekspor menulis berkas dari payload yang ditangkap saat permintaan, bukan dari compose ulang. Izin diperiksa lagi saat proses dan unduh. Berkas CSV privat berlaku tujuh hari, di-stream saat diunduh, dan dibersihkan oleh `exports:purge`. Identitas bukan isi ekspor laporan.

## Perhitungan IKM yang sudah terbaca

Dari salinan lampiran PermenPANRB 14/2017, langkah yang terbaca adalah:

1. Tiap unsur memiliki bobot. Contoh sembilan unsur digambarkan sebagai bobot rata-rata tertimbang 0,11.
2. Nilai rata-rata dihitung per unsur.
3. Nilai unit memakai rata-rata tertimbang.
4. Hasil dikalikan 25 agar berada pada skala 25–100.
5. Jumlah bobot, jika diubah, tetap 1.
6. Mutu dibaca dari tabel interval lampiran.

Tabel yang terbaca dari salinan, belum dicocokkan ke Berita Negara Tahun 2017 Nomor 708:

| Nilai persepsi | Interval     | Interval konversi | Mutu | Kinerja     |
| -------------- | ------------ | ----------------- | ---- | ----------- |
| 1              | 1,00–2,5996  | 25,00–64,99       | D    | Tidak baik  |
| 2              | 2,60–3,064   | 65,00–76,60       | C    | Kurang baik |
| 3              | 3,0644–3,532 | 76,61–88,30       | B    | Baik        |
| 4              | 3,5324–4,00  | 88,31–100,00      | A    | Sangat baik |

Salinan tabel menyisakan celah di antara batas, misalnya setelah 2,5996 sebelum 2,60. Celah itu belum ditafsirkan. Mesin agregasi tetap tidak mengunci rumus atau batas mutu. Kartu PDF hanya menampilkan kata kinerja dari tabel salinan di atas. D-012 tetap terbuka sampai tata letak lampiran pada Berita Negara Tahun 2017 Nomor 708 dicek ulang. Pemakaian 0,11 alih-alih pecahan 1/9 masih merupakan keputusan terbuka: 0,11 kali 9 tidak tepat 1.

## Sampling dan bias

Target responden adalah sasaran operasional, bukan bukti keterwakilan. PermenPANRB 14/2017 menyebut penarikan acak dan menyediakan tabel Krejcie dan Morgan sebagai salah satu cara menentukan besaran sampel. Tautan publik serta QR adalah responden yang memilih sendiri.

Laporan wajib memuat metode sampling yang dikonfigurasi, populasi pengguna layanan jika diketahui, dan pernyataan bahwa tautan publik dapat bias terhadap warga yang mampu mengakses tautan tersebut. Jika metode tidak diisi, laporan menyatakan bahwa metode belum ditetapkan. Karena satu orang dapat mengirim lebih dari sekali, laporan juga menyatakan bahwa angkanya adalah agregat pengiriman, bukan rata-rata unik penduduk.

## Skenario pemeriksaan

Skenario ini wajib ada pada pengujian Tahap 5 dan Tahap 6. Agregasi diuji di `tests/Feature/SurveyAggregationTest.php`. Rumus, responden unik, cakupan, identitas, ekspor, pencabutan izin, cuplikan, dan rekonsiliasi diuji di `tests/Feature/SurveyReportTest.php`. Fondasi laporan tahap 7C diuji di `tests/Feature/ReportFoundationTest.php`.

- Responden yang sama mengirim setelah 168 jam: kedua pengiriman dihitung.
- Pengiriman sebelum 168 jam ditolak dan tidak menggeser cooldown.
- Retry submit tidak menambah pengiriman atau agregasi.
- Retry worker tidak menambah nilai dua kali.
- Responden yang sama memilih layanan berbeda setelah cooldown: tiap layanan mendapat kontribusinya.
- Responden unik pada konfigurasi itu tetap satu.
- Denominator unsur memakai seluruh jawaban valid pengiriman yang masuk cakupan.
- Pembatalan dan pemulihan diproses tepat satu kali, dengan alasan serta audit, tanpa hard-delete.
- Kritik dan saran serta alasan nilai rendah menjadi case operasional setelah pengiriman tersimpan. Case merujuk teks asli dan tidak menyalinnya. Jawaban bernilai tanpa alasan tidak menjadi case alasan rendah. Daftar case tidak memakai ambang D-036. Menutup case tidak mengubah kontribusi atau indeks. Wilayah case adalah unit layanan, bukan domisili responden.
- Menutup atau membuka kembali tugas tidak menghapus komentar, alasan, atau kontribusi skor. Case yang ditautkan mengikuti transisi tugas. Pemberitahuan tugas hanya ada di dalam aplikasi.
- Field API yang tidak ada dapat dilengkapi dan tidak menggagalkan pengiriman sebelum ada kesempatan itu.
- Data manual tidak diberi label terverifikasi.
- Domisili yang berbeda dari desa layanan tidak mengubah layanan yang dinilai.
- API key dan identitas tidak muncul di dokumentasi, fixture, log, shared props, atau ekspor umum.

## Publikasi

Halaman hasil publik menampilkan skor IPKP dan IPAK dari pengiriman terhitung pada konfigurasi yang responden uniknya sudah mencapai target. Kartu indeks, batang nilai rata-rata unsur, serta tabel kecamatan dan desa memakai jumlah unsur yang sama: `S_e` dan `C_e` dijumlahkan lalu dibagi, bukan rata-rata indeks desa. Konfigurasi di bawah target tetap tersimpan, dihitung sebagai belum masuk skor, dan tidak muncul di tabel. Cuplikan panel tetap jalur terbit terpisah dan tidak menjadi syarat angka publik. Data demo dan identitas responden tidak ikut terbit. Predikat mutu tidak ditampilkan selama D-012 terbuka. Peran penyetuju cuplikan untuk role selain Super Admin belum ditetapkan pada D-014.