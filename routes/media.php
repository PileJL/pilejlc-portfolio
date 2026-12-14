<?php

use App\Support\Media;
use Illuminate\Support\Facades\Route;

// Uploaded images, proxied from the media disk (R2 in production).
// Registered without the "web" middleware group: no session or cookies,
// so image requests don't create session rows in the database.
Route::get('/media/{path}', fn (string $path) => Media::response($path))
    ->where('path', '('.implode('|', array_keys(Media::DIRECTORIES)).')/[A-Za-z0-9_-]+\.[A-Za-z0-9]+')
    ->name('media');
