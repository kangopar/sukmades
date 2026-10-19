# Audit — beranda, layanan, dan hasil, 19 Oktober 2026 pukul 13:33 WIB

Perbaikan unduhan laporan dan halaman publik. Bukan tahap 12A, 12B, atau deploy.

## Berkas yang dibaca

Aturan inti, frontend, dan audit. `docs/progress.md`, `docs/decisions.md`, bagian halaman publik di `docs/product-spec.md`, dan pemetaan SPKP/IPKP serta SPAK/IPAK di `docs/survey-methodology.md`. `AGENTS.md` di root tidak ada.

Acuan susunan: [beranda pekerjaan Velzon](https://themesbrand.com/velzon/html/default/job-landing.html) untuk letak gambar dan pencarian, [profil OPD SIPP](https://sipp.banyuwangikab.go.id/opd/badan-kepegawaian-pendidikan-dan-pelatihan), [daftar layanan SIPP](https://sipp.banyuwangikab.go.id/layanan), dan [hasil IKM SIPP](https://sipp.banyuwangikab.go.id/laporan/ikm/2026). Isi pekerjaan, gaji, dan angka SIPP tidak disalin.

## Unduhan

Daftar status berkas dihapus dari kepala laporan. Setelah penyusunan selesai, tautan unduh dibuka di tab baru supaya halaman laporan tetap di tempat.

## Halaman publik

Hero beranda memakai satu gambar pelayanan desa. Pencarian berurutan kecamatan, desa atau kelurahan, lalu nama layanan. Menu Wilayah menjadi Kecamatan. Kartu kecamatan dan layanan memakai garis warna yang berganti.

Kartu desa di kecamatan sekarang tautan. Halaman desa menampilkan jenis unit, nama kecamatan, dan daftar layanan beserta status survei. Tidak ada kolom alamat di data wilayah, jadi alamat tidak diisi.

`/layanan` menyaring kecamatan dan kategori, lima belas baris per halaman, dengan status survei. `/hasil` punya tab IPKP dan IPAK serta saringan tahun. Daftarnya survei yang statusnya sudah diterbitkan. Angka indeks hanya diambil dari cuplikan yang `published_at`-nya terisi. Saat ini tidak ada cuplikan seperti itu, jadi panel indeks menyatakan belum disetujui dan daftar survei tetap tampil.

## Verifikasi

- `vue-tsc --noEmit` lulus. `npm run build` lulus. Pint pada `PublicBoard.php`, `PublicCatalogController.php`, `PublicDirectoryController.php`, dan `routes/public.php` lulus.
- Peramban `http://127.0.0.1:8000/`: menu Kecamatan, Layanan, Hasil survei. Pencarian Bangorejo menyisakan satu kecamatan dan delapan pilihan desa. Gambar hero termuat.
- `/direktori/BWI-KEC-BANGOREJO` kartu desa bisa dibuka. Profil desa menampilkan satu layanan berstatus survei aktif.
- `/layanan?kecamatan=BWI-KEC-BANGOREJO` menampilkan 7 layanan. `/hasil` tab IPAK dan IPKP tahun 2026 menampilkan 1–15 dari 189 survei.
- Lebar 390: pencarian satu kolom dan tombol Menu tampil.
- PHPUnit tidak dijalankan. Tidak ada migrasi.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
