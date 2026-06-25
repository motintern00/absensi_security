<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Koordinat Kantor
    |--------------------------------------------------------------------------
    */
    'office_latitude' => env('OFFICE_LATITUDE', -6.2088),
    'office_longitude' => env('OFFICE_LONGITUDE', 106.8456),
    'office_radius_meters' => env('OFFICE_RADIUS_METERS', 100),

    /*
    |--------------------------------------------------------------------------
    | Pengaturan Shift
    |--------------------------------------------------------------------------
    */
    'shift_duration_hours' => env('SHIFT_DURATION_HOURS', 7),
    'late_tolerance_minutes' => env('SHIFT_LATE_TOLERANCE_MINUTES', 15),

];
