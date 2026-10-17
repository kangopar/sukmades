# Pengujian performa halaman

Tanggal: 2026-10-17 11:23 WIB. Tahap 9 belum dimulai. Tidak ada perubahan aplikasi.

## Cara mengukur

Server `php artisan serve` di `http://127.0.0.1:8000` hanya melayani satu permintaan pada satu waktu. Setiap halaman dibuka berurutan sebagai dokumen HTML, sama seperti kunjungan pertama peramban, memakai sesi superadmin kabupaten. Waktu di bawah adalah waktu sampai respons selesai, termasuk ukuran unduhan HTML. Berkas CSS dan JavaScript tidak dijumlahkan.

Lantai ukur halaman publik yang tidak membaca agregat survei adalah 1,3–1,8 detik. Angka di sekitar itu adalah biaya kerangka pada server bawaan, bukan kueri data.

Ambang pada dokumen ini:

- di bawah 2,5 detik: mengikuti lantai server;
- 2,5–6 detik: terasa lambat;
- di atas 10 detik: lambat.

Halaman yang melewati 2 detik dibuka sekali lagi. Simpanan agregat dasbor hanya berlaku 30 detik, dan jarak antar kunjungan dasbor lebih dari itu, jadi kunjungan kedua dasbor dan laporan kabupaten menghitung ulang.

Data saat diukur: 300.002 pengiriman dan 754.698 baris ringkasan unsur harian. Tabel riwayat akses berisi 9 baris; penghitungan tabel itu terpisah selesai dalam 72 milidetik.

Tidak diukur: unduhan PDF, Excel, QR, dan berkas layanan; halaman identitas responden; formulir konfirmasi sandi tidak dikirim. `/kelurahan/{kode}` memakai komponen yang sama dengan sampel desa. Tautan survei hidup dicatat sebagai `/survei/{tautan}` tanpa nilai tautannya.

## Publik

| Halaman | Status | Detik | Byte |
| --- | ---: | ---: | ---: |
| `/` | 200 | 1,8 | 9.303 |
| `/kecamatan` | 200 | 1,7 | 8.515 |
| `/tentang` | 200 | 1,8 | 8.374 |
| `/faq` | 200 | 1,7 | 8.364 |
| `/kontak` | 200 | 1,5 | 8.379 |
| `/privasi` | 200 | 1,5 | 8.380 |
| `/survei` | 200 | 1,3 | 8.491 |
| `/kecamatan/DEMO-KEC-SUMBEREJO` | 200 | 1,3 | 8.548 |
| `/desa/DEMO-DES-MULYOSARI` | 200 | 1,3 | 8.549 |
| `/desa/DEMO-DES-MULYOSARI/layanan` | 200 | 1,3 | 8.549 |
| `/layanan/DEMO-LAY-SKU` | 200 | 1,4 | 8.543 |
| `/survei/demo-7f3a9c-mulyosari` | 200 | 1,3 | 8.874 |
| `/survei/{tautan}` | 200 | 2,3 | 24.949 |

Halaman demo publik membaca fixture di peramban. Dokumen server kecil. Survei hidup 2,3 detik karena memuat instrumen konfigurasi sungguhan (24 KB), masih di bawah ambang lambat.

## Demo admin

| Halaman | Status | Detik | Ulang | Byte |
| --- | ---: | ---: | ---: | ---: |
| `/demo/admin` | 200 | 1,5 | — | 8.728 |
| `/demo/admin/wilayah` | 200 | 1,6 | — | 10.002 |
| `/demo/admin/standar` | 200 | 1,7 | — | 8.946 |
| `/demo/admin/tinjauan` | 200 | 1,5 | — | 8.921 |
| `/demo/admin/konfigurasi` | 200 | 1,3 | — | 10.332 |
| `/demo/admin/instrumen` | 200 | 1,3 | — | 8.853 |
| `/demo/admin/respons` | 200 | 1,3 | — | 10.003 |
| `/demo/admin/laporan` | 200 | 1,4 | — | 8.731 |
| `/demo/admin/ekspor` | 200 | 1,5 | — | 9.776 |
| `/demo/admin/pengguna` | 200 | 1,4 | — | 10.198 |
| `/demo/admin/audit` | 200 | 1,7 | — | 9.778 |
| `/demo/admin/tindak-lanjut` | 200 | 1,7 | — | 9.467 |
| `/demo/admin/komponen` | 200 | 3,3 | 1,7 | 9.241 |
| `/demo/admin/komponen/ui` | 200 | 2,0 | — | 9.157 |
| `/demo/admin/komponen/form` | 200 | 1,7 | — | 9.991 |
| `/demo/admin/komponen/tabel` | 200 | 1,4 | — | 9.912 |

Demo tidak membaca 300 ribu pengiriman. Kunjungan pertama `/demo/admin/komponen` 3,3 detik lalu 1,7 detik pada HTML 9 KB, jadi itu variasi proses, bukan kueri data.

## Akun

| Halaman | Status | Detik | Ulang | Catatan |
| --- | ---: | ---: | ---: | --- |
| `/login` sebelum masuk | 200 | 1,4 | — | formulir |
| `/login` sesudah masuk | 302 | 1,4 | — | ke `/dashboard` |
| `/dashboard` | 302 | 1,6 | — | ke `/admin` |
| `/settings/profile` | 200 | 3,2 | 1,8 | profil akun |
| `/settings/security` | 302 | 1,8 | — | ke `/user/confirm-password` |

## Operasional

| Halaman | Status | Detik | Ulang | Byte |
| --- | ---: | ---: | ---: | ---: |
| `/admin` | 200 | 76,0 | 87,3 | 72.948 |
| `/admin/laporan` | 200 | 86,4 | 85,3 | 103.200 |
| `/admin/laporan?kecamatan=193&layanan=151&unit=196` | 200 | 4,2 | 5,1 | 83.949 |
| `/admin/wilayah` | 200 | 2,3 | 2,6 | 14.060 |
| `/admin/wilayah/2` | 200 | 2,1 | 2,7 | 9.712 |
| `/admin/pengguna` | 200 | 2,6 | 2,8 | 24.933 |
| `/admin/pengguna/5` | 200 | 2,1 | 2,5 | 17.779 |
| `/admin/peran` | 200 | 2,4 | 2,2 | 13.570 |
| `/admin/riwayat-akses` | 200 | 146,6 | 2,5 | 10.111 |
| `/admin/kategori-pelayanan` | 200 | 3,5 | 2,9 | 12.041 |
| `/admin/master/pendidikan` | 200 | 1,9 | — | 10.142 |
| `/admin/master/pekerjaan` | 200 | 1,9 | — | 12.721 |
| `/admin/master/wilayah-administrasi` | 200 | 1,8 | — | 11.670 |
| `/admin/layanan` | 200 | 2,9 | 3,1 | 26.151 |
| `/admin/standar` | 200 | 2,3 | 3,1 | 23.408 |
| `/admin/standar/6` | 200 | 2,0 | — | 13.280 |
| `/admin/instrumen` | 200 | 1,9 | — | 9.501 |
| `/admin/instrumen/9` | 200 | 1,8 | — | 14.045 |
| `/admin/konfigurasi` | 200 | 2,7 | 3,6 | 26.989 |
| `/admin/konfigurasi/baru` | 200 | 2,2 | 3,4 | 37.818 |
| `/admin/konfigurasi/3` | 200 | 2,3 | 3,4 | 38.246 |
| `/admin/tindak-lanjut` | 200 | 2,1 | 3,1 | 17.756 |
| `/admin/audit-operasional` | 200 | 2,0 | — | 10.664 |

## Kenapa halaman lambat

### Dasbor `/admin` — 76,0 detik, ulang 87,3 detik

Satu permintaan menyusun tiga keluarga laporan (`composeMany`: SKM, SPKP, SPAK) untuk seluruh kabupaten, lalu `ChartSeries::build` dan 15 responden terakhir.

Tanpa tanggal, jendela grafik diisi dari pengiriman terawal sampai terbaru. Itu membuat volume harian, tren indeks bulanan dan mingguan, serta perbandingan periode memindai riwayat penuh: sekitar 300 ribu pengiriman terhitung dan 755 ribu baris ringkasan unsur harian. Dasbor juga mengurutkan pengiriman terbaru di seluruh konfigurasi yang targetnya tercapai.

Hitungan agregat disimpan 30 detik. Kunjungan kedua terjadi setelah halaman lain, termasuk riwayat akses 146 detik, jadi simpanan sudah kedaluwarsa dan hitungan diulang. Kedua hasil tetap di atas 70 detik. Kelambatan ini ada pada kueri cakupan kabupaten, bukan pada ukuran HTML 73 KB.

Temuan terkait yang tetap terbuka: pemindaian ringkasan unsur harian (F-2026-10-16-02) dan penelusuran wilayah pada layar (F-2026-10-16-03). Penelusuran `places()` tidak dipanggil dokumen dasbor ini; yang mahal adalah susunan laporan plus seri grafik pada permintaan yang sama.

### Laporan kabupaten `/admin/laporan` — 86,4 detik, ulang 85,3 detik

Laporan memanggil `composeMany` dan `ChartSeries::build` yang sama, lalu pilihan filter, tahun, dan sepuluh cuplikan. Tidak memuat 15 responden terakhir, tetapi HTML-nya lebih besar (101 KB) karena muatan grafik dan ringkasan tiga keluarga ikut dalam dokumen. Kunjungan kedua juga menghitung ulang. Sekitar 85 detik adalah biaya cakupan kabupaten tanpa filter, pada satu proses server.

### Laporan satu desa — 4,2 detik, ulang 5,1 detik

URL yang sama dengan kecamatan, desa, dan layanan terisi. Kuerinya sama, tetapi hanya menyentuh irisan satu desa, jadi turun dari 86 detik menjadi sekitar 5 detik. Masih di atas lantai 1,5 detik karena agregat dan grafik tetap dihitung pada permintaan itu. Ini terasa lambat, bukan kelas lambat kabupaten.

### Daftar operasional 2,5–3,6 detik

Wilayah, pengguna, peran, kategori pelayanan, layanan, standar, konfigurasi, tindak lanjut, dan detailnya tetap di kisaran itu pada kunjungan kedua. Tambahan di atas lantai 1,5 detik adalah baca MySQL untuk daftar dan dokumen HTML yang lebih besar (konfigurasi baru dan detail konfigurasi sekitar 38 KB). Bukan pemindaian 300 ribu pengiriman. Server satu proses membuat angka ini mudah bergeser satu detik.

### Riwayat akses — 146,6 detik sekali, lalu 2,5 detik

Tabel hanya 9 baris dan penghitungan terpisah 72 milidetik. Halaman memfilter wilayah yang boleh dilihat atau baris tanpa wilayah, lalu mengambil 15 baris terbaru. Indeks yang ada adalah `(action, created_at)` plus kunci asing wilayah, bukan pola halaman ini, tetapi 9 baris tidak menjelaskan 146 detik.

Kunjungan 146 detik terjadi langsung setelah dasbor 76 detik dan laporan 86 detik pada proses PHP yang sama. Kunjungan ulang 2,5 detik. Lonjakan itu sisa beban dua hitungan agregat besar, bukan biaya halaman riwayat akses.

### Yang tidak lambat

Beranda, direktori, tentang, FAQ, kontak, privasi, daftar survei, profil demo, seluruh `/demo/admin` kecuali variasi pertama katalog komponen, master pendidikan, pekerjaan, dan wilayah administrasi, instrumen, serta pengalihan login dan dasbor. Semuanya mengikuti lantai server bawaan.

## Temuan

### F-2026-10-17-01

- Prioritas: tinggi
- Status: terbuka
- Pemicu: kunjungan `/admin` dan `/admin/laporan` tanpa filter wilayah
- Dampak: dokumen dasbor 76–87 detik dan laporan kabupaten 85–86 detik. Selama itu server bawaan tidak melayani permintaan lain.
- Bukti: dua kunjungan tiap URL pada 2026-10-17, 300.002 pengiriman dan 754.698 ringkasan harian. Laporan satu desa pada kueri yang sama 4,2–5,1 detik.
- Lokasi: `DashboardController`, `ReportController::show`, `ReportComposer::composeMany`, `ChartSeries::build`, `ChartSeries::recent`
- Perbaikan: belum. Pengukuran ini tidak mengubah kueri.
- Uji: waktu HTTP di atas. PHPUnit tidak dijalankan.
- Batas: tidak mengukur gambar di peramban, PDF, atau Excel.

### F-2026-10-17-02

- Prioritas: rendah
- Status: terbuka sebagai catatan, bukan cacat kueri halaman
- Pemicu: `/admin/riwayat-akses` tepat setelah dua agregat kabupaten
- Dampak: satu respons 146,6 detik, lalu 2,5 detik
- Bukti: 9 baris, hitung tabel 72 milidetik, ulang 2,5 detik
- Lokasi: `AccessAuditController`; proses `php artisan serve`
- Perbaikan: belum. Jangan menambah indeks hanya karena lonjakan ini.
- Uji: waktu HTTP dan hitung tabel. PHPUnit tidak dijalankan.

## Batas

Pengukuran satu pengguna kabupaten pada basis operasional lokal. Peran kecamatan atau desa tidak dibuka. Waktu peramban setelah JavaScript termuat tidak dicatat. Tahap 9 tidak dimulai.
