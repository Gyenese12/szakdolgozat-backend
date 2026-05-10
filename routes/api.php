<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Topic;

Route::post('/login', function () {

    return response()->json([
        'message' => 'kapcsolat a backendel'
    ]);

});

Route::get('/test', function () {

    return response()->json([
        'status' => 'API működik'
    ]);

});

Route::get('/topics', function () {

    return response()->json(
        Topic::all()
    );

});
