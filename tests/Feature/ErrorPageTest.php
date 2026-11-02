<?php

use Illuminate\Support\Facades\Route;

beforeEach(function () {
    Route::get('/_uji/error/{status}', fn (int $status) => abort($status));
});

test('unknown urls show the custom 404 page', function () {
    $this->get('/halaman-yang-tidak-ada')
        ->assertNotFound()
        ->assertSee('Halaman yang Anda cari tidak ada di sini.')
        ->assertSee('Mungkin Anda mencari:')
        ->assertSee('<meta name="robots" content="noindex, nofollow">', false);
});

test('each error code shows its own page', function (int $status, string $title) {
    $this->get("/_uji/error/{$status}")
        ->assertStatus($status)
        ->assertSee("<title>{$status} · ", false)
        ->assertSee($title);
})->with([
    [401, 'Anda perlu masuk terlebih dulu.'],
    [402, 'Akses ini memerlukan pembayaran.'],
    [403, 'Anda tidak punya akses ke halaman ini.'],
    [419, 'Sesi Anda sudah kedaluwarsa.'],
    [429, 'Pelan-pelan dulu, ya.'],
    [500, 'Ada yang tidak beres di sisi kami.'],
    [503, 'Kami sedang melakukan pemeliharaan.'],
]);

test('codes without a dedicated page fall back to the generic page', function (int $status, string $title) {
    $this->get("/_uji/error/{$status}")
        ->assertStatus($status)
        ->assertSee("<title>{$status} · ", false)
        ->assertSee($title);
})->with([
    [405, 'Permintaan Anda tidak dapat diproses.'],
    [410, 'Permintaan Anda tidak dapat diproses.'],
    [502, 'Server sedang bermasalah.'],
]);

test('server error pages offer a reload button', function () {
    $this->get('/_uji/error/503')->assertSee('Muat ulang');
});

test('error pages use the configured contact email', function () {
    config(['technorid.contact.email' => 'dukungan@contoh.test']);

    $this->get('/halaman-yang-tidak-ada')->assertSee('mailto:dukungan@contoh.test', false);
});

test('error pages do not depend on vite assets', function () {
    $this->get('/halaman-yang-tidak-ada')->assertDontSee('/build/assets/', false);
});
