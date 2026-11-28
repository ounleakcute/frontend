<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard', [
        'name' => request('name', 'Guest'),
        'email' => request('email', 'No email'),
    ]);
});