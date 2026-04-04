<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Public contact details (homepage & footer)
    |--------------------------------------------------------------------------
    | Override in .env for your real office details.
    */
    'phone' => env('WBS_CONTACT_PHONE', '+255 712 345 678'),
    'email' => env('WBS_CONTACT_EMAIL', 'consultation@wbs.example'),
    'address' => env('WBS_CONTACT_ADDRESS', 'Dar es Salaam, Tanzania'),
    'hours' => env('WBS_CONTACT_HOURS', 'Monday – Friday: 8:00 – 17:00'),
];
