@use('App\Support\SiteData')

<footer class="bg-body border-top px-3 px-lg-4 py-2 small text-body-secondary">
    <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
        <span>&copy; {{ SiteData::setting('copyright_year') }} {{ SiteData::setting('app_name') }}</span>
        <span>{{ SiteData::setting('admin_title') }}</span>
    </div>
</footer>
