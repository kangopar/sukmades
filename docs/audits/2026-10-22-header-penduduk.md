# Audit header penduduk

- Waktu: 22 Oktober 2026, 18:53 WIB
- Pemicu: situs menolak pencarian penduduk, sementara Postman dan SIPP memakai endpoint yang sama dan diterima.
- Cakupan: `SmartkampungPopulationProvider`, `config/smartkampung.php`, tes lookup, D-039, dan catatan integrasi.

## Pemeriksaan

- SIPP mengirim `GET {endpoint}/{nik}` dengan header `ApiKey` dan `AppName` di `SmartKampungClient`.
- SUKMADES sebelumnya mengirim `X-Api-Key` dan `X-App-Name`. Server menjawab HTTP 401, `status` `unauthorized`, pesan `Authentication failed: App not found`.
- Setelah header disamakan, panggilan lokal memakai NIK uji 16 digit. Server menjawab HTTP 404, `status` `error`, pesan `Penduduk tidak ditemukan`, dan `data` null. Biodata dan kunci tidak dicatat.
- Bentuk 404 itu dipetakan ke `not_found` dan membuka isian manual. Body `error` tanpa HTTP 404 tetap mengunci penyimpanan.
- `php -l` pada provider dan konfigurasi lulus. Pint pada provider, konfigurasi, dan tes lookup lulus.
- PHPUnit tidak dijalankan. Koneksi `sukmades_testing` ditolak, kode 2002. Basis operasional tidak dipakai.

## Temuan

Tidak ada temuan baru pada kode lokal. Berkas provider belum terunggah ke `sukmades.banyuwangikab.go.id`. Hosting yang masih mengirim header berawalan `X-` tetap ditolak.

## Yang tidak dijalankan

PHPUnit `test_population_success_maps_catalog_fields_and_hides_biodata` dan `test_missing_resident_response_opens_manual_entry` tidak dijalankan karena basis uji tidak tersambung. Pemeriksaan peramban pada situs produksi tidak dijalankan. NIK warga tidak dikirim.

Tidak ditemukan masalah pada cakupan dan pemeriksaan yang dijalankan.
