@extends('layouts.app')

@use('App\Support\SiteData')

@php
   $cmsPage = SiteData::page('news');
   $isArticleSlug = request()->route('slug') !== null && $featured !== null;
   $pageTitle = $isArticleSlug
       ? $featured->translated('title')
       : ($cmsPage?->translated('title') ?:
       __('ui.news.title'));
   $pageMetaDescription = $isArticleSlug
       ? ($featured->translated('excerpt') ?:
       \Illuminate\Support\Str::limit(strip_tags($featured->translated('body')), 160))
       : ($cmsPage?->translated('meta_description') ?:
       '');
   $articleImage = $featured && $featured->image ? SiteData::mediaUrl($featured->image) : null;
   $articleJsonLd = $isArticleSlug
       ? json_encode(
           array_filter([
               '@context' => 'https://schema.org',
               '@type' => 'NewsArticle',
               'headline' => $featured->translated('title'),
               'description' => $pageMetaDescription,
               'datePublished' => $featured->published_at?->toAtomString(),
               'dateModified' => ($featured->updated_at ?? $featured->published_at)?->toAtomString(),
               'image' => $articleImage ?: SiteData::brandingUrl('seo_og_image'),
               'publisher' => [
                   '@type' => 'Organization',
                   'name' => SiteData::setting('company_name') ?: SiteData::setting('app_name'),
                   'logo' => [
                       '@type' => 'ImageObject',
                       'url' => SiteData::brandingUrl('logo_main_light'),
                   ],
               ],
           ]),
           JSON_UNESCAPED_SLASHES |
               JSON_UNESCAPED_UNICODE |
               JSON_HEX_TAG |
               JSON_HEX_AMP |
               JSON_HEX_APOS |
               JSON_HEX_QUOT,
       )
       : false;
@endphp

@section('title', $pageTitle)
@if ($pageMetaDescription !== '')
   @section('meta_description', $pageMetaDescription)
@endif
@if ($isArticleSlug)
   @section('og_type', 'article')
   @if ($articleImage)
      @section('og_image', $articleImage)
   @endif
   @if ($articleJsonLd !== false)
      @push('structured_data')
         <script type="application/ld+json">{!! $articleJsonLd !!}</script>
      @endpush
   @endif
@endif

@push('styles')
   <style>
      .list-group-item.active {
         background-color: var(--indraco-color-secondary);
         color: white;
         pointer-events: none;
      }

      @media (min-width: 992px) {
         .news-list-column {
            width: 320px;
         }
      }
   </style>
@endpush

@section('content')
   <section class="py-5 mb-5">
      <div class="container">
         <div class="row justify-content-between row-gap-5 gx-lg-5">
            <div class="col-12 col-lg">
               @if ($featured)
                  <h1 class="display-6 fw-bold">{{ $featured->translated('title') }}</h1>

                  <div class="d-flex flex-wrap align-items-center gap-3 text-body-secondary small mb-4">
                     @if ($featured->published_at)
                        <span>{{ $featured->published_at->translatedFormat('d F Y') }}</span>
                     @endif
                     <span>
                        <i class="bi bi-eye me-1"
                           aria-hidden="true"></i>{{ __('ui.news.views_count', ['count' => number_format((int) $featured->views_count)]) }}
                     </span>
                  </div>

                  <div class="mb-4" style="white-space: pre-line;">{{ $featured->translated('body') }}</div>

                  <hr>

                  <div class="ratio ratio-1x1 bg-body-tertiary">
                     <x-image-slot :src="$articleImage" :alt="$featured->translated('title')" img-class="object-fit-cover"
                        fallback-class="object-fit-contain top-50 start-50 translate-middle w-50" :lazy="false" />
                  </div>
               @else
                  <h1 class="display-6 fw-bold">{{ __('ui.news.title') }}</h1>
                  <p class="text-body-secondary">{{ __('ui.news.empty') }}</p>
               @endif
            </div><!-- end col -->

            <div class="col-12 col-lg-auto">
               <div class="news-list-column sticky-lg-top" style="top: 1.5rem;">
                  @php
                     $activePerPage = $perPage ?? 5;
                     $availablePerPage = $perPageOptions ?? [5, 6, 7, 8, 9, 10];
                     $listQuery = [];
                     if ($activePerPage !== 5) {
                         $listQuery['per_page'] = $activePerPage;
                     }
                     if ($articles->currentPage() > 1) {
                         $listQuery['page'] = $articles->currentPage();
                     }
                  @endphp
                  <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                     <h2 class="fs-5 fw-bold mb-0">{{ __('ui.news.calendar') }}</h2>
                     <form method="get" action="{{ url()->current() }}" class="d-inline-flex align-items-center gap-1">
                        <label for="news-per-page" class="visually-hidden">{{ __('ui.news.per_page_label') }}</label>
                        <select id="news-per-page" name="per_page" class="form-select form-select-sm w-auto rounded-0"
                           aria-label="{{ __('ui.news.per_page_label') }}" title="{{ __('ui.news.per_page_label') }}"
                           data-auto-submit>
                           @foreach ($availablePerPage as $option)
                              <option value="{{ $option }}" @selected($activePerPage === $option)>{{ $option }}
                              </option>
                           @endforeach
                        </select>
                        <noscript>
                           <button type="submit" class="btn btn-outline-secondary btn-sm rounded-0">
                              {{ __('ui.news.per_page_apply') }}
                           </button>
                        </noscript>
                     </form>
                  </div>

                  <hr class="opacity-100 mt-0 mb-0">

                  <ul class="list-group list-group-flush mb-4">
                     @forelse ($articles as $article)
                        <li
                           class="list-group-item list-group-item-action py-3 px-2 position-relative {{ $featured && $featured->id === $article->id ? 'active' : '' }}">
                           <h3 class="fs-6 fw-bold">{{ $article->translated('title') }}</h3>
                           <small>{{ $article->published_at?->translatedFormat('d F Y') }}</small>
                           <a href="{{ route('news', array_merge(['slug' => $article->slug], $listQuery)) }}"
                              @if ($featured && $featured->id === $article->id) aria-current="page" @endif class="stretched-link">
                              <span
                                 class="visually-hidden">{{ __('ui.news.read_more', ['title' => $article->translated('title')]) }}</span>
                           </a>
                        </li>
                     @empty
                        <li class="list-group-item py-3 px-2 text-body-secondary small">{{ __('ui.news.empty_list') }}
                        </li>
                     @endforelse
                  </ul>

                  @if ($articles->hasPages())
                     <div class="d-flex justify-content-center justify-content-lg-end">
                        {{ $articles->links('vendor.pagination.compact-bootstrap-5') }}
                     </div>
                  @endif
               </div>
            </div><!-- end col -->
         </div><!-- end row -->
      </div><!-- end container -->
   </section>
@endsection
