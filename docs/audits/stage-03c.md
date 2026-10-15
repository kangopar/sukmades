# Audit Tahap 3C

Tanggal pemeriksaan: 9 Oktober 2026, 13:58 WIB.

## Cakupan

Katalog tabel di `/admin/komponen/tabel`: tabel responsif, batas penuh, tabel bersarang, indeks dengan toolbar, serta mode halaman dan kursor.

## Pemeriksaan

- `npm run types:check` lulus.
- `npm run build` lulus.
- `php artisan test --filter=AdminPagesTest`: 2 tes lulus, 160 assertion. Halaman tabel tidak mengirim `nik`.
- Cari `domisili` menampilkan 8 baris dan menulis `q` ke URL. Filter Kecamatan Sumberejo menyisakan 2 baris. Urutan Diperbarui menulis `sort=updatedAt&arah=asc`.
- Satu baris terpilih membuat kotak halaman `indeterminate`. Dua baris membuatnya tercentang. Bilah menyebut cakupan halaman ini.
- Hapus demo menampilkan konfirmasi “2 baris pada halaman ini”. Hasilnya “Selesai 1 dari 2. Gagal: DEMO-IDX-07.”
- Menyembunyikan kolom desa menghapus kepala kolom itu. `sessionStorage` hanya menyimpan id kolom.
- Ekspansi kecamatan memuat Mulyosari, Sukamaju, dan Krajan setelah skeleton. Sel ekspansi memakai `colspan="3"`. Layanan Mulyosari muncul setelah baris desa dibuka. Contoh kosong menampilkan “Tidak ada desa pada kecamatan ini.”
- Cari `3201010101010001` tidak masuk URL.
- Peran Auditor hanya punya Lihat dan menu, saklar status nonaktif. Ukuran 50 menampilkan 1–44 dari 44 setelah satu baris dihapus. Contoh gagal menampilkan “Daftar gagal dimuat” dan Coba lagi mengembalikan baris.
- Mode kursor menampilkan “15 baris pada halaman ini” tanpa nomor halaman.
- Lebar 390 px: `scrollWidth` halaman 390, sedangkan kartu tabel menggulir di dalam (`scrollWidth` kartu lebih besar dari `clientWidth`).
- Dropdown aksi berada di luar wadah gulir dan menampilkan Lihat, Edit, serta Hapus demo.

## Keterbatasan

- Kulit tabel Velzon tidak dibandingkan piksel per piksel. Perilaku gulir, batas, sarang, kepala, kaki, dan sorotan diwakili komponen lokal.
- Dialog berkas dan unggah tidak bagian dari tahap ini.
- Mode kursor pada katalog memotong fixture yang sudah ada di peramban. Kontrak produksi tetap meminta irisan server.

## Temuan

Tidak ada temuan tersisa pada cakupan di atas.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
