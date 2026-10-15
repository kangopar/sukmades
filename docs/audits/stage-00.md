# Audit Tahap 0

Catatan 8 Oktober 2026 siang: keputusan D-011 pada audit ini sudah diganti. Aturan aktif ada di `docs/decisions.md`. Pemeriksaan pembaruan itu ada di `docs/audits/2026-10-08-d011-identity.md`.

- Tanggal pemeriksaan: 8 Oktober 2026, 10:55 WIB.
- Lingkup: spesifikasi, aturan Cursor, dan konsistensi dokumen. Aplikasi belum ada.
- Hasil: perbaikan dokumentasi di bawah sudah diverifikasi ulang. Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.

## Kondisi awal

- Direktori `c:\laragon\www\2026\sukmades` kosong.
- `git status` gagal karena bukan repository Git.
- `.cursor/rules/` dan `AGENTS.md` tidak ada, sehingga tidak dapat dibaca. Isi keduanya tidak dikarang sebagai berkas yang sudah ada.
- Tidak ada database, migrasi, atau file pengguna yang diubah atau dihapus.

## Bukti runtime dan regulasi

Pemeriksaan yang benar-benar dijalankan:

- `php -v`: PHP 8.4.26 (cli), built 22 September 2026, ZTS Visual C++ 2022 x64, path Laragon.
- `composer -V`: Composer 2.10.3 memakai PHP 8.4.26 yang sama.
- `node -v`: v24.21.0. Ini fakta mesin, bukan baseline yang dikunci.
- php.net ChangeLog: Version 8.4.26 bertanggal 24 September 2026.
- php.net Supported Versions: PHP 8.4 aktif sampai 31 Desember 2026, keamanan sampai 31 Desember 2028.
- Laravel 13 docs: PHP 8.3–8.5, rilis 17 Maret 2026, bug fix sampai kuartal III 2027.
- Laravel 13 database docs: MySQL 5.7+ secara umum, query JSON pada MySQL 8.0+.
- Laravel 13 starter kit docs: Vue starter memakai Inertia 3, Vue 3 Composition API, TypeScript, Tailwind, dan shadcn-vue.
- UU 25/2009 Pasal 21 dibaca dari teks JDIH Kementerian Keuangan. Status Berlaku pada peraturan.go.id.
- Status Berlaku PermenPANRB 15/2014 dan 14/2017 dibaca pada peraturan.go.id dan JDIH KemenPANRB. Isi lampiran dibaca dari salinan PDF, bukan dari Berita Negara.
- Metadata Pedoman Menteri PANRB 9/2024 dibaca pada JDIH. Isi pedoman tidak terbuka.
- Judul SE Menteri PANRB 5/2026 hanya ditemukan pada berita. Entri JDIH dan lampiran kuesioner tidak terbuka.

PHP-FPM, scheduler, dan queue worker tidak diperiksa karena aplikasi belum dipasang. Tidak ada build, typecheck, migrasi, atau uji aplikasi.

## Temuan yang diperbaiki

### P3 — Publikasi survei dan publikasi hasil tercampur

- Pemicu: spesifikasi menyebut status publikasi konfigurasi dan halaman hasil publik.
- Dampak: implementasi dapat menganggap survei yang dibuka otomatis menerbitkan agregat.
- Bukti: draf awal `docs/product-spec.md` dan `docs/survey-methodology.md` memakai "hasil resmi" untuk dua peristiwa yang berbeda.
- Lokasi: kedua dokumen tersebut.
- Perbaikan: publikasi konfigurasi, status jeda, dan persetujuan hasil agregat dipisah. Butir D-014 mencatat role yang masih belum ditentukan.
- Verifikasi: bagian terkait dibaca ulang. Aturan `.cursor/rules/sukmades-survey.mdc` memuat pemisahan yang sama.

### P3 — Instrumen draft masih bisa dibaca sebagai layak terbit

- Pemicu: kalimat awal hanya melarang instrumen draft menjadi "hasil resmi".
- Dampak: konfigurasi publik dapat memasang pertanyaan yang belum diverifikasi.
- Bukti: draf `docs/survey-methodology.md` bagian status instrumen.
- Perbaikan: konfigurasi yang dipublikasikan hanya boleh merujuk instrumen terverifikasi.
- Verifikasi: `docs/product-spec.md`, metodologi, dan aturan survei sekarang memakai syarat yang sama.

### P3 — Batas tabel mutu dan identitas laporan belum eksplisit

- Pemicu: salinan tabel IKM memiliki celah batas, dan laporan dapat disalahpahami boleh menerima HMAC.
- Dampak: konstanta mutu atau pencarian NIK dapat dikunci terlalu dini.
- Bukti: tabel pada metodologi dan kalimat domain di arsitektur.
- Perbaikan: celah tabel dinyatakan belum ditafsirkan. Reporting hanya menerima pengenal internal.
- Verifikasi: paragraf setelah tabel dan paragraf batas domain dibaca ulang.

## Pemeriksaan konsistensi setelah perbaikan

Dicari dan dicocokkan secara silang: cooldown 168 jam, batas akhir eksklusif, desa/kelurahan, empat belas komponen versus sembilan unsur, tiga keluarga indeks, larangan `--ignore-platform-reqs`, PHP 8.4, serta pemisahan identitas dari laporan.

Tidak ada sisa kalimat yang menjadikan Zona Integritas wajib untuk seluruh desa, yang menutup survei hanya karena target pemantauan tercapai, atau yang mengarang nomor peraturan daerah.

## Butir terbuka

Bukan bug dokumen. Ini batas verifikasi yang belum boleh ditutup oleh implementasi.

| Butir                                       | Klasifikasi        | Dampak jika diabaikan                                    |
| ------------------------------------------- | ------------------ | -------------------------------------------------------- |
| D-011 denominator jawaban terakhir          | keputusan terbuka  | laporan dapat menyimpang dari metodologi resmi           |
| D-012 bobot 0,11 atau 1/n                   | keputusan terbuka  | IKM bergeser                                             |
| D-013 bukti pemilik NIK                     | keputusan terbuka  | biodata dapat terbuka tanpa kontrak                      |
| D-014 role jeda dan penerbit hasil          | keputusan terbuka  | wewenang dapat diberikan ke seluruh role                 |
| Isi Pedoman 9/2024                          | referensi sebagian | alur SKM daring dapat salah                              |
| Lampiran SE 5/2026                          | referensi belum    | pertanyaan SPKP/SPAK dapat dikarang                      |
| BN 2014/615 dan BN 2017/708 baris per baris | referensi sebagian | label atau konstanta dapat menyimpang dari naskah negara |
| Ketentuan daerah Banyuwangi                 | belum ditemukan    | tidak ada dasar daerah yang boleh dikutip                |
| Kontrak API kependudukan                    | belum ada          | endpoint palsu                                           |
| PHP-FPM, scheduler, queue                   | belum ada proses   | minor runtime dapat berbeda saat aplikasi dipasang       |

## Di luar cakupan

Tidak ada kode, skema, atau paket yang dipasang. Tidak ada tindakan destruktif. Tahap 1 tidak dimulai.
