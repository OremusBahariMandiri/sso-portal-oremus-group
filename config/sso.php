<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Environment aplikasi
    |--------------------------------------------------------------------------
    |
    | Daftar environment yang bisa dikonfigurasi per aplikasi di Master
    | Aplikasi. Key dipakai di URL (?env=<key>) dan disimpan di database, jadi
    | jangan diganti setelah dipakai. Menambah environment cukup di sini.
    |
    */

    'environments' => [
        'production' => 'Production',
        'staging' => 'Staging',
        'development' => 'Development',
    ],

    /*
    | Environment yang boleh punya lebih dari satu base URL, misalnya karena
    | tiap developer memakai port localhost yang berbeda.
    */

    'multiple_urls' => ['development'],

];
