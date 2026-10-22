# Keputusan SUKMADES

Status `diterima` berlaku untuk pekerjaan berikutnya. Status `terbuka` belum boleh dikodekan sebagai aturan final. Mengubah keputusan yang sudah diterima harus menambah butir baru, bukan menghapus riwayat.

## D-001 Baseline runtime

- Status: diterima. Versi dikunci lockfile pada Tahap 1, 8 Oktober 2026.
- Tanggal: 8 Oktober 2026.
- Keputusan: PHP minor 8.4 dengan patch terbaru yang tersedia; Laravel `^13.0`; Inertia 3, Vue 3 Composition API, TypeScript, Tailwind, dan shadcn-vue dari starter kit Vue resmi; MySQL 8.0+; Redis untuk cache dan queue produksi.
- Alasan: Laravel 13 menyatakan dukungan PHP 8.3–8.5 dan masih menerima bug fix. Laravel 12 sudah lewat masa bug fix pada 13 Agustus 2026. Query JSON Laravel 13 membutuhkan MySQL 8.0, lebih tinggi daripada minimum umum MySQL 5.7.
- Konsekuensi: pemasangan wajib lulus pemeriksaan platform tanpa `--ignore-platform-reqs`.
- Pembaruan Tahap 1: PHP 8.4.26 pada CLI dan php-cgi, Laravel 13.35.0, Inertia Laravel 3.5.1, Vue 3.5, Tailwind 4, MySQL 8.0.30. Constraint Composer yang terpasang adalah `php: ^8.3` dan `laravel/framework: ^13.17`. Redis tetap target produksi. Development memakai driver `database` untuk cache dan queue karena `php_redis.dll` tidak ada dan server Redis tidak menjawab.

## D-002 PHP 8.4 tetap baseline

- Status: diterima.
- Tanggal: 8 Oktober 2026.
- Keputusan: minor tidak diganti pada Tahap 0. Dukungan aktif PHP 8.4 berakhir 31 Desember 2026; dukungan keamanan berakhir 31 Desember 2028.
- Alasan: instruksi produk menetapkan PHP 8.4 dan belum ada bukti dependensi atau server yang menghalangi.
- Konsekuensi: sebelum 31 Desember 2026, implementasi harus mencatat patch yang dipakai seluruh proses. Penggantian minor membutuhkan bukti kendala dan usulan penyelesaian.

## D-003 Modular monolith

- Status: diterima.
- Tanggal: 8 Oktober 2026.
- Keputusan: satu aplikasi Laravel dengan domain Access, Territory, ServiceStandard, Survey, Identity, Instrument, dan Reporting. Paket pembagi modul tidak dipilih pada Tahap 0.
- Konsekuensi: batas domain di `docs/architecture.md` dijaga tanpa menambah layanan jaringan.

## D-004 Urutan komponen standar pelayanan

- Status: diterima.
- Tanggal: 8 Oktober 2026.
- Keputusan: empat belas komponen dan urutannya mengikuti UU Nomor 25 Tahun 2009 Pasal 21, termasuk frasa "jangka waktu penyelesaian" dan "sarana, prasarana, dan/atau fasilitas".
- Alasan: daftar itu cocok dengan spesifikasi produk. Lampiran PermenPANRB 15/2014 mengelompokkan komponen yang sama dengan redaksi yang tidak identik.
- Konsekuensi: UI memakai urutan undang-undang. Perbedaan redaksi lampiran tidak menjadi pertanyaan survei.

## D-005 Desa dan kelurahan

- Status: diterima.
- Tanggal: 8 Oktober 2026.
- Keputusan: desa dan kelurahan adalah jenis unit berbeda. Role Admin Desa dapat ditugaskan ke keduanya, tetapi scope menunjuk unit tertentu. Data produksi menyimpan kode dan sumber resmi. Data mock fiktif, berawalan `DEMO`, dan keluar dari laporan resmi.
- Konsekuensi: impor wilayah tidak boleh menimpa desa dengan kelurahan yang kodenya berbeda.

## D-006 Waktu bisnis dan cooldown

- Status: diterima.
- Tanggal: 8 Oktober 2026.
- Keputusan: timestamp disimpan UTC. Periode survei memakai tanggal kalender `Asia/Jakarta` dengan batas akhir eksklusif pada awal hari berikutnya. Cooldown 168 jam adalah durasi sejak pengiriman berhasil terakhir dan berlaku lintas layanan dalam satu konfigurasi.
- Konsekuensi: pengujian wajib mencakup 00.00 WIB dan dua permintaan bersamaan.

## D-007 Empat mata

- Status: diterima.
- Tanggal: 8 Oktober 2026.
- Keputusan: pengaju tidak menyetujui pengajuan standar pelayanannya sendiri. Pemisahan yang sama berlaku untuk persetujuan konfigurasi survei.
- Alasan: spesifikasi mewajibkannya pada standar pelayanan. Konfigurasi survei juga memiliki status review sebelum publikasi, sehingga konflik kepentingan yang sama ditutup.
- Konsekuensi: pemeriksaan membandingkan identitas pengguna, bukan hanya role.

## D-008 Identitas terpisah dari laporan

- Status: diterima.
- Tanggal: 8 Oktober 2026.
- Keputusan: izin melihat identitas responden tidak mengikuti izin membaca laporan. Setiap pembukaan identitas diaudit tanpa menulis NIK di log.
- Konsekuensi: peran Pimpinan dan Auditor tidak otomatis menerima izin identitas.

## D-009 API kependudukan

- Status: digantikan sebagian oleh D-015 pada 8 Oktober 2026.
- Riwayat yang tidak lagi aktif: pada pagi 8 Oktober 2026 endpoint dan nama aplikasi dianggap belum diketahui, sehingga tidak dicatat.
- Yang tetap berlaku: akses lewat interface, mock, dan adapter. Gangguan API bukan `not_found` dan tidak membuka input manual.

## D-010 Zona Integritas tidak otomatis

- Status: diterima.
- Tanggal: 8 Oktober 2026.
- Keputusan: SPKP/IPKP dan SPAK/IPAK hanya aktif jika dikonfigurasi. Keduanya tidak menjadi pengganti SKM/IKM dan tidak wajib untuk seluruh desa.
- Konsekuensi: laporan tetap terpisah. Instrumen yang belum terverifikasi tidak menghasilkan indeks resmi.

## D-011 Seluruh pengiriman valid dihitung

- Status: diterima.
- Tanggal: 8 Oktober 2026.
- Riwayat: usulan pagi 8 Oktober 2026 untuk memakai hanya respons valid terakhir per responden dicabut. Ketentuan itu bukan aturan aktif.
- Keputusan: unit analisis laporan utama adalah pengiriman survei. Satu responden boleh mengirim lagi pada konfigurasi yang sama setelah 168 jam sejak pengiriman berhasil terakhir, termasuk untuk layanan lain dalam konfigurasi itu. Semua pengiriman yang masih valid masuk perhitungan. Semua riwayat tetap disimpan. Retry permintaan yang sama bukan pengiriman baru dan tidak dihitung dua kali.
- Angka yang dipisah: jumlah pengiriman valid, jumlah responden unik, jumlah jawaban valid per unsur, dan jumlah pengiriman yang dibatalkan secara sah.
- Target responden dihitung dari responden unik. Pengiriman ulang tidak menambah pencapaian target. Kuota keras menolak responden unik baru setelah target tercapai, tetapi tidak menolak pengiriman ulang yang sudah lolos cooldown.
- Denominator tiap unsur adalah jumlah jawaban valid unsur itu dari seluruh pengiriman valid dalam cakupan laporan. Jawaban tidak relevan mengikuti kebijakan instrumen dan tidak diubah menjadi skor nol.
- Konsekuensi: laporan menyatakan bahwa satu orang dapat berkontribusi lebih dari sekali. Hasil tidak disebut rata-rata unik penduduk atau sampel acak yang representatif.

## D-012 Bobot 1/n dan tabel mutu

- Status: diterima.
- Tanggal: 8 Oktober 2026. Diterima 22 Oktober 2026.
- Keputusan: bobot tiap unsur adalah 1 dibagi jumlah unsur pada satu versi. IPKP memakai 1/9 karena ada 9 unsur. IPAK memakai 1/5 karena ada 5 unsur. Instrumen lain memakai 1/n. Indeks adalah rata-rata NRR, kemudian dikali 25. Contoh cetak 0,11 tidak dipakai karena 0,11 kali 9 sama dengan 0,99.
- Mutu pada skala 25–100: D dari 25,00 sampai sebelum 65,00, Tidak baik; C dari 65,00 sampai sebelum 76,61, Kurang baik; B dari 76,61 sampai sebelum 88,31, Baik; A dari 88,31 sampai 100,00, Sangat baik. Celah cetak di antara 2,5996 dan 2,60, 3,064 dan 3,0644, serta 3,532 dan 3,5324 ditutup sampai batas bawah pita berikutnya supaya mutu tidak kosong.
- Konsekuensi: bobot tersimpan seperti 0,1111 dan 0,1112 tidak menjadi pengali indeks. Jumlah bobot hitungan adalah 1. Beberapa versi dalam satu laporan tetap tanpa indeks.
- Catatan 15 Oktober 2026: keputusan ini tidak membatalkan IPKP dan IPAK yang diterima pada D-033. Pilihan 0,11 lawan 1/n ditutup pada 22 Oktober 2026 dengan pecahan 1/n.
- Catatan 11 Oktober 2026: Tahap 4B menyimpan `weight` null pada instrumen contoh. Status keputusan ini tetap terbuka.
- Catatan 11 Oktober 2026: Tahap 6 dapat menghitung simulasi `I = Σ(w_e × NRR_e)` hanya bila setiap unsur pada satu versi punya bobot eksplisit dan denominator di atas nol. Hasil itu berlabel simulasi. Nilai 0,11, pecahan 1/n, dan tabel mutu tidak dikodekan. Status keputusan ini tetap terbuka.

## D-013 Pembuktian pemilik NIK

- Status: diterima.
- Tanggal: 8 Oktober 2026. Diterima 22 Oktober 2026.
- Keputusan: data responden yang diisi melalui survei dianggap valid. Sistem tidak memeriksa bahwa orang yang mengetik NIK adalah pemilik NIK itu. Seseorang boleh mengisi mewakili pemegang NIK. Keberhasilan lookup, termasuk dari Smartkampung, hanya menunjukkan sumber data.
- Konsekuensi: tidak ada OTP, biometrik, atau bukti kepemilikan. Formulir boleh menampilkan field yang perlu dilengkapi. Tidak ada halaman cari NIK yang membuka biodata lengkap kepada publik. D-015 dan larangan NIK di URL, log, serta shared props tetap.

## D-015 Konfigurasi Smartkampung

- Status: diterima untuk endpoint, nama aplikasi, dan penanganan kunci. Kontrak wire masih terbuka.
- Tanggal: 8 Oktober 2026.
- Keputusan: backend membaca `config('smartkampung')`. Endpoint `https://bsid-smartkampung.banyuwangikab.go.id/penduduk` dan app name `skm-organisasi` diketahui. API key hanya masuk `.env` lokal atau secret deployment. `.env.example` memuat kunci kosong. `.env` diabaikan version control.
- Urutan lookup: basis data responden, API Smartkampung, lalu input manual hanya jika API menyatakan `not_found`.
- Yang belum diketahui: method HTTP, parameter NIK, penempatan autentikasi, penempatan app name, bentuk data ditemukan, bentuk `not_found`, bentuk error, dan rate limit.
- Konsekuensi: `SmartkampungPopulationProvider` tidak mengirim permintaan selama kontrak itu belum dikonfirmasi. Peta field tetap kosong. Repository tidak berisi kunci. Instruksi pembaruan menyebut konfigurasi ini sebagai D-013; nomor itu sudah dipakai pembuktian pemilik NIK, jadi konfigurasi dicatat di D-015.
- Tahap 5A mengikat `UnconfirmedPopulationProvider` selama kontrak wire belum lengkap. Lookup di luar basis data mengembalikan `unavailable` tanpa HTTP. Status ada di `docs/integrations.md`.

## D-016 Profil responden

- Status: diterima sebagai kebijakan aplikasi dan dapat ditinjau.
- Tanggal: 8 Oktober 2026.
- Keputusan: profil terpisah dari respons survei. Field form: NIK, nama lengkap, nomor telepon, pendidikan, pekerjaan, jenis kelamin, usia, alamat, RT, RW, provinsi, kabupaten/kota, kecamatan, dan desa/kelurahan.
- Wajib pada bawaan pengembangan: NIK, nama, pendidikan, pekerjaan, jenis kelamin, dan usia. Telepon serta rincian alamat dan wilayah tersedia tetapi opsional.
- Rentang usia 1–120. RT/RW string numerik sepanjang 1–3 karakter dengan nol awal dipertahankan. Telepon string, format `0...` atau `+62...`, bukan integer. Nama paling panjang 150 karakter. Alamat paling panjang 255 karakter.
- Master jenis kelamin, pendidikan, dan pekerjaan pada `RespondentProfileRules` adalah katalog awal aplikasi, belum dicocokkan ke lampiran kuesioner.
- Konsekuensi: kekurangan atribut API tidak menggagalkan pengiriman sebelum responden mendapat kesempatan melengkapi. Field manual tidak berlabel terverifikasi. Domisili tidak menentukan layanan yang dinilai. Kode wilayah API yang berbeda dari master dipetakan lewat kode sumber, bukan lewat nama.

## D-017 Agregasi idempotent

- Status: diterima. Worker, receipt proyeksi, dan ringkasan ada sejak Tahap 5B. Tampilan laporan membaca agregasi itu sejak Tahap 6. Indeks IPKP dan IPAK memakai bobot 1/n sejak D-012 diterima.
- Tanggal: 8 Oktober 2026.
- Keputusan: tiap pengiriman valid menambah kontribusinya sendiri. Guard unik konfigurasi dan responden hanya untuk cooldown dan pencatatan responden unik, bukan untuk membatasi jumlah pengiriman sepanjang periode.
- Outbox dan receipt agregasi unik per event serta proyeksi mencegah retry worker menghitung dua kali. Pembatalan wajib beralasan dan diaudit, mengurangi kontribusi itu tepat satu kali, tanpa hard-delete. Nilai rendah bukan alasan pembatalan. Pemulihan memakai event idempotent.
- Konsekuensi: tidak ada `analysis_membership` yang memilih satu respons per responden. Pembatalan tidak mengosongkan `counted_at`, jadi slot kuota peserta yang sudah diterima tetap terpakai. Responden unik pada laporan adalah responden yang masih mempunyai pengiriman valid, bukan jumlah unik harian dan bukan seluruh peserta yang pernah diterima.

## D-014 Wewenang jeda dan publikasi hasil

- Status: diterima untuk deploy ini.
- Tanggal: 8 Oktober 2026. Diterima 22 Oktober 2026.
- Keputusan: hanya Super Admin yang memegang jeda, lanjut, cuplikan, dan penerbitan hasil. Peran lain tidak menerima izin itu. Jeda mengisi `paused_at` dan menghentikan jawaban baru tanpa menghapus URL. Lanjut mengosongkan `paused_at`. Publikasi konfigurasi tidak menerbitkan hasil agregat.
- Halaman hasil publik menampilkan IPKP dan IPAK dari pengiriman terhitung pada konfigurasi yang sudah mencapai target. Cuplikan ber-`published_at` bukan syarat angka itu. Formulir konfigurasi tidak mengubah status publikasi hasil.
- Konsekuensi: wewenang itu tidak dipasang pada seluruh peran.
- Catatan 9 Oktober 2026: Tahap 4A membuat permission jeda, lanjut, dan publikasi hasil beserta UI matrix, tetapi tidak memasangnya pada role. Usulan pemegang hak dicatat di `docs/access-control.md` dan belum mengubah status keputusan ini.
- Catatan 11 Oktober 2026: Tahap 4B menyediakan endpoint jeda dan publikasi hasil. Keduanya menolak tanpa permission yang dipegang, dan tidak mengubah status konfigurasi. Status keputusan ini tetap terbuka.
- Catatan 11 Oktober 2026: Tahap 6 menyimpan cuplikan laporan beserta cutoff dan versi skor. Penerbitan cuplikan menolak tanpa `report_publications.publish`. Publikasi konfigurasi tidak menerbitkan cuplikan atau mengubah `result_publication_status`. Status keputusan ini tetap terbuka.
- Catatan 15 Oktober 2026: Tahap 7F menambah izin `reports.snapshot` pada katalog, tetapi tidak memasangnya pada role. Menyimpan cuplikan tidak lagi mengikuti `reports.view`. Siapa yang memegang izin itu belum diputuskan. Penerbitan tetap `report_publications.publish`. Status keputusan ini tetap terbuka.
- Catatan 17 Oktober 2026: D-037 memberi Super Admin aktif wewenang jeda, lanjut, cuplikan, dan publikasi hasil. Role lain tetap tanpa izin itu. Status D-014 tetap terbuka untuk role selain Super Admin.
- Catatan 19 Oktober 2026: pemilik meminta halaman hasil publik menampilkan skor IPKP dan IPAK langsung dari pengiriman terhitung pada konfigurasi yang sudah mencapai target. Cuplikan ber-`published_at` tidak menjadi syarat angka itu.
- Catatan 22 Oktober 2026: catatan di atas yang menulis status terbuka adalah riwayat. Keputusan yang berlaku adalah hanya Super Admin.

## D-018 Katalog biodata dan kategori layanan

- Status: diterima.
- Tanggal: 12 Oktober 2026.
- Keputusan: dropdown biodata manual memakai dump master yang dilampirkan. Provinsi, kabupaten, kecamatan, dan desa dimuat di `domicile_areas` dan dipilih berantai. Pendidikan serta pekerjaan dimuat di katalog masing-masing. Kategori pelayanan pada dump yang sama menjadi jenis layanan, tanpa menghapus jenis `UMUM` yang sudah ada.
- Katalog domisili tidak disalin ke `territories`. Wilayah operasional Kabupaten Banyuwangi berasal dari daftar kecamatan dan desa yang dilampirkan. Desa atau kelurahan di bawah satu kecamatan pada daftar itu menjadi anak kecamatan tersebut. Akun kecamatan memakai `admin_kecamatan`. Akun desa dan kelurahan memakai `admin_desa`.
- Domisili tetap tidak menentukan layanan yang dinilai. D-016 tidak diubah.
- Konsekuensi: bila baris katalog ada, formulir menampilkan pilihan itu. Validasi pendidikan dan pekerjaan tetap menerima kunci lama `sma` dan `swasta` supaya pengiriman yang sudah ada tidak putus. Pelengkapan manual tetap hanya untuk status pencarian `not_found` atau field yang belum lengkap. Status `unavailable` tidak membuka formulir manual.

## D-019 Menu master dan akun operasional

- Status: diterima.
- Tanggal: 12 Oktober 2026.
- Keputusan: Super Admin Kabupaten mengelola kategori pelayanan, katalog pendidikan, katalog pekerjaan, wilayah administrasi, dan layanan di dalam wilayah penugasannya. Formulir tambah pengguna menerima peran dan wilayah. Server menolak peran di luar katalog dan wilayah yang jenisnya tidak sesuai.
- Sakelar status pengguna hanya mengisi atau mengosongkan `disabled_at`. Penugasan tidak dicabut. Akun Super Admin terakhir tidak dapat dinonaktifkan bila belum ada akun pemulihan lain.
- Indeks wilayah operasional menampilkan desa dan kelurahan. Kecamatan dipakai sebagai saringan, bukan sebagai baris tabel.
- Konsekuensi: Admin Desa tetap mengelola layanan unitnya, tetapi tidak mengelola kategori atau katalog master. Pendaftaran publik dan pembaruan profil tetap tidak menerima peran. D-016 dan D-018 tidak diubah.

## D-020 Katalog kategori pelayanan desa

- Status: diterima.
- Tanggal: 13 Oktober 2026.
- Keputusan: katalog kategori pada basis lokal diganti 15 kategori pelayanan desa, masing-masing dengan ikon Remix Icon. Ikon itu tampil di indeks kategori dan bagian “Kategori pelayanan desa” pada beranda. Layanan yang sudah ada dipindahkan ke kategori yang sesuai sebelum kategori lama dihapus.
- D-018 tetap berlaku untuk impor dump dan uji otomatis. Seeder pengganti tidak dipasang pada `DatabaseSeeder`, sehingga jenis `UMUM` dan baris dump `kependudukan` pada pengujian tidak ikut terhapus.
- Kode layanan tidak diisi di formulir. Bila permintaan tidak membawa kode, server membuat kode unik dari nama desa atau kelurahan dan nama layanan.
- Konsekuensi: beranda publik membaca kategori aktif yang punya ikon. Halaman demo lain tetap memakai fixture.

## D-021 Draf standar oleh Super Admin

- Status: diterima.
- Tanggal: 13 Oktober 2026.
- Keputusan: Super Admin dapat membuat dan menyimpan draf standar pada wilayah penugasannya. Izin ajukan, tinjau, dan terbit tidak ditambahkan.
- Konsekuensi: revisi yang sudah diajukan atau terbit tetap tidak diubah. Perubahan isi membutuhkan revisi baru. Empat mata pada tinjauan tidak berubah.

## D-022 Tabel layanan, revisi, dan komponen tetap terpisah

- Status: diterima.
- Tanggal: 13 Oktober 2026.
- Keputusan: layanan, revisi standar, dan komponen standar tetap tiga tabel. Layanan menyimpan identitas unit, kategori, petugas, dan berkas. Revisi menyimpan status draf sampai terbit. Komponen menyimpan 14 isi pada revisi itu.
- Alasan: versi yang sudah terbit tidak diedit di tempat. Revisi baru dapat disusun sementara versi terbit tetap dibaca survei. Empat mata meninjau satu revisi, bukan menimpa baris layanan. Menggabungkan semuanya ke tabel layanan akan menghapus riwayat yang sudah dipakai jawaban.
- Konsekuensi: pengisian tetap satu halaman. Simpan yang berhasil kembali ke indeks layanan. Skema di `docs/erd.md` tidak digabung.

## D-023 Konfigurasi survei langsung dapat diakses

- Status: diterima.
- Tanggal: 13 Oktober 2026.
- Keputusan: konfigurasi survei tidak memakai draf, pengajuan, atau penerbitan. Menyimpan konfigurasi langsung membuat halaman survei dapat diakses. Jawaban tetap mengikuti rentang tanggal, jeda, cooldown, dan kuota. Hasil agregat tetap terpisah. Super Admin dapat membuat, mengubah, dan menghapus konfigurasi pada wilayahnya. Admin Desa hanya dapat membuat. Peran lain hanya dapat melihat. Penghapusan mengisi `deleted_at` dan tidak menghapus baris.
- Alasan: pemilik meminta survei siap dipakai saat dibuat, dengan pembagian hak yang berbeda dari alur empat mata standar.
- Konsekuensi: D-007 tetap berlaku untuk standar pelayanan. Bagian persetujuan konfigurasi survei pada D-007 tidak dipakai lagi. D-014 untuk jeda dan publikasi hasil tidak berubah. Instrumen yang masih draf dapat dipasang karena halaman harus langsung terbuka.
- Catatan 15 Oktober 2026: kalimat instrumen draf dapat dipasang tidak berlaku untuk penyimpanan konfigurasi baru. D-034 memasang instrumen resmi. Riwayat keputusan ini tidak diubah.

## D-024 Halaman survei menampilkan sembilan pertanyaan Lampiran III

- Status: diterima.
- Tanggal: 13 Oktober 2026.
- Keputusan: halaman survei produksi menampilkan sembilan pertanyaan contoh kuesioner Lampiran III PermenPANRB Nomor 14 Tahun 2017 sekaligus. Pertanyaan itu tidak dipotong menurut instrumen yang dipasang pada konfigurasi. Nomor tampilan mengikuti contoh kuesioner: sarana dan prasarana nomor 8, penanganan pengaduan nomor 9. Urutan unsur pada badan lampiran tetap pengaduan 8 dan sarana 9. Kalimat unsur perilaku memakai pola kalimat unsur lain karena ekstraksi PDF terputus. Instrumen katalog itu berstatus verifikasi draf, sehingga jawaban tidak menjadi IKM resmi selama D-012 terbuka. Kode QR dan tautan pada daftar konfigurasi hanya muncul saat periode berlangsung. QR hanya memuat URL survei.
- Alasan: pemilik meminta semua pertanyaan dari peraturan yang berlaku, pada halaman tersendiri tanpa menu beranda, dengan tombol QR dan tautan saat survei sedang berlangsung.
- Konsekuensi: mockup demo tetap membuka pertanyaan bertahap. Teks SPKP dan SPAK tetap belum diisi. Pengiriman sembilan jawaban resmi menyimpan versi instrumen katalog draf itu, bukan versi instrumen konfigurasi. Lookup `unavailable` tetap menolak simpan. D-015 dan D-016 tidak berubah.

## D-025 Alur profil dan pertanyaan pada halaman survei

- Status: diterima.
- Tanggal: 13 Oktober 2026.
- Keputusan: seluruh bidang profil tampil sekaligus. Hanya NIK yang dapat diisi pada awal. Pencarian berjalan sendiri setelah NIK 16 digit. Data dari basis data ditampilkan tersensor dan tetap terkunci, lalu pertanyaan dibuka dan layar berpindah ke pertanyaan pertama. Data dari API membuka nomor telepon; pertanyaan tampil setelah nomor Indonesia valid. Data yang tidak ada di basis data maupun API membuka seluruh profil; pertanyaan tampil setelah seluruh bidang terisi. `unavailable` dan `timeout` tidak membuka isian manual. Sembilan pertanyaan pelayanan publik tetap satu rangkaian. Teks SPKP dan SPAK tidak dimasukkan karena naskah resminya belum diverifikasi. Perhitungan IKM, IPKP, dan IPAK tetap terpisah.
- Alasan: pemilik meminta formulir yang lebih mudah diikuti, dengan sensor data tersimpan, dan satu lembar untuk ketiga instrumen.
- Konsekuensi: D-024 tetap memakai sembilan pertanyaan Lampiran III. Bagian “sekaligus sejak halaman dibuka” diganti oleh gerbang profil pada keputusan ini. D-015 dan D-016 tidak berubah: gangguan API bukan `not_found`, dan telepon serta alamat tetap opsional di server. Pilihan memakai emoji Unicode, bukan berkas ikon berlisensi terpisah.

## D-026 Isian manual saat kependudukan belum terhubung

- Status: diterima.
- Tanggal: 13 Oktober 2026.
- Keputusan: selama kontrak Smartkampung belum dikonfirmasi, hasil `unavailable` dari provider produksi membuka seluruh profil untuk diisi manual. Status tetap `unavailable`, bukan `not_found`. Sumber field adalah manual dan belum terverifikasi. `timeout` serta `unavailable` dari gangguan provider lain tetap menolak isian dan penyimpanan. Brankas NIK yang belum dikunci juga tetap menolak penyimpanan.
- Alasan: pemilik mencoba NIK yang tidak ada di basis data dan formulir tetap terkunci karena layanan kependudukan belum dapat dicek.
- Konsekuensi: kalimat pada D-025 yang menutup isian saat `unavailable` tidak berlaku untuk provider produksi yang belum terhubung. D-015 dan D-016 tetap berlaku untuk gangguan API yang sungguh terjadi.

## D-027 Pemetaan respons penduduk Smartkampung

- Status: diterima.
- Tanggal: 13 Oktober 2026.
- Keputusan: pencarian penduduk memakai `GET` ke `{endpoint}/{nik}` dengan NIK 16 digit pada path. Respons sukses berbentuk `status` `success` dan objek `data`. Nama lengkap, alamat, RT, dan RW disalin dari `nama_lengkap`, `alamat`, `rt`, dan `rw`. Pendidikan dan pekerjaan disalin dari `pendidikan_akhir` dan `jenis_pekerjaan` hanya bila kode itu ada di katalog lokal. Usia dihitung dari `tanggal_lahir` pada zona `Asia/Jakarta` dan tanggal itu tidak disimpan. Wilayah digabung `no_prop`, `no_kab` dua digit, `no_kec` dua digit, dan `no_kel` empat digit, lalu disimpan hanya bila rangkaian itu ada di `domicile_areas`. Kode `jenis_kelamin` tidak diterjemahkan. Telepon tidak ada pada respons. Nomor KK, nama kepala keluarga, tempat lahir, agama, status kawin, hubungan keluarga, nama orang tua, dan status aktif tidak disimpan.
- Permintaan pada 13 Oktober 2026 mengirim nama aplikasi pada header `X-App-Name` dan kunci pada header `X-Api-Key`. Server menjawab HTTP 401, `status` `unauthorized`, pesan `Authentication failed: App not found`. Tidak ada header batas laju. Bentuk tidak ditemukan belum teramati pada tanggal itu, jadi respons selain sukses tidak dijadikan `not_found`.
- Catatan 22 Oktober 2026: nama header pada kalimat di atas diganti oleh D-039. Riwayat penolakan 13 Oktober tidak diubah.
- Status `unauthorized` membuka profil manual dan tetap belum terverifikasi. `timeout`, respons tidak valid, dan body non-sukses tetap mengunci penyimpanan. Lookup publik tetap menyensor nilai.
- Alasan: pemilik memberi contoh respons sukses dan meminta kolom responden disesuaikan.
- Konsekuensi: D-015, D-016, D-024, D-025, dan D-026 tidak diubah. Banner integrasi belum siap tidak tampil karena permintaan HTTP sudah dikirim. Selama server menolak aplikasi, data penduduk tidak terisi dari API.

## D-028 Kode kelamin, usia, telepon, dan wilayah tersimpan

- Status: diterima.
- Tanggal: 14 Oktober 2026.
- Keputusan: kode `jenis_kelamin` 1 disimpan sebagai `laki-laki` dan 2 sebagai `perempuan`. Kode lain tetap tidak diterjemahkan. Usia yang diisi manual dan usia hasil hitungan tanggal lahir diterima dari 15 sampai 122 tahun. Angka 122 mengikuti usia Jeanne Calment, catatan usia manusia terverifikasi yang tertinggi dan banyak dikutip. Telepon survei hanya angka, diawali `08`, sepanjang 10 sampai 12 digit. Tanda hubung, spasi, dan awalan `+62` ditolak. Pesan bidang telepon dan usia tampil saat diketik, tanpa menunggu kirim.
- Wilayah yang sudah tersimpan dimuat lagi pada pencarian basis data dan ditampilkan tersensor. Wilayah yang kosong tetap dapat diisi. NIK yang sudah mengirim dalam 168 jam tetap pada jeda, sehingga pertanyaan tidak tampil. Hanya sembilan pertanyaan Lampiran III yang ditampilkan. Teks SPKP dan SPAK tidak ditambahkan.
- Setelah kirim berhasil, halaman menampilkan “Terima kasih sudah mengisi survei.” lalu membuka beranda. Pilihan pada halaman survei memakai label dan latar terang.
- Alasan: pemilik mengonfirmasi kode kelamin API, melihat wilayah tidak terisi ulang, dan meminta validasi langsung, ucapan terima kasih, serta pilihan yang berlabel.
- Konsekuensi: kalimat D-016 tentang usia 1–120 dan telepon `0...` atau `+62...` tidak berlaku lagi untuk validasi survei. Kalimat D-027 yang tidak menerjemahkan kode jenis kelamin tidak berlaku untuk kode 1 dan 2. Riwayat kedua keputusan itu tidak diubah.

## D-029 Master operasional dan pernyataan SPKP/SPAK

- Status: diterima.
- Tanggal: 14 Oktober 2026.
- Keputusan: data uji wilayah Kabupaten Uji, layanan contoh, konfigurasi survei uji, dan seluruh pengiriman survei di basis lokal dihapus. Territory id 1 adalah Kabupaten Banyuwangi. Instrumen contoh dihapus. SKM id 4 tetap memakai sembilan pertanyaan Lampiran III. SPKP memakai id 1 dan SPAK memakai id 2. Keduanya berstatus draf, memakai sumber yang sama, dan memakai lima pernyataan yang diisi pemilik. Pernyataan itu belum dicocokkan ke lampiran resmi, jadi bukan dasar indeks.
- Alasan: pemilik meminta data uji dibersihkan, identitas wilayah dimulai dari Banyuwangi, dan pernyataan SPKP serta SPAK diisi.
- Konsekuensi: D-024 tetap menampilkan sembilan pertanyaan SKM pada halaman survei produksi. SPKP dan SPAK tersimpan di katalog instrumen. Akun lokal memakai kata sandi yang diminta pemilik. D-012 tetap terbuka.

## D-030 Katalog instrumen hanya SPKP dan SPAK

- Status: diterima.
- Tanggal: 14 Oktober 2026.
- Keputusan: seluruh baris instrumen, versi, unsur, pertanyaan, dan pilihan dihapus, lalu diisi ulang. Hanya ada dua instrumen. Id 1 adalah SPKP dan memakai sembilan pertanyaan yang sebelumnya ada pada SKM id 4. Id 2 adalah SPAK dan memakai lima pernyataan yang diisi pemilik. Tidak ada instrumen SKM dan tidak ada id 4. Keduanya tetap draf. Sembilan pertanyaan itu adalah teks Lampiran III yang dipindahkan ke SPKP atas instruksi pemilik, bukan lampiran SPKP yang sudah dicocokkan. Lima pernyataan SPAK tetap belum dicocokkan ke lampiran resmi.
- Setelah kirim survei berhasil, modal menampilkan “Terima kasih sudah mengisi survei.” Beranda terbuka 3 detik kemudian.
- Alasan: pemilik meminta katalog hanya SPKP dan SPAK, isi id 4 menjadi id 1, dan ucapan terima kasih berupa modal.
- Konsekuensi: bagian D-029 yang menahan SKM di id 4 dan menaruh lima pernyataan pada SPKP tidak berlaku lagi. Riwayat D-029 tidak diubah. D-024 tetap menampilkan sembilan pertanyaan itu pada halaman survei. D-012 tetap terbuka.

## D-031 Layanan kependudukan desa dan periode survei

- Status: diterima.
- Tanggal: 14 Oktober 2026.
- Keputusan: setiap desa Kabupaten Banyuwangi, 189 unit, mendapat satu layanan “Layanan Administrasi Kependudukan” pada kategori Administrasi kependudukan. Kelurahan tidak diisi. Revisi standar 1 berstatus terbit dan memuat 14 komponen UU 25/2009. Isinya ringkasan praktik umum surat pengantar kependudukan di desa, bukan peraturan daerah dan bukan keputusan kepala desa. Petugas pengaduan, SK, SOP, dan rekognisi dikosongkan. Setiap desa mendapat konfigurasi “Survei Layanan Administrasi Kependudukan” yang langsung dapat diakses, dari 1 Januari 2026 sampai 30 November 2026. Tanggal 31 November tidak ada, jadi hari terakhir adalah 30 November. Target unik 40 memakai mode pantau, mengikuti bawaan formulir, dan bukan kuota keras. Instrumen yang dipasang adalah SPKP id 1 yang masih draf, sesuai D-023.
- Alasan: pemilik meminta layanan dan konfigurasi untuk semua desa, dengan standar kependudukan umum dan berkas petugas yang kosong.
- Konsekuensi: keterisian layanan 14 dari 18 bagian. Hasil agregat tetap tidak terbit. D-012 tetap terbuka.

## D-032 Halaman survei menampilkan SPKP dan SPAK

- Status: diterima.
- Tanggal: 14 Oktober 2026.
- Keputusan: halaman survei menampilkan 14 pertanyaan setelah gerbang profil. Nomor 1–9 adalah pertanyaan SPKP dari contoh kuesioner Lampiran III. Nomor 10–14 adalah lima pernyataan SPAK yang sudah tersimpan. Teks tidak ditambah. Kedua instrumen tetap draf. Satu pengiriman menyimpan keempat belas jawaban dan tetap memakai versi SPKP sebagai versi pengiriman. Ringkasan harian tiap unsur memakai versi instrumen unsur itu, sehingga unsur SPAK tidak dicatat pada versi SPKP.
- Alasan: pemilik melihat halaman masih berhenti di pertanyaan 9 dan meminta lima pernyataan SPAK ikut tampil.
- Konsekuensi: bagian D-024, D-025, D-028, dan D-030 yang menahan halaman pada sembilan pertanyaan tidak berlaku lagi. Riwayat keputusan itu tidak diubah. Indeks resmi tetap tertunda selama D-012. Laporan keluarga SPAK tetap hanya membaca konfigurasi yang instrumennya keluarga SPAK. Konfigurasi desa saat ini memasang SPKP, jadi laporan IPAK belum memuat konfigurasi itu. Daftar standar mendapat saringan kecamatan dan desa/kelurahan di kanan jumlah data. Ikon tautan konfigurasi membuka halaman survei di tab baru. Modal QR berada di tengah, dengan tombol Menuju tautan dan Salin tautan di bawah kode. Tombol Tutup dan Salin tautan pada footer modal dihapus.
- Catatan 15 Oktober 2026: kalimat indeks resmi tertunda dan laporan SPAK yang hanya membaca keluarga SPAK tidak berlaku lagi sejak D-033. Riwayat keputusan ini tidak diubah.

## D-033 Empat belas pertanyaan menjadi instrumen resmi

- Status: diterima.
- Tanggal: 14 Oktober 2026.
- Keputusan: sembilan pertanyaan SPKP dan lima pernyataan SPAK yang sudah tersimpan ditetapkan resmi. Status verifikasi keduanya `verified` dan versi nomor 1 dibekukan. Teks tidak ditambah. Bobot tiap unsur sama di dalam instrumennya, dengan sisa pembulatan pada unsur terakhir SPKP agar jumlah bobot 1. IPKP memakai sembilan unsur SPKP. IPAK memakai lima unsur SPAK dan membaca jawaban pada konfigurasi yang memasang SPKP resmi. Konversi indeks tetap dikali 25. Kategori mutu tidak dikunci.
- Alasan: pemilik meminta 14 pertanyaan itu bukan lagi draf dan sudah dapat dipakai sebagai indeks resmi.
- Konsekuensi: bagian D-030 dan D-032 yang menahan status draf tidak berlaku lagi. Riwayat keputusan itu tidak diubah. D-012 tetap terbuka untuk pilihan 0,11 lawan 1/n pada naskah Berita Negara dan untuk tabel mutu. Indeks SKM tidak ikut ditetapkan. Publikasi hasil ke publik tetap terpisah.

## D-034 Formulir konfigurasi memakai instrumen resmi dan satu layanan

- Status: diterima.
- Tanggal: 14 Oktober 2026.
- Keputusan: formulir konfigurasi tidak lagi meminta instrumen, kode, atau mode target. Satu survei memakai seluruh instrumen yang status versinya bukan draf dan status verifikasinya sudah diverifikasi. Kode dibuat server dari kode layanan dan tahun tanggal mulai, unik pada desa atau kelurahan itu. Konfigurasi baru memakai mode pemantauan. Layanan dipilih lewat satu select dari layanan aktif pada desa atau kelurahan itu yang revisi standarnya sudah terbit. Revisi terbit terbaru yang dipasang tetap tersimpan bila layanan yang sama disimpan ulang. Kode dan mode target konfigurasi yang sudah ada tidak diubah.
- Alasan: pemilik meminta pemilihan instrumen dihapus karena satu survei memakai semua instrumen aktif, kode dibuat otomatis, mode target tidak dipakai, dan layanan diambil dari layanan aktif unit tersebut.
- Konsekuensi: kalimat D-023 yang mengizinkan instrumen draf dipasang tidak berlaku untuk penyimpanan baru. Riwayat D-023 tidak diubah. Laporan tanpa parameter keluarga menampilkan SPKP bila cakupan tidak memiliki konfigurasi SKM. IPKP dan IPAK tetap terpisah. Kategori mutu belum dikunci.

## D-035 Status proven berarti NIK tersimpan

- Status: diterima untuk arti kolom. D-013 tetap terbuka.
- Tanggal: 16 Oktober 2026.
- Keputusan: kolom `proof_status` tidak dihapus. Nilai `proven` ditulis ketika NIK 16 digit disimpan, termasuk pengiriman formulir dan pengisian ulang responden sintetis. Nilai itu tidak membuktikan bahwa pengisi adalah pemilik NIK.
- Alasan: pemilik meminta NIK acak 16 digit berstatus proven dan kolom tetap ada untuk modul manajemen responden nanti.
- Konsekuensi: D-013 tidak ditutup dan riwayatnya tidak diubah. Lookup publik tetap mengembalikan bukti `tidak_dibuktikan`. Nama, telepon, dan alamat tetap ciphertext.

## D-036 Hanya konfigurasi tercapai yang dihitung

- Status: diterima untuk dasbor dan laporan operasional.
- Tanggal: 16 Oktober 2026.
- Keputusan: angka pada dasbor operasional dan laporan hanya memakai konfigurasi yang jumlah responden unik terhitungnya sudah mencapai `target_unique`. Target 0 atau kosong tidak pernah tercapai. Pencapaian dihitung seumur hidup konfigurasi, bukan di dalam jendela tanggal. Konfigurasi yang belum tercapai tidak masuk agregat, grafik, responden terakhir, maupun tabel konfigurasi.
- Alasan: pemilik meminta konfigurasi dengan target 40 dan pengisi di bawah target tidak dihitung dan tidak muncul di tabel konfigurasi.
- Konsekuensi: D-011 tetap berlaku untuk penyimpanan dan arti pengiriman valid. Riwayat D-011 tidak diubah. Pengecualian ini hanya pada pembacaan laporan operasional. Kartu target juga hanya memuat konfigurasi tercapai. Daftar filter konfigurasi tetap menampilkan konfigurasi yang ada, termasuk yang belum tercapai.
- Catatan 19 Oktober 2026: halaman hasil publik memakai gerbang target yang sama. Daftar survei tetap menampilkan konfigurasi yang belum tercapai dan menandainya belum masuk skor.
- Catatan 19 Oktober 2026, 14:21 WIB: halaman hasil tidak lagi menampilkan daftar survei. Kartu, batang unsur, serta tabel kecamatan dan desa hanya memuat konfigurasi yang sudah mencapai target. Jumlah yang belum mencapai target tampil terpisah dan tidak masuk skor. D-012 tetap terbuka; predikat mutu tidak ditampilkan.

## D-037 Super Admin memegang seluruh izin terdaftar

- Status: diterima untuk akun Super Admin yang aktif.
- Tanggal: 17 Oktober 2026.
- Keputusan: satu penugasan Super Admin yang aktif memegang setiap izin katalog pada wilayah yang dicakup penugasan itu. Penugasan kabupaten mencakup seluruh wilayah di bawahnya. Izin itu meliputi CRUD yang sah, review, penerbitan, jeda dan lanjut, cuplikan, ekspor semua format, identitas, instrumen, masukan, FAQ, statistik, dan audit, begitu permission domain itu terdaftar. Modul FAQ, statistik pengunjung, dan pengelolaan instrumen utuh belum dibangun pada tahap ini. Izin baru mengikuti mekanisme yang sama. Cakupan tidak diambil dari role lain.
- Yang diganti: batas lama yang menahan izin D-014, identitas, dan ekspor dari template Super Admin. D-014 tetap terbuka untuk role selain Super Admin. Role lain tidak menerima jeda, publikasi hasil, atau identitas secara otomatis.
- Yang tetap: D-011, D-033, D-034, D-035, dan D-036. D-012 tetap terbuka karena sumber kategori mutu belum dikunci.
- Batas: akun nonaktif, sesi tidak sah, dan masukan tidak sah tetap ditolak. Jawaban historis dan isi jejak audit tidak diubah. Versi instrumen yang sudah dibekukan tidak diubah maknanya. Super Admin dapat membuat revisi, bukan mengubah jawaban lama. Menyetujui pengajuan milik sendiri hanya lewat override beralasan yang diaudit. Sekurang-kurangnya satu Super Admin aktif tetap dilindungi.
- Konsekuensi: Admin Desa membaca dan mengekspor agregat unitnya dari izin laporan, bukan dari pintasan dasbor. Reviewer tidak memegang `reports.view`. Jejak tanpa wilayah hanya terlihat bagi pemegang `audits.global.view`. Unduhan PDF dan Excel memakai `reports.export`. Identitas tidak masuk cache poster umum.

## D-038 Statistik kunjungan situs

- Status: diterima untuk pencatatan kunjungan situs.
- Tanggal: 17 Oktober 2026.
- Keputusan: tayangan halaman, sesi kunjungan, tren harian atau bulanan, dan halaman populer dihitung terpisah dari responden survei. Estimasi peramban hanya disebut estimasi, dan hanya bila penanda acak first-party dikembalikan peramban. Penanda itu bukan orang unik dan bukan NIK. Sesi memakai penanda acak yang kedaluwarsa setelah 30 menit tidak dipakai. Jika cookie ditolak, tayangan tetap dapat dihitung, tetapi sesi dan estimasi peramban tidak diklaim akurat.
- Definisi tayangan: satu identitas kejadian untuk satu kunjungan yang selesai. Muatan awal dokumen, navigasi Inertia ke halaman lain, dan back/forward yang menampilkan halaman dihitung. Muatan sebagian pada URL yang sama, prefetch, aset, API, panel admin, healthcheck, bot yang dikenali, dan halaman demo tidak dihitung. Permintaan GET halaman tidak menulis baris, sehingga hydration tidak menambah hit kedua.
- Data yang disimpan: kategori rute yang diizinkan, waktu, dan id wilayah pemilik halaman bila ada. Halaman global memakai wilayah nol. Beranda tidak disalin ke tiap desa. Token survei, query, NIK, biodata, isi formulir, URL lengkap, IP mentah, dan sidik perangkat tidak disimpan. Pembatasan laju boleh memakai hash IP di cache sementara, bukan di tabel kunjungan.
- Retensi: jejak rinci 30 hari dan agregat 13 bulan. Keduanya dapat diubah lewat konfigurasi. Ini keputusan produk, bukan ketentuan hukum. Tidak ada layanan analitik pihak ketiga.
- Pemberitahuan: halaman privasi menjelaskan penanda, retensi, dan batas klaim. Tidak ada gerbang yang menahan halaman atau survei. Penolakan cookie dilakukan lewat peramban.
- Izin: Super Admin melihat seluruh statistik, termasuk halaman global. Admin Kecamatan dan Admin Desa melihat halaman milik wilayah penugasan. Pimpinan dan Auditor melihat agregat pada scope yang sama. Reviewer tidak melihat statistik. D-037 tetap memakai katalog izin. Bagian D-037 yang menyebut modul statistik belum dibangun tidak diubah sebagai riwayat.
- Konsekuensi: kegagalan pencatatan tidak menahan navigasi atau pengiriman survei. Agregat dihitung ulang secara idempotent. Ringkasan beranda hanya menampilkan angka yang sudah tercatat. Kosong tetap kosong.

## D-039 Header penduduk ApiKey dan AppName

- Status: diterima.
- Tanggal: 22 Oktober 2026.
- Keputusan: pencarian penduduk tetap `GET` ke `{endpoint}/{nik}`. Nama aplikasi dikirim pada header `AppName` dan kunci pada header `ApiKey`. Header `X-App-Name` dan `X-Api-Key` tidak dikirim. Bentuk sukses tetap `status` `success` dan objek `data`, sesuai D-027. HTTP 404 dengan `status` `error` dan `data` null berarti penduduk tidak ditemukan, membuka isian manual, dan tetap belum terverifikasi. Respons `error` tanpa HTTP 404, timeout, dan body non-JSON tetap mengunci penyimpanan. HTTP 401 tetap `unauthorized`.
- Alasan: permintaan Postman dan klien SIPP di `SmartKampungClient` memakai `ApiKey` serta `AppName` dan diterima server. Permintaan SUKMADES dengan header berawalan `X-` ditolak `Authentication failed: App not found`. Panggilan lokal memakai NIK uji 16 digit, bukan NIK warga, dan mendapat HTTP 404, `status` `error`, pesan `Penduduk tidak ditemukan`, serta `data` null.
- Konsekuensi: kalimat D-027 tentang nama header dan tentang bentuk tidak ditemukan yang belum teramati tidak lagi mengatur permintaan baru. Riwayat penolakan 13 Oktober tidak diubah. D-028 tetap menerjemahkan kode jenis kelamin. Kunci API tidak dicatat di dokumen, log, atau fixture.

## D-040 Menu instrumen hanya Super Admin

- Status: diterima.
- Tanggal: 22 Oktober 2026.
- Keputusan: menu dan izin instrumen hanya ada pada template Super Admin. Admin Kecamatan, Admin Desa, Reviewer, Pimpinan, dan Auditor tidak lagi memegang `instruments.view` atau izin instrumen lain dari template. Cakupan filter dasbor, laporan, layanan, standar, dan konfigurasi mengikuti penugasan: Admin Desa tidak melihat saringan kecamatan dan desa, Admin Kecamatan tidak melihat saringan kecamatan. Data tetap dibatasi di server.
- Alasan: pemilik meminta menu instrumen tidak tampil selain Super Admin, dan saringan wilayah tidak menampilkan pilihan di luar peran.
- Konsekuensi: D-037 tetap memberi Super Admin seluruh izin katalog. D-014 tetap terbuka untuk role lain. Riwayat template lama tidak diubah. Migrasi mencabut izin instrumen yang sudah tersimpan pada role selain Super Admin.

## D-041 Halaman wilayah, sampling, dan hapus akun

- Status: diterima.
- Tanggal: 22 Oktober 2026.
- Keputusan: menu Kelurahan/Desa dan rute pengelolaan `/admin/wilayah` hanya untuk Super Admin. Admin Kecamatan, Admin Desa, Reviewer, Pimpinan, dan Auditor tidak memegang `territories.view` pada template. Pilihan layanan pada wilayah penugasan tetap memakai izin layanan, bukan halaman wilayah. Formulir konfigurasi tidak menanyakan metode sampling untuk semua peran; nilai yang sudah tersimpan tidak dihapus. Hapus akun hanya tampil dan hanya diterima untuk Super Admin. Halaman pengaturan memakai menu operasional yang sama dengan dasbor. Admin Desa pada layanan hanya melihat saringan status dan keterisian, pada standar tidak melihat saringan, dan pada konfigurasi hanya melihat periode serta kesesuaian target. Admin Kecamatan tidak melihat saringan kecamatan; saringan desa tetap ada bila unit di bawah kecamatan itu perlu dipilih.
- Alasan: pemilik meminta saringan dan menu itu saat masuk sebagai Admin Desa, lalu pola yang sama untuk Admin Kecamatan.
- Konsekuensi: D-040 tetap mengatur menu instrumen. D-012, D-013, dan D-014 tetap terbuka. Pencarian pilihan wilayah dan anak wilayah yang masih memakai `territories.view` ikut tertutup bagi peran selain Super Admin.

## D-042 Papan dihitung pada permintaan sampai batas inline

- Status: diterima.
- Tanggal: 22 Oktober 2026.
- Keputusan: dasbor dan laporan menyusun angka pada permintaan HTTP yang sama bila pengiriman `counted` pada cakupan itu tidak melebihi `survey.board_inline_limit`, saat ini 500000. Di atas batas itu papan tetap masuk antrean `reports`. Hasil siap disimpan pada cache papan selama `board_cache_seconds`. Responden unik tetap orang berbeda pada seluruh filter, bukan jumlah unik tiap konfigurasi.
- Alasan: ambang lama 40 pengiriman mengirim desa dan kecamatan ke antrean `reports`. Tidak ada worker yang mengerjakan antrean itu, sehingga layar tinggal pada “Angka sedang disusun.” Penyusunan cakupan itu sendiri selesai dalam hitungan detik.
- Konsekuensi: D-036 tetap mengatur responden unik dan konfigurasi yang masuk indeks. Target 1,5 detik untuk kabupaten tanpa cache tetap terbuka. Permintaan pertama pada ratusan ribu pengiriman dapat menahan utas peladen pengembangan. Job yang sudah ada di antrean tidak dihapus.
- Catatan 22 Oktober 2026, 21:38 WIB: tren memakai kolom tersimpan `submitted_on`. Grafik layanan, target, dan unsur membaca indeks ringkasan dan proyeksi responden. Pengukuran lokal kabupaten dingin menjadi 4,6 detik penyusunan dan 4,3 detik grafik. Buffer pool tidak diubah.
