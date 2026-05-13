<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('app');
});

Route::get('/api/clients', function () {
    return response()->json(\App\Models\Client::with('websites')->get());
});
