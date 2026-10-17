# Rancangan dashboard dan laporan SUKMA DES

Tanggal: 15 Oktober 2026. Dokumen rancangan untuk tahap 7E–7F; **belum hasil implementasi**.

## Arah tampilan

Ambil susunan kartu, hierarki angka, warna navy/biru/emerald dan kerapian gambar referensi. Jangan menyalin judul gambar yang terpotong, bintang berskala lima, angka dummy atau peringkat yang tidak berurutan. UI menggunakan nama SUKMA DES, IPKP dan IPAK sesuai instrumen aplikasi.

- Latar terang lembut, kartu putih, garis tipis dan bayangan ringan; radius sekitar 12–16 px.
- Navy `#1E3A8A` untuk judul/seri IPKP, biru `#2563EB` untuk volume, emerald `#059669` untuk IPAK. Ini usulan token analitik; tidak harus mengganti seluruh tema ungu admin yang sudah dibuat.
- Warna skor 1–4 konsisten, misalnya merah, amber, biru, emerald; label angka/teks selalu tersedia. Warna bukan satu-satunya pembeda.
- Grid desktop 12 kolom, gap 20–24 px; 768 px dua kolom, 390 px satu kolom. Chart tinggi minimum sekitar 280 px, bar label panjang menggunakan horizontal bar.
- Heading halaman dan filter di luar grid kartu. Izinkan layout dashboard tanpa pembungkus satu kartu besar, agar tidak menjadi kartu berlapis berlebihan.
- Dark mode mengubah background/grid/text/tooltip, bukan membalik warna chart sembarangan. Reduced motion mematikan animasi besar. Data tetap terbaca melalui tabel ekuivalen.

## Susunan dashboard pembaca laporan

```text
Dasbor SUKMA DES                         [cakupan wilayah] [Diperbarui …]
[Periode] [Kecamatan] [Desa/Kelurahan] [Layanan] [Konfigurasi] [Terapkan]

[Pengiriman valid] [Responden unik] [IPKP /100] [IPAK /100]
[Pencapaian target unik] [Status pemrosesan bila berizin]

[Tren jumlah pengiriman — 8 kolom]        [Komposisi layanan — 4 kolom]
[Tren IPKP & IPAK — 8 kolom]              [Target konfigurasi — 4 kolom]
[Nilai unsur SPKP — 6 kolom]              [Nilai unsur SPAK — 6 kolom]

[Distribusi jawaban / Perbandingan unit / Demografi — tab sesuai kebutuhan]
[Ringkasan metode, sumber instrumen, batas data dan tautan laporan rinci]
```

Tidak semua panel harus dimuat pada kunjungan pertama. Prioritaskan KPI dan dua grafik atas; panel bawah lazy/deferred dengan konteks laporan yang tetap sama. Bila hanya satu layanan, donut satu irisan boleh ditampilkan bersama keterangan “1 layanan”; jangan mengarang kategori agar berwarna-warni.

Role tanpa reports.view mendapat dashboard operasional: ringkasan layanan/standar/konfigurasi/tugas yang memang boleh dilihat. Admin Desa dan Reviewer **tidak otomatis mendapat grafik skor**.

## Susunan halaman laporan

1. Judul “Laporan IPKP” atau “Laporan IPAK”, tab keluarga dengan filter yang dipertahankan. SKM/IKM tidak menjadi tab utama ketika tidak ada instrumennya; bila ditampilkan sebagai konteks historis, jelaskan tidak tersedia.
2. Filter bersama dan metadata cakupan/periode/versi. Bukan filter dekoratif yang hanya mengubah satu grafik.
3. KPI keluarga: indeks 1–4 dan konversi 25–100, pengiriman yang mencakup keluarga, unik, dibatalkan, serta status data.
4. Tren indeks, nilai per unsur, stacked distribusi dan tabel pembuktian angka.
5. Tab perbandingan wilayah/layanan dan demografi, sesuai data snapshot yang tersedia.
6. Alasan/komentar pada bagian terpisah hanya dengan izin responses.view, paginasi server dan tanpa identitas.
7. Snapshot dan ekspor yang berizin dengan filter/cutoff terlihat. Publikasi hasil tidak otomatis aktif.
8. Catatan metode sampling, pengiriman berulang, sumber instrumen dan mutu belum ditetapkan.

Tabel unsur bukan daftar paragraf panjang. Kolom yang disarankan: unsur, versi, jumlah skor, jawaban valid, NRR, bobot, kontribusi indeks, distribusi 1/2/3/4, NA, alasan rendah. Pada mobile tampilkan kolom utama dan detail expandable; jangan mengirim seluruh komentar saat tabel pertama dibuka.

## Kamus metrik wajib

| Metrik | Definisi | Kekeliruan yang harus dihindari |
|---|---|---|
| Pengiriman valid total | Jumlah submission valid pada filter/watermark, setiap ID sekali | Menjumlah jumlah SPKP dan SPAK untuk submission yang sama |
| Pengiriman keluarga | Submission valid dengan cakupan/jawaban keluarga yang memenuhi kontrak historisnya | Menganggap respons sembilan pertanyaan otomatis mengisi SPAK |
| Responden unik | COUNT DISTINCT identitas internal dari pengiriman valid dalam filter | Menjumlah unik per hari/desa/konfigurasi |
| Jawaban valid unsur | Jumlah jawaban scored valid pada unsur | Membagi dengan semua respons meskipun unsur tidak dijawab atau NA |
| NRR unsur | SUM skor normalisasi / jumlah jawaban valid unsur | NA=0; denominator nol=0 |
| IPKP/IPAK | Σ bobot versi × NRR unsur dalam keluarga | Merata-ratakan indeks desa tanpa denominator; mencampur keluarga |
| Konversi | Indeks ×25, tampilan dua desimal | Menggunakan bintang /5 atau skala 0–100 sebagai rumus baru |
| Dibatal­kan | Pengiriman invalidated secara sah pada konteks laporan | Menghitung submit ditolak/cooldown sebagai pembatalan |
| Target satu konfigurasi | Responden unik valid konfigurasi / target unik ×100% untuk indikator laporan | Pengiriman berulang menambah pencapaian |
| Slot kuota terpakai | Partisipan yang pernah diterima sesuai guard counted_at | Menyamakan dengan unik valid setelah invalidasi; slot memang tidak dikosongkan |
| Target multi-konfigurasi | Σ unik valid per konfigurasi / Σ target konfigurasi, label agregat pasangan orang-konfigurasi | Menyebut numerator itu unik orang kabupaten |
| Pertumbuhan volume | (periode kini−periode sebelumnya)/periode sebelumnya, jika denominator>0 | Membagi nol, atau membandingkan periode berbeda panjang |
| Perubahan indeks | Selisih poin konversi pada dua periode/versi sebanding | Menggabung versi berbeda atau menampilkan persentase tanpa makna |
| Tingkat partisipasi | Hanya bila populasi pengguna layanan eligible dan definisinya tersedia | Unik/target bukan partisipasi penduduk |

Catatan target: definisi “unik valid untuk pencapaian” mengikuti pemisahan laporan D-017. Tampilkan slot kuota terpakai secara terpisah jika mode hard lama dipakai. Jika organisasi memilih pencapaian operasional berdasarkan pernah diterima, keputusan baru dan label harus eksplisit; jangan mengganti kedua metrik diam-diam.

Bobot aktif SPKP saat ini delapan unsur 0,1111 dan unsur terakhir 0,1112, SPAK lima unsur 0,2. Pertahankan versi tersebut. Bila presisi bobot akan diperbaiki menjadi pecahan eksak, buat keputusan/versi baru dan jangan menulis ulang sejarah. Indeks kosong jika unsur wajib tidak memiliki denominator dan kebijakan tidak mengizinkan penghitungan parsial. Jangan otomatis menormalisasi ulang bobot pada unsur yang kosong.

## Daftar grafik dan sumbernya

| ID | Grafik | Data dan batas |
|---|---|---|
| G01 | Line volume pengiriman | Hitungan harian WIB dari proyeksi submission. Tanggal kosong yang sudah selesai diproses dapat 0; tanggal belum diproses/mendatang bukan 0 palsu |
| G02 | Line IPKP dan IPAK | Dua seri konversi terpisah, berdasarkan agregasi numerator/denominator tiap bucket. Gap null tidak disambung. Versi berubah ditandai/dipisah |
| G03 | Horizontal bar SPKP | Sembilan unsur, NRR 1–4, jumlah jawaban di tooltip/tabel |
| G04 | Horizontal bar SPAK | Lima unsur, NRR 1–4, panel terpisah |
| G05 | Stacked bar 100% | Empat skor normalisasi per unsur dibagi jawaban valid unsur. NA terpisah; jumlah count ditampilkan agar persentase tidak menutupi sampel kecil |
| G06 | Donut komposisi layanan | Pengiriman valid per layanan, setiap submission satu layanan. Top 5+Lainnya, legenda count dan persen. Bukan tingkat partisipasi |
| G07 | Horizontal target progress | Unik valid/target tiap konfigurasi; angka >100% tetap terlihat; denominator nol→tidak tersedia |
| G08 | Bar perbandingan unit | Indeks sebanding beserta n pengiriman/unik. Urut konsisten dan beri catatan basis kecil; bukan peringkat resmi |
| G09 | Bar pendidikan/usia | Snapshot per pengiriman, kategori usia terdefinisi non-overlap; sumber denominator ditulis. Tidak mengambil profil terkini |
| G10 | Heatmap unit×unsur, opsional | Hanya tab laporan lanjut setelah agregat siap; nilai null dibedakan; jumlah unit dibatasi/paginasi. Tidak wajib pada tahap awal |

Donut demografi jenis kelamin boleh menggantikan G09 sesuai kebutuhan, tetapi gunakan label “komposisi pengiriman berdasarkan snapshot” bila orang yang sama dapat berulang. Grafik domisili/sumber profil ditunda untuk sejarah yang belum memiliki snapshot. Jangan mengisi ketidaktahuan dengan data terkini.

## Kontrak data server

Setiap respons membawa report context: filter tervalidasi, scope yang efektif, keluarga, ID versi instrumen/skor/proyeksi, watermark/generation, waktu pembaruan dan status freshness. Tabel/CSV memakai konteks yang sama. Section async harus menolak hasil konteks lama atau meminta pengguna menyegarkan semua bagian ketika konteks berganti.

Struktur konseptual:

```text
context: id, filters, timezone, family, instrument_versions,
         scoring_version, projection_generation, cutoff, updated_at, freshness
metrics: valid_submissions, unique_respondents, cancelled_submissions,
         pending_submissions, target_metrics, index, conversion
series: volume_trend, index_trend, element_scores, distributions,
        service_composition, target_progress, unit_comparison
metadata: unit_of_analysis, method_note, source_note, quality_status
```

Ini bukan kewajiban membuat satu endpoint raksasa. Section dapat terpisah tetapi semua menerima context yang sama dan authorization sendiri. Tidak ada NIK/nama/telepon/alamat/lookup hash/ID responden pada payload chart. Hash identitas juga bukan data yang boleh dipublikasikan.

## Cara menjaga performa

- Manfaatkan summary harian unsur yang ada; tambahkan summary submission untuk volume, tidak menghitung volume dari penjumlahan 14 unsur.
- Exact unique rentang ad hoc membutuhkan distinct pada data/proyeksi membership yang sesuai. Summary unik per hari tidak bisa dijumlah begitu saja. Periode berat boleh diproses async.
- Ringkasan usia/pendidikan menggunakan snapshot dan dukungan invalidate/restore idempotent. Hindari satu tabel cube dengan semua kombinasi dimensi sebelum ada bukti kebutuhan.
- Batasi line maksimum 366 titik/seri; rentang panjang di-bucket minggu/bulan. Hitung ulang dari sum/count, bukan rata-rata NRR harian.
- Batasi kategori donut, unit bar dan tabel detail. Lazy-load grafik/section. Ukur bundle sebelum/sesudah.
- Cache key mencakup izin/scope revision, filter, versi dan watermark. Tidak boleh memakai hanya role=admin_desa untuk semua desa.
- Snapshot/ekspor stabil ketika worker berjalan. Label “mutakhir sampai waktu …” lebih tepat daripada “final” hanya karena pending=0.

## Akses, status dan pengujian visual

- reports.view memberi chart agregat pada scope sendiri. reports.export tetap terpisah. Admin Desa dan Reviewer tidak mendapat skor melalui props tersembunyi.
- Pending/loading menampilkan skeleton dengan ukuran tetap; error punya retry; kosong memberi penjelasan dan filter; null diberi “belum tersedia”; stale diberi waktu/status.
- Semua chart punya “Lihat data tabel”, nama akses, teks ringkas, kontras dan fokus yang jelas. Tooltip jangan menjadi satu-satunya cara membaca angka.
- Klik legenda/seri tidak mengubah denominator tanpa memberi tahu pengguna. Legend toggle hanya tampilan; filter data adalah tindakan terpisah yang jelas.
- Jangan menerbitkan agregat publik atau demografi sel kecil sebelum kebijakan publikasi/privasi disepakati. Tidak perlu mengarang ambang minimum n sebagai ketentuan hukum.

Referensi teknologi: [Vue ECharts](https://github.com/ecomfe/vue-echarts) dan [impor modular Apache ECharts](https://echarts.apache.org/handbook/en/basics/import/). Periksa API serta peer dependencies pada versi yang akan dikunci; jangan mengasumsikan versi terbaru otomatis sesuai lockfile proyek.
