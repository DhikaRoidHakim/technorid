<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');

Route::get('/sitemap.xml', fn () => response('<?xml version="1.0" encoding="UTF-8"?>'.PHP_EOL.view('seo.sitemap')->render())
    ->header('Content-Type', 'application/xml; charset=UTF-8'))
    ->name('sitemap');

Route::get('/robots.txt', fn () => response()
    ->view('seo.robots')
    ->header('Content-Type', 'text/plain; charset=UTF-8'))
    ->name('robots');
