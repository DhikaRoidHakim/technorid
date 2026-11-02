<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Kontak
    |--------------------------------------------------------------------------
    |
    | Dipakai di landing page, halaman error, dan structured data SEO.
    | Nomor WhatsApp ditulis dalam format internasional tanpa "+",
    | misalnya 6281234567890. Kosongkan untuk menyembunyikan tombol WhatsApp.
    |
    */

    'contact' => [
        'email' => env('TECHNORID_CONTACT_EMAIL', 'halo@technorid.id'),
        'whatsapp' => env('TECHNORID_WHATSAPP'),
    ],

];
