@extends('errors.layout')

@section('code', '429')
@section('label', 'Terlalu banyak permintaan')
@section('title', 'Pelan-pelan dulu, ya.')
@section('message', 'Kami menerima terlalu banyak permintaan dari perangkat Anda dalam waktu singkat. Tunggu sebentar, lalu coba lagi.')
@section('retry', true)
@section('note', 'Coba lagi dalam beberapa saat')
