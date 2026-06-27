<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/inventaris');
});

Route::get('/login', function () {
    return view('login');
});

Route::post('/login', function (Request $request) {
    $username = $request->input('username');
    $password = $request->input('password');

    if ($username === 'admin' && $password === 'admin123') {
        session(['is_admin' => true, 'admin_name' => 'Admin']);
        return redirect('/inventaris');
    }

    return back()->with('error', 'Username atau password salah.');
});

Route::post('/logout', function () {
    session()->forget(['is_admin', 'admin_name']);
    return redirect('/login');
});

Route::get('/inventaris', function () {
    if (!session('is_admin')) {
        return redirect('/login');
    }

    return view('inventaris');
});
