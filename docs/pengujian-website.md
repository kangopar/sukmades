# Pengujian website SUKMADES

Catatan R2 pada 19 Oktober 2026 pukul 11:20 WIB tidak mengganti UAT 10A. Tata letak dasbor dan laporan diselaraskan pada kode. Basis uji `sukmades_testing` punya 0 pengiriman, sehingga hard reload, filter, peran, tema, lebar layar, dan sampel waktu tidak dijalankan. Tidak ada tangkapan layar. Angka 22 detik pada R1.1 tetap satu sampel lama, bukan p95 dan bukan hasil R2. Paket laporan dua koneksi tetap belum diuji. Rincian ada di `docs/audits/2026-10-19-pemulihan-r2.md`.

Catatan R1.2 pada 19 Oktober 2026 pukul 11:06 WIB tidak mengukur ulang peramban operasional dan tidak mengganti UAT 10A. Pemulihan batas waktu, chunk, dan muatan awal diuji dengan renderer Vue dalam memori. Injeksi kegagalan di peramban operasional tidak dijalankan. Back, Forward, dan tautan langsung id di luar 20 hasil tidak diulang. Angka 22 detik dan 48 detik pada R1.1 tetap satu sampel, bukan p95. Rincian ada di `docs/audits/2026-10-19-pemulihan-r1-2.md`.

Catatan R1.1 pada 19 Oktober 2026 pukul 10:39 WIB tidak mengganti UAT 10A. Pemeriksaan itu memakai `http://127.0.0.1:8000` dan basis operasional, satu sampel, bukan p95. Tanpa filter, dokumen sekitar 22 detik dan grafik terlihat sekitar 48 detik, angka 299.953 pengiriman valid. Filter satu kecamatan menampilkan 16.040 serta grafik garis dan donat. Filter memakai satu combobox per bidang. Lebar 768 px tidak ditangkap terpisah setelah perbaikan tinggi kontrol. Rincian dan daftar NOT RUN ada di `docs/audits/2026-10-19-pemulihan-r1-1.md`.

Hasil di bawah adalah UAT tahap 10A pada 17 Oktober 2026 pukul 21:59 WIB. Server `http://127.0.0.1:8001` memakai basis `sukmades_testing` dan pengguna `sukmades_testing`. Basis operasional `sukmades` tidak disentuh. Riwayat 15 Oktober 2026 pukul 14:38 WIB tetap riwayat dan tidak disalin sebagai hasil putaran ini. Tahap 11 tidak mengulang UAT. Kasus yang bertanda NOT RUN tetap NOT RUN. Akun dan sandi tidak ditulis di dokumen ini. Perintah `php artisan uat:provision` hanya jalan setelah `DATABASE()` dan `CURRENT_USER()` cocok dengan basis uji.

Panduan kasus ada di `docs/reviews/2026-10-17/04-panduan-uat-web.md`. PHPUnit tidak dipakai sebagai pengganti bukti web.

## Lingkungan

| Butir | Nilai |
| --- | --- |
| Build | Frontend tidak diubah pada tahap ini. Server memakai artefak build yang sudah ada. |
| Peramban | Tab Cursor pada login, dasbor, FAQ, dan statistik. Lebar tidak diukur ulang. |
| HTTP | Permintaan langsung ke port 8001, tanpa mengikuti redirect. |
| Data | Kabupaten UAT, Kecamatan A dan B, Desa A1, A2, B1, Kelurahan A3, plus wilayah Utara dan Selatan dari penyediaan lama. Satu layanan dan satu konfigurasi terbit di Desa A1, target unik 1, hasil belum dipublikasikan. Instrumen resmi dipasang hanya karena basis uji belum punya konfigurasi. |
| Akun | Delapan nama pengguna `uat.*`: enam role, kelurahan, dan satu akun Admin Desa A1 plus Reviewer B1. Sandi ada di berkas lokal yang diabaikan git. |

## Matriks role × menu × operasi

Sumber izin: `RoleCatalog` setelah tahap 9A–9H. Angka adalah status HTTP sesi akun itu. `200` berarti halaman terbuka. `403` berarti server menolak. `302` tamu berarti kembali ke login. Menu yang tersembunyi tidak dianggap aman bila URL langsung belum diuji.

| Menu | Super Admin | Kecamatan A | Desa A1 | Kelurahan A3 | Reviewer kabupaten | Pimpinan kabupaten | Auditor Kecamatan A | Ganda A1+B1 |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| Dasbor | 200 | 200 | 200 | 200 | 200 | 200 | 200 | 200 |
| Laporan | 200 | 200 | 200 | 200 | 200 | 200 | 200 | 200 |
| Kategori | 200 | 403 | 403 | 403 | 403 | 403 | 403 | 403 |
| Layanan | 200 | 200 | 200 | 200 | 403 | 200 | 200 | 200 |
| Standar | 200 | 200 | 200 | 200 | 200 | 200 | 200 | 200 |
| Instrumen | 200 | 200 | 200 | 200 | 200 | 200 | 200 | 200 |
| Konfigurasi | 200 | 200 | 200 | 200 | 200 | 200 | 200 | 200 |
| Konfigurasi baru | 200 | 403 | 200 | 200 | 403 | 403 | 403 | 200 |
| FAQ | 200 | 403 | 403 | 403 | 403 | 403 | 403 | 403 |
| Statistik pengunjung | 200 | 200 | 200 | 200 | 403 | 200 | 200 | 200 |
| Kritik dan saran | 200 | 200 | 200 | 200 | 200 | 200 | 200 | 200 |
| Alasan nilai rendah | 200 | 200 | 200 | 200 | 200 | 200 | 200 | 200 |
| Tindak lanjut | 200 | 200 | 200 | 200 | 200 | 200 | 200 | 200 |
| Pengguna | 200 | 403 | 403 | 403 | 403 | 403 | 403 | 403 |
| Peran dan izin | 200 | 403 | 403 | 403 | 403 | 403 | 403 | 403 |
| Kelurahan/Desa | 200 | 200 | 200 | 200 | 200 | 200 | 200 | 200 |
| Pendidikan, pekerjaan, wilayah administrasi | 200 | 403 | 403 | 403 | 403 | 403 | 403 | 403 |
| Riwayat akses | 200 | 403 | 403 | 403 | 403 | 403 | 200 | 403 |
| Audit operasional | 200 | 403 | 403 | 403 | 403 | 403 | 200 | 403 |
| Profil pengaturan | 200 | 200 | 200 | 200 | 200 | 200 | 200 | 200 |

Tamu pada seluruh URL admin dan profil menjawab 302 ke login. Login kedelapan akun membuka `/admin`.

Operasi simpan, ubah, jeda, terbit, unggah, unduh, dan aksi massal belum dijalankan pada setiap sel. Satu-satunya simpan peramban adalah draf FAQ Super Admin.

## Kasus yang dijalankan

`ID | build | role/scope | data uji | langkah aktual | expected | actual | bukti tersensor | status | temuan | retest`

- NAV01 | build ada | Super Admin / Kabupaten UAT | wilayah A dan B | Buka `/login`, masuk, lalu klik FAQ | Loader selesai dan judul mengikuti halaman | Tombol Masuk sibuk, lalu `/admin`. Klik FAQ menampilkan “Memuat halaman…”, lalu judul FAQ | Peramban | PASS | — | tidak perlu
- SA01 | build ada | Super Admin / kabupaten | filter kecamatan A, B, desa A1, kelurahan A3 | Buka dasbor | Seluruh wilayah UAT ada di saringan | Saringan memuat Kecamatan A dan B, Desa A1, A2, B1, serta Kelurahan A3. Konfigurasi “Periode aktif Desa A1 UAT” muncul setelah angka selesai dimuat | Peramban | PASS untuk daftar wilayah | Angka kartu tidak dicocokkan ke tabel | NOT RUN untuk rekonsiliasi angka
- SA11 | build ada | Super Admin | FAQ kosong lalu satu draf | Simpan draf kosong, lalu isi pertanyaan dan jawaban | Validasi Indonesia; draf tersimpan; publik tidak melihat draf | Awalnya “question wajib diisi.” Setelah perbaikan: “Pertanyaan wajib diisi.” dan “Jawaban wajib diisi.” Daftar menjadi 1 dari 1. `GET /faq` tidak memuat pertanyaan itu | Peramban dan HTTP | FAIL lalu PASS | Label atribut Inggris | Retest peramban PASS
- SA12 | build ada | Super Admin | kunjungan UAT | Buka Statistik Pengunjung lewat menu | Tayangan terpisah dari responden | Halaman `/admin/statistik-pengunjung` memuat “Tayangan”, “Sesi”, dan “bukan responden” | Peramban | PASS untuk terbuka dan label | Filter waktu tidak diubah | NOT RUN untuk perubahan filter
- AK01 | build ada | Admin Desa A1 | wilayah B1 id 22 | `GET /admin/laporan?wilayah=22` | Ditolak | 404 | HTTP | PASS | 404 dipakai agar keberadaan wilayah di luar scope tidak ditegaskan | tidak perlu
- AD01 | build ada | Admin Desa A1 | pengguna | `GET /admin/pengguna` | 403 | 403 | HTTP | PASS untuk URL | Simpan layanan tidak dijalankan | NOT RUN
- MX01 | build ada | Admin Desa A1 + Reviewer B1 | laporan B1 | `GET /admin/laporan?wilayah=22` | Laporan B1 tidak terbuka dari izin desa | 404 | HTTP | PASS untuk laporan | Review B1 tidak dikirim | NOT RUN
- PUB02 | build ada | publik | draf FAQ | `GET /faq` | Draf tidak tampil | Badan halaman tidak memuat pertanyaan UAT | HTTP | PASS | — | tidak perlu

## Tidak dijalankan

Kasus berikut tetap NOT RUN. Langkah manual ada di panduan 17 Oktober. Jangan menandai lulus dari tes otomatis.

- NAV02–NAV07, selain perpindahan Dasbor ke FAQ dan FAQ ke statistik.
- SA02–SA10, SA05A–SA05F, SA10A–SA10E, dan SA13. Termasuk unggah, unduh, jeda, terbit, tinjau, dan ekspor.
- AK02, AK03, AD02, AD03, RV01, RV02, PM01, AU01, dan AC01. Akun kelurahan hanya diuji lewat status HTTP menu, belum lewat simpan.
- SV01–SV09. Lookup penduduk palsu, skor, null, bobot, D-036, cooldown tepat 168 jam, idempotency, snapshot, dan cache identitas tidak dijalankan di web. Jam mesin tidak diubah.
- PUB01, PUB03, VIS01–VIS04, kecuali draf FAQ yang tidak tampil di halaman publik.
- PDF panjang, p50/p95, dan beban sejuta data.

## Langkah manual yang belum dijalankan

1. Masuk sebagai tiap akun pada `http://127.0.0.1:8001` dengan sandi dari kanal lokal, bukan dari dokumen.
2. Pada menu yang 200, kirim satu form valid dan satu form kosong. Catat pesan bidang.
3. Untuk cooldown, sisipkan pengiriman sintetis pada basis uji dengan waktu tepat 168 jam dan 167 jam 59 menit. Jangan mengubah jam sistem. Ulangi kirim dari halaman survei.
4. Cabut penugasan saat berkas ekspor masih ada, lalu minta unduhan yang sama.

Tidak ditemukan masalah akses pada matriks HTTP yang dijalankan. Label validasi FAQ yang gagal sudah diuji ulang dan lulus.
