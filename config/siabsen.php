<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Geofencing Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi koordinat GPS kampus dan radius maksimum (meter) untuk
    | validasi presensi lokasi mahasiswa.
    |
    */
    'geofence' => [
        'campus_lat' => (float) env('GEOFENCE_CAMPUS_LAT', -6.8942),
        'campus_lng' => (float) env('GEOFENCE_CAMPUS_LNG', 112.0573),
        'max_radius_meters' => (float) env('GEOFENCE_MAX_RADIUS_METERS', 500),
    ],
];
