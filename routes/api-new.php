<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/test-api', function (Request $request) {
    return 'hello';
});