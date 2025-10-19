<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response('Página de inicio activa', 200);
});