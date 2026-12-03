<?php

use App\Domain\Access\PermissionCatalog;
use App\Domain\Access\RoleCatalog;
use Dompdf\Dompdf;
use Dompdf\Options;

require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$gambar = __DIR__.'/gambar';

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function gambar(string $file): string
{
    $path = 'docs/panduan/gambar/'.$file;

    return '<img src="'.e($path).'" alt="">';
}

$roles = RoleCatalog::definitions();
$order = ['super_admin', 'admin_kecamatan', 'admin_desa', 'reviewer', 'pimpinan', 'auditor'];
$labels = PermissionCatalog::labels();

$head = '<tr><th>Izin</th>';
foreach ($order as $role) {
    $head .= '<th>'.e($roles[$role]['label']).'</th>';
}
$head .= '</tr>';

$body = '';
foreach ($labels as $name => $label) {
    $body .= '<tr><td>'.e($label).'</td>';
    foreach ($order as $role) {
        $punya = in_array($name, $roles[$role]['permissions'], true);
        $body .= '<td class="'.($punya ? 'ya' : 'tidak').'">'.($punya ? 'Ya' : '—').'</td>';
    }
    $body .= '</tr>';
}

$html = <<<'HTML'
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
@page { margin: 18mm 16mm 18mm 16mm; }
body { font-family: DejaVu Sans, sans-serif; font-size: 11pt; color: #1f2937; line-height: 1.45; }
h1 { font-size: 18pt; color: #1e3a8a; margin: 0 0 8px; page-break-before: always; }
h1.cover { page-break-before: auto; font-size: 26pt; margin-top: 70px; }
h2 { font-size: 14pt; color: #1e3a8a; margin: 16px 0 6px; }
p { margin: 0 0 8px; }
ul { margin: 0 0 10px 18px; padding: 0; }
li { margin: 0 0 3px; }
.muted { color: #4b5563; }
.note { background: #f3f4f6; padding: 8px 10px; margin: 8px 0 12px; }
img { width: 100%; margin: 8px 0 14px; }
table { width: 100%; border-collapse: collapse; font-size: 7.5pt; margin: 8px 0 14px; }
th, td { border: 1px solid #d1d5db; padding: 3px 4px; vertical-align: top; }
th { background: #eef2ff; text-align: left; }
td.ya { text-align: center; font-weight: bold; }
td.tidak { text-align: center; color: #9ca3af; }
.cover-kicker { color: #0f766e; font-size: 12pt; letter-spacing: 0.04em; }
</style>
</head>
<body>
HTML;

$html .= '<p class="cover-kicker">BUKU PANDUAN</p>';
$html .= '<h1 class="cover">SUKMADES</h1>';
$html .= '<p>Survei Kepuasan Masyarakat atas Layanan Pemerintahan Desa Kabupaten Banyuwangi.</p>';
$html .= '<p class="muted">Buku ini menjelaskan halaman pengunjung dan panel petugas, beserta hak akses setiap peran. Tangkapan layar diambil dari aplikasi yang sedang berjalan pada 26 November 2026. Angka pada gambar mengikuti data yang ada saat itu.</p>';
$html .= '<div class="note">NIK, kata sandi, dan biodata responden tidak dimuat di buku ini. Kolom NIK pada tangkapan formulir dibiarkan kosong.</div>';

$html .= '<h1>1. Cara memakai buku ini</h1>';
$html .= '<p>Bagian depan untuk pengunjung: mencari layanan, membaca standar, melihat hasil, dan mengisi survei. Bagian berikutnya untuk petugas yang masuk ke panel. Bagian terakhir memuat seluruh izin yang terpasang pada enam peran.</p>';
$html .= '<p>Menu yang tampil mengikuti izin akun. Menyembunyikan menu tidak menambah hak. Server tetap menolak permintaan di luar wilayah penugasan.</p>';

$html .= '<h1>2. Masuk ke panel</h1>';
$html .= '<p>Petugas membuka halaman Masuk. Isiannya nama pengguna, bukan alamat email. Tidak ada tautan lupa sandi pada halaman ini. Centang Ingat saya bila perangkat itu dipakai sendiri.</p>';
$html .= '<p>Setelah masuk, akun yang memiliki dasbor diarahkan ke panel operasional. Nama, email, sandi, dan tampilan terang atau gelap diubah lewat Profil di bagian bawah menu.</p>';
$html .= gambar('14-masuk.png');

$html .= '<h1>3. Halaman pengunjung</h1>';
$html .= '<h2>3.1 Beranda</h2>';
$html .= '<p>Beranda adalah pintu masuk. Pengunjung dapat menyaring kecamatan, desa atau kelurahan, dan nama layanan. Di bawahnya ada daftar kecamatan, kategori layanan, layanan yang standarnya sudah terbit, survei yang sedang berjalan, dan ringkasan hasil.</p>';
$html .= '<p>Tombol di kanan atas mengganti tampilan terang, gelap, atau mengikuti sistem. Tautan Masuk membuka panel petugas.</p>';
$html .= gambar('01-beranda.png');

$html .= '<h2>3.2 Direktori kecamatan</h2>';
$html .= '<p>Menu Kecamatan membuka direktori. Setiap kartu memuat nama kecamatan dan jumlah desa serta kelurahan. Contoh bertanda demo tetap dipisah dari direktori ini.</p>';
$html .= gambar('02-direktori.png');

$html .= '<h2>3.3 Desa dan kelurahan dalam satu kecamatan</h2>';
$html .= '<p>Memilih kecamatan menampilkan unit di bawahnya. Desa dan kelurahan adalah jenis unit yang berbeda, bukan sekadar perbedaan nama.</p>';
$html .= gambar('03-kecamatan.png');

$html .= '<h2>3.4 Profil unit</h2>';
$html .= '<p>Halaman unit menampilkan jenisnya, kecamatan induk, dan daftar layanan. Layanan yang surveinya sedang berjalan ditandai.</p>';
$html .= gambar('04-desa.png');

$html .= '<h2>3.5 Standar pelayanan dan skor layanan</h2>';
$html .= '<p>Membuka satu layanan menampilkan jejak lokasi, status survei, skor IPKP dan IPAK tahun berjalan, jumlah pengiriman valid, responden unik, lalu 14 komponen standar pelayanan. Komponen itu isi maklumat layanan, bukan daftar pertanyaan survei.</p>';
$html .= '<p>Skor dihitung dari jawaban tersimpan. Konfigurasi yang belum mencapai target responden tidak masuk skor.</p>';
$html .= gambar('05-standar-publik.png');

$html .= '<h2>3.6 Daftar layanan</h2>';
$html .= '<p>Menu Layanan mengumpulkan seluruh layanan yang dapat dibuka publik. Saringan kecamatan dan kategori mempersempit daftar. Tiap baris menuju halaman standar layanan itu.</p>';
$html .= gambar('06-katalog-layanan.png');

$html .= '<h2>3.7 Hasil survei</h2>';
$html .= '<p>Menu Hasil survei menampilkan indeks kabupaten. Tab IPKP dan IPAK terpisah. Indeks satu instrumen adalah rata-rata nilai rata-rata unsur, dengan bobot yang sama pada tiap unsur, lalu dikalikan 25. IPKP memakai sembilan unsur. IPAK memakai lima unsur.</p>';
$html .= '<p>Predikat mutu pada skala 25 sampai 100:</p>';
$html .= '<ul><li>D (Tidak Baik): 25,00 sampai sebelum 65,00</li><li>C (Kurang Baik): 65,00 sampai sebelum 76,61</li><li>B (Baik): 76,61 sampai sebelum 88,31</li><li>A (Sangat Baik): 88,31 sampai 100,00</li></ul>';
$html .= '<p>Di bawah kartu indeks ada nilai rata-rata unsur, tabel kecamatan, serta tabel desa dan kelurahan. Hanya konfigurasi yang sudah mencapai target yang dihitung.</p>';
$html .= gambar('07-hasil.png');

$html .= '<h2>3.8 Menu Survei</h2>';
$html .= '<p>Menu Survei pada bilah atas membuka daftar bertanda DEMO. Pita kuning menyatakan data pada halaman itu fiktif dan bukan layanan resmi. Tautan di sana menunjukkan status survei contoh: sedang berjalan, belum mulai, selesai, jeda, atau kuota penuh.</p>';
$html .= '<p>Survei resmi dibuka dari kartu di beranda, dari tautan yang dibagikan petugas, atau dari kode QR. Alamatnya memakai token acak, bukan NIK.</p>';
$html .= gambar('08-daftar-survei.png');

$html .= '<h2>3.9 Formulir survei</h2>';
$html .= '<p>Formulir resmi menampilkan nama kabupaten, judul survei, kecamatan, nama layanan, dan unit. Profil dimulai dari NIK 16 digit. Pencarian berjalan sendiri. Bidang lain terkunci sampai hasil pencarian diketahui.</p>';
$html .= '<p>Status pembuktian pemilik NIK tertulis tidak dibuktikan. Data yang diisi pada survei dipakai sebagai data responden. Sistem tidak memeriksa bahwa pengisi adalah pemilik NIK. Seseorang dapat mengisi mewakili pemegang NIK.</p>';
$html .= '<p>Setelah profil lengkap, pertanyaan tampil berurutan. Paket resmi memuat sembilan pertanyaan kepuasan pelayanan, lalu lima pernyataan integritas. Jawaban dikirim sekali. Pengiriman ulang untuk NIK yang sama menunggu 168 jam. Di luar tanggal, saat dijeda, atau saat kuota keras penuh, halaman yang sama menampilkan status, bukan formulir yang seolah masih menerima jawaban.</p>';
$html .= gambar('09-formulir-survei.png');

$html .= '<h2>3.10 Tentang</h2>';
$html .= '<p>Halaman Tentang menjelaskan produk: desa dan kelurahan adalah unit berbeda, satu survei milik satu unit, satu pengiriman menilai satu layanan, dan standar pelayanan tidak dicampur dengan pertanyaan kepuasan.</p>';
$html .= gambar('10-tentang.png');

$html .= '<h2>3.11 Pertanyaan yang sering diajukan</h2>';
$html .= '<p>FAQ publik hanya menampilkan pertanyaan yang sudah diterbitkan petugas. Bila belum ada, halaman menyatakan belum ada pertanyaan yang diterbitkan.</p>';
$html .= gambar('11-faq.png');

$html .= '<h2>3.12 Kontak</h2>';
$html .= '<p>Halaman Kontak pada tangkapan ini masih bertanda demo. Alamat dan surelnya contoh, dan pesan tidak dikirim ke instansi. Formulir nama, email, dan pesan ada di halaman yang sama.</p>';
$html .= gambar('12-kontak.png');

$html .= '<h2>3.13 Kebijakan privasi</h2>';
$html .= '<p>Halaman privasi menjelaskan bahwa NIK tidak ditempatkan pada URL, log, analytics, kode QR, atau penyimpanan peramban. Kunjungan situs dicatat terpisah dari responden survei. Nama, telepon, dan alamat tidak tampil pada daftar publik atau ringkasan hasil.</p>';
$html .= gambar('13-privasi.png');

$html .= '<h1>4. Panel petugas</h1>';
$html .= '<p>Panel memakai menu kiri. Akun pada tangkapan berikut adalah Super Admin Kabupaten, sehingga seluruh kelompok menu tampil. Akun lain hanya melihat menu yang izinnya dimiliki. Contoh menu yang lebih sempit ada di bagian hak akses.</p>';

$html .= '<h2>4.1 Dasbor</h2>';
$html .= '<p>Dasbor menampilkan angka untuk filter tahun, periode, kecamatan, desa atau kelurahan, layanan, dan konfigurasi. Kartu utamanya pengiriman valid, responden unik, IPKP, dan IPAK. Grafik volume dan unsur dapat dilihat bulanan atau mingguan, dan angka grafiknya dapat dibuka sebagai tabel.</p>';
$html .= '<p>Teks di halaman menyatakan angka itu bukan persetujuan publikasi. Konfigurasi yang belum mencapai target tidak masuk agregat.</p>';
$html .= gambar('15-dasbor.png');

$html .= '<h2>4.2 Kategori pelayanan</h2>';
$html .= '<p>Kelompok Jenis Layanan dimulai dari Kategori. Super Admin menambah, mengubah, dan mengaktifkan atau menonaktifkan kategori. Kategori dipakai saat layanan disusun.</p>';
$html .= gambar('16-kategori.png');

$html .= '<h2>4.3 Layanan</h2>';
$html .= '<p>Daftar layanan disaring menurut kecamatan, desa atau kelurahan, status, dan keterisian. Super Admin dan Admin Desa dapat menambah serta mengubah layanan pada wilayahnya. Admin Kecamatan melihat layanan, tanpa tombol ubah.</p>';
$html .= gambar('17-layanan-admin.png');

$html .= '<h2>4.4 Standar pelayanan</h2>';
$html .= '<p>Daftar standar memuat layanan yang sama, lalu tombol Buka menuju naskah. Naskah memuat 14 komponen, di antaranya dasar hukum, persyaratan, prosedur, jangka waktu, biaya, produk, sarana, kompetensi, pengawasan, pengaduan, jumlah pelaksana, jaminan pelayanan, jaminan keamanan, dan evaluasi.</p>';
$html .= '<p>Alurnya draf, diajukan, disetujui atau perlu revisi, lalu dipublikasikan. Naskah yang sudah terbit tidak diedit di tempat. Perubahan membuat revisi baru. Pengaju yang bukan Super Admin tidak menyetujui pengajuannya sendiri.</p>';
$html .= gambar('18-standar.png');
$html .= gambar('18b-standar-detail.png');

$html .= '<h2>4.5 Instrumen</h2>';
$html .= '<p>Kelompok Survey memuat Instrumen dan Konfigurasi. Daftar instrumen menampilkan keluarga yang aktif. Pada data ini ada SPAK versi 1 dan SPKP versi 1, keduanya berstatus aktif.</p>';
$html .= '<p>SPKP adalah survei kepuasan pelayanan dan menghasilkan IPKP. SPAK adalah survei integritas dan menghasilkan IPAK. Keduanya dihitung terpisah. Super Admin dapat membuat draf instrumen. Mengaktifkan rilis juga hanya pada Super Admin.</p>';
$html .= '<p>Kalimat pada layar masih berbunyi kategori mutu belum dikunci. Perhitungan yang dipakai dasbor dan hasil publik mengikuti pita mutu pada bagian 3.7.</p>';
$html .= gambar('19-instrumen.png');

$html .= '<h2>4.6 Konfigurasi survei</h2>';
$html .= '<p>Satu konfigurasi milik satu desa atau kelurahan dan satu layanan. Menyimpan konfigurasi langsung membuat halaman survei dapat diakses. Hasil agregat tidak ikut terbit karena survei dibuka.</p>';
$html .= '<p>Daftar menampilkan target, realisasi responden unik, tanggal mulai dan selesai, serta periode. Tombol pada baris membuka, mengubah, menghapus, menyalin tautan, atau mengunduh QR, sesuai izin.</p>';
$html .= gambar('20-konfigurasi.png');
$html .= '<p>Formulir memuat unit, nama, kode yang dibuat server, tanggal, target responden unik, populasi bila diketahui, dan layanan yang standarnya sudah terbit. Hari selesai dihitung sampai akhir hari WIB. Jeda dan lanjut hanya untuk Super Admin. Menjeda menghentikan jawaban baru tanpa menghapus alamat survei. Melanjutkan membuka penerimaan lagi.</p>';
$html .= gambar('21-konfigurasi-detail.png');

$html .= '<h2>4.7 Laporan</h2>';
$html .= '<p>Laporan memakai filter yang sama dengan dasbor dan menampilkan kartu pengiriman, responden unik, IPKP, dan IPAK. PDF SPKP, PDF SPAK, dan matriks Excel disusun lewat antrean. Matriks tersedia pada kabupaten, kecamatan, serta desa atau kelurahan.</p>';
$html .= '<p>Menyimpan cuplikan dan menerbitkan cuplikan hanya ada pada Super Admin. Angka publik tetap membaca pengiriman terhitung pada konfigurasi yang sudah mencapai target, terpisah dari cuplikan panel.</p>';
$html .= gambar('22-laporan.png');

$html .= '<h2>4.8 Kritik dan saran</h2>';
$html .= '<p>Masukan bebas dari survei masuk ke Kritik dan Saran. Petugas menyaring status, kategori, prioritas, wilayah, pertanyaan, sumber, dan tanggal. Baris yang dipilih dapat ditriase, diselesaikan, diarsipkan, atau ditugaskan, bila izinnya ada. Pada tangkapan ini belum ada baris.</p>';
$html .= gambar('23-kritik-saran.png');

$html .= '<h2>4.9 Alasan nilai rendah</h2>';
$html .= '<p>Alasan yang menyertai nilai rendah dikelola di halaman terpisah, dengan saringan dan tindakan massal yang sama. Isi alasan tidak digabung dengan identitas responden pada halaman publik.</p>';
$html .= gambar('24-alasan-nilai-rendah.png');

$html .= '<h2>4.10 Tindak lanjut</h2>';
$html .= '<p>Tugas perbaikan dibuat dengan wilayah, prioritas, judul, tenggat WIB, dan uraian. Daftar di bawahnya disaring menurut status, petugas, jatuh tempo, dan wilayah. Admin Kecamatan dapat membuat, mengubah, dan membuka kembali tugas pada kecamatannya. Reviewer dapat memverifikasi. Pimpinan melihat tanpa mengubah.</p>';
$html .= gambar('25-tindak-lanjut.png');

$html .= '<h2>4.11 Statistik pengunjung</h2>';
$html .= '<p>Statistik ini menghitung tayangan halaman, sesi, dan estimasi peramban. Angka itu bukan responden survei dan bukan orang unik. Saringan mencakup rentang, tren harian atau bulanan, wilayah, dan jenis halaman.</p>';
$html .= gambar('26-statistik.png');

$html .= '<h2>4.12 FAQ petugas</h2>';
$html .= '<p>Super Admin menyusun kategori, menulis draf pertanyaan dan jawaban, lalu menerbitkan atau mengarsipkan. Halaman publik hanya membaca yang terbit. Contoh demo tidak disalin ke daftar ini.</p>';
$html .= gambar('27-faq-admin.png');

$html .= '<h2>4.13 Pengguna</h2>';
$html .= '<p>Manajemen pengguna hanya tampil untuk Super Admin. Daftar memuat nama tampilan dan nama pengguna, serta tombol ubah, detail, reset sandi, dan sakelar aktif. Akun baru mendapat satu atau lebih penugasan. Satu penugasan memuat satu peran dan wilayahnya. Izin dari penugasan lain tidak dipinjam untuk wilayah lain.</p>';
$html .= gambar('28-pengguna.png');

$html .= '<h2>4.14 Peran dan izin</h2>';
$html .= '<p>Layar Peran dan izin menampilkan matriks. Sakelar yang menyala adalah izin pada template peran itu. Mengubah sakelar mengubah template. Wilayah tetap diatur pada penugasan pengguna, bukan pada peran.</p>';
$html .= gambar('29-peran.png');

$html .= '<h2>4.15 Kelurahan dan desa</h2>';
$html .= '<p>Menu Kelurahan/Desa mengelola unit operasional: nama, kecamatan induk, dan jenis desa atau kelurahan. Mengelola wilayah, termasuk menambah dan mengubah, hanya pada Super Admin.</p>';
$html .= gambar('30-wilayah.png');

$html .= '<h2>4.16 Masterdata</h2>';
$html .= '<p>Pendidikan dan pekerjaan adalah pilihan pada profil responden. Wilayah administrasi adalah katalog domisili bertingkat: provinsi, kabupaten, kecamatan, lalu kelurahan atau desa. Katalog ini terpisah dari unit layanan pada menu Kelurahan/Desa. Mengelolanya hanya pada Super Admin.</p>';
$html .= gambar('31-pendidikan.png');
$html .= gambar('32-pekerjaan.png');
$html .= gambar('33-wilayah-administrasi.png');

$html .= '<h2>4.17 Jejak audit</h2>';
$html .= '<p>Riwayat akses mencatat masuk, keluar, penolakan akses, dan pembukaan identitas. Audit operasional mencatat perubahan data, misalnya layanan, standar, dan katalog. Keduanya hanya dibaca. Ekspor jejak tersedia bagi Auditor dan Super Admin. Melihat identitas responden tercatat tersendiri dan tidak terbuka hanya karena seseorang dapat membaca laporan.</p>';
$html .= gambar('34-riwayat-akses.png');
$html .= gambar('35-audit-operasional.png');

$html .= '<h2>4.18 Profil, keamanan, dan tampilan</h2>';
$html .= '<p>Profil mengubah nama dan email akun yang sedang masuk. Keamanan mengubah kata sandi setelah kata sandi sekarang dikonfirmasi. Tampilan memilih terang, gelap, atau sistem. Tombol yang sama juga ada di pojok panel. Keluar mengakhiri sesi.</p>';
$html .= gambar('36-profil.png');

$html .= '<h1>5. Hak akses</h1>';
$html .= '<p>Enam peran adalah template. Cakupan wilayah ada pada penugasan: kabupaten mencakup turunannya, kecamatan mencakup desa dan kelurahan di bawahnya, dan desa atau kelurahan hanya mencakup dirinya.</p>';
$html .= '<ul>';
$html .= '<li><b>Super Admin Kabupaten</b> memegang seluruh izin, termasuk jeda dan lanjut survei, cuplikan laporan, publikasi hasil, pembatalan jawaban, identitas responden, pengguna, wilayah, katalog, dan instrumen.</li>';
$html .= '<li><b>Admin Kecamatan</b> memantau layanan, standar, konfigurasi, laporan, masukan, tindak lanjut, dan statistik pada kecamatan yang ditugaskan. Peran ini tidak membuat layanan, tidak menjeda survei, dan tidak mengelola pengguna.</li>';
$html .= '<li><b>Admin Desa</b> mengelola layanan, draf standar, dan konfigurasi survei pada unitnya, serta masukan dan tindak lanjut. Peran ini tidak meninjau pengajuannya sendiri dan tidak menjeda survei.</li>';
$html .= '<li><b>Reviewer</b> meninjau standar dan konfigurasi, serta memverifikasi tindak lanjut, pada wilayah penugasannya.</li>';
$html .= '<li><b>Pimpinan</b> membaca dasbor, layanan, standar, laporan, masukan, tindak lanjut, konfigurasi, dan statistik. Peran ini tidak mengubah data.</li>';
$html .= '<li><b>Auditor</b> membaca laporan dan kedua jejak audit, serta dapat mengekspornya. Peran ini tidak mengubah data operasional.</li>';
$html .= '</ul>';
$html .= '<p>Gambar berikut adalah menu Admin Kecamatan Blimbingsari. Kelompok pengguna, masterdata, audit, instrumen, kategori, dan FAQ tidak tampil. Angka dasbor hanya mencakup kecamatan itu.</p>';
$html .= gambar('37-menu-kecamatan.png');
$html .= '<p>Tabel berikut adalah template yang terpasang. Ya berarti izin itu ada pada peran. Tanda hubung berarti tidak ada. Super Admin tetap dapat mengubah sakelar di layar Peran dan izin. Perubahan itu mengganti template untuk penugasan yang memakai peran tersebut.</p>';
$html .= '<table>'.$head.$body.'</table>';

$html .= '<h1>6. Hal yang perlu diingat</h1>';
$html .= '<ul>';
$html .= '<li>Waktu yang dilihat pengguna memakai WIB. Penyimpanan waktu di basis data memakai UTC.</li>';
$html .= '<li>Membuka survei tidak sama dengan menerbitkan cuplikan panel.</li>';
$html .= '<li>Hasil publik membaca jawaban terhitung pada konfigurasi yang sudah mencapai target.</li>';
$html .= '<li>IPKP dan IPAK tidak digabung. Keduanya memakai bobot unsur yang sama, lalu dikalikan 25.</li>';
$html .= '<li>Jeda, lanjut, cuplikan, dan penerbitan hasil pada template awal hanya dimiliki Super Admin.</li>';
$html .= '<li>Membaca laporan tidak membuka NIK, nama, alamat, atau kontak responden.</li>';
$html .= '<li>Pengiriman ulang untuk responden yang sama menunggu 168 jam.</li>';
$html .= '</ul>';
$html .= '<p class="muted">Akhir buku panduan.</p>';
$html .= '</body></html>';

$options = new Options;
$options->set('isRemoteEnabled', false);
$options->set('defaultFont', 'DejaVu Sans');
$options->setChroot(dirname(__DIR__, 2));

$pdf = new Dompdf($options);
$pdf->loadHtml($html);
$pdf->setPaper('A4');
$pdf->render();

$target = dirname(__DIR__).'/panduan-pengguna-sukmades.pdf';
file_put_contents($target, $pdf->output());
echo 'tertulis '.filesize($target).' byte'.PHP_EOL;
