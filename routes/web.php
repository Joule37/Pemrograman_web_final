<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json(['app' => 'FlipPlay - The Vibe Grid', 'api' => '/api/media']);
});
