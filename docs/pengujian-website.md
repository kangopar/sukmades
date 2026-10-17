# Pengujian website SUKMADES

Diperbarui 15 Oktober 2026 pukul 14:38 WIB. Lingkungan: `http://127.0.0.1:8001`, basis `sukmades_testing`, PHP 8.4.26. Bukan basis operasional. Akun dan sandi tidak ditulis di dokumen ini. Perintah `php artisan uat:provision` hanya jalan bila koneksi efektif adalah `sukmades_testing`.

Panduan kasus asal tetap di `docs/reviews/2026-10-15/04-panduan-uji-web.md`. Hasil di bawah hanya untuk langkah yang benar-benar dijalankan. 403 pada URL tanpa izin adalah hasil yang benar, bukan bug.

## Matriks menu aktual

Sumber izin: `RoleCatalog`. Menu Instrumen memakai izin `standards.view`, jadi Admin Desa dan Reviewer melihat Instrumen. `reports.export` ada pada Admin Kecamatan dan Pimpinan, tidak pada Super Admin. `standards.publish`, jeda, dan penerbitan hasil tidak diberikan. `reports.snapshot` tidak dipasang pada role.

| Menu | Super Admin | Kecamatan | Desa dan kelurahan | Reviewer | Pimpinan | Auditor |
| --- | --- | --- | --- | --- | --- | --- |
| Dasbor | terlihat, 200 | terlihat, 200 | terlihat, 200 | terlihat, 200 | terlihat, 200 | terlihat, 200 |
| Laporan | terlihat, 200 | terlihat, 200 | 403 | 403 | terlihat, 200 | terlihat, 200 |
| Kelurahan/Desa | terlihat, 200 | terlihat, 200 | terlihat, 200 | terlihat, 200 | terlihat, 200 | terlihat, 200 |
| Pengguna | terlihat, 200 | 403 | 403 | 403 | 403 | 403 |
| Peran dan izin | terlihat, 200 | 403 | 403 | 403 | 403 | 403 |
| Kategori | terlihat, 200 | 403 | 403 | 403 | 403 | 403 |
| Layanan | terlihat, 200 | 403 | terlihat, 200 | 403 | 403 | 403 |
| Standar | terlihat, 200 | 403 | terlihat, 200 | terlihat, 200 | 403 | 403 |
| Master pendidikan, pekerjaan, wilayah | terlihat, 200 | 403 | 403 | 403 | 403 | 403 |
| Konfigurasi | terlihat, 200 | terlihat, 200 | terlihat, 200 | terlihat, 200 | terlihat, 200 | terlihat, 200 |
| Konfigurasi baru | terlihat, 200 | 403 | terlihat, 200 | 403 | 403 | 403 |
| Instrumen | terlihat, 200 | 403 | terlihat, 200 | terlihat, 200 | 403 | 403 |
| Tindak lanjut | terlihat, 200 | terlihat, 200 | terlihat, 200 | 403 | terlihat, 200 | 403 |
| Riwayat akses dan audit operasional | terlihat, 200 | 403 | 403 | 403 | 403 | terlihat, 200 |
| Alasan laporan | 200 | 403 | 403 | 403 | 403 | 403 |
| Ekspor agregat | 403 | 202 pada scope sendiri, 403 di luar | 403 | tidak diuji terpisah | 202 pada kabupaten | 403 |

## Super Admin

Prasyarat: akun UAT kabupaten, sesi terpisah. Langkah umum: buka `/login`, isi nama pengguna akun UAT, sandi dari kanal aman, klik Masuk.

| ID | URL | Hasil diharapkan | Hasil aktual | Status |
| --- | --- | --- | --- | --- |
| U01 | `/login` | Sandi salah tetap di login dengan pesan aman | Peramban tetap di `/login`. Teks: nama pengguna atau kata sandi tidak sesuai. Sandi benar membuka `/admin`. | PASS |
| U02 | menu | Menu sah tampil | Dasbor, Jenis Layanan (Kategori, Layanan, Standar), Manajemen Pengguna, Masterdata, Laporan, Konfigurasi, Instrumen, Tindak lanjut, Riwayat akses, Audit operasional. Penugasan: Super Admin Kabupaten, Kabupaten UAT. | PASS |
| SA01 | `/admin` dan `/admin/laporan` | Angka UAT pada filter yang sama | Kedua URL 200. Layar menampilkan fixture demo: 63 pengiriman, 62 unik, IPKP 71,42, IPAK 71,77, pita “Demo. Bukan data operasional.” Bukan agregat wilayah UAT. | FAIL |
| SA02 | ekspor | Tidak ada bila izin belum diberikan | Tidak ada tombol ekspor di dasbor. `POST /admin/ekspor` agregat wilayah kabupaten menjawab 403. | PASS |
| SA04–SA10 | pengguna, wilayah, master, layanan | Halaman kelola terbuka | URL indeks 200. Form tambah/ubah tidak dikirim pada putaran ini. | PASS untuk terbuka, NOT RUN untuk simpan |
| SA11 | `/admin/standar` | Baca dan draf, tanpa terbit | Indeks 200. `POST /admin/revisi-standar/1/terbit` menjawab 404 karena revisi itu tidak ada. Tidak ada role pemegang `standards.publish`. | BLOCKED keputusan |
| SA12–SA14 | konfigurasi, instrumen, tindak lanjut, audit | Halaman terbuka | Semua URL 200. Belum ada konfigurasi atau pengiriman UAT, jadi daftar kosong tidak dibandingkan angkanya. | PASS untuk akses, NOT RUN untuk mutasi |

## Admin Kecamatan

Scope: Kecamatan Utara UAT. Desa Selatan dan kelurahan lain tidak boleh ikut.

| ID | URL | Hasil aktual | Status |
| --- | --- | --- | --- |
| AK01 | `/admin`, `/admin/laporan` | 200. Laporan memakai fixture demo yang sama, bukan desa turunan UAT. | FAIL untuk angka scope |
| AK02 | ekspor wilayah lain | Kecamatan sendiri dan desa turunannya 202. Kecamatan selatan dan desanya 403. | PASS |
| AK03 | ekspor | Jawaban 202, job diterima. Isi CSV dan cutoff tidak diunduh pada putaran ini. | PASS untuk terima job, NOT RUN untuk isi berkas |
| AK05 | wilayah, konfigurasi, tindak lanjut | 200. `/admin/konfigurasi/baru` 403. | PASS |
| AK06 | pengguna, peran, layanan, standar, instrumen, audit, alasan | 403. | PASS |

## Admin Desa dan akun kelurahan

Keduanya memakai role Admin Desa. Desa diikat ke Desa Utara UAT. Kelurahan diikat ke Kelurahan Utara UAT.

| ID | URL | Hasil aktual | Status |
| --- | --- | --- | --- |
| AD01 | `/admin` | 200, tanpa menu Laporan. `/admin/laporan` 403, jadi payload skor tidak terkirim. | PASS |
| AD02 | `/admin/wilayah` | 200. Badan halaman desa memuat Desa Utara UAT dan tidak memuat Desa Selatan atau kelurahan. Pencarian Selatan juga tidak memuat nama itu. | PASS |
| AD03–AD04 | layanan dan standar | 200. Master kategori 403. Ajukan dan simpan draf tidak dikirim. | PASS untuk buka, NOT RUN untuk simpan |
| AD05 | `/admin/konfigurasi/baru` | 200. Ubah dan hapus tidak dicoba karena belum ada baris. | PASS untuk buat-form, NOT RUN untuk tolak ubah |
| AD08 | pengguna, master, audit, laporan, alasan | 403. Instrumen 200 karena menu memakai `standards.view`. | PASS |

Akun kelurahan mendapat status HTTP yang sama pada setiap URL di atas.

## Reviewer

| ID | URL | Hasil aktual | Status |
| --- | --- | --- | --- |
| RV01 | dasbor, wilayah, konfigurasi | 200. Laporan 403. Konfigurasi baru 403. | PASS |
| RV02–RV04 | standar | Indeks 200. Tidak ada revisi diajukan, jadi setujui dan tolak diri sendiri tidak dijalankan. | NOT RUN |
| RV05 | laporan, tindak lanjut, pengguna, audit, alasan | 403. Instrumen 200. | PASS |
| RV06 | terbit standar | `standards.publish` tidak dipegang role mana pun. | BLOCKED keputusan |

## Pimpinan

| ID | URL | Hasil aktual | Status |
| --- | --- | --- | --- |
| PP01 | dasbor dan laporan | 200, fixture demo, IPKP dan IPAK terpisah di teks mockup. Bukan angka UAT. | FAIL untuk angka |
| PP02 | `POST /admin/ekspor` | 202 untuk wilayah kabupaten. Berkas tidak diunduh. | PASS untuk terima, NOT RUN untuk CSV |
| PP03 | wilayah, konfigurasi, tindak lanjut | 200. Konfigurasi baru 403. | PASS |
| PP04 | jeda dan terbit hasil | URL konfigurasi yang tidak ada menjawab 404. Izin jeda dan publikasi tidak diberikan. | BLOCKED keputusan D-014 |
| PP05 | alasan, pengguna, audit, instrumen, standar | 403. | PASS |

## Auditor

| ID | URL | Hasil aktual | Status |
| --- | --- | --- | --- |
| AU01 | dasbor dan laporan | 200, fixture demo. Ekspor 403. | PASS untuk tolak ekspor, FAIL untuk angka UAT |
| AU02 | riwayat akses dan audit operasional | 200. | PASS |
| AU03 | wilayah dan konfigurasi | 200. Konfigurasi baru 403. | PASS |
| AU04 | tindak lanjut, alasan, pengguna, layanan | 403. | PASS |

## Publik, demo, dan sesi

| ID | Langkah | Hasil aktual | Status |
| --- | --- | --- | --- |
| PUB | Beranda, kecamatan, tentang, FAQ, kontak, privasi, daftar survei | 200 tanpa login. | PASS |
| 404 | `/tidak-ada` | 404. | PASS |
| DEMO | `/demo/admin` tanpa sesi operasional | 200. Tidak memakai data UAT. | PASS |
| U04 | Keluar lalu buka `/admin` | `POST /admin/logout` 302. `/admin` berikutnya 302 ke `/login`. Tombol Keluar tidak diklik di peramban. | PASS untuk permintaan HTTP, NOT RUN untuk tombol dan tombol Back |

## Belum dijalankan

Kasus berikut tetap NOT RUN, bukan lulus: U05 jaringan lambat, U06 riwayat filter, U07 urutan tabel, U08 baris bersarang, U09 aksi massal, U10 cabut izin saat sesi terbuka, U11 lebar 390 dan 768 serta keyboard, SV01–SV18 survei 14 pertanyaan dan provider palsu, GR01–GR12 pembandingan angka hitung tangan, jam 168, dan periode WIB pada pengiriman sungguhan.

Provider penduduk pada server UAT tetap provider yang tidak mengirim HTTP. API nyata tidak dipanggil. Dataset tiga pengiriman bernilai 1, 3, dan 4 tidak dibuat, jadi NRR 8/3 tidak bisa dicocokkan ke layar. Layar yang berizin `reports.view` memang menampilkan fixture demo sejak keputusan tampilan 15 Oktober 2026 pukul 13:15 WIB.

## Celah

- Angka dasbor dan laporan tidak membaca basis UAT. Rilis tertahan untuk pembuktian grafik operasional.
- D-014 dan `standards.publish` tetap tanpa pemegang izin.
- Alur four-eyes, cooldown 168 jam, dan ekspor unduhan belum diuji sampai selesai.
