# Pengujian situs SUKMADES

Dokumen ini untuk pengujian manual lewat peramban. Alamat lokal adalah [http://127.0.0.1:8000](http://127.0.0.1:8000). Jalankan situs dengan `php artisan serve --host=127.0.0.1 --port=8000` dari root proyek bila alamat itu belum menjawab.

Halaman publik yang berlabel demo memakai data fiktif. Panel `/admin` membaca data lokal. Sejak 14 Oktober 2026 wilayah operasional lokal hanya Kabupaten Banyuwangi: 25 kecamatan, 189 desa, dan 28 kelurahan. Kabupaten Uji, Desa Uji, layanan contoh, dan pengisian survei uji sudah dihapus. Angka laporan mengikuti data lokal ini dan berubah bila ada pengiriman baru yang terhitung.

Centang setiap baris setelah hasilnya sesuai. Panel operasional tidak menampilkan tombol Keluar. Untuk berganti akun, pakai jendela privat. Membuka `/logout` lewat bilah alamat tidak mengakhiri sesi karena rute itu hanya menerima POST.

## Akun uji

Kata sandi akun lokal sama: `P@ssword123`. Masuk memakai nama pengguna, bukan surel. Setiap akun punya satu penugasan.

| Nama pengguna | Peran di bilah atas | Wilayah | Menu yang tampil |
| --- | --- | --- | --- |
| `superadmin` | Super Admin Kabupaten · Kabupaten Banyuwangi | Kabupaten | Dasbor. Jenis Layanan: Kategori, Layanan, Standar. Manajemen Pengguna: Kelurahan/Desa, Peran dan izin, Pengguna. Masterdata: Pendidikan, Pekerjaan, Wilayah administrasi. Lainnya: Laporan, Konfigurasi, Instrumen, Tindak lanjut, Riwayat akses, Audit operasional |

Menu yang tidak disebut pada baris itu tidak tampil. Membuka alamatnya menampilkan judul “Akses ditolak” dan kalimat “Anda tidak memiliki akses ke halaman ini.”

Akun `admin_kecamatan`, `admin_desa`, `reviewer`, `pimpinan`, dan `auditor` pada Kabupaten Uji sudah dihapus. Ada 242 akun operasional Kabupaten Banyuwangi dengan kata sandi yang sama. Nama pengguna kecamatan berbentuk `kec_{kecamatan}`, desa berbentuk `desa_{kecamatan}_{desa}`, dan kelurahan berbentuk `kel_{kecamatan}_{kelurahan}`. Contoh: `kec_blimbingsari`, `desa_blimbingsari_bomo`, dan `kel_banyuwangi_temenggungan`. Desa bernama sama di kecamatan berbeda tetap menjadi akun terpisah, misalnya `desa_licin_tamansari` dan `desa_tegalsari_tamansari`. Kecamatan memakai peran Admin Kecamatan. Desa dan kelurahan memakai peran Admin Desa.

## 1. Halaman masuk

| Langkah | Hasil yang diharapkan |
| --- | --- |
| Buka [http://127.0.0.1:8000/login](http://127.0.0.1:8000/login) | Kartu di tengah halaman. Logo SUKMADES di atas kartu. Judul “Selamat datang”. Kalimat “Masuk untuk melanjutkan ke SUKMADES.” |
| Lihat isi kartu | Nama pengguna, kata sandi, centang “Ingat saya”, dan tombol “Masuk”. |
| Kosongkan kedua bidang, lalu klik Masuk | Peramban menahan pengiriman karena kedua bidang wajib. |
| Isi nama pengguna yang salah dan kata sandi apa pun, lalu klik Masuk | Tetap di halaman masuk. Pesan “Nama pengguna atau kata sandi tidak sesuai.” |
| Isi `superadmin` dan kata sandi di atas, centang Ingat saya, lalu klik Masuk | Panel operasional terbuka di `/admin`. Judul “Dasbor operasional”. Menu mengikuti baris `superadmin` pada tabel akun. Isi halaman berada di dalam kartu putih pada latar abu-abu. Bilah atas memuat “Super Admin Kabupaten · Kabupaten Banyuwangi”. |
| Buka [http://127.0.0.1:8000/register](http://127.0.0.1:8000/register) dan [http://127.0.0.1:8000/forgot-password](http://127.0.0.1:8000/forgot-password) | Keduanya halaman 404, judul “Halaman tidak ditemukan”. |
| Ulangi halaman masuk pada lebar 390 piksel | Kartu tetap di dalam layar. Tidak ada garis gulir mendatar. |

## 2. Situs publik

Semua halaman di bagian ini memakai fixture demo. Pita atau kalimat demo harus terlihat. Nama yang muncul adalah nama fiktif.

| Langkah | Hasil yang diharapkan |
| --- | --- |
| Buka [http://127.0.0.1:8000/](http://127.0.0.1:8000/) | Beranda terbuka. Ada pencarian, tiga kecamatan demo, slider, dan tautan survei. |
| Ketik `Sumberejo` pada pencarian, lalu cari | Kecamatan Sumberejo tetap tampil. Kecamatan yang tidak cocok tidak tampil. |
| Pilih saringan Kecamatan Karanganyar | Daftar hanya menampilkan Kecamatan Karanganyar. |
| Klik Kecamatan Sumberejo | [http://127.0.0.1:8000/kecamatan/DEMO-KEC-SUMBEREJO](http://127.0.0.1:8000/kecamatan/DEMO-KEC-SUMBEREJO) menampilkan desa Mulyosari, desa Sukamaju, dan kelurahan Krajan. |
| Buka [http://127.0.0.1:8000/kecamatan](http://127.0.0.1:8000/kecamatan) | Direktori Kecamatan Sumberejo, Kecamatan Karanganyar, dan Kecamatan Watuagung. |
| Buka desa Mulyosari | Profil desa demo terbuka. Jenis unit terbaca desa. |
| Buka kelurahan Krajan | Profil terbuka dan jenis unit terbaca kelurahan. |
| Buka daftar layanan desa Mulyosari | Layanan demo tampil, termasuk “Surat keterangan usaha”. |
| Buka layanan itu | Detail standar demo tampil. Ini contoh fixture, bukan naskah resmi yang sudah diverifikasi. |
| Buka [http://127.0.0.1:8000/survei](http://127.0.0.1:8000/survei) | Judul “Daftar survei demo”. Kartu memuat status. |
| Buka satu survei demo yang statusnya bukan aktif | Halaman menampilkan status. Formulir tidak seolah-olah masih menerima jawaban. |
| Buka [/tentang](http://127.0.0.1:8000/tentang), [/faq](http://127.0.0.1:8000/faq), [/kontak](http://127.0.0.1:8000/kontak), dan [/privasi](http://127.0.0.1:8000/privasi) | Masing-masing halaman terbuka dalam bahasa Indonesia dan tetap berlabel demo. |
| Buka [http://127.0.0.1:8000/alamat-tidak-ada](http://127.0.0.1:8000/alamat-tidak-ada) | Halaman 404. |

## 3. Super Admin Kabupaten

Masuk sebagai `superadmin`.

| Langkah | Hasil yang diharapkan |
| --- | --- |
| Buka [http://127.0.0.1:8000/admin](http://127.0.0.1:8000/admin) saat belum masuk | Diarahkan ke halaman masuk. |
| Baca dasbor | Judul “Dasbor operasional”. Wilayah dalam cakupan: 243. Pengguna dalam cakupan: 243. Tiga kartu terpisah: SKM/IKM, SPKP/IPKP, dan SPAK/IPAK. Setiap kartu memuat pengiriman valid 0, responden unik 0, dibatalkan 0, serta “sementara · tertunda”. Kalimat di bawahnya menyebut proyeksi `element_daily` dan cutoff belum ada. |
| Buka kelompok menu, lalu gulir menu sampai bawah | Bilah gulir tipis berada di dalam menu dan tidak menutup label. Riwayat akses serta Audit operasional dapat dijangkau. Submenu menampilkan ikon. |
| Buka Laporan | Judul “Laporan SPKP / IPKP”. Indeks resmi. Pengiriman valid 2, responden unik 1. Sembilan unsur SPKP tampil. Indeks 3.5000, konversi 87.50. Kategori mutu belum dikunci. Tren 2026-10-14: 2. |
| Klik SPAK, lalu SKM | SPAK berjudul “Laporan SPAK / IPAK”, lima unsur, indeks 3.7000, pengiriman valid 2. SKM berjudul “Laporan SKM / IKM” dan indeksnya masih tertunda. Keluarga tidak digabung. |
| Buka Kelurahan/Desa | Tabel desa dan kelurahan yang aktif: 217 baris, 15 baris tiap halaman. Isinya 189 desa dan 28 kelurahan Banyuwangi. Kabupaten dan kecamatan tidak menjadi baris. Saringan kecamatan dan status sama-sama combobox. Status bawaan Aktif. Kolom status memakai sakelar yang menyala. Klik sakelar membuka pertanyaan ubah status. Batal tidak mengubah data. Tombol Tambah data membuka modal kecamatan, jenis, nama, dan kode. Tidak ada tombol Detail. |
| Buka Pengguna | 243 akun, 15 baris tiap halaman. Kolom: Nama, Username, Status, Aksi. Sakelar menyala. Kolom Aksi paling kanan, lebar mengikuti tombol, dan tombol di tengah. Reset sandi berwarna kuning, Ubah ungu, dan Detail biru. |
| Klik Tambah data, lalu Batal | Modal memuat nama, username, surel, kata sandi, ulangi kata sandi, peran, dan wilayah. Batal menutup modal tanpa menambah akun. |
| Klik sakelar pada baris selain Super Admin, lalu Batal | Modal bertanya “Yakin mengubah status … menjadi nonaktif?”. Batal menutup modal dan sakelar tetap menyala. |
| Klik sakelar pada `superadmin`, lalu Ya, ubah | Akun tetap aktif. Pesan “Akun Super Admin terakhir tidak dapat dinonaktifkan tanpa akun pemulihan lain.” tampil. |
| Buka detail `superadmin`, lalu Cabut penugasannya | Penugasan tetap Aktif. Akun itu masih dapat membuka panel. |
| Buka Peran dan izin | Matrix role tampil sebagai sakelar. Izin yang menunggu, termasuk jeda, publikasi hasil, dan identitas, tidak dapat diubah. |
| Buka Kategori pelayanan | 15 kategori pelayanan desa, mulai dari Administrasi kependudukan sampai Surat keterangan. Setiap baris punya ikon. Kolom status memakai sakelar yang menyala. Tombol Tambah data dan Ubah tampil. Ubah berwarna ungu. |
| Buka Layanan | Kolom Keterisian menampilkan persentase dari 18 bagian: 14 komponen standar, petugas pengaduan, SK, SOP, dan rekognisi. 100% hijau, 50–99% oranye, 0–49% merah. Saringan keterisian: Lengkap (100%) dan Belum lengkap. Kolom kode tidak ada. Jumlah data di kiri dan cari nama di kanan, tepat di atas tabel. Saringan kecamatan, desa/kelurahan, status, dan keterisian memakai combobox berlabel. Desa/kelurahan nonaktif sebelum kecamatan dipilih. Tombol Tambah layanan membuka modal desa/kelurahan, kategori layanan, dan nama. Kode diisi server dari nama desa/kelurahan dan nama layanan. |
| Buka Pendidikan | 18 baris. Baris awal “Tidak/Belum Sekolah”, “Tamat SD/Sederajat”, dan “SLTP/Sederajat”. |
| Buka Pekerjaan | Katalog pekerjaan tampil, termasuk “Petani/Pekebun”. |
| Buka Wilayah administrasi | Judul Provinsi. Menu tingkat: Provinsi, Kabupaten, Kecamatan, Kelurahan/Desa. 37 provinsi, 15 baris tiap halaman. Kolom Nama. Cari “Jawa Timur”: satu baris. Buka Kabupaten: kolom Provinsi dan Nama, termasuk “Banyuwangi (Kabupaten)” pada provinsi Jawa Timur. Kecamatan memuat kolom Provinsi, Kabupaten, dan Nama. Kelurahan/Desa memuat kolom Provinsi, Kabupaten, Kecamatan, dan Nama. |
| Buka Standar | Saringan kecamatan dan desa/kelurahan berada di kanan jumlah data. Desa/kelurahan nonaktif sampai kecamatan dipilih. |
| Buka Standar, lalu Layanan loket | “Revisi 1 · Terbit”. Empat belas komponen terkunci. Tombol “Buat revisi baru” tampil di atas formulir. Petugas pengaduan, SK pengaduan, SOP, dan rekognisi berada di bawah komponen. Satu tombol Simpan. Simpan yang berhasil membuka indeks layanan beserta toast. Tombol Kembali berwarna oranye di pojok kanan atas dan menuju indeks layanan. |
| Buka Instrumen | Dua baris berstatus Diverifikasi: SPKP dan SPAK. Tidak ada baris SKM. Kalimat bahwa kategori mutu belum dikunci tampil. |
| Buka satu instrumen | Status versi draft, verifikasi draft, bobot belum ditetapkan. Tautan Kembali menuju daftar instrumen. |
| Buka Konfigurasi | Saringan kecamatan, desa/kelurahan, periode, dan kesesuaian target. Tabel memuat 189 konfigurasi desa, “Survei Layanan Administrasi Kependudukan”, 1 Januari 2026 sampai 30 November 2026. Kelurahan tidak punya baris ini. Tombol Tambah, Ubah, dan Hapus tampil. Hapus hanya menyembunyikan data. Pada baris yang sedang berlangsung, Tautan membuka halaman survei di tab baru. QR membuka modal besar di tengah. Judul modal adalah nama survei, lalu kode, tombol ungu Menuju tautan, dan tombol kuning Salin tautan. Footer modal tidak memuat Tutup atau Salin tautan. |
| Buka Tambah konfigurasi | Tidak ada bidang instrumen, kode, atau mode target. Desa/kelurahan, nama, tanggal, target unik, dan satu select layanan aktif tampil. Kode dibuat saat disimpan. |
| Buka Tindak lanjut | Tabel kosong: “Tidak ada data untuk saringan ini.” Formulir simpan tidak tampil. |
| Buka Riwayat akses | Ada jejak penugasan akun uji dan peristiwa `banyuwangi.accounts.ready`. Isi tidak memuat NIK. |
| Buka Audit operasional | Memuat `service.created`, `service.updated`, dan `service.archived` dari pemeriksaan layanan pada Desa Uji. Isi tidak memuat NIK. |

Bagian 4 sampai 8 di bawah ini memakai akun dan wilayah Kabupaten Uji yang sudah dihapus. Langkah itu tidak lagi cocok dengan basis lokal. Untuk peran kecamatan atau desa, pakai akun `kec_`, `desa_`, atau `kel_` Kabupaten Banyuwangi.

## 4. Admin Kecamatan

Masuk sebagai `admin_kecamatan`.

| Langkah | Hasil yang diharapkan |
| --- | --- |
| Baca dasbor | Wilayah dalam cakupan: 2. Pengguna dalam cakupan: 3. Tiga kartu laporan sama seperti Super Admin: pengiriman valid 0 dan status sementara · tertunda. |
| Buka Laporan | Angka sama dengan laporan kabupaten pada data lokal ini, karena satu-satunya konfigurasi ada di Desa Uji. Tidak ada NIK, nama, telepon, atau alamat responden. Kalimat “Alasan dan komentar tidak termasuk izin peran ini.” tampil. |
| Buka [http://127.0.0.1:8000/admin/laporan/alasan](http://127.0.0.1:8000/admin/laporan/alasan) | Akses ditolak. |
| Buka Kelurahan/Desa | Hanya Desa Uji, sakelar status menyala. Saringan kecamatan memuat Kecamatan Uji. Tombol Tambah data tidak tampil. Angka dasbor tetap “Wilayah dalam cakupan: 2”. |
| Buka Tindak lanjut | Daftar kosong. Formulir simpan dan tombol tutup tidak tampil. |
| Buka Konfigurasi | Daftar konfigurasi dalam cakupan dapat dibaca. Tombol Tambah, Ubah, dan Hapus tidak tampil. Pada baris yang sedang berlangsung, Tautan dan QR tetap tampil. |
| Buka `/admin/pengguna`, `/admin/peran`, `/admin/layanan`, `/admin/standar`, `/admin/instrumen`, `/admin/riwayat-akses` | Masing-masing akses ditolak. |
| Masuk sebagai `kec_blimbingsari` pada jendela privat | Bilah atas “Admin Kecamatan · Blimbingsari”. Menu sama dengan Admin Kecamatan. Wilayah dalam cakupan: 11. Pengguna dalam cakupan: 11. Tabel Kelurahan/Desa memuat 10 desa atau kelurahan di bawah Blimbingsari. Laporan tetap 0 karena belum ada konfigurasi survei di kecamatan itu. |
| Cari tombol Ekspor pada Laporan | Tidak ada. Izin ekspor agregat ada di server, tetapi panel belum punya tombol. |

## 5. Admin Desa

Masuk sebagai `admin_desa`.

| Langkah | Hasil yang diharapkan |
| --- | --- |
| Baca dasbor | Wilayah dalam cakupan: 1. Pengguna dalam cakupan: 2. Kartu laporan tidak tampil. Kalimat “Angka laporan hanya tampil untuk izin membaca laporan.” tampil. Proyeksi `element_daily`, cutoff belum ada. |
| Buka [http://127.0.0.1:8000/admin/laporan](http://127.0.0.1:8000/admin/laporan) | Akses ditolak. |
| Buka Kelurahan/Desa | Hanya Desa Uji, sakelar status menyala. Saringan kecamatan hanya berisi “Semua kecamatan”. Tombol Tambah data, Ubah, dan Detail tidak tampil. |
| Buka Layanan | Badge Keterisian berupa persentase. 100% hijau, 50–99% oranye, 0–49% merah. Kolom kode tidak ada. Tombol Tambah layanan membuka modal desa/kelurahan, kategori layanan, dan nama. Kode tidak diisi di formulir. Ubah membuka modal kategori dan nama. Jangan arsipkan Layanan loket bila pengujian lain masih memakainya. |
| Simpan layanan baru pada Desa Uji | Modal tidak meminta kode. Baris baru tampil. Petugas pengaduan diisi pada halaman standar layanan itu. |
| Klik sakelar pada baris uji itu, lalu Ya, ubah | Status baris itu menjadi arsip. Layanan loket tetap aktif. |
| Buka Standar, lalu Layanan loket | Revisi 1 berstatus Terbit. Urutan isi: empat belas komponen, petugas pengaduan, SK pengaduan, SOP, rekognisi, lalu satu tombol Simpan. Komponen terkunci. Tombol “Buat revisi baru” tampil di atas formulir. Tombol Ajukan tidak tampil pada revisi terbit; tombol itu tampil pada draf. Tombol “Publikasikan” tidak tampil. Tombol Kembali berwarna oranye di pojok kanan atas dan menuju indeks layanan. |
| Buka Konfigurasi | Tombol Tambah konfigurasi tampil. Ubah dan Hapus tidak tampil. Menyimpan konfigurasi langsung membuka halaman survei. Formulir yang sudah ada tidak dapat diubah. Pada baris yang sedang berlangsung, Tautan dan QR tetap tampil. |
| Buka Instrumen | Tiga instrumen contoh berstatus Draf, dengan kalimat D-012. |
| Buka Tindak lanjut | Formulir wilayah, judul, dan uraian tampil, beserta tombol Simpan dan “Tutup pilihan halaman ini”. Daftar masih kosong sebelum ada simpanan. |
| Simpan tindak lanjut dengan judul uji, lalu tutup baris itu | Baris tersimpan berstatus Terbuka, lalu menjadi Selesai. Data ini hanya lokal. |
| Buka `/admin/pengguna` dan `/admin/riwayat-akses` | Akses ditolak. |

## 6. Reviewer

Masuk sebagai `reviewer`.

| Langkah | Hasil yang diharapkan |
| --- | --- |
| Baca dasbor | Wilayah dalam cakupan: 1. Pengguna dalam cakupan: 2. Kalimat bahwa angka laporan hanya tampil untuk izin membaca laporan. |
| Buka Kelurahan/Desa | Hanya Desa Uji, sakelar status menyala. Tombol Tambah data tidak tampil. |
| Buka Standar, lalu Layanan loket | Revisi published dapat dibaca. Tombol Setujui dan Minta revisi tidak tampil, karena revisi ini tidak berstatus diajukan. |
| Buka Konfigurasi dan Instrumen | Konfigurasi dapat dibaca. Tombol Tambah, Ubah, dan Hapus tidak tampil. Pada baris yang sedang berlangsung, Tautan dan QR tetap tampil. Instrumen tetap tiga contoh berstatus Draf. |
| Buka `/admin/laporan` dan `/admin/tindak-lanjut` | Akses ditolak. |

## 7. Pimpinan

Masuk sebagai `pimpinan`.

| Langkah | Hasil yang diharapkan |
| --- | --- |
| Baca dasbor | Wilayah dalam cakupan: 3. Pengguna dalam cakupan: 6. Tiga kartu laporan: pengiriman valid 0, status sementara · tertunda. |
| Buka Laporan, lalu SKM, SPKP, dan SPAK | Angka dan status sama dengan Super Admin. Halaman tidak memuat NIK, nama, telepon, atau alamat. Kalimat “Alasan dan komentar tidak termasuk izin peran ini.” tampil. Tidak ada tombol Ekspor. |
| Buka [http://127.0.0.1:8000/admin/laporan/alasan](http://127.0.0.1:8000/admin/laporan/alasan) | Akses ditolak. |
| Buka Kelurahan/Desa | Hanya Desa Uji. Angka dasbor tetap “Wilayah dalam cakupan: 3”. Tombol Tambah data tidak tampil. |
| Buka Konfigurasi | Daftar dalam cakupan dapat dibaca. Tombol Tambah, Ubah, dan Hapus tidak tampil. Pada baris yang sedang berlangsung, Tautan dan QR tetap tampil. |
| Buka Tindak lanjut | Daftar dapat dibaca. Formulir simpan tidak tampil. |
| Buka `/admin/pengguna` dan `/admin/riwayat-akses` | Akses ditolak. |

## 8. Auditor

Masuk sebagai `auditor`.

| Langkah | Hasil yang diharapkan |
| --- | --- |
| Baca dasbor | Wilayah dalam cakupan: 3. Pengguna dalam cakupan: 6. Tiga kartu laporan sama dengan Pimpinan. |
| Buka Laporan | Angka sama dengan Pimpinan. Alasan dan komentar tidak termasuk izin ini. Tidak ada tombol Ekspor. |
| Buka Riwayat akses | Jejak penugasan tampil. Peristiwa akun Banyuwangi tidak tampil, karena wilayahnya di luar Kabupaten Uji. Tidak ada NIK. |
| Buka Audit operasional | Memuat peristiwa layanan Desa Uji bila bagian 5 sudah dijalankan: `service.created`, `service.updated`, dan `service.archived`. Peristiwa akun Banyuwangi tidak tampil, karena wilayahnya di luar Kabupaten Uji. Tidak ada NIK. |
| Buka Kelurahan/Desa | Hanya Desa Uji. Angka dasbor tetap “Wilayah dalam cakupan: 3”. Tombol Tambah data tidak tampil. |
| Buka Konfigurasi | Daftar dalam cakupan dapat dibaca. Tombol Tambah, Ubah, dan Hapus tidak tampil. Pada baris yang sedang berlangsung, Tautan dan QR tetap tampil. |
| Buka `/admin/pengguna`, `/admin/tindak-lanjut`, dan `/admin/layanan` | Akses ditolak. |

## 9. Panel demo

| Langkah | Hasil yang diharapkan |
| --- | --- |
| Buka [http://127.0.0.1:8000/demo/admin](http://127.0.0.1:8000/demo/admin) | Panel demo terbuka. Ada kalimat bahwa data demo dan fiktif. |
| Ganti peran pada pemilih peran demo | Menu tampilan berubah. Penugasan di `/admin` tidak berubah. |
| Buka Laporan demo | Angka fixture demo. Tidak menampilkan Kabupaten Uji. |
| Buka Ekspor, Respons, Pengguna, dan Audit demo | Halaman fixture terbuka. Tidak menulis pengiriman atau pengguna sungguhan. |

## 10. Yang memang belum tersedia

| Percobaan | Hasil yang diharapkan |
| --- | --- |
| Mencari indeks resmi IKM, IPKP, atau IPAK | Status tertunda. Pada data lokal ini simulasi belum tersedia karena instrumen masih draf dan belum punya bobot eksplisit. Kategori mutu `tidak_tersedia`. |
| Mencari tombol jeda survei atau terbit hasil yang berhasil | Halaman konfigurasi menyatakan keduanya belum dapat dipakai. Status hasil agregat tetap `unpublished`. |
| Mencari tombol buat cuplikan atau unduh ekspor di laporan operasional | Keduanya tidak ada di halaman. Bagian cuplikan berbunyi “Belum ada cuplikan.” |
| Mencari menu atau halaman identitas responden | Tidak ada. Izin melihat identitas tidak terpasang pada enam role. |
| Mencari hasil agregat di beranda publik | Beranda publik tetap demo. Konfigurasi `published` tidak menerbitkan hasil. |
| Mengirim survei produksi dari daftar `/survei` | Daftar itu tetap survei demo. Konfigurasi uji lokal sudah dihapus, jadi belum ada tautan survei produksi sampai konfigurasi baru diterbitkan. |
| Meminta reset kata sandi sendiri | `/forgot-password` menjawab 404. Super Admin mengganti kata sandi akun lain lewat tombol Reset sandi pada halaman Pengguna. |

## 11. Domisili, pendidikan, pekerjaan, dan berkas layanan

Dropdown domisili, pendidikan, dan pekerjaan dipakai pada biodata manual. Katalog itu terpisah dari wilayah operasional yang mengatur hak akses.

| Langkah | Hasil yang diharapkan |
| --- | --- |
| Buka [http://127.0.0.1:8000/domisili](http://127.0.0.1:8000/domisili) | JSON `data` berisi provinsi, termasuk Jawa Timur. |
| Buka [http://127.0.0.1:8000/domisili?induk=35](http://127.0.0.1:8000/domisili?induk=35) | Kabupaten dan kota di Jawa Timur, termasuk “Banyuwangi (Kabupaten)”. |
| Buka [http://127.0.0.1:8000/domisili?induk=3510](http://127.0.0.1:8000/domisili?induk=3510) | Kecamatan di Kabupaten Banyuwangi, termasuk Blimbingsari. |
| Bila formulir biodata manual terbuka, ganti provinsi | Kabupaten, kecamatan, dan desa ikut kosong, lalu terisi sesuai induk yang dipilih. Desa hanya muncul setelah kecamatan dipilih. Pendidikan dan pekerjaan memakai katalog master, misalnya “D-4/S-1” dan “Petani/Pekebun”. |
| Cari NIK yang belum tersimpan pada lingkungan lokal ini | Permintaan GET penduduk terkirim. Saat server menolak aplikasi, status `unauthorized` dan formulir manual terbuka, belum terverifikasi. Dropdown domisili tampil. Data sukses mengisi kolom yang dipetakan dan tetap tersensor, lalu membuka nomor telepon. Kode jenis kelamin 1 menjadi laki-laki dan 2 menjadi perempuan. Wilayah yang sudah tersimpan ditampilkan tersensor. Wilayah yang kosong dapat diisi dan ikut tersimpan. |
| Pada layanan, unggah SOP atau SK yang bukan PDF | Penyimpanan ditolak. Pesan menyebut berkas harus pdf. Rekognisi menerima pdf, jpeg, png, atau webp, paling besar 5.120 KB. |
| Buka tautan SOP, SK, atau rekognisi pada baris yang punya berkas | Berkas terunduh bagi akun yang boleh melihat layanan itu. Akun tanpa izin mendapat akses ditolak. |
