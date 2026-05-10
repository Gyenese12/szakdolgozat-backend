<?php

use Illuminate\Support\Facades\Route;

Route::post('/login', function () {
    return response()->json([
        'message' => 'Bejelentkeztél'
    ]);
});

Route::get('/test', function () {
    return response()->json([
        'status' => 'API működik'
    ]);
});

Route::get('/topics', function () {

    return response()->json([
        [
            'id' => 1,
            'title' => 'Laravel alapok',
        ],
        [
            'id' => 2,
            'title' => 'React fejlesztés',
        ],
        [
            'id' => 3,
            'title' => 'Docker használata',
        ]
    ]);

});
