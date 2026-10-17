# Matriks keputusan aktif

Disusun pada tahap 7A, 15 Oktober 2026. Riwayat lengkap tetap di `docs/decisions.md`. Keputusan lama tidak dihapus. Kalimat yang sudah diganti ditandai di keputusan itu dan di dokumen aktif.

Sumber terverifikasi adalah naskah yang sudah dibaca dan dicatat di `docs/references.md`. Keputusan resmi aplikasi adalah penetapan pemilik yang mengubah perilaku SUKMADES. Keduanya tidak sama.

## Per topik

| Topik | Yang berlaku | Yang tidak lagi dipakai | Sumber |
| --- | --- | --- | --- |
| Akses konfigurasi | D-023: simpan langsung membuka halaman. Hapus mengisi `deleted_at`. Super Admin membuat, mengubah, dan menghapus. Admin Desa hanya membuat. | Alur persetujuan konfigurasi pada D-007. | Keputusan pemilik |
| Isi konfigurasi baru | D-034: satu layanan aktif yang punya revisi standar terbit, kode dari server, mode target pemantauan, instrumen resmi terpasang otomatis. | D-023 kalimat instrumen draf boleh dipasang, untuk penyimpanan baru. | Keputusan pemilik |
| Instrumen resmi aplikasi | D-033: SPKP dan SPAK `verified` dan beku, bobot unsur sama, konversi dikali 25, mutu belum dikunci. | D-030 dan D-032 yang menahan status draf. | Keputusan pemilik, bukan lampiran regulator |
| Sumber pertanyaan | Sembilan kalimat SPKP mengikuti contoh kuesioner Lampiran III yang tersimpan. Lima pernyataan SPAK dari pemilik dan belum dicocokkan ke lampiran SE 5/2026. | Anggapan bahwa D-033 sudah membuktikan lampiran SE atau Berita Negara. | Sumber terverifikasi sebagian; sisanya keputusan pemilik |
| D-012 | Tetap terbuka untuk 0,11 lawan 1/n pada naskah Berita Negara dan untuk tabel mutu. | Anggapan bahwa D-012 membatalkan IPKP dan IPAK. | Keputusan masih terbuka |
| Alur survei | D-025 gerbang profil, lalu D-032 menampilkan 14 pertanyaan. Terima kasih tanpa tombol, lalu beranda setelah 3 detik. | Halaman yang berhenti pada sembilan pertanyaan. | Keputusan pemilik |
| API penduduk | D-027: GET bila kredensial ada. `unauthorized` membuka isian manual dan tetap `unauthorized`. Timeout dan respons rusak menolak. | Rencana tahap 5 yang menahan seluruh HTTP sampai kontrak D-015 selesai. | Keputusan pemilik; bentuk not_found belum terverifikasi |
| Laporan | IPKP dan IPAK terpisah pada D-033. Laporan IPAK membaca jawaban pada konfigurasi SPKP resmi. SKM tetap tertunda. Publikasi hasil tetap D-014, belum diberi wewenang. | D-032 kalimat laporan SPAK hanya membaca keluarga SPAK. | Keputusan pemilik |
| Identitas dan laporan | Hak melihat identitas tidak mengikuti hak baca laporan. | Menu laporan sebagai pengganti izin identitas. | D-013 masih terbuka untuk bukti kepemilikan |
| Cooldown dan target | Seluruh pengiriman valid dihitung. Cooldown 168 jam per responden per konfigurasi. Target memakai responden unik. Retry bukan pengiriman baru. | Respons terakhir saja. | D-011 |
| Outbox | Baris outbox satu transaksi dengan pengiriman. Dispatch setelah commit. | Kalimat arsitektur lama yang menulis event setelah commit. | Kode `SubmissionWriter` |

## Temuan terverifikasi pada kode saat tahap 7A

| ID | Status | Cakupan |
| --- | --- | --- |
| F01 | Ditutup. Penjaga berjalan sebelum `RefreshDatabase` dan menolak `sukmades` tanpa migrasi. | Tahap 7A |
| F02 | Masih ada. Penerimaan jawaban resmi 9 atau gabungan 14 id. | Tahap 7B, tidak diubah di 7A |
| F03 | Masih ada. GET survei masih memanggil `ensure()` untuk instrumen resmi. | Tahap 7B |
| F04 | Masih ada. Konfigurasi menyimpan satu `instrument_version_id` jangkar SPKP. | Tahap 7B |
| F15 | Masih ada. Tab laporan memakai tautan biasa. | Tahap 7D |
| Dokumen outbox | Ditutup sebagai teks. Kode sudah menulis baris di dalam transaksi. | Tahap 7A |
| Draf pada metodologi | Ditutup sebagai teks aktif. Riwayat D-023 tetap. | Tahap 7A |

Temuan F05 sampai F14, F16, F17, dan F19 pada paket 15 Oktober tidak diubah di tahap ini. Daftar itu ada di `docs/reviews/2026-10-15/01-analisis-sukmades.md`.
