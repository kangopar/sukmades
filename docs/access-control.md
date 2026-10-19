# Kendali akses

Tahap 4A memakai Spatie Laravel Permission 8.3 sebagai katalog role dan permission. Teams dimatikan. `register_permission_check_method` dimatikan. Model `User` tidak memakai `HasRoles`, dan pemeriksaan operasional tidak memakai `$user->can()` Spatie atau `$user->assignRole()`. Tahap 11 tidak mengubah matriks ini.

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
| Admin Kecamatan | kecamatan | Pemantauan, laporan, dan koordinasi tindak lanjut wilayah yang ditugaskan |
| Admin Desa | desa atau kelurahan | Layanan, draf, pengajuan review, dan tindak lanjut unitnya |
| Reviewer | kabupaten, kecamatan, desa, atau kelurahan | Antrean review dan verifikasi tugas yang ditugaskan |
| Pimpinan | kabupaten, kecamatan, desa, atau kelurahan | Dasbor, laporan, ekspor agregat, dan melihat tindak lanjut |
| Auditor | kabupaten, kecamatan, desa, atau kelurahan | Jejak audit dan laporan. Tidak mengubah data |

D-037 memberi Super Admin aktif seluruh izin katalog pada wilayah penugasannya, termasuk identitas, jeda, cuplikan, publikasi hasil, dan pembatalan jawaban. Akun nonaktif tetap ditolak. Role lain tidak menerima izin itu secara otomatis.

Pengaju yang bukan Super Admin tidak dapat menyetujui pengajuan sendiri. Super Admin dapat menyetujui miliknya sendiri hanya bila alasan override diisi dan jejak `review.override` tercatat.

## Matrix template

Tanda ya adalah izin yang dipasang seeder. Tanda tidak berarti tidak ada pada template. Izin D-014 pada role selain Super Admin ditolak oleh matrix.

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
| services.view | ya | ya | ya | tidak | ya | ya |
| services.create | ya | tidak | ya | tidak | tidak | tidak |
| services.update | ya | tidak | ya | tidak | tidak | tidak |
| services.archive | ya | tidak | ya | tidak | tidak | tidak |
| service_categories.view | ya | tidak | tidak | tidak | tidak | tidak |
| service_categories.manage | ya | tidak | tidak | tidak | tidak | tidak |
| catalogs.view | ya | tidak | tidak | tidak | tidak | tidak |
| catalogs.manage | ya | tidak | tidak | tidak | tidak | tidak |
| standards.view | ya | ya | ya | ya | ya | ya |
| standards.create | ya | tidak | ya | tidak | tidak | tidak |
| standards.update | ya | tidak | ya | tidak | tidak | tidak |
| standards.submit | ya | tidak | ya | tidak | tidak | tidak |
| standards.review | ya | tidak | tidak | ya | tidak | tidak |
| standards.publish | ya | tidak | tidak | tidak | tidak | tidak |
| instruments.view | ya | ya | ya | ya | ya | ya |
| instruments.create | ya | tidak | tidak | tidak | tidak | tidak |
| instruments.update | ya | tidak | tidak | tidak | tidak | tidak |
| instruments.review | ya | tidak | tidak | ya | tidak | tidak |
| instruments.activate | ya | tidak | tidak | tidak | tidak | tidak |
| instruments.archive | ya | tidak | tidak | tidak | tidak | tidak |
| survey_configs.view | ya | ya | ya | ya | ya | ya |
| survey_configs.create | ya | tidak | ya | tidak | tidak | tidak |
| survey_configs.update | ya | tidak | tidak | tidak | tidak | tidak |
| survey_configs.delete | ya | tidak | tidak | tidak | tidak | tidak |
| survey_configs.submit | ya | tidak | tidak | tidak | tidak | tidak |
| survey_configs.review | ya | tidak | tidak | ya | tidak | tidak |
| survey_configs.publish | ya | tidak | tidak | tidak | tidak | tidak |
| survey_configs.pause | ya | tidak | tidak | tidak | tidak | tidak |
| survey_configs.resume | ya | tidak | tidak | tidak | tidak | tidak |
| responses.view | ya | tidak | tidak | tidak | tidak | tidak |
| responses.invalidate | ya | tidak | tidak | tidak | tidak | tidak |
| responses.restore | ya | tidak | tidak | tidak | tidak | tidak |
| respondents.identity.view | ya | tidak | tidak | tidak | tidak | tidak |
| respondents.identity.export | ya | tidak | tidak | tidak | tidak | tidak |
| reports.view | ya | ya | ya | tidak | ya | ya |
| reports.export | ya | ya | ya | tidak | ya | ya |
| reports.snapshot | ya | tidak | tidak | tidak | tidak | tidak |
| report_publications.submit | ya | tidak | tidak | tidak | tidak | tidak |
| report_publications.approve | ya | tidak | tidak | tidak | tidak | tidak |
| report_publications.publish | ya | tidak | tidak | tidak | tidak | tidak |
| followups.view | ya | ya | ya | ya | ya | ya |
| followups.create | ya | ya | tidak | tidak | tidak | tidak |
| followups.update | ya | ya | ya | tidak | tidak | tidak |
| followups.verify | ya | tidak | tidak | ya | tidak | tidak |
| followups.reopen | ya | ya | tidak | tidak | tidak | tidak |
| followups.manage | ya | tidak | ya | tidak | tidak | tidak |
| feedback.view | ya | ya | ya | ya | ya | ya |
| feedback.triage | ya | ya | ya | tidak | tidak | tidak |
| feedback.assign | ya | ya | tidak | tidak | tidak | tidak |
| audits.view | ya | tidak | tidak | tidak | tidak | ya |
| audits.export | ya | tidak | tidak | tidak | tidak | ya |
| audits.global.view | ya | tidak | tidak | tidak | tidak | tidak |
| faqs.view | ya | tidak | tidak | tidak | tidak | tidak |
| faqs.manage | ya | tidak | tidak | tidak | tidak | tidak |
| faqs.publish | ya | tidak | tidak | tidak | tidak | tidak |
| analytics.view | ya | ya | ya | tidak | ya | ya |
| components.view | ya | tidak | tidak | tidak | tidak | tidak |
| integrations.manage | ya | tidak | tidak | tidak | tidak | tidak |

`reports.view` hanya membaca agregat. `reports.export` mengunduh PDF, Excel, dan CSV agregat. `respondents.identity.view` serta `respondents.identity.export` terpisah dari keduanya. Identitas ada pada template Super Admin sejak D-037 dan tidak dipasang pada role lain. Setiap pembukaan identitas menulis jejak audit tanpa NIK. Jejak tanpa `territory_id` hanya masuk daftar bila pemegang punya `audits.global.view`.

Sejak tahap 9F, `audits.export` ada pada Super Admin dan Auditor. Ekspor mengikuti wilayah penugasan yang sama dengan `audits.view`. Baris tanpa wilayah ikut syarat `audits.global.view`. Halaman riwayat dan audit operasional tidak mengubah atau menghapus isi jejak. Jangka simpan belum dikunci sebagai ketentuan hukum. Cadangan jejak ikut cadangan basis data. Berkas CSV ekspor di disk privat ditandai kedaluwarsa setelah 7 hari. Tidak ada perintah pembersih, dan pembersihan baris tidak dijalankan.

Sejak tahap 9G, Super Admin mengelola FAQ. Role lain tidak menerima `faqs.view`, `faqs.manage`, atau `faqs.publish`. Halaman publik hanya menampilkan status terbit.

Sejak tahap 9H, `analytics.view` ada pada Super Admin, Admin Kecamatan, Admin Desa, Pimpinan, dan Auditor. Reviewer tidak menerima izin itu. Angka mengikuti wilayah penugasan. Halaman tanpa pemilik wilayah, termasuk beranda, hanya masuk cakupan penugasan kabupaten. Lalu lintas beranda tidak disalin ke tiap desa.

Hak operasional Admin Kecamatan di luar pemantauan dan laporan hanya ada bila matrix yang disetujui memasangnya. Sejak tahap 9E.1, Admin Kecamatan melihat, mentriase, dan menugaskan case masukan pada scope-nya. Admin Desa melihat dan mentriase, tanpa menugaskan petugas. Reviewer, Pimpinan, dan Auditor membaca case pada scope tanpa mengubah penanganan. Identitas responden tetap memakai `respondents.identity.view`.

Sejak tahap 9E.2, Admin Kecamatan membuat, memperbarui, dan membuka kembali tugas pada scope. Admin Desa memperbarui progres dan bukti unitnya. Reviewer memverifikasi tugas yang ditunjuk dan tidak menyelesaikan tugas yang ia kerjakan sendiri. Pimpinan dan Auditor hanya membaca. Super Admin dapat seluruh operasi katalog, termasuk `followups.manage`. Bila Super Admin menjadi pelaksana dan tetap menyelesaikan tugas, alasan override dicatat.

## Usulan yang belum menjadi keputusan

D-014 tetap terbuka untuk role selain Super Admin. D-037 memasang jeda, lanjut, cuplikan, publikasi hasil, pembatalan, dan pemulihan pada template Super Admin. Usulan berikut belum dipasang pada role lain:

- Admin Desa menjeda dan melanjutkan konfigurasi unitnya.
- Reviewer menyetujui publikasi hasil.

Override beralasan Super Admin sudah berjalan pada peninjauan milik sendiri. Pengaju yang bukan Super Admin tetap tidak menyetujui pengajuan sendiri. Matrix menolak izin D-014 pada role selain Super Admin.

## Penegakan

Halaman operasional ada di `/admin` dan membutuhkan login, surel terverifikasi, serta satu penugasan aktif. Setelah masuk, akun yang punya penugasan aktif dibuka di `/admin`, dengan menu sesuai izin peran. Pengguna tanpa penugasan ditolak dari `/admin`. Pendaftaran publik dan lupa kata sandi ditutup. Akun serta reset kata sandi dibuat oleh Super Admin. Pembaruan profil tidak menerima role, permission, atau wilayah. Formulir tambah pengguna di panel menerima peran dan wilayah; server menolak kombinasi yang tidak sah. Sakelar status hanya mengubah `disabled_at` dan tidak mencabut penugasan.

Pengguna tidak dapat menugaskan role kepada dirinya sendiri dan tidak dapat mengubah template role yang sedang ia pegang. Penugasan diperiksa terhadap jenis wilayah. Induk kecamatan harus kabupaten. Induk desa atau kelurahan harus kecamatan.

Penugasan Super Admin terakhir tidak dapat dicabut, dan akun Super Admin terakhir tidak dapat dinonaktifkan, bila belum ada akun pemulihan lain. Pemulihan memakai:

```bash
php artisan access:bootstrap-super-admin pengguna@contoh.go.id --code=KODE-KABUPATEN --territory-name="Nama kabupaten"
```

Password hanya dibaca dari `SUKMADES_BOOTSTRAP_PASSWORD`. Perintah gagal bila variabel itu kosong. Password tidak ditulis di repository. Menjalankan ulang perintah tidak mengganti password akun yang sudah ada.

Perubahan role atau penugasan memanggil `PermissionRegistrar::forgetCachedPermissions()`. Cache izin proses yang sama juga mengikuti jumlah baris `role_has_permissions`, supaya pemberian izin baru terlihat tanpa menunggu proses mati. Job ekspor menyimpan cakupan dan cutoff, lalu memeriksa izin lagi saat dijalankan. Bila izin sudah dicabut, berkas dihapus dan status menjadi ditolak. Unduhan tetap lewat route yang memeriksa izin tersimpan. URL bertanda tangan tidak menggantikan pemeriksaan itu.

## Demo

`/demo/admin` hanya terbuka pada lingkungan di `SUKMADES_DEMO_ENVIRONMENTS` (bawaan `local,testing`). Di luar itu rute menjawab 404. Halaman demo memuat fixture sintetis dan tidak membaca tabel operasional. Pengalih role demo ada di `sessionStorage` peramban dan tidak mengubah session pengguna operasional.

Katalog komponen ada pada mode demo yang terisolasi. Permission `components.view` belum membuka katalog operasional.
