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

    /*
    | Environment yang boleh punya lebih dari satu koneksi database, misalnya
    | karena tiap developer memakai database sendiri.
    */

    'multiple_databases' => ['development'],

    /*
    | Zona waktu untuk tampilan. Database tetap menyimpan waktu dalam UTC.
    */

    'display_timezone' => 'Asia/Jakarta',

];
