# Kontrak tabel indeks admin

Katalog ada di `/demo/admin/komponen/tabel`. Komponen bersama ada di `resources/js/components/table/`. Tidak memakai jQuery DataTables dan tidak menambah pustaka tabel baru. Pilihan, menu, dan tooltip memakai Reka UI yang sudah terpasang.

Mutasi pada katalog hanya mengubah fixture di peramban dan berlabel demo. Bukan penyimpanan server.

## Mode data

| Mode | Pemakaian | Yang ditampilkan |
| --- | --- | --- |
| Halaman | Daftar master yang kecil, sudah dipaginasi server. Fixture demo boleh dihitung di klien. | Nomor halaman, jumlah total, serta ikon halaman pertama, sebelumnya, berikutnya, dan terakhir. |
| Kursor | Tabel respons yang besar. | Ukuran 15, 50, atau 100, serta ikon sebelumnya dan berikutnya. Tidak mengarang nomor halaman atau total yang belum diketahui. |

Komponen menerima irisan yang sudah dipaginasi. Mode klien pada katalog memotong fixture lokal agar contoh bisa dicoba. Produksi tidak boleh mengunduh seluruh tabel untuk cari, urut, atau paginasi.

## Urutan kerja saringan

Cari, filter, urutan, dan ukuran halaman mengubah himpunan sebelum paginasi. Perubahan itu mengembalikan halaman ke awal dan membuang pilihan yang tidak lagi ada di halaman aktif.

Pilihan bawaan hanya baris halaman yang sedang tampil. Tindakan massal tidak diam-diam memakai seluruh hasil pencarian. Bilah tindakan menyebut jumlah dan cakupan “baris halaman ini saja”.

## Cari, filter, dan URL

Cari nama memakai tunda 300 ms dan berada di kanan, tepat di atas tabel. Jumlah data berada di kiri pada baris yang sama, tanpa tombol reset. Filter lain memakai label yang sama bentuknya. Filter kecamatan adalah combobox yang dapat dicari.

State daftar boleh masuk URL: `q`, `kecamatan`, `sort`, `arah`, `halaman`, `ukuran`. NIK 16 digit dan telepon `0…` atau `+62…` tidak ditulis ke URL. Kunci `nik`, `telepon`, dan `phone` dibuang jika sudah ada.

## Kolom

Nama dan waktu memakai field modul. Indeks layanan mengurutkan `name` dan `updatedAt`. Kolom yang tidak ada tidak ditambahkan hanya agar ada tombol urut.

Urutan yang nilainya sama memakai id menaik sebagai penentu, tanpa membalik id saat arah dibalik.

Visibilitas kolom menyimpan hanya id kolom di `sessionStorage` kunci `sukmades-table-columns:layanan`. Bukan data baris. Kolom identitas tidak masuk pemilih karena server tidak mengirim field itu. Memilih “tampilkan kolom” tidak membuka identitas.

## Aksi

Tombol aksi pada kolom hanya ikon, dengan tooltip dan nama aksesibel. Kolom aksi berada di paling kanan, lebarnya mengikuti tombol, dan tombolnya di tengah. Tiap jenis aksi punya warna sendiri. Varian menu memakai ikon tiga titik; item dropdown boleh berikon dan berlabel. Dropdown dirender di luar wadah gulir agar tidak terpotong.

Saklar aktif/nonaktif terpisah dari menu. Peran kabupaten, kecamatan, dan desa boleh mengubah fixture demo. Reviewer, pimpinan, dan auditor hanya melihat; saklar nonaktif dan aksi ubah tidak ditawarkan.

Hapus demo meminta konfirmasi. Proses menampilkan kemajuan. Satu baris fixture, `DEMO-IDX-07`, gagal sebagian agar contoh error parsial terlihat.

## Tabel bersarang

Kecamatan memuat desa hanya setelah baris dibuka. Desa memuat layanan hanya setelah baris desa dibuka. Saat memuat, skeleton tampil. HTML tetap satu tabel di dalam sel, dengan `colspan` sama dengan jumlah kolom yang terlihat pada tabel induk.

## Tampilan

Tabel responsif menggulir di dalam kartu. Tabel indeks memakai batas penuh pada tepi dan setiap sel, kepala, kaki, dan sorotan baris.
