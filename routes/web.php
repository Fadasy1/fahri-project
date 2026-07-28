<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ('welcome');
});
Route::get('/hello', function () {
    return ('Hello Guys… mari belajar Laravel…');
});
