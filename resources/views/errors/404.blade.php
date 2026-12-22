@extends('errors.layout')
@php $p = ltrim((string) request()->getPathInfo(), '/'); $isEn = $p === 'en' || str_starts_with($p, 'en/') || app()->getLocale() === 'en'; @endphp

@section('code', '404')
@section('icon', 'bi-compass')
@section('tone', 'info')
@section('heading', $isEn ? 'Page Not Found' : 'Halaman Tidak Ditemukan')
@section('description', $isEn ? 'The page or product you are looking for is unavailable, has been moved, or is currently inactive.' : 'Halaman atau produk yang Anda cari tidak tersedia, telah dipindahkan, atau sedang dinonaktifkan.')
