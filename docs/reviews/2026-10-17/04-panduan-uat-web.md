# Panduan UAT web SUKMADES — paket 17 Oktober 2026

Ini daftar uji yang harus dijalankan setelah implementasi, bukan laporan bahwa pengujian sudah dilakukan. Hasil tahap 10A ada di `docs/pengujian-website.md`. Kasus yang belum dijalankan di sana tetap NOT RUN. Tahap 9F tidak menjalankan SA13. Tahap 9G tidak menjalankan SA11. Tahap 9H tidak menjalankan VIS01 sampai VIS04. Isi route aktual dari aplikasi; nama menu berikut adalah kontrak UI yang diminta. Gunakan DB UAT terisolasi, akun fiktif tiap role, serta profil peramban berbeda. Jangan menaruh sandi/NIK nyata pada dokumen atau screenshot.

## Persiapan

1. Verifikasi guard testing dan kredensial DB hanya berhak pada `sukmades_testing`; jangan jalankan reset pada `sukmades`.
2. Siapkan Kecamatan A dan B; Desa A1, A2, B1 serta Kelurahan A3. Siapkan enam role dan satu akun gabungan Admin Desa A1 + Reviewer B1.
3. Siapkan konfigurasi aktif, belum mulai, selesai, dijeda, target nol, belum tercapai, tercapai, serta arsip berisi jawaban. Siapkan paket historis dan versi baru.
4. Siapkan respons sintetis dengan skor SPKP rendah/SPAK tinggi, opsi null sesuai instrumen, komentar dan alasan rendah; label semuanya data UAT.
5. Minta operator menyiapkan kondisi tepat sebelum/tepat setelah 168 jam pada lingkungan UAT melalui clock fixture yang aman. Jangan menunggu tujuh hari atau mengubah waktu mesin produksi.
6. Catat versi aplikasi, waktu WIB, browser, viewport, dataset, scope akun, expected/actual, bukti, PASS/FAIL/BLOCKED/NOT RUN.

## Navigasi semua peran

| ID | Langkah di web | Hasil diharapkan |
|---|---|---|
| NAV01 | Buka beranda langsung; ulangi login, admin, profil dan halaman detail lewat URL | Initial loader berakhir saat siap; tidak menutupi error selamanya |
| NAV02 | Pindah setiap menu dan detail/edit; buka DevTools Network bila tersedia | Navigasi internal memakai Inertia; tidak ada document reload rutin kecuali kasus full visit yang sah |
| NAV03 | Klik cepat tiga menu, kembali/maju, ulangi pada koneksi lambat | URL, judul, data dan loader mengikuti kunjungan terakhir |
| NAV04 | Filter, sort, pagination dan simpan form valid/tidak valid | Indikator lokal/tombol busy benar, pesan validasi muncul, loader selesai |
| NAV05 | Simulasikan offline, server gagal dan session expired pada UAT | Pesan aman, retry/redirect jelas, tidak ada overlay macet |
| NAV06 | Buka grup Survey pada desktop dan mobile | Hanya Instrumen/Konfigurasi yang berizin; aktif benar; teks Lainnya tidak ada |
| NAV07 | Logout lalu gunakan tombol Back pada halaman identitas | Data sensitif tidak muncul dari history/cache |

## Super Admin — seluruh menu

| ID | Menu / langkah | Hasil diharapkan |
|---|---|---|
| SA01 | Dasbor/Laporan: filter seluruh hierarki, keluarga dan periode | Seluruh wilayah dapat diakses, angka dan denominator konsisten |
| SA02 | Unduh CSV, PDF kedua keluarga, matriks dan ekspor beridentitas yang tersedia | Seluruh fungsi berizin; identitas diaudit, berkas privat, izin dicek saat unduh |
| SA03 | Pengguna/Peran: buat akun UAT, ubah penugasan, nonaktifkan | Data tersimpan dan akses berubah; tidak dapat mengunci sistem dengan meniadakan admin aktif terakhir |
| SA04 | Masterdata/Kategori/Layanan/Standar: tambah/edit/arsip data UAT, review dan terbit | Semua operasi tersedia; histori yang sudah direferensikan tetap utuh |
| SA05 | Survey > Instrumen: buat draft, unsur, pertanyaan, opsi, bobot, emote, preview | Data utuh; validasi skor/bobot/urutan bekerja; N/A bukan nol |
| SA06 | Review/aktifkan instrumen; clone versi terpakai | Versi baru dapat dipakai konfigurasi baru; jawaban lama tidak berubah |
| SA05A | Draf: simpan pertanyaan, gagalkan opsi di tengah, ulangi | Gagal di tengah tidak menyisakan opsi atau teks baru |
| SA05B | Dua petugas mengubah atau mengaktifkan versi yang sama | Satu slot rilis; tidak ada dua rilis aktif |
| SA05C | Pratinjau skor terendah dan pilihan tidak relevan | Alasan rendah muncul; tidak relevan tidak menjadi skor nol |
| SA05D | Reviewer meninjau; Admin Desa hanya membaca | Reviewer tidak menyimpan pertanyaan; Admin Desa tidak meninjau |
| SA05E | Arsip versi yang sudah dipakai, lalu buat konfigurasi baru | Jawaban lama tetap; konfigurasi baru memakai rilis aktif |
| SA05F | Bandingkan skor laporan sebelum dan sesudah versi baru | Angka konfigurasi lama sama |
| SA07 | Survey > Konfigurasi: buat, ubah yang sah, jeda/lanjut, arsip | Status halaman survei mengikuti; arsip tidak menghapus kontribusi lama |
| SA08 | Lakukan self-approval melalui override | Berhasil dengan alasan, identitas aktor dan audit override |
| SA09 | Kritik/Saran dan Alasan Rendah: filter, lihat sumber, kategori, tugaskan | Teks asli tidak berubah, semua scope termasuk konfigurasi belum tercapai terlihat |
| SA10 | Tindak Lanjut: buat/tugaskan, progres, upload bukti, ajukan verifikasi, selesai/buka kembali | Seluruh alur tersimpan; bukti privat dan histori jelas |
| SA10A | Buat tugas, tautkan case, lalu tugaskan PIC pada scope yang sama | PIC di luar scope ditolak; tugas tetap terbuka |
| SA10B | Isi catatan progres dan unggah bukti pdf, jpg, png, atau webp | Berkas lain, nama berisi `..`, dan unduhan tanpa izin ditolak |
| SA10C | Reviewer yang ditunjuk menyelesaikan tugas | Case terkait selesai; komentar, alasan, dan skor pengiriman tetap |
| SA10D | Pelaksana menyelesaikan tugasnya sendiri; Super Admin mengulang dengan alasan | Non-Super Admin ditolak; override tercatat |
| SA10E | Buka kembali dengan alasan, lalu ulangi perubahan status dengan versi lama | Case kembali ditautkan; permintaan versi lama ditolak dan status tidak tertimpa |
| SA11 | FAQ: buat draft, preview, publish, urutkan, arsip | Publik hanya melihat published; homepage dan FAQ segera konsisten |
| SA12 | Statistik Pengunjung: filter waktu/halaman/wilayah | Pageview dan sesi terpisah dari jumlah responden |
| SA13 | Riwayat Akses/Audit: filter/detail/ekspor | Log global dan semua wilayah dapat ditelusuri, tidak memuat rahasia, tidak ada edit isi log |

## Role lainnya

| ID | Akun / langkah | Hasil diharapkan |
|---|---|---|
| AK01 | Admin Kecamatan A: dasbor/laporan/ekspor A dan turunannya | A1/A2/A3 tercakup, B1 tidak; ubah URL/filter ke B1 ditolak |
| AK02 | Buka instrumen, konfigurasi dan layanan | Baca yang berizin; tidak dapat mengaktifkan instrumen atau mengelola master global |
| AK03 | Triase case dan tugaskan tindak lanjut ke PIC A | Berhasil; PIC B ditolak; tidak mendapat identitas hanya karena membaca komentar |
| AD01 | Admin Desa A1: dashboard/laporan/ekspor, layanan/standar/konfigurasi | Operasi sesuai matriks baru hanya A1; A2 dan B1 ditolak pada URL serta request langsung |
| AD02 | Kelola tugas A1, buka FAQ dan statistik halaman unit | Progres/bukti tersimpan; FAQ global tidak dapat diedit; trafik global tidak disamakan dengan trafik A1 |
| AD03 | Ulangi dengan akun Kelurahan A3 | Label dan scope kelurahan benar; tidak memakai data Desa A1 |
| RV01 | Reviewer: review item yang ditugaskan, tolak dengan catatan dan setujui | Tidak bisa mengubah konten instrumen atau menerbitkan sendiri tanpa hak |
| RV02 | Reviewer memverifikasi tindak lanjut miliknya sendiri tanpa override | Pemisahan pelaksana/verifikator ditegakkan untuk non-Super Admin |
| PM01 | Pimpinan: baca laporan, grafik dan unduh agregat scope | Tidak dapat mengedit instrumen, jawaban, konfigurasi, case atau melihat identitas |
| AU01 | Auditor: laporan dan audit scope, ekspor audit/agregat | Tidak dapat mutasi bisnis; log global tidak muncul tanpa izin global |
| MX01 | Akun Admin Desa A1 + Reviewer B1: buka dashboard dan request detail B1 | Permission role A1 tidak membuka laporan/identitas B1; review B1 tetap dapat dilakukan sesuai penugasan |
| AC01 | Cabut izin/role ketika tab/ekspor masih terbuka | Request berikutnya dan download ditolak; cache tidak memberikan data lama di luar izin |

Selain daftar ini, inventaris seluruh route/menu aktual harus dijadikan matriks role × menu × operasi. Tandai menu tersembunyi dan endpoint ditolak; menu yang tersembunyi saja bukan bukti keamanan. Tambahkan setiap menu existing yang belum tertulis, termasuk pengaturan akun dan katalog demo jika tersedia.

## Survei dan rekonsiliasi

| ID | Langkah | Hasil diharapkan |
|---|---|---|
| SV01 | Lookup profil database, API palsu found/not_found/unauthorized/timeout | Mengikuti keputusan aktif; timeout tidak disamakan dengan tidak ditemukan; tidak menggunakan API nyata |
| SV02 | Lengkapi profil lalu jawab pertanyaan; pilih skor terendah dan ubah pilihan | Gerbang profil benar; alasan wajib untuk skor terendah; alasan usang tidak dikirim |
| SV03 | Kirim, double-click/retry, lalu sebelum 168 jam dan tepat 168 jam | Retry satu receipt; terlalu cepat ditolak; tepat batas diterima, pengiriman +1, unique tetap |
| SV04 | Bandingkan dashboard/laporan/grafik/PDF/Excel untuk SPKP 1 dan SPAK 4 | IPKP 25 dan IPAK 100 menurut fixture bobot; tidak muncul indeks campuran 51,79 sebagai salah satunya |
| SV05 | Coba jawaban N/A dan versi berbobot tak sama | Null dikeluarkan denominator; formula memakai versi yang sama di seluruh output |
| SV06 | Pilih konfigurasi belum tercapai; kirim kritik dan alasan rendah | Tidak masuk indeks D-036, tetapi case masuk modul feedback dan bisa ditangani |
| SV07 | Ubah target UAT sehingga ketercapaian berubah tanpa submission baru | Dashboard/ekspor tidak memakai cache eligibility lama |
| SV08 | Bandingkan range harian/bulanan dengan data orang sama lintas hari | Unique bukan penjumlahan unique harian; pengiriman dihitung semua |
| SV09 | Rebuild/worker retry oleh operator UAT lalu refresh web | Angka identik, tanpa duplikasi; status freshness jujur |

## Publik dan statistik

| ID | Langkah | Hasil diharapkan |
|---|---|---|
| PUB01 | Buka homepage, direktori, layanan, FAQ, survei | Data nyata terpublikasi, empty state jelas, tidak mengaku fixture sebagai data operasional |
| PUB02 | Buka FAQ draft melalui URL tebakan | Tidak dapat dibaca publik |
| PUB03 | Buka konfigurasi tercapai tetapi hasil belum dipublikasikan | Angka privat tidak terbuka hanya karena target tercapai |
| VIS01 | Kunjungi homepage langsung lalu dua halaman publik via Inertia | Tiap kunjungan tercatat sekali, bukan dua kali karena hydration |
| VIS02 | Hover/prefetch, unduh asset, buka admin/demo, kirim form survei | Bukan tambahan pageview publik |
| VIS03 | Buka survei bertoken dan isi profil fiktif; lihat payload analytics | Tidak ada token URL, querystring, NIK, biodata atau teks jawaban |
| VIS04 | Tolak/nonaktifkan cookie, gagal endpoint analytics | Website/survei tetap berjalan; keterbatasan hitungan sesi dijelaskan |

## Performa dan hasil akhir

Ukur cold/warm HTTP end-to-end pada kabupaten/kecamatan/desa/konfigurasi, filter cepat berulang, serta PDF panjang. Catat p50/p95, query count, waktu SQL, peak memory, bytes respons, queue lag dan hardware. Jangan menilai performa hanya dari munculnya spinner atau cache-get.

Uji PDF minimal 1.604 baris dan skala lebih besar secara bertahap: seluruh baris/nomor halaman, nama panjang, header, wrap, font terbaca, footer/angka cocok dan memory terkendali. Uji unduh izin dicabut setelah job selesai. Skenario sejuta data dan concurrent load dijalankan operator hanya di DB uji; hasilnya dilampirkan ke UAT.

Format catatan tiap kasus:

`ID | build | role/scope | data uji | langkah aktual | expected | actual | bukti tersensor | status | temuan terkait | hasil retest`

FAIL keamanan/perhitungan tidak ditutupi dengan PASS halaman terbuka. NOT RUN tetap NOT RUN. Akhir pengujian memperbarui `docs/pengujian-website.md`, audit tahap, CHANGELOG dan progress secara terpisah.
