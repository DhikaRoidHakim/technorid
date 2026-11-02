@extends('errors.layout')

@section('code', isset($exception) ? $exception->getStatusCode() : 400)
@section('label', 'Permintaan tidak dapat diproses')
@section('title', 'Permintaan Anda tidak dapat diproses.')
@section('message', 'Ada yang tidak sesuai dengan permintaan ini. Periksa kembali tautannya atau mulai lagi dari beranda.')
@section('links', true)
