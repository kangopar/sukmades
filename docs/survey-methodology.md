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

Ketentuan Zona Integritas tidak otomatis wajib bagi setiap survei desa. SPKP dan SPAK aktif hanya pada konfigurasi yang memang memakai instrumen itu. Teks pertanyaan, arah skor, dan bobot SPKP/SPAK belum dimasukkan karena lampiran SE Menteri PANRB Nomor 5 Tahun 2026 belum berhasil dibaca.

## Status instrumen

Setiap instrumen menyimpan sumber, versi, status verifikasi, pertanyaan, pilihan, arah skor, bobot, dan kebijakan jawaban tidak relevan.

Pertanyaan adaptasi yang belum dicocokkan ke naskah resmi berstatus `draft`. Instrumen draft dapat dipasang pada konfigurasi. Instrumen draft tidak menjadi dasar indeks resmi. Membuka halaman survei dan menerbitkan hasil agregat adalah dua peristiwa yang berbeda. Lihat D-023.

Skor dinormalisasi ke arah yang sama sebelum ambang "terendah" diuji. Normalisasi dilakukan sekali menurut arah pada metadata. Jika responden memilih skor normalisasi terendah, alasan wajib diisi. Pada mockup, alasan paling panjang 500 karakter dan tidak sah bila hanya spasi. Bila pilihan berubah, alasan itu tidak masuk payload. Kritik dan saran berada setelah seluruh pertanyaan tertutup, paling panjang 1000 karakter, dan opsional.

Pada mockup, pertanyaan dibuka bertahap di halaman yang sama. Pertanyaan berikutnya tampil hanya setelah pertanyaan sebelumnya lengkap. Jawaban yang disembunyikan tidak dihitung selesai. Teks pertanyaan demo berstatus draft. Kelompok SPKP dan SPAK pada mockup bukan naskah resmi.

Halaman survei produksi menampilkan 14 pertanyaan setelah gerbang profil pada D-025, bukan subset instrumen konfigurasi. Nomor 1–9 mengikuti contoh kuesioner Lampiran III pada instrumen SPKP: sarana dan prasarana 8, penanganan pengaduan 9. Nomor 10–14 adalah lima pernyataan SPAK. Daftar unsur Lampiran III di atas tetap mengikuti badan lampiran. Pemilik menetapkan kedua instrumen resmi pada D-033. Bobot tiap unsur sama di dalam instrumennya. IPKP dan IPAK tetap terpisah. Kategori mutu belum dikunci. Formulir konfigurasi sejak D-034 memasang seluruh instrumen resmi itu tanpa pilihan manual. Lihat D-032, D-033, dan D-034.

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

Retry dengan kunci idempotency yang sama menghasilkan pengiriman yang sudah tersimpan, bukan baris baru. Dua permintaan berbeda setelah cooldown sama-sama disimpan dan sama-sama dihitung. Kuota keras hanya menahan responden unik yang belum terhitung. Pembatalan pengiriman tidak mengosongkan `counted_at`, sehingga slot peserta yang sudah diterima tetap terpakai. Peserta itu masih dapat mengirim lagi setelah cooldown. Responden unik pada laporan dihitung dari pengiriman yang masih valid, bukan dari peserta yang pernah diterima dan bukan dari penjumlahan unik harian.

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

Sejak Tahap 6, laporan operasional membaca agregasi server. Unit analisis tetap pengiriman valid.

Untuk tiap unsur:

- `S_e` adalah jumlah skor normalisasi jawaban valid.
- `C_e` adalah jumlah jawaban valid.
- `NRR_e = S_e / C_e`.
- `C_e` nol membuat `NRR_e` tidak tersedia. Hasil itu bukan nol.
- Jawaban tidak relevan mengikuti instrumen dan tidak masuk `S_e` maupun `C_e`.
- Pertanyaan masuk unsur menurut metadata instrumen.

Indeks mengikuti kebijakan skor berversi: `I = Σ(w_e × NRR_e)`. D-012 belum mengunci 0,11 atau 1/n. Mesin hanya memakai bobot eksplisit yang tersimpan, dan hanya pada blok yang berlabel simulasi. Bobot, konversi, pembulatan, dan kategori mutu tetap terpisah. Konversi simulasi mengalikan indeks dengan 25. Kategori mutu resmi tidak dikodekan dan berstatus tidak tersedia.

Gabungan wilayah menjumlahkan `S_e` dan `C_e`, lalu membagi. Rata-rata indeks desa tidak dipakai. Dua jawaban bernilai 1 dan satu jawaban bernilai 4 menghasilkan 6/3 = 2, bukan rata-rata 2,5.

SKM/IKM, SPKP/IPKP, dan SPAK/IPAK dihitung terpisah. Instrumen yang masih draf tidak masuk laporan resmi. Selama D-012 terbuka, angka pengiriman, responden unik, jawaban, distribusi, dan tren dapat final bila antrean agregasi sudah menyusul. Indeks resmi tetap tertunda.

Laporan menampilkan cutoff, lag, `updated_at`, dan status sementara atau final. Satu orang dapat berkontribusi lebih dari sekali. Angka itu bukan rata-rata unik penduduk.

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

Salinan tabel menyisakan celah di antara batas, misalnya setelah 2,5996 sebelum 2,60. Celah itu belum ditafsirkan. Rumus dan batas mutu tidak dikodekan sebelum tata letak lampiran pada Berita Negara Tahun 2017 Nomor 708 dicek ulang. Pemakaian 0,11 alih-alih pecahan 1/9 masih merupakan keputusan terbuka: 0,11 kali 9 tidak tepat 1.

## Sampling dan bias

Target responden adalah sasaran operasional, bukan bukti keterwakilan. PermenPANRB 14/2017 menyebut penarikan acak dan menyediakan tabel Krejcie dan Morgan sebagai salah satu cara menentukan besaran sampel. Tautan publik serta QR adalah responden yang memilih sendiri.

Laporan wajib memuat metode sampling yang dikonfigurasi, populasi pengguna layanan jika diketahui, dan pernyataan bahwa tautan publik dapat bias terhadap warga yang mampu mengakses tautan tersebut. Jika metode tidak diisi, laporan menyatakan bahwa metode belum ditetapkan. Karena satu orang dapat mengirim lebih dari sekali, laporan juga menyatakan bahwa angkanya adalah agregat pengiriman, bukan rata-rata unik penduduk.

## Skenario pemeriksaan

Skenario ini wajib ada pada pengujian Tahap 5 dan Tahap 6. Agregasi diuji di `tests/Feature/SurveyAggregationTest.php`. Rumus, responden unik, cakupan, identitas, ekspor, pencabutan izin, cuplikan, dan rekonsiliasi diuji di `tests/Feature/SurveyReportTest.php`.

- Responden yang sama mengirim setelah 168 jam: kedua pengiriman dihitung.
- Pengiriman sebelum 168 jam ditolak dan tidak menggeser cooldown.
- Retry submit tidak menambah pengiriman atau agregasi.
- Retry worker tidak menambah nilai dua kali.
- Responden yang sama memilih layanan berbeda setelah cooldown: tiap layanan mendapat kontribusinya.
- Responden unik pada konfigurasi itu tetap satu.
- Denominator unsur memakai seluruh jawaban valid pengiriman yang masuk cakupan.
- Pembatalan dan pemulihan diproses tepat satu kali, dengan alasan serta audit, tanpa hard-delete.
- Field API yang tidak ada dapat dilengkapi dan tidak menggagalkan pengiriman sebelum ada kesempatan itu.
- Data manual tidak diberi label terverifikasi.
- Domisili yang berbeda dari desa layanan tidak mengubah layanan yang dinilai.
- API key dan identitas tidak muncul di dokumentasi, fixture, log, shared props, atau ekspor umum.

## Publikasi

Hanya hasil agregat yang persetujuan publikasinya sudah diberikan yang tampil di halaman publik. Persetujuan itu terpisah dari status terbit konfigurasi survei. Angka internal, data demo, dan identitas responden tidak ikut terbit. Peran penyetuju hasil belum ditetapkan pada D-014.
