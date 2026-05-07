<?php

use Illuminate\Support\Facades\Route;

// Catch-all route for Vue SPA - this must be the ONLY route in web.php
Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');