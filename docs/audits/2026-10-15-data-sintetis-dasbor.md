# Audit data sintetis dan dasbor operasional — 15 Oktober 2026, 15:25 WIB

Cakupan: 300.000 pengiriman sintetis pada 189 konfigurasi yang sudah terbit di basis `sukmades`, proyeksi agregat, serta dasbor dan laporan operasional. Dua pengiriman yang sudah ada tidak dihapus. NIK dan nama penduduk tidak ditulis. Jam server tidak diubah.

Berkas yang dibaca: aturan inti, audit, frontend, backend, dan survei; `docs/progress.md`; judul D-033 dan D-034; bagian alasan skor di `docs/survey-methodology.md`. `AGENTS.md` tidak ada. `docs/product-spec.md`, `docs/architecture.md`, dan `docs/references.md` tidak dibaca utuh.

## Hasil

- Pengiriman sintetis 300.000. Total pengiriman valid di layar 300.002 karena dua baris lama tetap ada.
- Seluruh 189 konfigurasi memiliki responden. Dua konfigurasi, id 190 dan 191, berada di bawah target 40 (18 dan 31 unik). 187 konfigurasi lain memenuhi target.
- Skor 1 sampai 4 acak. Setiap skor 1 memiliki alasan. Skor di atas 1 tidak menyimpan alasan.
- Dasbor dan laporan menampilkan pengiriman 300.002, responden unik 300.001, IPKP 62,47, dan IPAK 62,51. Halaman demo tetap fixture.

## Temuan

### T-DATA-01 — pembacaan agregat dingin lambat

- Prioritas: P2
- Status: terkonfirmasi
- Pemicu: membuka `/admin` saat cache agregat kosong.
- Dampak: permintaan pertama menunggu sekitar satu menit lebih sebelum angka tampil.
- Bukti: peramban tetap di login dengan tombol nonaktif sampai dasbor selesai, lalu menampilkan 300.002.
- Lokasi: `ReportComposer` pada 300.002 pengiriman.
- Perbaikan: tidak diubah pada pekerjaan ini. Target kapasitas 8A tidak diubah.
- Tes ulang: pembukaan kedua memakai cache dan laporan tampil dengan angka yang sama.

Tidak ditemukan selisih angka antara dasbor dan laporan pada cakupan yang dibuka.
