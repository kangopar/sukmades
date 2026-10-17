# Panduan uji web lanjutan SUKMA DES

Disusun 15 Oktober 2026 sebagai rancangan UAT untuk tahap 8B. **Semua kasus di dokumen ini berstatus NOT RUN.** Tahap 7F memasang grafik operasional, filter URL, daftar pengiriman, serta status ekspor dan cuplikan pada `/admin`. Kasus yang belum ada tetap tercatat di bawah dan tidak dihapus. Ini bukan sertifikat aplikasi sudah lulus. Gunakan untuk memperbarui `docs/pengujian-website.md`, dengan expected result yang disesuaikan lagi terhadap keputusan dan permission aktual saat pelaksanaan.

## Persiapan

1. Gunakan lingkungan UAT sintetis yang terpisah, dengan guard database tahap 7A. Jangan menghapus data lokal aktif untuk mengulang skenario.
2. Sediakan enam role: Super Admin, Admin Kecamatan, Admin Desa, Reviewer, Pimpinan, Auditor. Tambahkan dua kecamatan, sedikitnya dua desa pada kecamatan berbeda, satu kelurahan, dua konfigurasi, dua layanan dan pengguna dengan beberapa penugasan berbeda izin.
3. Akun Reviewer/Pimpinan/Auditor lama menurut dokumentasi sudah dihapus. Provision khusus UAT; jangan mengasumsikan username lama bekerja. Password disampaikan melalui kanal aman, tidak ditulis di panduan/screenshot.
4. Provider kependudukan fake menyediakan ditemukan lengkap/parsial, not_found, unauthorized, timeout, invalid response. Uji tidak mengirim NIK ke API nyata.
5. Buat dataset angka pembanding: tiga submission valid untuk keluarga yang sama, seluruh unsur masing-masing bernilai 1,3,4; dua respons dari orang sama berjarak 168 jam, satu dari orang berbeda. Harapan 3 pengiriman, 2 unik, NRR 8/3, konversi 66,67 dengan bobot total satu. Sediakan dataset kedua khusus filter beda wilayah/konfigurasi.
6. Uji desktop 1440 px, tablet 768 px dan mobile 390 px. Gunakan sesi browser terpisah per role. Setelah tombol Keluar tersedia, uji POST logout dan login ulang.

## Format rekam hasil

Untuk setiap ID kasus, catat tanggal, build/commit, browser/lebar, role/scope, fixture, langkah, expected, actual, PASS/FAIL/BLOCKED/NOT RUN, bukti tanpa PII, bug ID dan retest. Tahap/fitur belum tersedia = BLOCKED atau NOT RUN, bukan PASS. Angka historis dua pengiriman/243 akun bukan expected universal.

## Matriks akses dasar

Dasar: RoleCatalog saat review, bukan usulan pemberian izin baru. Peran dapat memiliki scope berbeda; setiap pengecekan menu juga wajib akses URL langsung dan parameter unit lain.

| Menu/fungsi | Super Admin | Admin Kecamatan | Admin Desa | Reviewer | Pimpinan | Auditor |
|---|---|---|---|---|---|---|
| Dasbor operasional | Ya | Ya | Ya | Ya | Ya | Ya |
| Grafik skor/laporan | Baca | Baca | Tidak | Tidak | Baca | Baca |
| Ekspor agregat | Tidak saat ini | Ya | Tidak | Tidak | Ya | Tidak |
| Alasan/komentar respons | Ya, scope | Tidak | Tidak | Tidak | Tidak | Tidak |
| Kelurahan/Desa | Kelola | Baca scope | Baca scope | Baca scope | Baca scope | Baca scope |
| Pengguna/Peran | Kelola | Tidak | Tidak | Tidak | Tidak | Tidak |
| Kategori/biodata/domisili master | Kelola | Tidak | Tidak | Tidak | Tidak | Tidak |
| Layanan | Kelola | Tidak | Kelola scope | Tidak | Tidak | Tidak |
| Standar | Baca/buat/ubah draft | Tidak | Baca/buat/ubah/ajukan | Baca/review | Tidak | Tidak |
| Terbit standar | Belum ada role pemegang | Tidak | Tidak | Tidak | Tidak | Tidak |
| Konfigurasi | Buat/ubah/soft delete | Baca | Baca/buat saja | Baca | Baca | Baca |
| Instrumen | Baca sesuai policy aktual | Tidak | Tidak menurut menu terbaru | Tidak menurut menu terbaru | Tidak | Tidak |
| Tindak lanjut | Baca | Baca | Kelola scope | Tidak | Baca | Tidak |
| Riwayat akses/audit operasional | Baca | Tidak | Tidak | Tidak | Tidak | Baca |
| Identitas/jeda/publikasi hasil | Tidak otomatis; keputusan/izin terpisah | Sama | Sama | Sama | Sama | Sama |

Jika matrix database sudah diubah sah melalui UI, rekam perbedaannya; jangan menganggap tabel ini lebih berkuasa daripada keputusan baru. Khusus instrumen, inventaris route/policy aktual diperlukan karena panduan lama masih menyebut akses lewat konfigurasi.

## Uji umum setiap peran

| ID | Langkah | Hasil yang diharapkan |
|---|---|---|
| U01 | Login salah kemudian benar | Salah tetap login dengan pesan aman; benar membuka panel sesuai scope |
| U02 | Catat seluruh menu termasuk submenu, buka satu per satu | Setiap menu sah tampil; tidak ada menu mati atau data di luar scope |
| U03 | Buka URL menu yang tidak berizin secara langsung | 403/404 yang konsisten tanpa payload data tersembunyi |
| U04 | Logout, Back, buka URL admin lagi | Tidak menampilkan data sesi sebelumnya; harus autentikasi |
| U05 | Klik menu cepat pada jaringan lambat | SPA, loading tidak macet, halaman terakhir yang diminta tampil |
| U06 | Back/Forward setelah mengubah filter | Filter, hasil dan URL konsisten tanpa identitas dalam URL |
| U07 | Filter/cari/pagination/sort di setiap tabel index | Server membatasi scope; 15/50/100; sort stabil; search/filter dipertahankan |
| U08 | Toggle kolom, nested row dan aksi ikon | Tampilan benar, detail lazy; nama akses/tooltip ada; tidak membuka data tak berizin |
| U09 | Bulk action bila tersedia, termasuk sebagian ID ilegal | Server menolak sesuai kontrak tanpa mengubah resource di luar scope; hasil parsial/atomik jelas |
| U10 | Akun dinonaktifkan/dicabut izin saat sesi terbuka | Request berikutnya ditolak; chart/cache/ekspor tidak tetap memberi akses |
| U11 | Mobile, tema, keyboard, reduced motion | Tidak overflow halaman, label/fokus terbaca, chart memiliki tabel ekuivalen |

## Super Admin

| ID | Menu/langkah | Hasil yang diharapkan |
|---|---|---|
| SA01 | Dasbor → Laporan → IPKP/IPAK dengan filter sama | KPI/chart/tabel cocok; dua keluarga tidak menggandakan total pengiriman |
| SA02 | Cari tombol ekspor | Tidak tersedia jika reports.export belum diberikan sah; direct request ditolak |
| SA03 | Laporan → alasan/komentar fixture | Hanya scope sendiri; komentar sekali per submission; pagination; tidak ada identitas |
| SA04 | Pengguna: tambah/ubah/reset password/nonaktif akun UAT | Validasi dan toast tepat; permission/scope diperiksa server; password tidak bocor |
| SA05 | Nonaktif/cabut/self-delete Super Admin terakhir | Semua jalur menolak secara konsisten; tidak kehilangan akses pemulihan |
| SA06 | Peran dan izin: baca izin tertunda | Tidak dapat mengaktifkan jeda/publikasi/identitas tanpa keputusan yang diperlukan |
| SA07 | Kelurahan/Desa: cari/filter/ubah fixture | Desa dan kelurahan dibedakan; parent/scope valid; tidak merusak data induk |
| SA08 | Kategori, Pendidikan, Pekerjaan: create/edit/status | Kode unik dan referensi terpakai terlindungi; UI memakai combobox yang sama |
| SA09 | Wilayah administrasi nasional: provinsi→kabupaten→kecamatan→desa | Terpisah dari scope operasional; parent chain benar; hapus induk terpakai ditolak |
| SA10 | Layanan: tambah, ubah, status, berkas | Kode otomatis; PDF/SOP/SK dan batas upload tervalidasi; download berizin |
| SA11 | Standar: baca terbit, buat revisi, simpan draft | Terbit immutable; revisi baru terpisah; tidak mendapat ajukan/review/publish otomatis |
| SA12 | Konfigurasi: buat satu layanan, ubah, QR, hapus fixture | Kode otomatis, paket resmi, periode benar, QR tanpa NIK; soft delete bukan hapus sejarah |
| SA13 | Instrumen: daftar/detail versi | SPKP/SPAK sesuai versi; source dan status jelas; GET tidak menulis bobot/status |
| SA14 | Tindak lanjut, Riwayat akses, Audit operasional | Tindak lanjut baca saja; audit scope sesuai, tidak ada rahasia/PII |

## Admin Kecamatan

| ID | Menu/langkah | Hasil yang diharapkan |
|---|---|---|
| AK01 | Dasbor/laporan lingkup kecamatan | Hanya desa/kelurahan turunannya; grafik tidak mencakup kecamatan tetangga |
| AK02 | Filter URL dipaksa ke unit luar scope | Ditolak, bukan sekadar dropdown kosong |
| AK03 | Ekspor filter aktif lalu tunggu job | Status queued/ready jelas; angka/filter/cutoff sama; download privat |
| AK04 | Cabut izin sebelum job atau download | Job/download ditolak; file tidak tetap terbuka |
| AK05 | Kelurahan/Desa, Konfigurasi, Tindak lanjut | Baca scope; tidak ada mutasi; QR sesuai periode |
| AK06 | Pengguna/Peran/Layanan/Standar/Instrumen/Audit/alasan langsung | Ditolak sesuai matrix aktual |

## Admin Desa, termasuk akun kelurahan

| ID | Menu/langkah | Hasil yang diharapkan |
|---|---|---|
| AD01 | Dasbor dan direct URL laporan/chart | Hanya ringkasan operasional sah; reports.view tidak tersedia; payload skor tidak dikirim |
| AD02 | Kelurahan/Desa | Hanya unit scope sendiri, baca saja |
| AD03 | Layanan buat/ubah/arsip fixture | Scope unit sendiri; layanan unit lain ditolak; kategori/biodata master tidak dapat diubah |
| AD04 | Standar draft → ajukan | Validasi 14 komponen dan berkas; versi terbit tidak diedit langsung |
| AD05 | Konfigurasi: buat, lalu coba ubah/hapus langsung | Create berhasil sesuai D-034; update/delete ditolak termasuk URL langsung |
| AD06 | Tautan/QR konfigurasi sendiri | URL benar, token bukan NIK; di luar periode status aman |
| AD07 | Tindak lanjut: buat dan tutup fixture | Hanya unit sendiri; audit dan status berubah tepat |
| AD08 | Akses pengguna/master/audit/instrumen/laporan/alasan | Ditolak sesuai permission yang berlaku |

## Reviewer

| ID | Menu/langkah | Hasil yang diharapkan |
|---|---|---|
| RV01 | Dasbor, Kelurahan/Desa dan Konfigurasi | Ringkasan/baca scope, tanpa chart skor dan mutasi konfigurasi |
| RV02 | Standar diajukan oleh akun lain → tinjau/setujui/minta revisi | Keputusan dan alasan tersimpan, audit ada, status benar |
| RV03 | Akun multi-role mencoba menyetujui pengajuan sendiri | Ditolak berdasarkan user ID, bukan hanya nama role |
| RV04 | Standar sudah terbit/draft belum diajukan | Tidak dapat menjalankan review transisi yang tidak sah |
| RV05 | Laporan, ekspor, tindak lanjut, pengguna, audit | Ditolak; review konfigurasi lama tidak muncul kembali |
| RV06 | Lanjut publikasi standar | BLOCKED kebijakan bila standards.publish belum ditetapkan; jangan menyatakan seluruh lifecycle lulus |

## Pimpinan

| ID | Menu/langkah | Hasil yang diharapkan |
|---|---|---|
| PP01 | Dasbor dan laporan seluruh chart | Scope tepat, filter konsisten, IPKP/IPAK terpisah, tidak ada identitas/alasan |
| PP02 | Ekspor dan download | Hanya agregat berizin dan konteks snapshot sama |
| PP03 | Kelurahan/Desa, Konfigurasi, Tindak lanjut | Baca saja, tidak ada tombol mutasi |
| PP04 | Snapshot/publikasi | Baca sesuai policy; mutasi tidak diberikan hanya dari reports.view; publikasi tertahan D-014 |
| PP05 | Direct URL alasan/identitas/pengguna/audit/mutasi | Ditolak sesuai izin |

## Auditor

| ID | Menu/langkah | Hasil yang diharapkan |
|---|---|---|
| AU01 | Dasbor/laporan/filter | Baca agregat scope; tanpa ekspor bila permission tidak ada |
| AU02 | Riwayat akses/Audit operasional | Bukti aksi scope tepat, paginasi, tanpa NIK/password/API key |
| AU03 | Kelurahan/Desa dan Konfigurasi | Baca saja |
| AU04 | Mutasi, ekspor, tindak lanjut, alasan dan identitas langsung | Ditolak; read-only benar-benar ditegakkan server |

## Survei publik produksi

| ID | Langkah | Hasil yang diharapkan |
|---|---|---|
| SV01 | Buka token aktif | Halaman standalone; awal hanya NIK editable; pertanyaan tersembunyi |
| SV02 | NIK kurang/lebih/tidak numerik | Validasi; lookup tidak dijalankan setiap karakter yang belum valid |
| SV03 | Fake DB found | Data tersensor/locked; API tidak dipanggil; gate profil sesuai kebijakan |
| SV04 | Fake API complete/partial | Field yang tersedia terlindungi; field kurang dapat dilengkapi; asal data jelas |
| SV05 | Fake not_found atau unauthorized | Manual belum terverifikasi; unauthorized tetap bernama unauthorized |
| SV06 | Fake timeout/invalid response | Tidak dianggap not_found, submit ditahan dengan pesan dan retry |
| SV07 | Isi manual, usia 14/15/122/123; telepon format salah/benar | Batas 15–122; 08 angka 10–12 digit; front/server konsisten |
| SV08 | Ganti provinsi lalu kabupaten | Anak yang tidak cocok direset; kode parent-chain valid |
| SV09 | Profil lengkap | Seluruh 14 pertanyaan produksi tampil, 9 SPKP+5 SPAK; tidak kembali sequential |
| SV10 | Pilih skor terendah tanpa alasan, spasi, lalu alasan sah | Ditahan sampai alasan valid; ubah skor lebih tinggi menghilangkan kewajiban |
| SV11 | Submit lengkap | Satu receipt, modal terima kasih, beranda setelah tiga detik; tidak ada data sensitif tertinggal |
| SV12 | Uji kirim ganda/retry jaringan | Satu submission/outbox/efek, receipt konsisten |
| SV13 | Kirim sebelum dan tepat 168 jam memakai waktu uji | Sebelum ditolak; tepat batas boleh; kedua pengiriman valid dihitung, unik tetap satu |
| SV14 | Buka sebelum mulai dan pada akhir eksklusif WIB | Tidak menerima submit; URL menampilkan status yang benar |
| SV15 | Konfigurasi soft delete saat event pending | Submit baru berhenti; event historis tetap diproses benar dan hasil tidak lenyap |
| SV16 | Ganti NIK A→B→A saat lookup lambat | Hasil lama diabaikan, profil/jawaban/alasan/komentar direset sesuai konteks |
| SV17 | Payload sembilan/13/duplikat/opsi asing via alat uji | Server 422 pada paket 14, tanpa baris pengiriman parsial |
| SV18 | 419/429/offline/500 terkontrol | Pesan/loading pulih; retry tidak menggandakan jawaban |

Kasus payload, clock, DB dan concurrency memerlukan pendampingan teknis pada UAT; penguji web tidak perlu mengubah database manual. Uji submit bukan hanya melihat tombol nonaktif di UI.

## Pembuktian angka/grafik

| ID | Langkah | Hasil yang diharapkan |
|---|---|---|
| GR01 | Bandingkan fixture hitung tangan dengan semua grafik/tabel | 3 valid, 2 unik, NRR/indeks/konversi sesuai; 14 jawaban tidak menjadi 14 pengiriman |
| GR02 | Dua submission berisi dua keluarga | KPI total 2, bukan 4; IPKP/IPAK memiliki denominator keluarganya |
| GR03 | Filter satu unit, lalu gabungkan unit | Agregat sum/count benar, tidak rata-rata nilai desa tanpa bobot |
| GR04 | NA, unsur nol jawaban, data kosong | NA dikecualikan; indeks tidak tersedia bila syarat tidak terpenuhi, bukan 0 palsu |
| GR05 | Klik Lihat data pada chart | Nilai sama dengan chart/tooltip, termasuk jumlah basis dan versi |
| GR06 | Ubah periode ketika request sebelumnya lambat | Semua bagian menampilkan konteks terakhir yang konsisten |
| GR07 | Request ekspor, tambah/invalidasi data setelah cutoff | Isi ekspor lama tetap sesuai snapshot; laporan baru boleh berbeda dengan konteks baru |
| GR08 | Snapshot kabupaten/kecamatan | Memuat anak yang berizin, bukan kosong karena ID induk saja |
| GR09 | Target tercapai karena repeat | Repeat tidak menambah unik/target; target multi-config diberi label yang benar |
| GR10 | Invalidasi/restore di fixture teknis terotorisasi | Efek satu kali, tren/tabel/indeks konsisten; slot kuota bukan otomatis dikosongkan |
| GR11 | Stop/restart worker di UAT | Pending/stale terlihat; pulih dan rekonsiliasi tanpa duplikasi |
| GR12 | Versi instrumen berbeda | Terpisah atau diberi batas komparabilitas; sejarah tidak berganti mengikuti katalog kini |

## Publik, demo dan penutupan

Uji Beranda, direktori kecamatan, desa/kelurahan, layanan, standar, Survei, Tentang, FAQ, Kontak, Privasi dan 404. Saat masih fixture, label demo harus jelas; jangan mencatatnya sebagai data operasional Banyuwangi yang sudah live. Panel `/demo/admin` tidak mengubah data operasional atau memberi akses `/admin`.

Laporan hasil UAT harus memuat jumlah kasus per role/menu, PASS/FAIL/BLOCKED/NOT RUN, bug terbuka, retest dan keputusan tertunda. Hasil dipindahkan ke dokumentasi proyek hanya setelah benar-benar dijalankan. Audit, CHANGELOG dan progress merupakan tiga catatan berbeda.
