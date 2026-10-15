<?php

return [

    /*
     * Lingkungan yang boleh membuka /demo/admin.
     * Panel demo hanya memuat fixture sintetis dan tidak membaca data operasional.
     */
    'demo_environments' => array_values(array_filter(array_map(
        trim(...),
        explode(',', (string) env('SUKMADES_DEMO_ENVIRONMENTS', 'local,testing')),
    ))),

    /*
     * Password bootstrap tidak punya nilai bawaan. Perintah access:bootstrap-super-admin
     * menolak berjalan bila variabel ini kosong. Jangan menulis password di repository.
     */
    'bootstrap_password' => env('SUKMADES_BOOTSTRAP_PASSWORD'),

];
