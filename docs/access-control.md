# Kendali akses

Tahap 4A memakai Spatie Laravel Permission 8.3 sebagai katalog role dan permission. Teams dimatikan. `register_permission_check_method` dimatikan. Model `User` tidak memakai `HasRoles`, dan pemeriksaan operasional tidak memakai `$user->can()` Spatie atau `$user->assignRole()`.

## Penugasan berscope

Izin efektif berasal dari satu baris `access_assignments` yang aktif:

- role pada baris itu memuat permission yang diminta, dan
- wilayah pada baris yang sama mencakup resource.

Permission dari penugasan lain tidak digabung dengan wilayah penugasan lain. Reviewer di Kecamatan A dan Pimpinan di Kecamatan B tidak dapat meninjau di Kecamatan B.

Policy dan kueri membaca `App\Domain\Access\EffectiveAccess`. Daftar wilayah dihitung sebelum `count` atau paginasi. ID dari peramban diperiksa ulang di server.

`auth.access.menu` hanya petunjuk menu. Gabungan nama permission itu bukan pemberian izin.

Wilayah kabupaten mencakup dirinya dan turunannya. Kecamatan mencakup dirinya dan desa atau kelurahan di bawahnya. Desa dan kelurahan hanya mencakup dirinya.

## Role awal

Role adalah template. Cakupan wilayah ada pada penugasan, bukan pada role.

| Role | Wilayah yang sah | Tugas |
| --- | --- | --- |
| Super Admin Kabupaten | kabupaten | Master wilayah, katalog akses, pengguna, dan administrasi kabupaten |
| Admin Kecamatan | kecamatan | Pemantauan dan laporan wilayah yang ditugaskan |
| Admin Desa | desa atau kelurahan | Layanan, draf, pengajuan review, dan tindak lanjut unitnya |
| Reviewer | kabupaten, kecamatan, desa, atau kelurahan | Antrean review sesuai scope |
| Pimpinan | kabupaten, kecamatan, desa, atau kelurahan | Dasbor, laporan, ekspor agregat, dan melihat tindak lanjut |
| Auditor | kabupaten, kecamatan, desa, atau kelurahan | Jejak audit dan laporan. Tidak mengubah data |

Super Admin tidak melewati empat mata, tidak membuka identitas, dan tidak memegang jeda, publikasi hasil, atau pembatalan jawaban.

Pengaju tidak dapat menyetujui pengajuan sendiri, meskipun penugasan lain pada pengguna yang sama memuat izin review.

## Matrix template

Tanda ya adalah izin yang dipasang seeder. Tanda tidak berarti tidak ada pada template. Baris menunggu ada di katalog, tetapi seeder tidak memasangnya dan perubahan matrix menolaknya sampai keputusan terpisah.

| Permission | Super Admin | Admin Kecamatan | Admin Desa | Reviewer | Pimpinan | Auditor |
| --- | --- | --- | --- | --- | --- | --- |
| dashboard.view | ya | ya | ya | ya | ya | ya |
| territories.view | ya | ya | ya | ya | ya | ya |
| territories.manage | ya | tidak | tidak | tidak | tidak | tidak |
| users.view | ya | tidak | tidak | tidak | tidak | tidak |
| users.create | ya | tidak | tidak | tidak | tidak | tidak |
| users.update | ya | tidak | tidak | tidak | tidak | tidak |
| users.disable | ya | tidak | tidak | tidak | tidak | tidak |
| access.manage | ya | tidak | tidak | tidak | tidak | tidak |
| services.view | ya | tidak | ya | tidak | tidak | tidak |
| services.create | ya | tidak | ya | tidak | tidak | tidak |
| services.update | ya | tidak | ya | tidak | tidak | tidak |
| services.archive | ya | tidak | ya | tidak | tidak | tidak |
| service_categories.view | ya | tidak | tidak | tidak | tidak | tidak |
| service_categories.manage | ya | tidak | tidak | tidak | tidak | tidak |
| catalogs.view | ya | tidak | tidak | tidak | tidak | tidak |
| catalogs.manage | ya | tidak | tidak | tidak | tidak | tidak |
| standards.view | ya | tidak | ya | ya | tidak | tidak |
| standards.create | ya | tidak | ya | tidak | tidak | tidak |
| standards.update | ya | tidak | ya | tidak | tidak | tidak |
| standards.submit | tidak | tidak | ya | tidak | tidak | tidak |
| standards.review | tidak | tidak | tidak | ya | tidak | tidak |
| standards.publish | tidak | tidak | tidak | tidak | tidak | tidak |
| survey_configs.view | ya | ya | ya | ya | ya | ya |
| survey_configs.create | ya | tidak | ya | tidak | tidak | tidak |
| survey_configs.update | ya | tidak | tidak | tidak | tidak | tidak |
| survey_configs.delete | ya | tidak | tidak | tidak | tidak | tidak |
| survey_configs.submit | tidak | tidak | tidak | tidak | tidak | tidak |
| survey_configs.review | tidak | tidak | tidak | tidak | tidak | tidak |
| survey_configs.publish | tidak | tidak | tidak | tidak | tidak | tidak |
| survey_configs.pause | menunggu | menunggu | menunggu | menunggu | menunggu | menunggu |
| survey_configs.resume | menunggu | menunggu | menunggu | menunggu | menunggu | menunggu |
| responses.view | ya | tidak | tidak | tidak | tidak | tidak |
| responses.invalidate | menunggu | menunggu | menunggu | menunggu | menunggu | menunggu |
| responses.restore | menunggu | menunggu | menunggu | menunggu | menunggu | menunggu |
| respondents.identity.view | tidak | tidak | tidak | tidak | tidak | tidak |
| respondents.identity.export | tidak | tidak | tidak | tidak | tidak | tidak |
| reports.view | ya | ya | tidak | tidak | ya | ya |
| reports.export | tidak | ya | tidak | tidak | ya | tidak |
| reports.snapshot | menunggu | menunggu | menunggu | menunggu | menunggu | menunggu |
| report_publications.submit | menunggu | menunggu | menunggu | menunggu | menunggu | menunggu |
| report_publications.approve | menunggu | menunggu | menunggu | menunggu | menunggu | menunggu |
| report_publications.publish | menunggu | menunggu | menunggu | menunggu | menunggu | menunggu |
| followups.view | ya | ya | ya | tidak | ya | tidak |
| followups.manage | tidak | tidak | ya | tidak | tidak | tidak |
| audits.view | ya | tidak | tidak | tidak | tidak | ya |
| components.view | ya | tidak | tidak | tidak | tidak | tidak |
| integrations.manage | ya | tidak | tidak | tidak | tidak | tidak |

`reports.export` adalah ekspor agregat. `respondents.identity.export` adalah ekspor yang memuat identitas. Keduanya terpisah. Identitas tidak dipasang pada template Super Admin. Setiap pembukaan identitas menulis jejak audit tanpa NIK.

Hak operasional Admin Kecamatan di luar pemantauan dan laporan hanya ada bila matrix yang disetujui memasangnya.

## Usulan yang belum menjadi keputusan

D-014 tetap terbuka. Usulan berikut hanya dicatat agar penugasan nanti punya nama permission. Usulan ini tidak dipasang pada role produksi.

- Admin Desa menjeda dan melanjutkan konfigurasi unitnya.
- Reviewer menyetujui publikasi hasil.
- Super Admin melakukan override beralasan.
- Pengaju tidak menyetujui pengajuan sendiri.

Pembatalan dan pemulihan jawaban memakai prinsip yang sama: permission `responses.invalidate` dan `responses.restore` ada, tetapi tidak diberikan sampai wewenangnya ditetapkan.

## Penegakan

Halaman operasional ada di `/admin` dan membutuhkan login, surel terverifikasi, serta satu penugasan aktif. Setelah masuk, akun yang punya penugasan aktif dibuka di `/admin`, dengan menu sesuai izin peran. Pengguna tanpa penugasan ditolak dari `/admin`. Pendaftaran publik dan lupa kata sandi ditutup. Akun serta reset kata sandi dibuat oleh Super Admin. Pembaruan profil tidak menerima role, permission, atau wilayah. Formulir tambah pengguna di panel menerima peran dan wilayah; server menolak kombinasi yang tidak sah. Sakelar status hanya mengubah `disabled_at` dan tidak mencabut penugasan.

Pengguna tidak dapat menugaskan role kepada dirinya sendiri dan tidak dapat mengubah template role yang sedang ia pegang. Penugasan diperiksa terhadap jenis wilayah. Induk kecamatan harus kabupaten. Induk desa atau kelurahan harus kecamatan.

Penugasan Super Admin terakhir tidak dapat dicabut, dan akun Super Admin terakhir tidak dapat dinonaktifkan, bila belum ada akun pemulihan lain. Pemulihan memakai:

```bash
php artisan access:bootstrap-super-admin pengguna@contoh.go.id --code=KODE-KABUPATEN --territory-name="Nama kabupaten"
```

Password hanya dibaca dari `SUKMADES_BOOTSTRAP_PASSWORD`. Perintah gagal bila variabel itu kosong. Password tidak ditulis di repository. Menjalankan ulang perintah tidak mengganti password akun yang sudah ada.

Perubahan role atau penugasan memanggil `PermissionRegistrar::forgetCachedPermissions()`. Job ekspor menyimpan cakupan dan cutoff, lalu memeriksa izin lagi saat dijalankan. Bila izin sudah dicabut, berkas dihapus dan status menjadi ditolak. Unduhan tetap lewat route yang memeriksa izin tersimpan. URL bertanda tangan tidak menggantikan pemeriksaan itu.

## Demo

`/demo/admin` hanya terbuka pada lingkungan di `SUKMADES_DEMO_ENVIRONMENTS` (bawaan `local,testing`). Di luar itu rute menjawab 404. Halaman demo memuat fixture sintetis dan tidak membaca tabel operasional. Pengalih role demo ada di `sessionStorage` peramban dan tidak mengubah session pengguna operasional.

Katalog komponen ada pada mode demo yang terisolasi. Permission `components.view` belum membuka katalog operasional.
