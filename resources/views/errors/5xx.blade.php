@extends('errors.layout')

@section('code', isset($exception) ? $exception->getStatusCode() : 500)
@section('label', 'Kesalahan server')
@section('title', 'Server sedang bermasalah.')
@section('message', 'Kami tidak bisa memproses permintaan Anda saat ini. Silakan coba lagi beberapa saat lagi.')
@section('retry', true)
@section('note', 'Bukan kesalahan Anda')
