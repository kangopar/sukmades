<?php

declare(strict_types=1);

return [
    /*
     * Kunci enkripsi NIK dan kunci HMAC lookup terpisah dari APP_KEY.
     * Kosong berarti lookup produksi gagal tertutup dan tidak memakai kunci aplikasi.
     */
    'nik_cipher_key' => env('SUKMADES_NIK_CIPHER_KEY', ''),
    'lookup_hmac_key' => env('SUKMADES_LOOKUP_HMAC_KEY', ''),
];
