<?php

/*
 * Settings for App\Support\Timezone (replacement for jamesmills/laravel-timezone).
 */
return [

    // Default format used by @displayDate and timezone()->convertToLocal().
    'format' => 'l, F jS Y, g:i A T',

    // Use Carbon's translatedFormat() (localized month/day names).
    'enableTranslation' => false,

];
