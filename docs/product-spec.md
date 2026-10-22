# Spesifikasi produk SUKMADES

**SUKMADES** adalah sistem Survei Kepuasan Masyarakat atas Layanan Pemerintahan Desa Kabupaten Banyuwangi.

Dokumen ini adalah spesifikasi perilaku. Versi runtime, batas modul, dan bukti regulasi ada di `docs/architecture.md`, `docs/survey-methodology.md`, `docs/decisions.md`, dan `docs/references.md`. Keadaan pemasangan ada di bagian akhir dokumen ini.

## Pengguna dan bahasa

Antarmuka publik dan panel memakai bahasa Indonesia. Waktu yang dilihat pengguna memakai `Asia/Jakarta`. Timestamp di basis data disimpan dalam UTC.

## Halaman publik

- Beranda.
- Direktori kecamatan.
- Daftar desa dan kelurahan pada satu kecamatan.
- Profil desa atau kelurahan.
- Daftar layanan unit tersebut.
- Detail standar pelayanan yang sedang dipublikasikan.
- Daftar survei aktif.
- Formulir survei lewat URL bertoken.
- Status survei pada URL yang sama ketika pengiriman tidak diterima.
- Tentang, FAQ, Kontak, dan Kebijakan Privasi.
- Hasil agregat IPKP dan IPAK dari pengiriman terhitung pada konfigurasi yang sudah mencapai target responden. Cuplikan panel tetap jalur terbit terpisah. Lihat D-014 dan D-036.

URL survei tetap ada di luar periode. Halaman menampilkan status, bukan formulir kosong yang seolah masih menerima jawaban.

## Wilayah

Desa dan kelurahan adalah dua jenis unit, bukan satu tabel yang dibedakan hanya lewat nama. Keduanya berada di bawah kecamatan, dan kecamatan berada di bawah kabupaten.

Data produksi memakai kode wilayah resmi. Impor wajib menyimpan kode, jenis unit, dan rujukan sumbernya. Data percobaan memakai wilayah fiktif, kode berawalan `DEMO`, dan tidak boleh memakai kode wilayah nyata. Laporan resmi mengecualikan data `DEMO`.

## Role dan cakupan

Role berikut tidak otomatis menentukan wilayah yang boleh diakses. Setiap penugasan membawa scope: kabupaten, satu atau lebih kecamatan, atau satu atau lebih unit desa/kelurahan.

| Role                  | Fungsi                                             |
| --------------------- | -------------------------------------------------- |
| Super Admin Kabupaten | Mengelola seluruh konfigurasi kabupaten            |
| Admin Kecamatan       | Mengelola data dalam kecamatan yang ditugaskan     |
| Admin Desa            | Mengelola unit desa atau kelurahan yang ditugaskan |
| Reviewer              | Menilai pengajuan standar dan konfigurasi survei   |
| Pimpinan              | Membaca laporan dan hasil sesuai scope             |
| Auditor               | Membaca jejak audit dan laporan sesuai scope       |

Policy dan filter data berjalan di server. Menyembunyikan menu tidak cukup.

Hak `respondent.identity.view` terpisah dari hak membaca laporan. Membaca IKM, IPKP, atau IPAK tidak membuka NIK, nama, alamat, atau kontak responden. Pembukaan identitas dicatat di jejak audit.

Pengaju standar pelayanan tidak dapat menyetujui pengajuannya sendiri. Aturan yang sama berlaku untuk persetujuan konfigurasi survei. Jika satu akun memiliki dua role, pemeriksa persetujuan tetap membandingkan identitas pengaju dan penyetuju.

## Standar pelayanan

Setiap layanan memiliki versi standar. Komponen mengikuti Pasal 21 Undang-Undang Nomor 25 Tahun 2009, bukan daftar pertanyaan survei:

1. Dasar hukum.
2. Persyaratan.
3. Sistem, mekanisme, dan prosedur.
4. Jangka waktu penyelesaian.
5. Biaya/tarif.
6. Produk pelayanan.
7. Sarana, prasarana, dan/atau fasilitas.
8. Kompetensi pelaksana.
9. Pengawasan internal.
10. Penanganan pengaduan, saran, dan masukan.
11. Jumlah pelaksana.
12. Jaminan pelayanan.
13. Jaminan keamanan dan keselamatan pelayanan.
14. Evaluasi kinerja pelaksana.

Perbedaan redaksi pada lampiran PermenPANRB Nomor 15 Tahun 2014 dicatat di `docs/references.md`. Label produk memakai daftar di atas.

Alur versi:

`draft` → `diajukan` → `disetujui` atau `perlu revisi` → `dipublikasikan` → `diarsipkan`

Versi yang sudah terbit tidak diedit di tempat. Perubahan membuat revisi baru. Revisi lama yang sudah dipakai survei tetap dapat dibaca. `perlu revisi` mengembalikan naskah ke pengaju dan tidak memublikasikan versi itu.

## Konfigurasi survei

Satu konfigurasi dimiliki satu desa atau kelurahan. Sejak D-034 formulir memilih satu layanan aktif pada unit itu. Satu pengiriman menilai layanan itu.

Field konfigurasi:

- Nama. Kode dibuat server dari kode layanan dan tahun mulai.
- Unit desa atau kelurahan.
- Satu layanan aktif pada unit itu. Revisi standar terbit yang terbaru dipasang.
- Seluruh instrumen resmi yang aktif, tanpa pilihan manual. Draf tidak dipasang.
- Tanggal mulai dan tanggal selesai.
- Target responden unik.
- Mode target tidak diisi pada formulir. Konfigurasi baru memakai pemantauan.
- Metode sampling dan populasi pengguna layanan jika diketahui.
- Cooldown.
- Kebijakan respons berulang.
- Status review dan publikasi konfigurasi.
- Status jeda.
- Persetujuan publikasi hasil agregat, terpisah dari publikasi konfigurasi.
- Token publik acak.

Mencapai target pada mode pemantauan tidak menutup survei. Target dan kuota keras dihitung dari responden unik. Pengiriman ulang setelah cooldown tidak menambah pencapaian target. Kuota keras menolak responden unik baru setelah target tercapai, tetapi URL tetap menampilkan status kuota. Pengiriman ulang yang sudah lolos cooldown tetap dapat diterima.

Pengiriman diterima hanya jika konfigurasi tidak dihapus, tidak dijeda, waktu sekarang berada dalam rentang aktif, cooldown 168 jam sudah lewat, dan kuota keras masih mengizinkan responden itu. Menyimpan konfigurasi langsung membuat halaman survei dapat diakses. Lihat D-023. Retry dengan kunci idempotency yang sama mengembalikan pengiriman yang sudah ada.

Membuka survei agar menerima jawaban tidak sama dengan menerbitkan cuplikan di panel. Halaman hasil publik menampilkan skor dari pengiriman terhitung pada konfigurasi yang sudah mencapai target, tanpa menunggu cuplikan. Susunannya kartu indeks, batang nilai rata-rata unsur, tabel kecamatan, dan tabel desa atau kelurahan, dengan tab IPKP dan IPAK. Peran yang boleh menjeda survei dan peran yang menyetujui cuplikan panel belum ditetapkan untuk role selain Super Admin. Lihat D-014 dan D-036.

Tanggal selesai mencakup seluruh hari terakhir menurut WIB. Batas atas bersifat eksklusif pada pukul 00.00 WIB hari berikutnya. Contoh: selesai 8 Oktober 2026 berarti masih aktif sampai sebelum 9 Oktober 2026 pukul 00.00 WIB, yaitu sebelum 8 Oktober 2026 pukul 17.00 UTC.

Tautan dan QR mengarah ke URL dengan token acak yang tidak dapat ditebak. Token bukan NIK dan bukan identitas berurutan.

Target jumlah responden tidak membuktikan sampel representatif. Metode sampling dan bias tautan publik wajib tampil pada laporan.

## Identitas responden

Urutan lookup:

1. Basis data responden SUKMADES. Jika responden sudah tersimpan, field itu dipakai dan API tidak dipanggil.
2. API Smartkampung, hanya bila basis data belum memiliki responden.
3. Input manual bila API menyatakan `not_found`, atau untuk field yang tidak ada pada respons `found`.

NIK adalah string 16 digit, termasuk nol di depan. NIK tidak masuk URL, log aplikasi, analytics, QR, browser storage, atau Inertia shared props.

Hasil lookup dibedakan:

- `not_found`
- `timeout`
- `unavailable`
- `unauthorized`
- respons API tidak valid

`timeout`, `unavailable`, `unauthorized`, dan respons tidak valid bukan `not_found`. `timeout`, body non-sukses, dan respons tidak valid tidak membuka jalur manual. `unauthorized` membuka isian manual yang belum terverifikasi. Lihat D-027.

Endpoint dan app name Smartkampung ada di D-015. Method, path NIK, dan bentuk sukses ada di D-027. API key tidak ditulis di repository. Pemanggilan memakai `config('smartkampung')`.

NIK disimpan terenkripsi. Pencarian memakai HMAC-SHA256 dengan secret khusus, terpisah dari kunci enkripsi dan dari `APP_KEY`. Nama, telepon, dan alamat ikut dilindungi lewat penyimpanan serta izin `respondent.identity.view`. Data manual, termasuk field yang tidak diisi API lalu dilengkapi responden, berstatus belum terverifikasi. Sumber tiap field dicatat.

Lookup yang berhasil menunjukkan sumber data, bukan bukti kepemilikan NIK. Lihat D-013. Formulir pengiriman dapat menampilkan field profil agar responden melengkapi kekosongan. Tidak ada pencarian publik yang mengembalikan biodata lengkap hanya dari NIK.

Satu NIK tidak dapat mengirim lagi pada konfigurasi yang sama sebelum 168 jam sejak pengiriman terakhir yang berhasil. Larangan itu berlaku lintas layanan di dalam konfigurasi tersebut. Setelah cooldown, pengiriman baru dihitung lagi. Selama jeda, halaman survei menampilkan pemberitahuan dan hitungan mundur sampai waktu pengiriman berikutnya, dalam zona `Asia/Jakarta`.

## Profil responden

Profil tersimpan terpisah dari respons survei. Setiap pengiriman menyimpan referensi identitas dan snapshot analitik minimum: pendidikan, pekerjaan, jenis kelamin, usia, serta identitas wilayah domisili. Nama, telepon, alamat lengkap, dan NIK plaintext tidak disalin ke setiap pengiriman. Perubahan profil kemudian tidak mengubah snapshot lama.

Field form:

- NIK, nama lengkap, dan nomor telepon.
- Pendidikan, pekerjaan, jenis kelamin, dan usia.
- Alamat, RT, dan RW.
- Provinsi, kabupaten/kota, kecamatan, dan desa/kelurahan.

Di desktop, field itu tersusun empat baris sesuai daftar di atas. Alamat lebih lebar daripada RT dan RW. Di mobile, semuanya satu kolom dengan label yang tetap terlihat. Pertanyaan survei berada setelah profil pada halaman yang sama. Label baris wilayah terakhir memakai "desa" atau "kelurahan" sesuai jenis unit.

Wajib pada bawaan pengembangan: NIK, nama, pendidikan, pekerjaan, jenis kelamin, dan usia. Telepon serta rincian alamat dan wilayah opsional. Kebijakan ini dapat ditinjau. Kekosongan dari API tidak langsung menolak pengiriman.

Domisili responden bukan desa atau kelurahan layanan yang dinilai. Keduanya tidak saling menimpa. Jika kode wilayah API tidak ada di master, sistem memakai tabel padanan berkode sumber. Kecocokan nama saja tidak dipakai.

Jenis kelamin dan tanggal lahir tidak ditebak dari digit NIK. D-027 menghitung usia dari `tanggal_lahir` pada respons penduduk dan tidak menyimpan tanggal itu. D-028 menerjemahkan kode jenis kelamin 1 menjadi laki-laki dan 2 menjadi perempuan. Kode lain tetap tidak diterjemahkan. Usia manual dan usia hasil hitungan berada pada 15 sampai 122 tahun. Telepon survei hanya angka, diawali 08, sepanjang 10 sampai 12 digit.

Profil lengkap tidak tersedia di shared props, daftar publik, grafik, atau ekspor umum. Komentar dan jawaban rendah tidak ditampilkan bersama identitas pada laporan publik.

## Instrumen dan laporan

Tiga keluarga instrumen tidak dicampur:

| Instrumen | Indeks |
| --------- | ------ |
| SKM       | IKM    |
| SPKP      | IPKP   |
| SPAK      | IPAK   |

Laporan IPKP dan IPAK terpisah. SKM/IKM dihitung hanya jika instrumennya diaktifkan pada konfigurasi. Ketentuan Zona Integritas tidak otomatis mewajibkan SPKP atau SPAK untuk setiap survei desa.

Instrumen menyimpan sumber, versi, status verifikasi, pertanyaan, pilihan, arah skor, bobot, dan kebijakan jawaban tidak relevan. Pertanyaan adaptasi yang belum diverifikasi berstatus `draft`. Kalimat D-023 bahwa instrumen draft dapat dipasang agar halaman langsung terbuka tidak berlaku untuk penyimpanan konfigurasi baru. D-034 memasang instrumen resmi yang aktif dan menolak simpan bila instrumen itu belum ada. Instrumen draft tidak menjadi dasar indeks resmi. SPKP dan SPAK yang tersimpan ditetapkan resmi oleh pemilik pada D-033. Penetapan itu terpisah dari pencocokan lampiran regulator, yang belum selesai untuk lima pernyataan SPAK. D-012 tidak membatalkan IPKP dan IPAK tersebut.

Jika responden memilih skor normalisasi terendah, alasan wajib diisi. Pada mockup, alasan itu paling panjang 500 karakter dan tidak sah bila hanya spasi. Kritik dan saran tersedia setelah seluruh pertanyaan kelompok yang aktif lengkap. Kritik paling panjang 1000 karakter dan opsional.

## Alur pengisian mockup

Halaman survei menampilkan identitas desa atau kelurahan, layanan, dan periode, lalu bagian profil. Pada awal halaman, pertanyaan, kritik/saran, dan tombol kirim akhir disembunyikan.

Lookup demo tidak dijalankan pada setiap karakter. Pemeriksaan memakai tombol setelah NIK 16 digit. State sumber data: `idle`, `invalid_nik`, `loading`, `found_complete`, `found_partial`, `not_found`, `unavailable`, dan `cooldown`. Pertanyaan pertama terbuka saat profil wajib valid dan sumbernya `found_complete`, `found_partial`, atau `not_found`. Status sumber data, validitas profil, dan status pembuktian identitas ditampilkan terpisah. Lookup tidak membuktikan kepemilikan NIK.

Jika NIK berubah, lookup yang masih berjalan diabaikan. Profil hasil sebelumnya, jawaban, alasan, kritik, dan kunci idempotency di memori dibersihkan, lalu pertanyaan disembunyikan. Respons lama tidak menimpa NIK yang baru.

Pertanyaan berikutnya muncul setelah seluruh pertanyaan sebelumnya lengkap. Pertanyaan yang sudah dijawab tetap terlihat dan dapat diedit. Jika jawaban sebelumnya menjadi belum lengkap, bagian berikutnya disembunyikan. Jawaban itu boleh tetap di memori, tetapi tidak dihitung selesai dan tidak masuk payload. Ketika syarat sebelumnya lengkap lagi, jawaban yang masih relevan ditampilkan kembali. Kemajuan dihitung dari pertanyaan lengkap, bukan dari jumlah yang sedang terlihat.

Pilihan memakai kartu radio dengan ikon wajah, label sesuai makna pertanyaan, serta status dipilih dan fokus. Warna bukan satu-satunya pembeda. Skor dinormalisasi sekali menurut arah pada metadata. Ikon mengikuti makna penilaian. Jika pilihan bukan skor normalisasi terendah, alasan tidak wajib dan tidak ikut payload jawaban itu.

Teks pertanyaan mockup berstatus draft/simulasi. Kelompok SPKP dan SPAK hanya contoh dan belum memakai naskah resmi. Pengiriman demo tidak disimpan ke server dan tidak memakai browser storage.

## Halaman survei produksi

Halaman token survei tidak memakai menu beranda. Judul, pemerintah kabupaten, kecamatan, layanan, dan desa atau kelurahan tampil di atas kartu profil. Seluruh bidang profil tampil sekaligus dan terkunci, kecuali NIK. Pencarian berjalan sendiri pada 16 digit. Data basis data tampil tersensor dan tetap terkunci. Data API membuka nomor telepon dan bidang wajib yang kosong. Respons `unauthorized` membuka seluruh isian manual. Data yang tidak ditemukan juga membuka seluruh isian. Pertanyaan pelayanan publik tampil setelah gerbang profil pada D-025, lalu layar berpindah ke pertanyaan pertama. Kritik dan saran berada setelah pertanyaan. Setelah kirim berhasil, modal menampilkan ucapan terima kasih, lalu beranda terbuka. Kode QR dan tautan pada daftar konfigurasi hanya saat periode berlangsung. QR memuat URL survei, tanpa NIK. Lihat D-024 dan D-025. Daftar `/survei` tetap mockup demo.

Laporan memisahkan empat angka: jumlah pengiriman valid, jumlah responden unik, jumlah jawaban valid per unsur, dan jumlah pengiriman yang dibatalkan secara sah. Unit analisis adalah pengiriman survei. Satu orang dapat berkontribusi beberapa kali setelah cooldown. Semua riwayat tetap disimpan. Hasil tidak disebut rata-rata unik penduduk atau sampel acak yang representatif.

Denominator tiap unsur adalah jumlah jawaban valid unsur tersebut dari seluruh pengiriman valid dalam cakupan laporan. Jawaban tidak relevan mengikuti kebijakan instrumen dan tidak diubah menjadi skor nol. Pembatalan yang sah mengeluarkan kontribusi pengiriman itu dari angka valid dan menambah angka pembatalan, tanpa menghapus riwayat. Nilai rendah bukan alasan pembatalan.

## Di luar tahap ini

Aplikasi Laravel dengan starter kit Vue sudah dipasang pada Tahap 1. Halaman publik Tahap 2 dan panel admin Tahap 3 memakai fixture demo di peramban. Master wilayah, layanan, standar, instrumen, dan konfigurasi disimpan di MySQL pada Tahap 4B. Pengiriman survei produksi disimpan sejak Tahap 5A. Agregasi pengiriman valid disimpan sejak Tahap 5B. Laporan hitungan, distribusi, dan simulasi bobot eksplisit ada sejak Tahap 6. SPKP dan SPAK resmi sejak D-033 dengan bobot unsur yang sama. Kategori mutu tetap terbuka pada D-012. Halaman demo tetap fixture dan tidak menulis pengiriman. Sejak tahap 9G, beranda dan FAQ publik membaca catatan terbit, bukan fixture pertanyaan. Sejak tahap 9H, ringkasan kunjungan beranda membaca agregat tayangan situs. Angka itu bukan responden survei. Sesi dan estimasi peramban hanya tampil bila penanda first-party tersedia. Provider produksi mengirim GET penduduk sesuai D-027 dan header `AppName` serta `ApiKey` sesuai D-039. Status ada di `docs/integrations.md`. Tahap 11 menilai paket belum siap di-deploy. Catatan ada di `docs/release-readiness.md`. Tahap berikutnya hanya dimulai jika diminta.
