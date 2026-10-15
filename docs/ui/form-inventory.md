# Inventaris form

Katalog ada di `/demo/admin/komponen/form`. Semua isian utama memakai satu model. Tab tata letak dan langkah memakai model yang sama dan tidak membungkus `<form>` baru.

Field wajib form utama: nama lengkap, email, pendidikan, jenis kelamin, dan usia. NIK, telepon, alamat, RT, dan RW opsional. NIK tetap string.

## Format dan kontrak

- Combobox memakai Reka UI. Select2 dan jQuery tidak dipasang.
- Nilai combobox adalah ID. Label dicari terpisah. Pilihan yang sudah dipilih tetap ditampilkan dari cache label meskipun tidak ada di hasil pencarian terbaru.
- Wilayah demo diambil dari `GET /demo/admin/wilayah-opsi` dengan `level`, `parent`, `q`, `limit` (paling banyak 8), dan `cursor`. Respons `{ data, next_cursor, limit }`. Seluruh wilayah dan responden tidak ikut props halaman.
- Editor memakai Tiptap 3.31.4. Format kanonik adalah HTML terbatas: `p`, `br`, `strong`, `em`, `u`, `h2`, `h3`, `ul`, `ol`, `li`, `blockquote`, dan `a` dengan `href` http, https, atau mailto. Tautan `javascript:` ditolak di klien. Sebelum simpan atau render produksi, server wajib mensanitasi HTML. Kritik responden tetap teks biasa.
- Unggah demo menyiapkan `FormData` lewat `appendUploads`. Progres yang terlihat bertanda demo. Validasi jenis dan ukuran di peramban bukan pengganti validasi file Laravel.

## Rujukan

| Halaman | Yang terbaca | Komponen lokal | Section | Status |
| --- | --- | --- | --- | --- |
| forms-elements.html | Ukuran sm/default/lg, grup awalan/akhiran, ikon, berkas | `SukInput`, `SukFiles` | Identitas, variasi visual, Lampiran | Diwakili. Contoh email/password/floating dasar tidak terurai jelas dari markup yang tersisa; perilaku ada di form lokal. |
| forms-select.html | Pilihan tunggal, banyak, hapus, grup, batas, unik, nonaktif | `SukCombobox`, `SukSelect` | Pilihan dan wilayah | Diwakili tanpa Choices.js. |
| forms-checkboxs-radios.html | Checkbox, radio, switch, inline, nonaktif, tanpa label | `SukChoice` | Pilihan dan wilayah | Diwakili. Varian warna outline tidak dibuat sebagai kulit terpisah. |
| forms-pickers.html | Tanggal, waktu, datetime, rentang, min/max, tanggal nonaktif, warna | input tanggal/waktu dan warna | Tanggal dan waktu | Diwakili dengan input bawaan. Kulit Flatpickr dan color picker classic/monolith/nano tidak dibandingkan secara visual. |
| forms-masks.html | Tanggal, waktu, kartu, pembatas | `SukMask` telepon, tanggal, NIK | Identitas dan Tanggal | Telepon, tanggal, dan NIK string diwakili. Mask kartu tidak dibuat. |
| forms-advanced.html | Hampir tidak ada isi form; hanya kata Preloader | `SukCombobox` saran kata, `SukTags`, `SukStepper` | Preferensi dan nilai | Keterbatasan: contoh autocomplete/tag pada halaman itu tidak terurai. Perilaku yang diminta tetap ada. |
| forms-range-sliders.html | Range bawaan dan noUiSlider warna/ukuran/gaya | `SukSlider` satu nilai dan dua pegangan | Preferensi dan nilai | Diwakili tanpa noUiSlider. Kulit warna/ukuran tidak semuanya disalin. |
| forms-validation.html | Validasi kustom dan ringkasan | `validateForm` | Seluruh form | Diwakili. Validasi bawaan peramban bukan satu-satunya jalur. |
| forms-wizard.html | Isi langkah, teks tubuh sangat pendek | `FormWizard` | Tab Langkah | Diwakili. Kulit panah vertikal tidak disalin. |
| forms-editors.html | CKEditor, Quill Snow, Quill Bubble | `SukEditor` | Konten rich text | Toolbar ikon standar: gaya teks, tebal, miring, garis bawah, coret, kutipan, kode, daftar, perataan, tautan, urung/ulang. Bukan salinan font, warna, atau gambar CKEditor. |
| forms-file-uploads.html | Dropzone dan pratinjau profil | `SukFiles` | Lampiran | Diwakili tanpa Dropzone atau FilePond. |
| forms-layouts.html | Grid, inline, kolom, floating | `FormLayouts`, `SukInput` floating | Tab Tata letak dan variasi visual | Diwakili. Bukan form bersarang. |
| forms-select2.html | Halaman menyatakan jQuery CDN; single, multiple, array, template, nonaktif | `SukCombobox` | Pilihan dan wilayah | Diwakili tanpa Select2. Gambar bendera tidak dipakai. |

## Cakupan elemen

| Elemen | Tempat |
| --- | --- |
| Teks, email, password tampil/sembunyi, cari, URL, tel, textarea | Identitas |
| Awalan, akhiran, ikon, ukuran, baca saja, nonaktif, bantuan, wajib, error, berhasil, floating, rounded | Variasi visual |
| Select biasa, cari tunggal, cari banyak, grup, bersihkan, async | Pilihan dan wilayah |
| Checkbox, radio, switch | Pilihan dan wilayah |
| Tanggal, waktu, datetime, rentang, min/max, tanggal nonaktif, warna, mask | Tanggal dan waktu |
| Autocomplete, tag, stepper, slider, slider rentang | Preferensi dan nilai |
| Unggah satu, banyak, dropzone, pratinjau gambar | Lampiran |
| Rich text | Konten rich text |
| Menegak, mendatar, kisi, sebaris, langkah | Tab Tata letak dan Langkah |
