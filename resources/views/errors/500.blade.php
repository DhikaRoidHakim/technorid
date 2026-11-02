@extends('errors.layout')

@section('code', '500')
@section('label', 'Kesalahan server')
@section('title', 'Ada yang tidak beres di sisi kami.')
@section('message', 'Kesalahan ini sudah tercatat di sistem kami. Silakan coba lagi beberapa saat lagi.')
@section('retry', true)
@section('note', 'Bukan kesalahan Anda')
