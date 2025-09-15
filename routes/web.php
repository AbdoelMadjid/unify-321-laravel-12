<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// --- Pengecualian khusus ---
Route::view('/documentation/index', 'pages.documentation.index')->name('docs-index');
Route::view('/snippets/index', 'pages.snippets.index')->name('docs-snippets');

// --- Route dinamis untuk semua file di /pages ---
Route::get('/{path}', function ($path) {
    // Validasi path: hanya huruf, angka, dash, slash
    if (!preg_match('/^[A-Za-z0-9\-\/]+$/', $path)) {
        abort(404);
    }

    // Ubah slash jadi dash → karena semua file di /pages pakai dash
    $filename = str_replace('/', '-', $path);

    // Tentukan nama view
    $view = 'pages.' . $filename;

    if (view()->exists($view)) {
        return view($view);
    }

    abort(404);
})->where('path', '.*');
