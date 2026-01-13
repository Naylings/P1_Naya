<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', function () {
    return view('pages.auth.login', [
        'title' => 'Login',
    ]);
})->name('login');

Route::get('/register', function () {
    return view('pages.auth.register', [
        'title' => 'Register',
    ]);
})->name('register');

Route::get('/admin', function () {
    return view('pages.admin.index', [
        'title' => 'Admin',
    ]);
})->name('admin.home');