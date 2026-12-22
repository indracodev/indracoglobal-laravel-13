@extends('errors.layout')
@php $p = ltrim((string) request()->getPathInfo(), '/'); $isEn = $p === 'en' || str_starts_with($p, 'en/') || app()->getLocale() === 'en'; @endphp

@section('code', '500')
@section('icon', 'bi-exclamation-octagon')
@section('tone', 'danger')
@section('show_reload', '1')
@section('heading', $isEn ? 'Server Error' : 'Terjadi Gangguan Server')
@section('description', $isEn ? 'An unexpected error occurred on our server. Please try again in a few moments.' : 'Terjadi kendala tak terduga pada server kami. Silakan coba kembali beberapa saat lagi.')
