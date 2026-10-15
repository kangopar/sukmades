# Audit alur profil dan tampilan survei

- Waktu: 2026-10-13 13:45 WIB
- Pemicu: formulir survei perlu lebih mudah diikuti, profil tampil sekaligus dengan NIK sebagai satu-satunya bidang aktif, pencarian otomatis, data tersensor, emoji berlisensi bebas, serta pertanyaan SPKP dan SPAK pada lembar yang sama.
- Cakupan: halaman survei produksi, respons pencarian profil, kartu pilihan, dan dokumen metodologi serta rujukan.

## Temuan

1. Profil memakai tombol cari dan menyembunyikan sebagian bidang.
   - Dampak: responden tidak melihat seluruh isian sejak awal.
   - Bukti: halaman sebelumnya menampilkan NIK dan tombol Cari profil.
   - Lokasi: `LiveSurvey.vue`.
   - Perbaikan: seluruh bidang tampil. Hanya NIK yang aktif. Pencarian berjalan sendiri pada 16 digit. Lihat D-025.
   - Verifikasi: browser menampilkan 13 bidang terkunci dan 1 bidang NIK aktif. Tidak ada menu beranda.

2. Pencarian yang menemukan data tidak memberi tanda visual tanpa membuka biodata utuh.
   - Dampak: responden tidak melihat bahwa data sudah ada, atau sebaliknya melihat identitas lengkap.
   - Bukti: respons lama hanya memuat status. Aturan lookup publik tidak mengembalikan biodata lengkap.
   - Lokasi: `RespondentLookup`.
   - Perbaikan: respons menambah `origin` dan `masked`. Nama, telepon, dan alamat memakai huruf pertama lalu tanda sensor. Kode katalog dan usia menjadi tanda sensor tanpa nilai aslinya. Nilai utuh tetap di server dan tidak ditimpa isian klien.
   - Verifikasi: uji pengiriman memastikan nama tersimpan tidak muncul utuh pada respons pencarian. Nama tersensor adalah `W••••`. Lima uji lulus, 93 assertion.

3. Pilihan jawaban pada lembar survei tidak memakai gaya kartu karena kelas tampilan hanya dipasang pada menu beranda.
   - Dampak: pilihan terlihat sesak.
   - Bukti: tangkapan halaman survei sebelumnya.
   - Lokasi: `survey-ui.css` dan `SurveyQuestionCard.vue`.
   - Perbaikan: lembar survei memakai kelas yang sama dengan kartu pilihan. Ikon memakai emoji Unicode.
   - Verifikasi: pemeriksaan tipe dan build lulus. Kartu pertanyaan pada jalur lookup tidak tersedia belum tampil, sesuai gerbang profil.

4. Naskah SPKP dan SPAK belum dapat ditulis.
   - Dampak: nomor 10 dan seterusnya tidak dapat diisi dari peraturan yang berlaku.
   - Bukti: `docs/references.md` masih menandai SE Menteri PANRB Nomor 5 Tahun 2026 belum terbaca. Pemeriksaan 13 Oktober 2026 menemukan laporan instansi yang redaksinya berbeda. PermenPANRB 90/2021 pada JDIH tidak memuat lampiran kuesioner.
   - Lokasi: rujukan instrumen.
   - Perbaikan: sembilan pertanyaan pelayanan publik tetap ditampilkan. Kalimat SPKP dan SPAK tidak dikarang. Halaman menjelaskan bahwa keduanya belum tampil dan perhitungannya tetap dipisah.
   - Verifikasi: tidak ada kelas instrumen baru untuk SPKP atau SPAK.

## Kecurigaan

Tidak ada.

## Saran

Tidak ada.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
