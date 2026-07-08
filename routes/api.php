<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Route di file ini otomatis memiliki prefix /api.
| Jika belum membuat REST API, biarkan file ini sederhana.
|
*/

Route::get('/', function () {
    return response()->json([
        'status' => true,
        'message' => 'API Laravel Perpustakaan',
    ]);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});