@use('App\Support\SiteData')
<div id="page-load-progress" class="page-load-progress fixed-bottom bg-body-tertiary" aria-hidden="true">
   <div class="page-load-progress-bar"></div>
</div>
<script src="{{ SiteData::assetUrl('assets/js/page-progress.js') }}"></script>
