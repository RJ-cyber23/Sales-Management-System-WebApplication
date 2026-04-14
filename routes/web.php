<?php

use App\Http\Controllers\AIcontroller; // Siguraduhin ang casing
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response; // Idagdag ito para sa Response::file

Route::get('/', function () {
    return redirect()->route('Home');
});

Route::get('/Home', [HomeController::class, 'Home'])->name('Home');

// Ang missing piece para gumana ang chat
Route::post('/ai/chat', [AIcontroller::class, 'chat'])->middleware('throttle:10,1');

// Ang iyong "Private" JS Stream
Route::get('/js/app.js', function () {
    $path = resource_path('js/app.js');
    if (!file_exists($path)) { abort(404); }

    return Response::file($path, [
        'Content-Type' => 'application/javascript',
        'Cache-Control' => 'no-cache, no-store, must-revalidate',
    ]);
});

Route::fallback(function () {
    return response()->json(['error' => 'Not Found'], 404);
});