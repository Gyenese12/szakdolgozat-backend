<?php

use Illuminate\Support\Facades\Route;

Route::post('/login', function () {
    return response()->json([
        'message' => 'Sikeres kapcsolat a backenddel 🚀'
    ]);
});

Route::get('/test', function () {
    return response()->json([
        'status' => 'API működik'
    ]);
});
