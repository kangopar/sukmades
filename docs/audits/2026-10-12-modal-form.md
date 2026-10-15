# Audit form modal

Waktu: 2026-10-12 12:47 WIB.

## Cakupan

Form modal panel operasional memakai latar diam dan badan yang dapat digulir, mengikuti [Modals Velzon](https://themesbrand.com/velzon/html/material/ui-modals.html). Tahap 7 tidak dimulai.

## Kondisi yang diperiksa

- Pemicu: dialog dirender di luar panel, jadi label, batas isian, dan jarak bidang tidak berlaku. Pada tangkapan, “Nama wajib” dan “Status wajib Aktif” bertumpuk, dan isian nama terpotong.
- Dialog membawa gaya panel. Kepala dan kaki tetap di tempat. Badan form digulir bila lebih tinggi dari layar. Klik di luar tidak menutup. Escape dan tombol tutup tetap menutup.
- Modal konfirmasi memakai susunan yang sama: judul, kalimat, lalu Batal dan tindakan di kaki.
- `npm run types:check` dan `npm run build` lulus.
- Browser: Ubah kategori Persuratan menampilkan Kode, Nama, dan Status sebagai label di atas isian berbatas. Klik latar tidak menutup. Batal menutup tanpa menyimpan. Tambah pengguna menampilkan tujuh bidang dan kaki Simpan. Pada lebar 390 piksel dan tinggi 700 piksel, halaman tetap 390 piksel, badan form dapat digulir, dan kaki tetap terlihat. Escape menutup modal. Tidak ada akun yang dibuat.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
