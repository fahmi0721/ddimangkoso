<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Service
    |--------------------------------------------------------------------------
    |
    | This option controls the default geoip service that will be used.
    |
    */

    'service' => 'ipapi',

    /*
    |--------------------------------------------------------------------------
    | Cache Settings
    |--------------------------------------------------------------------------
    |
    | Define how long GeoIP results should be cached (in minutes).
    |
    */

    'cache_expire' => 30, // cache in minutes
    'cache_tags' => [],
    'cache_key' => 'geoip-location',

    /*
    |--------------------------------------------------------------------------
    | Include Currency
    |--------------------------------------------------------------------------
    |
    | Include currency in the location data returned.
    |
    */

    'include_currency' => false,

    /*
    |--------------------------------------------------------------------------
    | Services
    |--------------------------------------------------------------------------
    |
    | Define the services that can be used by GeoIP.
    |
    */

    'services' => [

        'ipapi' => [
            'class' => \Torann\GeoIP\Services\IPApi::class,
            'secure' => true,
            'key' => null,
            'cache' => 30,
            'timeout' => 5,
        ],

        'maxmind_database' => [
            'class' => \Torann\GeoIP\Services\MaxMindDatabase::class,
            'database_path' => storage_path('app/geoip/GeoLite2-City.mmdb'),
            'locales' => ['en'],
        ],

        'ipinfo' => [
            'class' => \Torann\GeoIP\Services\IPInfo::class,
            'token' => env('IPINFO_TOKEN'),
        ],

    ],

];
