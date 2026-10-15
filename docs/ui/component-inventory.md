# Inventaris komponen UI dasar

Katalog: `/demo/admin/komponen/ui`.

Rujukan yang dibandingkan: halaman Base UI Velzon material, dari Alerts sampai Utilities. Gaya dan kerapatan mengikuti rujukan. Warna utama tetap token admin SUKMADES `#4b38b3`. Contoh memakai teks dan gambar lokal. Tidak ada Bootstrap atau aset demo pihak lain pada runtime.

Status: `ada` berarti variasi bisa dicoba di katalog. Beberapa variasi rujukan berbagi satu implementasi.

| Rujukan | Variasi | Komponen lokal | Halaman | Status |
| --- | --- | --- | --- | --- |
| Alerts | lembut: utama, sekunder, berhasil, bahaya, peringatan, info, terang, gelap | `SukAlert` | `#peringatan` | ada |
| Alerts | tanpa garis | `SukAlert` | `#peringatan` | ada |
| Alerts | dengan tautan | `SukAlert` | `#peringatan` | ada |
| Alerts | garis luar | `SukAlert` | `#peringatan` | ada |
| Alerts | dapat ditutup | `SukAlert` | `#peringatan` | ada |
| Alerts | garis kiri dan ikon | `SukAlert` | `#peringatan` | ada |
| Alerts | isi tambahan | `SukAlert` | `#peringatan` | ada |
| Alerts | garis atas | `SukAlert` | `#peringatan` | ada |
| Alerts | padat | `SukAlert` | `#peringatan` | ada |
| Badges | padat, lembut, garis, pil | `SukBadge` | `#lencana` | ada |
| Badges | hitungan pada tombol | `SukBadge` | `#lencana` | ada |
| Buttons | padat semantik, tautan | `SukButton` | `#tombol` | ada |
| Buttons | garis, lunak, pil | `SukButton` | `#tombol` | ada |
| Buttons | kecil, sedang, besar, blok | `SukButton` | `#tombol` | ada |
| Buttons | nonaktif, memuat | `SukButton` | `#tombol` | ada |
| Buttons | grup dan tombol ikon dengan tooltip | `SukButton` | `#tombol` | ada |
| Colors | delapan token semantik | token CSS `--suk-*` | `#warna` | ada |
| Cards | kepala, isi, kaki | `SukCard` | `#kartu` | ada |
| Cards | gambar mendatar dan garis warna | `SukCard` | `#kartu` | ada |
| Carousel | kontrol, indikator, jeda, gerak dikurangi | `SukCarousel` | `#carousel` | ada |
| Dropdowns | label, pemisah, radio, rata kanan | `DropdownMenu` | `#dropdown` | ada |
| Grid | 12 kolom, 6, 4, 3, sarang | `SukGrid` | `#grid` | ada |
| Images | responsif, miniatur, figur | gambar lokal | `#gambar` | ada |
| Avatar | kecil, sedang, besar, kelompok | `SukAvatar` | `#gambar` | ada |
| Tabs | garis dan pil, panah keyboard | `SukTabs` | `#tab` | ada |
| Accordion | beberapa panel, `aria-expanded`, panah | `SukAccordion` | `#akordeon` | ada |
| Modals | biasa, kecil, gulir, latar diam | `Dialog` | `#modal` | ada. Dialog operasional memakai latar diam dan badan yang digulir. |
| Offcanvas | kanan, kiri, atas, bawah | `Sheet` | `#offcanvas` | ada |
| Placeholders | garis dan denyut | `SukSkeleton` | `#kerangka` | ada |
| Progress | label, tinggi, garis, tumpuk | `SukProgress` | `#progres` | ada |
| Notifications | berhasil, info, peringatan, bahaya, gagal, dapat ditutup | `SukToast` | `#toast` | ada. Aksi panel menampilkan toast sesuai hasil. |
| Media object | gambar dan teks bersarang | `SukMedia` | `#media` | ada |
| Embed | 16:9, 4:3, 1:1, poster lokal | `SukEmbed` | `#sematan` | ada |
| Typography | tampilan, judul, lead, kode, kutipan | `SukType` | `#tipografi` | ada |
| Lists | biasa, aktif, rata, bernomor, mendatar | `SukList` | `#daftar` | ada |
| Links | utama, ofset, redup, bahaya | `SukLink` | `#tautan` | ada |
| General | tooltip empat arah | `Tooltip` | `#umum` | ada |
| General | popover | `Popover` | `#umum` | ada |
| General | jejak | nav | `#umum` | ada |
| General | halaman | nav | `#umum` | ada |
| General | pemutar | `SukSpinner` | `#umum` | ada |
| Ribbons | kanan dan kiri | `SukRibbon` | `#pita` | ada |
| Utilities | garis, radius, tampilan, tumpukan, luapan, posisi, bayangan, lebar, tinggi, penunjuk, teks | kelas visual | `#utilitas` | ada |

Primitif shadcn-vue yang dipakai ulang: Dialog, Sheet, DropdownMenu, Tooltip, dan Toaster. Popover memakai Reka UI yang sudah menjadi dependensi primitif itu. Tidak ada komponen Vue terpisah untuk tiap kelas utilitas.
