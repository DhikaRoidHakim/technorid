<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');

Route::get('/sitemap.xml', fn () => response()
    ->view('seo.sitemap')
    ->header('Content-Type', 'application/xml; charset=UTF-8'))
    ->name('sitemap');

Route::get('/robots.txt', fn () => response()
    ->view('seo.robots')
    ->header('Content-Type', 'text/plain; charset=UTF-8'))
    ->name('robots');
