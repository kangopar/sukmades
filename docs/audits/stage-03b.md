# Audit Tahap 3B

Tanggal pemeriksaan: 9 Oktober 2026, 12:45 WIB.

## Cakupan

Katalog form di `/admin/komponen/form`, combobox Reka UI, endpoint wilayah demo, editor Tiptap, unggah demo, dan tab tata letak serta langkah.

## Pemeriksaan

- `npm run types:check` lulus.
- `npm run build` lulus.
- `php artisan test --filter=AdminPagesTest`: 2 tes lulus, 151 assertion. Halaman form tidak mengirim `nik`. Endpoint wilayah membatasi 2 baris, mengosongkan parent yang tidak dikenal, menolak `q=gagal`, dan JSON-nya tidak memuat `nik`.
- Validasi kosong menampilkan pesan pada field dan ringkasan.
- Combobox pendidikan terbuka, pencarian `zzz` mengosongkan daftar, pencarian `sma` menyisakan SMA, Enter memilih label SMA.
- Kecamatan demo memuat tiga pilihan dari endpoint. Desa di bawah Sumberejo hanya tiga nama, bukan seluruh daftar. `gagal` menampilkan error dan tombol Coba lagi.
- Dialog pekerjaan membuka daftar berkelompok tanpa menutup dialog.
- Isi contoh mengisi model. Kirim Demo menampilkan status “demo, tidak disimpan di server” dan NIK hanya sebagai “string 16 digit, akhir 0001”. Query URL kosong.
- Langkah memakai nama, email, usia, pendidikan, dan jenis kelamin yang sama. Tidak ada form bersarang.
- Lebar 390 px: `scrollWidth` sama dengan `clientWidth`. Tema terang dan gelap tampil. Beranda publik tidak melebar.
- Tangkapan: `docs/audits/screenshots/stage-03b-form-terang.png` dan `docs/audits/screenshots/stage-03b-form-390.png`.

## Keterbatasan

- `forms-advanced.html` terbuka, tetapi isi contoh form tidak terurai. Autocomplete dan tag tetap ada di katalog.
- Kulit Flatpickr, color picker, noUiSlider, CKEditor, Quill, Dropzone, FilePond, Choices, dan Select2 tidak dibandingkan piksel per piksel.
- Dialog berkas sistem tidak dijalankan, jadi progres demo dan pencabutan object URL tidak terlihat di browser. Kode mencabut URL saat hapus, ganti, dan unmount.

## Temuan

Tidak ada temuan tersisa pada cakupan di atas.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.

## Susulan 12:58 WIB

Pemicu: daftar pilihan di halaman dan di modal tampak bertumpuk, serta toolbar editor masih berupa kata.

Dampak: field form memakai gaya sel grid demo (latar ungu, teks tengah, lebar penuh) karena kelas `suk-grid` bentrok. Panel combobox yang dipindah ke `body` juga tidak menerima gaya `.admin-ui`.

Perbaikan: grid form menjadi `suk-form-grid`. Gaya panel combobox berlaku di luar `.admin-ui`. Di modal, daftar tetap di dalam dialog. Toolbar memakai ikon dan menu standar yang dicatat di inventaris. Font, warna huruf, gambar, dan tabel dari rujukan CKEditor tidak ditambahkan.

Verifikasi: panel Pekerjaan `position` tetap pada pembungkus popper, lebar 417 px, kiri sama dengan pemicu. Dialog: input berbatas 463 px, daftar di dalam dialog. Ikon Tebal memakai font `remixicon` dan menekan teks menjadi `<strong>uji tebal</strong>`. Lebar 390 px: `scrollWidth` sama dengan `clientWidth`.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
