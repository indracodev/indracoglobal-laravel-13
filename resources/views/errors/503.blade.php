@extends('errors.layout')
@php $p = ltrim((string) request()->getPathInfo(), '/'); $isEn = $p === 'en' || str_starts_with($p, 'en/') || app()->getLocale() === 'en'; @endphp

@section('code', '503')
@section('icon', 'bi-tools')
@section('tone', 'secondary')
@section('show_reload', '1')
@section('heading', $isEn ? 'Under Maintenance' : 'Sedang Dalam Pemeliharaan')
@section('description', $isEn ? 'We are performing scheduled maintenance to serve you better. Please check back shortly.' : 'Situs sedang menjalani pemeliharaan singkat untuk peningkatan layanan. Silakan kunjungi kembali beberapa saat lagi.')
