@extends('errors.layout')
@php $p = ltrim((string) request()->getPathInfo(), '/'); $isEn = $p === 'en' || str_starts_with($p, 'en/') || app()->getLocale() === 'en'; @endphp

@section('code', '403')
@section('icon', 'bi-shield-exclamation')
@section('tone', 'danger')
@section('heading', $isEn ? 'Access Denied' : 'Akses Ditolak')
@section('description', $isEn ? 'You do not have permission to open this page.' : 'Anda tidak memiliki hak akses untuk membuka halaman ini.')
