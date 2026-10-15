# Audit 14 Oktober 2026 09:21 WIB — master operasional

## Pemicu

Pemilik meminta data uji dan pengisian survei dihapus, id master dimulai dari Kabupaten Banyuwangi, SPKP menjadi id 1, SPAK menjadi id 2, serta kata sandi akun diganti.

## Cakupan

Seeder `OperationalMasterSeeder`, pernyataan `PerceptionStatements`, basis lokal `sukmades`, dan katalog instrumen. Katalog domisili nasional tidak dihapus.

## Hasil

1. **Wilayah uji menempati id 1.**
   - Dampak: Kabupaten Uji menutup id yang seharusnya dipakai Banyuwangi.
   - Bukti: setelah seeder, territory id 1 adalah `KAB-BANYUWANGI`. Jumlah wilayah 243: 1 kabupaten, 25 kecamatan, 189 desa, dan 28 kelurahan. Induk yang hilang: 0. Penugasan yang menunjuk wilayah hilang: 0.
   - Lokasi: `database/seeders/OperationalMasterSeeder.php`.
   - Perbaikan: data uji dihapus, lalu id disusun ulang dari Kabupaten Banyuwangi.
   - Verifikasi: kueri hitungan di atas.

2. **Pengisian survei uji.**
   - Dampak: responden, jawaban, dan konfigurasi uji masih tersimpan.
   - Bukti: pengiriman 0, responden 0, konfigurasi 0, layanan contoh 0.
   - Lokasi: seeder yang sama.
   - Perbaikan: baris pengiriman dan konfigurasi uji dihapus sebelum wilayah dihapus, agar batasan kunci asing tidak menahan penghapusan.
   - Verifikasi: hitungan tabel kosong.

3. **Instrumen contoh.**
   - Dampak: id 1 sampai 3 berisi instrumen contoh, sedangkan SKM yang pertanyaannya benar ada di id 4.
   - Bukti: id 1 keluarga `spkp`, id 2 keluarga `spak`, id 4 tetap `SKM PermenPANRB 14/2017` dengan sembilan unsur. SPKP dan SPAK masing-masing lima pernyataan pemilik dan sumber yang sama. Status keduanya draf.
   - Lokasi: `app/Domain/Instrument/PerceptionStatements.php`.
   - Perbaikan: instrumen contoh dihapus. SKM id 4 tidak diubah. Teks tidak diklaim sebagai lampiran resmi.
   - Verifikasi: daftar instrumen di panel dan urutan unsur di basis data. Halaman instrumen menampilkan 3 baris.

4. **Kata sandi.**
   - Dampak: akun lama tidak memakai kata sandi yang diminta.
   - Bukti: `superadmin` dan satu akun kecamatan lolos pemeriksaan kata sandi baru. Masuk `superadmin` membuka dasbor dengan bilah “Super Admin Kabupaten · Kabupaten Banyuwangi”.
   - Lokasi: seeder dan `docs/pengujian-website.md`.
   - Perbaikan: seluruh akun yang tersisa diperbarui. Lima akun uji Kabupaten Uji dihapus.
   - Verifikasi: dasbor menampilkan wilayah 243 dan pengguna 243.

## Pemeriksaan

- Pint pada seeder dan kelas pernyataan.
- `bootstrap/cache/config.php` tidak ada sebelum seeder dijalankan.
- Katalog domisili tetap 91589 baris.
- Tahap 7 tidak dimulai.
- Halaman laporan tidak dibuka ulang pada audit ini, sehingga angka “draf dikecualikan” di dokumen pengujian lama tidak diverifikasi ulang.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
