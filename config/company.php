<?php

return [
    'supported_locales' => ['id', 'en'],
    'default_locale' => env('APP_LOCALE', 'id'),
    'name' => env('COMPANY_APP_NAME', 'INDRACO GLOBAL INDONESIA'),
    'company' => env('COMPANY_LEGAL_NAME', 'PT INDRACO GLOBAL INDONESIA'),
    'domain' => env('COMPANY_DOMAIN', 'www.indracoglobal.com'),
    'url' => env('COMPANY_URL', 'https://www.indracoglobal.com/'),
    'address' => env('COMPANY_ADDRESS', 'Jl. Semeru No. 133-135, Bambe, Kec. Driyorejo, Gresik 61177, Jawa Timur - Indonesia'),
    'maps_url' => env('COMPANY_MAPS_URL', 'https://maps.app.goo.gl/vLD5kH5WLryYcZwy6'),
    'phone' => env('COMPANY_PHONE', '+62 31 766 8777'),
    'phone_2' => env('COMPANY_PHONE_2', '+62 31 766 7388'),
    'fax' => env('COMPANY_FAX', '+62 31 766 9590'),
    'email' => env('COMPANY_EMAIL', 'info@indracoglobal.com'),
    'emails' => [
        'getra' => env('COMPANY_EMAIL_GETRA', 'getra@indracoglobal.com'),
        'motra' => env('COMPANY_EMAIL_MOTRA', 'motra@indracoglobal.com'),
        'ecom' => env('COMPANY_EMAIL_ECOM', 'ecom@indracoglobal.com'),
        'fopro' => env('COMPANY_EMAIL_FOPRO', 'fopro@indracoglobal.com'),
        'fobev' => env('COMPANY_EMAIL_FOBEV', 'fobev@indracoglobal.com'),
        'inbus' => env('COMPANY_EMAIL_INBUS', 'inbus@indracoglobal.com'),
    ],
    'admin_title' => env('COMPANY_ADMIN_TITLE', 'Panel Admin INDRACO'),
    'year' => env('COMPANY_YEAR', '2026'),
    'indraco_store_url' => env('COMPANY_INDRACO_STORE_URL', 'https://www.indracostore.com/'),
    'warranty_url' => env('COMPANY_WARRANTY_URL', 'https://supresso.co.id/login'),
    'youtube_hero_id' => env('COMPANY_YOUTUBE_HERO_ID', '3hBq81Sz_Vk'),
    'superadmin_seed' => [
        'email' => env('SUPERADMIN_SEED_EMAIL', 'superadmin@indracoglobal.com'),
        'password' => env('SUPERADMIN_SEED_PASSWORD', env('ADMIN_SEED_PASSWORD', 'password')),
    ],
    'admin_seed' => [
        'email' => env('ADMIN_SEED_EMAIL', 'admin@indracoglobal.com'),
        'password' => env('ADMIN_SEED_PASSWORD', 'password'),
    ],
    'vcard_admin_seed' => [
        'email' => env('VCARD_ADMIN_SEED_EMAIL', 'admin.vcard@indracoglobal.com'),
        'password' => env('VCARD_ADMIN_SEED_PASSWORD', env('ADMIN_SEED_PASSWORD', 'password')),
    ],
    'trusted_proxies' => env('TRUSTED_PROXIES'),
];
