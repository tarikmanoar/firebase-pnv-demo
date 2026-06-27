<?php

// PNV_DEMO_SIMULATE: "true"/"false" force the mode; empty or unset means AUTO
// (simulate off-device, use the real SDK in the NativePHP shell). env() returns
// an empty string for `KEY=`, so coerce empty -> null here.
$simulate = env('PNV_DEMO_SIMULATE');
$simulate = ($simulate === null || $simulate === '')
    ? null
    : filter_var($simulate, FILTER_VALIDATE_BOOLEAN);

return [

    /*
    | When TRUE, phone verification is SIMULATED in PHP so the registration flow
    | can be exercised in a normal browser (no Android device / Firebase needed).
    | When NULL (default), the app auto-detects: it simulates whenever the native
    | NativePHP bridge is absent (i.e. you're not running on-device), and uses the
    | real Firebase PNV SDK when running inside the NativePHP shell on Android.
    */
    'simulate' => $simulate,

    /*
    | The phone number pre-filled in simulation mode. On a real device the number
    | comes from the SIM via the carrier — never typed by the user.
    */
    'demo_number' => env('PNV_DEMO_NUMBER', '+15555550100'),

];
