<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Library fine settings
    |--------------------------------------------------------------------------
    |
    | Charged per day for every day a book is returned after its due date.
    | Change this value in .env with LIBRARY_FINE_PER_DAY.
    |
    */
    'fine_per_day' => (float) env('LIBRARY_FINE_PER_DAY', 1000),
];
