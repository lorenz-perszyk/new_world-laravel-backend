<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::post('/login', function (Request $request) {

    // Use Validator because Request::validate() is not available in closures
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:6',
    ]);

    if (!Auth::attempt($credentials)) {
        return response()->json(['message' => 'Invalid login'], 422);
    }

    $request->session()->regenerate();

    return response()->json([
        'user' => Auth::user(),
    ]);
});

Route::post('/logout', function (Request $request) {
    Auth::guard('web')->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return response()->json(['message' => 'Logged out']);
});
