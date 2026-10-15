# Audit pertanyaan setelah profil manual

- Waktu: 2026-10-13 14:40 WIB
- Pemicu: profil responden yang sudah diisi manual tidak menampilkan pertanyaan pertama. Pemilik juga mengisi kunci API kependudukan di lingkungan lokal.
- Cakupan: katalog profil pada halaman survei, gerbang pertanyaan, dan konfigurasi Smartkampung.

## Temuan

1. Kode pendidikan dan pekerjaan dari basis data menjadi angka pada JSON, lalu kotak pilihan membuang nilai yang bukan teks.
   - Dampak: pilihan terlihat terisi, tetapi nilai tersimpan kosong. Pemeriksaan kelengkapan gagal, sehingga pertanyaan tidak muncul.
   - Bukti: properti katalog pada halaman survei memakai `id` bertipe angka. Setelah seluruh bidang dipilih, bagian pertanyaan tetap tidak ada.
   - Lokasi: `PublicSurveyController` dan `SukCombobox`.
   - Perbaikan: kode katalog dipaksa menjadi teks. Kotak pilihan juga menerima angka lalu menyimpannya sebagai teks.
   - Verifikasi: uji halaman survei memastikan kode pendidikan dan pekerjaan bertipe teks. Browser menampilkan pertanyaan 1 sampai 9 setelah desa dipilih. Jawaban tidak dikirim.

2. Uji otomatis mengosongkan basis data lokal `sukmades`.
   - Dampak: halaman survei sempat tidak ditemukan dan data lokal hilang.
   - Bukti: `bootstrap/cache/config.php` mengunci nama basis `sukmades`, sehingga variabel uji `sukmades_testing` tidak terbaca. `RefreshDatabase` menjatuhkan tabel pada 2026-10-13 14:23 WIB.
   - Lokasi: berkas cache konfigurasi dan perintah uji.
   - Perbaikan: data dipulihkan dari binary log MySQL sampai posisi sebelum tabel dijatuhkan. Cache konfigurasi dihapus supaya uji berikutnya memakai basis pengujian.
   - Verifikasi: setelah pemulihan, pengguna 248, konfigurasi survei 1, wilayah 246, layanan 3, dan halaman survei uji lokal terbuka lagi.

## Pemeriksaan integrasi

Kunci API, endpoint, dan nama aplikasi Smartkampung terisi di lingkungan lokal. Method HTTP, penempatan NIK, autentikasi, bentuk respons, dan rate limit masih kosong di `config/smartkampung.php`. Provider yang terikat tetap `UnconfirmedPopulationProvider`. Tidak ada permintaan HTTP. D-015 tidak diubah.

## Kecurigaan

Tidak ada.

## Saran

Tidak ada.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
