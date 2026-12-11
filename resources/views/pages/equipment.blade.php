@extends('layouts.app')

@use('App\Support\SiteData')

@php $isIndonesian = app()->getLocale() === 'id'; @endphp

@section('title', 'Mesin-mesin & Peralatan Khusus')

@push('styles')
   <style>
      .title-2-line {
         max-width: 10ch;
      }
   </style>
@endpush

@section('content')
   <h1 class="visually-hidden">Mesin-mesin &amp; Peralatan Khusus</h1>
   <div class="container">

      @forelse ($categories as $category)
         <section id="{{ $category->slug }}" class="py-5 {{ $loop->last ? 'mb-5' : '' }}"
            aria-labelledby="equipment-{{ $category->slug }}-title">
            <h2 id="equipment-{{ $category->slug }}-title" class="display-5 title-2-line">
               {{ $category->translated('name') }}
            </h2>
            @if ($category->translated('description') !== '')
               <p class="lead mb-5">
                  {{ $category->translated('description') }}
               </p>
            @endif

            @if ($category->items->isNotEmpty())
               <ul class="list-unstyled section-list">
                  @foreach ($category->items as $item)
                     @php $itemImage = SiteData::mediaUrl($item->image); @endphp
                     <li id="item-{{ $item->slug }}">
                        <article>
                           <div class="article-thumbnail ratio ratio-1x1">
                              @if ($itemImage)
                                 <img src="{{ $itemImage }}" alt="" loading="lazy" decoding="async"
                                    class="object-fit-contain">
                              @else
                                 <img src="{{ asset('template/assets/images/no-image.png') }}"
                                    data-img-theme-light="{{ asset('template/assets/images/no-image.png') }}"
                                    data-img-theme-dark="{{ asset('template/assets/images/no-image-invert.png') }}"
                                    alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="object-fit-contain p-4">
                              @endif
                           </div>
                           <h3 class="fs-4 fw-bold my-3"
                              @if ($item->is_foreign_term && $isIndonesian) lang="en" @endif>
                              {{ $item->translated('name') }}
                           </h3>
                           @if ($item->translated('description') !== '')
                              <p>{{ $item->translated('description') }}</p>
                           @endif
                        </article>
                     </li>
                  @endforeach
               </ul>
            @endif
         </section>

         @if (! $loop->last)
            <hr class="my-5">
         @endif
      @empty
         <div class="py-5 text-center text-body-secondary">
            <p class="mb-0">Belum ada data mesin &amp; peralatan khusus tersedia.</p>
         </div>
      @endforelse

   </div><!-- end container -->
@endsection
