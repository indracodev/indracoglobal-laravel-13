@extends('errors.layout')
@php $p = ltrim((string) request()->getPathInfo(), '/'); $isEn = $p === 'en' || str_starts_with($p, 'en/') || app()->getLocale() === 'en'; @endphp

@section('code', '429')
@section('icon', 'bi-speedometer')
@section('tone', 'warning')
@section('show_reload', '1')
@section('heading', $isEn ? 'Too Many Requests' : 'Terlalu Banyak Permintaan')
@section('description', $isEn ? 'You have made too many requests in a short time. Please wait a minute before trying again.' : 'Permintaan Anda terlalu cepat dalam waktu singkat. Mohon tunggu sebentar sebelum mencoba lagi.')
