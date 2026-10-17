# Status integrasi

## Smartkampung

D-027 mengisi method `GET`, NIK pada path, header `X-App-Name` dan `X-Api-Key`, serta peta objek `data` pada respons `status` `success`. Bentuk tidak ditemukan belum teramati. Respons 401 yang diamati memakai `status` `unauthorized`. Tidak ada header batas laju pada respons itu. D-028 menerjemahkan `jenis_kelamin` 1 dan 2.

Endpoint dan nama aplikasi sudah diketahui. API key hanya dibaca dari environment. `.env.example` memuat nilai kosong. Kunci tidak ditulis di source, log, fixture, atau dokumen.

Container mengikat `SmartkampungPopulationProvider` dan mengirim GET bila kunci serta endpoint HTTPS ada. HTTP 401 membuka isian manual dengan status `unauthorized`. Body non-sukses, timeout, dan respons tidak valid tidak membuka isian. `UnconfirmedPopulationProvider` tetap dipakai hanya bila kontrak wire kosong.

Pengujian memakai `Http::fake` dengan data fiktif dan `MockPopulationProvider`. Uji tidak memanggil jaringan.

Lookup dan kirim survei dibatasi di aplikasi, terpisah dari header batas laju API kependudukan yang tidak ada. Kunci subjek adalah hash dari token survei dan HMAC NIK, bukan NIK mentah. Batas subjek 30 pencarian dan 20 kirim per menit. Batas jaringan 120 per menit per aksi, sehingga banyak warga pada satu jaringan tidak sekaligus tertahan. Kelebihan menjawab 429 dengan `Retry-After`.

Pada 13 Oktober 2026 panggilan langsung masih ditolak server dengan pesan `Authentication failed: App not found`. Data penduduk dari API belum dapat diisi sampai penolakan itu berubah.

## Kunci identitas

`SUKMADES_NIK_CIPHER_KEY` dan `SUKMADES_LOOKUP_HMAC_KEY` dibaca dari environment. Keduanya kosong di `.env.example`, harus berbeda satu sama lain, dan harus berbeda dari `APP_KEY`. Tidak ada fallback ke `APP_KEY`. Nilai kunci tidak dicatat di dokumen ini.
