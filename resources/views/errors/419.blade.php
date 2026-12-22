@extends('errors.layout')
@php $p = ltrim((string) request()->getPathInfo(), '/'); $isEn = $p === 'en' || str_starts_with($p, 'en/') || app()->getLocale() === 'en'; @endphp

@section('code', '419')
@section('icon', 'bi-clock-history')
@section('tone', 'warning')
@section('show_reload', '1')
@section('heading', $isEn ? 'Session Expired' : 'Sesi Halaman Kedaluwarsa')
@section('description', $isEn ? 'For your security, your page session has expired. Please reload and try again.' : 'Demi keamanan, sesi halaman ini telah berakhir. Silakan muat ulang halaman dan coba kembali.')
