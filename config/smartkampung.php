<?php

declare(strict_types=1);

return [
    'endpoint' => env('SMARTKAMPUNG_ENDPOINT', 'https://bsid-smartkampung.banyuwangikab.go.id/penduduk'),
    'app_name' => env('SMARTKAMPUNG_APP_NAME', 'skm-organisasi'),
    'api_key' => env('SMARTKAMPUNG_API_KEY', ''),
    'timeout_seconds' => 10,
    'birth_date_allowed' => false,
    /*
     * Bentuk sukses dan jalur NIK dikonfirmasi pada D-027.
     * Respons selain sukses tidak dianggap tidak ditemukan.
     * Header aplikasi dan kunci dikirim, tetapi server masih menolaknya pada 13 Oktober 2026.
     */
    'http_method' => 'GET',
    'nik_placement' => 'path',
    'auth_placement' => 'header:X-Api-Key',
    'app_name_placement' => 'header:X-App-Name',
    'found_shape' => 'status=success;data=object',
    'not_found_shape' => 'belum-teramati',
    'error_shape' => 'http=401;status=unauthorized',
    'rate_limit' => 'tidak-ada-header',
    'field_map' => [
        'nik' => null,
        'full_name' => 'nama_lengkap',
        'phone' => null,
        'education' => 'pendidikan_akhir',
        'occupation' => 'jenis_pekerjaan',
        'sex' => null,
        'age' => null,
        'address' => 'alamat',
        'rt' => 'rt',
        'rw' => 'rw',
        'province' => 'no_prop',
        'regency' => 'no_kab',
        'district' => 'no_kec',
        'village' => 'no_kel',
    ],
];
