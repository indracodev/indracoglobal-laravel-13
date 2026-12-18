@extends('layouts.link')

@use('App\Support\SiteData')

@php
   $cmsPage = SiteData::page('links');
   $pageTitle = $cmsPage?->translated('title') ?: __('ui.links.title');
   $pageMetaDescription = $cmsPage?->translated('meta_description') ?: __('ui.links.meta_description');
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageMetaDescription)

@push('styles')
   <style>
      .container {
         width: 100%;
         max-width: 480px;
      }

      .links-list {
         & .nav-item {
            transition: background-color .3s ease;
            background-color: transparent;

            &:hover {
               background-color: var(--bs-tertiary-bg);
            }
         }

         & svg {
            width: 1.75em !important;
            height: 1.75em !important;
         }

         & i.bi {
            font-size: 1.75em;
            line-height: 1;
         }
      }

      .sosmed svg {
         width: 1.5em !important;
         height: 1.5em !important;
      }

      @media (prefers-reduced-motion: reduce) {
         .links-list .nav-item {
            transition: none;
         }
      }
   </style>
@endpush

@section('content')
   <h1 class="visually-hidden">{{ __('ui.links.heading') }}</h1>

   <nav aria-label="{{ __('ui.links.nav_label') }}">
      <ul class="nav flex-column links-list">
         @forelse ($links as $link)
            <li class="nav-item">
               <div class="container">
                  <a href="{{ route('links.redirect', ['siteLink' => $link]) }}"
                     @if ($link->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                     class="link-body-emphasis text-decoration-none link-opacity-50-hover py-3 d-flex align-items-center gap-3">
                     <div class="flex-grow-1">{{ $link->title }}</div>
                     <div class="d-inline-flex align-items-center">
                        <x-link-icon :icon="$link->icon" />
                     </div>
                  </a>
               </div>
            </li>
         @empty
            <li class="py-5 text-center text-body-secondary">
               <div class="container">{{ __('ui.links.empty') }}</div>
            </li>
         @endforelse
      </ul>
   </nav>
@endsection
