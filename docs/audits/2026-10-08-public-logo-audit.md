# Audit logo dan pemeriksaan tahap header

- Tanggal pemeriksaan: 8 Oktober 2026, 14:10 WIB.
- Lingkup: logo produk pada header dan footer, serta bug yang muncul dari header dan slider beranda. Tahap 3 tidak dikerjakan.
- `AGENTS.md` tidak ada di root, sehingga tidak dibaca dan isinya tidak dikarang.
- Hasil: tiga bug tampilan dari slider dan menu diperbaiki. Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.

## Yang dicek

- Logo produk asli: kotak biru, garis formulir, dan tanda centang hijau. Bukan lambang resmi kabupaten.
- Header tetap satu baris: logo kiri, menu tengah, Masuk kanan. Nama SUKMADES disembunyikan secara visual di bawah 640 px dan tetap terbaca oleh pembaca layar.
- Slider: timer, jeda, panah, dan menu seluler.
- Izin, scope unit, validasi server, N+1, migrasi, dan kehilangan data. Perubahan tahap ini tidak menyentuh server atau basis data.

## Pemeriksaan

- `npm run check:fix` lulus. Formatter ikut merapikan pemisahan baris pada berkas Vue publik yang sudah ada.
- `npm run types:check` dan `npm run build` lulus.
- `composer types:check` (PHPStan): 0 error.
- `php artisan test`: 42 tes lulus, 261 assertion.
- `composer test` berhenti di Pint. Kegagalan itu ada pada kelas identitas yang bukan bagian tahap header. Berkas itu tidak diubah.
- Lebar 1440 px, mode terang: logo 32 px di x 154, kata SUKMADES terlihat, menu di tengah, Masuk di x 1199, tinggi header 72 px, dokumen tidak melebar.
- Jeda slider menahan gambar yang sama selama lebih dari 6 detik. Tombol berikutnya tetap mengganti slide.
- Lebar 390 px: `scrollWidth` 390. Kata logo memakai posisi sr-only. Menu terbuka menampilkan Beranda, Direktori, Survei, dan Tentang.
- Lebar 768 px: kata logo terlihat dan `scrollWidth` sama dengan lebar klien.
- Halaman survei demo tetap menampilkan judul dan bidang isian. `localStorage` hanya berisi `appearance`, lalu dikembalikan ke `system`.

## Temuan yang diperbaiki

### P2 — Timer slider dapat bertumpuk dan tidak ada kendali jeda

- Pemicu: kursor keluar dari slider memanggil `setInterval` lagi tanpa menghentikan timer sebelumnya. Gerakan otomatis juga tidak punya tombol jeda.
- Dampak: slide dapat berpindah lebih cepat daripada 6 detik. Pengunjung tanpa hover tidak dapat menghentikan gerakan yang berjalan terus.
- Bukti: `start()` pada `PublicHeroSlider.vue` sebelum perbaikan hanya menyimpan id timer terakhir.
- Lokasi: `resources/js/components/public/PublicHeroSlider.vue`.
- Perbaikan: timer lama selalu dibersihkan. Gerakan berhenti saat kursor atau fokus berada di slider, dan ada tombol Jeda/Putar.
- Verifikasi ulang: setelah jeda, gambar loket tetap selama lebih dari 6 detik. Slide berikutnya tetap dapat dipilih.

### P3 — Menu seluler memakai kelas `block` dan `hidden` bersamaan

- Pemicu: menu dibuka, lalu lebar jendela melewati titik desktop.
- Dampak: kelas `block` dan `lg:hidden` berebut `display`, sehingga menu dapat tetap terlihat di samping menu desktop.
- Bukti: template lama memakai `:class="menuOpen ? 'block' : 'hidden'"` bersama `lg:hidden`.
- Lokasi: `resources/js/layouts/PublicLayout.vue`.
- Perbaikan: menu memakai `hidden` dan `max-lg:block` hanya saat terbuka.
- Verifikasi ulang: pada 390 px menu terbuka memiliki `display: block`.

### P3 — Titik slide memakai peran tab tanpa panel

- Pemicu: tombol titik memakai `role="tab"` tanpa `tabpanel`.
- Dampak: nama peran tidak cocok dengan perilaku tombol.
- Lokasi: `resources/js/components/public/PublicHeroSlider.vue`.
- Perbaikan: titik menjadi tombol dengan `aria-pressed` di dalam kelompok "Pilih slide".
- Verifikasi ulang: snapshot aksesibilitas menampilkan tombol slide dengan status pressed.

## Di luar cakupan

Pint gagal pada 12 berkas identitas dan `config/smartkampung.php` karena akhir baris dan gaya kurung. Berkas itu berasal dari tahap identitas, bukan dari header atau logo. Tidak diubah pada audit ini.

Tidak ada runner uji komponen Vue. Regresi timer slider tidak tertangkap PHPUnit. Pemeriksaan timer dilakukan di browser.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
