# Audit Tahap 2

- Tanggal pemeriksaan: 8 Oktober 2026, 12:25 WIB.
- Lingkup: halaman publik Vue, fixture demo, rute Inertia, validasi form di peramban, status survei, dan tampilan 1440 px, 768 px, serta 390 px.
- `AGENTS.md` tidak ada di root, sehingga tidak dibaca dan isinya tidak dikarang.
- Hasil: satu bug tampilan diperbaiki dan diperiksa ulang. Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.

## Kondisi yang diperiksa

- Halaman publik memakai `PublicLayout`, wordmark SUKMADES, dan spanduk DEMO. Lambang resmi tidak dipakai karena asetnya tidak ada.
- Warna halaman publik: hijau `#14532D`, teal `#0F766E`, latar `#F8FAFC`, teks `#0F172A`, amber untuk perhatian, merah untuk kesalahan.
- Data demo berasal dari `resources/js/data/demo.ts` dan `resources/js/data/demoValidation.ts`: 3 kecamatan, 9 desa atau kelurahan, 5 layanan, identitas sintetis, serta skenario basis data, mock API, tidak ditemukan, waktu habis, survei berjalan atau tutup, berhasil, dan jeda.
- Enam komponen yang langsung terkait pengguna (nomor 2–7 pada UU 25/2009 Pasal 21) tampil lebih dulu. Nomor urut undang-undang tetap ada. Delapan komponen lain mengikuti. Keempat belas komponen bukan pertanyaan survei.
- Pertanyaan memakai nama unsur dari salinan sekunder dan kalimat bertanda demo. Skor 1–4 berlabel teks demo. Indeks IKM tidak dihitung.
- Pengiriman hanya terjadi di peramban. NIK tidak masuk URL, `localStorage`, `sessionStorage`, atau props Inertia. Identitas sintetis tidak dikirim ke API produksi atau Smartkampung.

## Pemeriksaan yang dijalankan

- `npm run types:check` lulus setelah perbaikan ikon pencarian.
- `npm run build` lulus. Manifes memuat halaman publik dan tidak lagi memuat `Welcome`.
- `php artisan test --filter=PublicPagesTest`: 2 tes lulus, 123 assertion, setelah build terakhir.
- Server `php artisan serve --host=127.0.0.1 --port=8000` menjawab.
- Beranda, layanan `DEMO-LAY-SKU`, dan survei `demo-7f3a9c-mulyosari` dibuka. Cuplikan layar 1440 px ada di `docs/audits/screenshots/`.
- Lebar dokumen tidak melebihi viewport pada beranda 1440 px (`clientWidth` 1425), beranda dan layanan 768 px, serta beranda, layanan, dan survei 390 px. Spanduk DEMO dan navigasi turun baris pada 390 px. Tinggi tautan navigasi 44 px.
- Direktori `/kecamatan` menampilkan Kecamatan Sumberejo, Karanganyar, dan Watuagung, masing-masing 3 unit.
- Desa Sukamaju menampilkan keadaan kosong: belum ada layanan demo.
- Pencarian `zzzz-tidak-ada` menampilkan 0 unit dan pesan kosong untuk kecamatan, layanan populer, dan survei berjalan.
- `/layanan/DEMO-LAY-TIDAKADA` status halaman 200 dengan pesan "Layanan demo tidak ditemukan."
- Urutan judul komponen pada layanan: Persyaratan; Sistem, mekanisme, dan prosedur; Jangka waktu penyelesaian; Biaya/tarif; Produk pelayanan; Sarana, prasarana, dan/atau fasilitas; lalu delapan komponen selebihnya sampai Evaluasi kinerja pelaksana. Jumlah judul 14.
- Formulir survei aktif, NIK `3200000000000001`: status memuat "Sedang mencari pada data demo.", lalu profil DEMO Sari Wulandari dari basis data, domisili Desa Banjararum, dan pertanyaan di bawah profil. URL tetap tanpa NIK.
- Kirim tanpa persetujuan dan tanpa skor menampilkan "Baca pemberitahuan data dan centang persetujuan demo.", "Pilih skor.", dan "Skor terendah wajib disertai alasan." untuk skor 1.
- NIK `3200000000000002` mengisi sebagian field dan menyatakan field pelengkap belum terverifikasi.
- NIK `3200000000000003` membuka isian manual.
- NIK `3200000000000004` menampilkan waktu habis dan tidak membuka isian manual atau pertanyaan.
- NIK `3200000000000005` menampilkan jeda 168 jam dan tidak menampilkan tombol kirim.
- Pengiriman lengkap menampilkan "Pengiriman demo berhasil", menghapus formulir, dan tidak menampilkan NIK. `localStorage` serta `sessionStorage` kosong.
- Status tanpa formulir: `demo-1b6e20-sukamaju` Belum mulai, `demo-9c4d11-krajan` Selesai, `demo-2a8f55-tegalrejo` Dijeda, `demo-6e0b77-sumberagung` Kuota penuh.
- Kontak kosong menampilkan validasi nama, email, dan pesan. Pesan tidak dikirim.

## Temuan yang diperbaiki

### P3 — Ikon pencarian tidak terlihat

- Pemicu: membuka beranda.
- Dampak: ikon kaca pembesar di dalam kotak pencarian tidak dapat dibedakan dari latar putih.
- Bukti: warna terhitung ikon `rgb(255, 255, 255)` pada input `rgb(255, 255, 255)`, karena ikon mewarisi teks putih label.
- Lokasi: `resources/js/pages/public/Home.vue`.
- Perbaikan: ikon diberi warna `#0F172A`.
- Verifikasi ulang: setelah `npm run build` dan muat ulang, warna ikon `rgb(15, 23, 42)`. Cuplikan `docs/audits/screenshots/stage-02-beranda-1440.png` diambil setelah perbaikan.

## Yang masih mock

- Fixture dan validasi pengiriman ada di klien. Tidak ada penyimpanan, kuota sungguhan, atau validasi server untuk jawaban.
- Lookup tidak memanggil basis data responden atau Smartkampung.
- Teks pertanyaan, label skor, master pendidikan, dan master pekerjaan belum naskah resmi.
- Ringkasan hasil di beranda adalah angka demo, bukan agregat pengiriman dan bukan IKM.
- Formulir kontak tidak mengirim surel.
- Kode wilayah dan nama orang bertanda DEMO serta fiktif.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
