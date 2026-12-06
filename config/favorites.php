<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Favorites storage
    |--------------------------------------------------------------------------
    |
    | "file"   - one list shared by everybody, stored in database/filebase
    |            (fine for a private, single-user installation).
    | "cookie" - every visitor keeps their own list in an encrypted cookie
    |            (use this when the site is reachable by other people).
    |
    */

    'storage' => env('FAVORITES_STORAGE', 'file'),

    // Upper bound per list, so a visitor cannot grow the cookie/file forever.
    'max_items' => 100,

];
