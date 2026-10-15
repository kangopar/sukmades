# Audit isian manual saat kependudukan belum terhubung

- Waktu: 2026-10-13 14:04 WIB
- Pemicu: setelah NIK 16 digit, halaman menampilkan “Lookup kependudukan tidak tersedia” dan seluruh bidang lain tetap terkunci.
- Cakupan: pencarian profil, penyimpanan jawaban, dan lingkungan lokal brankas NIK.

## Temuan

1. Brankas NIK lokal kosong, sehingga pencarian berhenti sebelum provider kependudukan.
   - Dampak: formulir tetap terkunci dan jawaban tidak dapat disimpan.
   - Bukti: `NikVault::fromConfig()` melempar `IdentityKeyMissing` karena `SUKMADES_NIK_CIPHER_KEY` dan `SUKMADES_LOOKUP_HMAC_KEY` kosong.
   - Lokasi: `RespondentLookup` dan `.env`.
   - Perbaikan: dua kunci lokal ditambahkan ke `.env`. `.env.example` memuat nama variabel dengan nilai kosong. Nilai kunci tidak dicatat.
   - Verifikasi: setelah server dimuat ulang, pencarian NIK yang tidak tersimpan mengembalikan `manual_allowed` benar.

2. Provider produksi yang belum mengirim HTTP mengembalikan `unavailable` tanpa izin isian manual.
   - Dampak: responden tidak dapat mengisi profil meskipun data tidak ada di basis data.
   - Bukti: tangkapan halaman dengan pesan bidang terkunci.
   - Lokasi: `UnconfirmedPopulationProvider`, `RespondentLookup`, `SubmissionWriter`.
   - Perbaikan: hasil `unavailable` dari provider itu membuka seluruh profil. Status tetap `unavailable`, bukan `not_found`. Gangguan `timeout` dan `unavailable` dari provider lain tetap menolak. Lihat D-026.
   - Verifikasi: uji `test_unconfirmed_population_service_opens_manual_entry` menyimpan profil manual dan menolak gangguan mock. Browser menampilkan bidang nama, telepon, pendidikan, pekerjaan, jenis kelamin, usia, alamat, RT, RW, serta domisili dalam keadaan dapat diisi.

## Kecurigaan

Tidak ada.

## Saran

Tidak ada.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
