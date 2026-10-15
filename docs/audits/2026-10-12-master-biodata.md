# Audit katalog biodata dan akun Banyuwangi

Waktu: 2026-10-12 10:56 WIB.

## Cakupan

Dropdown biodata manual, kategori layanan, berkas layanan, serta akun kecamatan dan desa Kabupaten Banyuwangi. Tahap 7 tidak dimulai.

## Kondisi yang diperiksa

- Dump master diimpor sebagai katalog terpisah dari `territories`: 37 provinsi, 514 kabupaten, 7.277 kecamatan, 83.761 desa, 18 pendidikan, 89 pekerjaan, dan 29 kategori layanan. Jenis `UMUM` tetap ada, sehingga jenis layanan menjadi 30.
- `GET /domisili` mengembalikan provinsi. `induk=35` memuat “Banyuwangi (Kabupaten)”. `induk` yang bukan angka ditolak 422 pada tes.
- Rantai domisili yang tidak utuh ditolak. Pendidikan dan pekerjaan dari katalog diterima, dan kunci lama `sma` serta `swasta` tetap lolos pada tes pengiriman yang sudah ada.
- Daftar Banyuwangi menjadi 25 kecamatan, 189 desa, dan 28 kelurahan di bawah Kabupaten Banyuwangi. Akun baru pada impor pertama: 242. Impor ulang menambah 0 akun dan tidak mengganti kata sandi yang sudah ada.
- Enam nama desa pada daftar berbeda ejaannya dari katalog BPS: Kalipahit/Kalipait, Kemendung/Kumendung, Pengantigan/Pengatigan, Seneporejo/Sineporejo, Stail/Setail, dan Sumberbuluh/Sumberbulu. Nama operasional mengikuti daftar yang dilampirkan. Kode BPS ditautkan lewat padanan itu. Setelah impor ulang, `kode_bps` = 243, termasuk kabupaten.
- `kec_blimbingsari`, `desa_blimbingsari_bomo`, `kel_banyuwangi_temenggungan`, `desa_licin_tamansari`, dan `desa_tegalsari_tamansari` ada. Peran kecamatan adalah Admin Kecamatan. Peran desa dan kelurahan adalah Admin Desa. `superadmin` memegang Kabupaten Uji dan Kabupaten Banyuwangi.
- Layanan menyimpan petugas pengaduan, SOP, SK pengaduan, dan rekognisi. SOP dan SK yang bukan PDF ditolak sebelum baris diubah. Unduhan memeriksa `services.view`. Admin Kecamatan tidak dapat membuat layanan.
- Bug yang ditemukan lalu diperbaiki pada pekerjaan ini: model pendidikan memakai nama tabel `respondent_education` karena bentuk jamak Laravel, sementara migrasi membuat `respondent_educations`. Impor gagal dengan tabel tidak ditemukan. Tabel pada model dikunci ke nama migrasi. Tes dijalankan ulang dan lulus.
- Browser sebagai `admin_desa`: formulir memuat petugas pengaduan, SOP, SK pengaduan, dan rekognisi. Jenis layanan memuat kategori master, termasuk Persuratan. Layanan uji tersimpan, petugas berubah dari “Sari Uji” menjadi “Budi Uji”, lalu baris itu diarsipkan. Baris uji dihapus setelah pemeriksaan agar Layanan loket tetap satu-satunya layanan lokal. Unggah berkas di peramban tidak dijalankan; tes fitur memakai berkas palsu dan lulus.
- Browser sebagai `kec_blimbingsari`: panel `/admin`, label “Admin Kecamatan · Blimbingsari”, menu Dasbor, Laporan, Wilayah, dan Tindak lanjut. Wilayah 11, pengguna 11, laporan 0.
- Cakupan `superadmin` terhitung 246 wilayah dan 248 pengguna. Akun Uji yang lain tetap pada pohon Kabupaten Uji.
- Formulir domisili berantai pada survei produksi tidak dibuka di peramban. Pencarian NIK yang belum tersimpan pada lingkungan ini mengembalikan `unavailable`, dan formulir manual hanya terbuka untuk `not_found` atau `found_partial`.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
