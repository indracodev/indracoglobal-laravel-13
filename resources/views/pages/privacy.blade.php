@extends('layouts.app')

@use('App\Support\RichText')

@php
   $pageMetaDescription = $page?->translated('meta_description') ?: '';
   $customContent = $page?->translated('content') ?? '';
@endphp

@section('title', $page?->translated('title') ?: __('ui.nav.privacy'))
@if ($pageMetaDescription !== '')
   @section('meta_description', $pageMetaDescription)
@endif

@section('content')
   <section class="py-5 mb-5">
      <div class="container">
         <h1 class="display-5 fw-bold mb-4">{{ $page?->translated('title') ?: __('ui.nav.privacy') }}</h1>
         @if ($customContent !== '')
            <div class="rich-content">{!! RichText::document($customContent) !!}</div>
         @else
            <div class="rich-content">
               @include('pages.partials.default-privacy')
            </div>
         @endif
      </div>
   </section>
@endsection
