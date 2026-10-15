# Audit Tahap 3E

Tanggal pemeriksaan: 2026-10-09 17:22 WIB.

## Cakupan

Mockup survei publik pada rute `surveys.show` (`/survei/{token}`). Halaman yang diperiksa: `/survei/demo-7f3a9c-mulyosari`.

Pengiriman server, HTTP Smartkampung, penyimpanan jawaban, dan Tahap 4 tidak dikerjakan.

## Yang diubah

- Pertanyaan dibuka bertahap pada halaman yang sama lewat `SurveyQuestionCard` dan `useSurveyFlow`.
- Pilihan memakai kartu radio dengan ikon wajah, label sesuai makna pertanyaan, status dipilih, fokus, dan nama aksesibel.
- Alasan skor normalisasi terendah wajib, paling panjang 500 karakter, dan tidak sah bila hanya spasi.
- Kritik dan saran paling panjang 1000 karakter, opsional, dan baru tampil setelah seluruh pertanyaan aktif lengkap.
- Lookup demo punya state sumber yang terpisah dari validitas profil dan status pembuktian identitas.
- Perubahan NIK membatalkan lookup lama dan membersihkan jawaban serta kunci idempotency di memori.
- Teks pertanyaan berstatus draft/simulasi. Kelompok SPKP dan SPAK hanya contoh.

## Pemeriksaan

- `npm run types:check` lulus.
- `npm run build` lulus.
- `node --test tests/js/survey-flow.test.mjs`: 6 tes lulus.
- Browser, desktop: pertanyaan, kritik, dan tombol kirim tersembunyi sebelum profil valid.
- NIK yang bukan 16 digit menghasilkan `invalid_nik` tanpa membuka pertanyaan.
- Profil lengkap membuka pertanyaan pertama. Kemajuan terbaca `0 dari 9`, bukan dari jumlah kartu yang terlihat.
- Skor terendah tanpa alasan, termasuk hanya spasi, menahan pertanyaan berikutnya. Fokus tetap di textarea alasan saat pertanyaan berikutnya terbuka.
- Mengosongkan alasan menyembunyikan pertanyaan berikutnya. Jawaban yang masih relevan kembali saat alasan diisi lagi.
- Mengganti pilihan ke nilai yang bukan terendah menyembunyikan alasan.
- Pergantian SKM/SPKP/SPAK mengubah daftar pertanyaan. Jawaban SKM yang sudah diisi kembali saat kelompok itu diaktifkan lagi.
- Pada contoh SPAK, label "Sangat sering" memakai wajah sangat tidak puas dan skor mentah tetap pada metadata. Normalisasi tidak dibalik dua kali.
- Panah kanan memindahkan pilihan dan fokus pada kartu radio.
- Lookup yang masih berjalan tidak menimpa NIK yang sudah diganti. Profil dan pertanyaan hasil lama tidak muncul.
- Profil sebagian tetap menutup pertanyaan sampai field wajib valid. Telepon kosong tidak ditandai sebagai data sumber.
- Tidak ditemukan membuka isian manual. Gangguan waktu tidak membuka profil.
- Jeda 168 jam menolak pertanyaan dan tidak menampilkan profil hasil lookup.
- Setelah profil sebagian dilengkapi, pertanyaan pertama terbuka.
- Pengiriman demo menampilkan tanda berhasil dan menyatakan data tidak disimpan. `localStorage` hanya berisi preferensi tampilan.
- Lebar 390 piksel: kartu wajah tersusun dua kolom.
- Tema gelap: permukaan kartu mengikuti token gelap, lalu tema dikembalikan ke terang.

## Perbaikan selama audit

Pemicu: NIK diubah lalu tombol periksa ditekan sebelum watcher selesai. Dampak: lookup yang baru dibatalkan oleh watcher NIK yang sama, sehingga hasil tidak pernah diterapkan. Bukti: pemeriksaan beruntun pada browser tidak menampilkan status sumber. Lokasi: `resources/js/pages/public/SurveyForm.vue`. Perbaikan: lookup yang sedang memeriksa NIK yang sama tidak dibatalkan; NIK yang berbeda tetap membatalkan respons lama. Verifikasi ulang: profil sebagian, tidak ditemukan, waktu habis, jeda, dan pembatalan saat NIK berubah diperiksa lagi di browser.

## Temuan tersisa

Tidak ada.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
