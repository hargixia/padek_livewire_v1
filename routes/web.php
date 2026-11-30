<?php

use App\Http\Controllers\file_req_controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::livewire('/masuk', 'pages::auth.⚡login')->name('login');
Route::livewire('/daftar', 'pages::auth.⚡register')->name('register');

Route::get('/test/{data}', function ($data) {
    $api_support = new \App\Http\Controllers\api_support();
    $result = $api_support->my_encrypt($data);
    return response()->json(['result' => $result]);
});

Route::group(['middleware' => ['auth']], function () {
    Route::livewire('/dashboard', 'pages::dashboard')->name('dashboard');

    Route::livewire('/permainan','pages::permainan.index')->name('permainan');
    Route::livewire('/permainan/mi/{data}','pages::permainan.materi-index')->name('permainan.materi');
    Route::livewire('/permainan/mt/{data}','pages::permainan.materi-tambah')->name('permainan.materi-tambah');
    Route::livewire('/permainan/md/{data}','pages::permainan.materi-detail')->name('permainan.detail');

    Route::livewire('/skor','pages::skors.index')->name('skor');
    Route::livewire('/users','pages::users.index')->name('users');

    Route::livewire('/profile', 'pages::users.profile')->name('profile');

    Route::get('/images/{data}',[file_req_controller::class,'get_image_private'])->name('image-private');

    Route::post('/logout', function () {
        Auth::logout();
        return redirect()->route('login');
    })->name('logout');
});

Route::get('/api/login/{parcel}', [\App\Http\Controllers\api_auth::class, 'masuk']);
Route::get('/api/daftar/{parcel}', [\App\Http\Controllers\api_auth::class, 'daftar']);


Route::get('/api/e/{parcel}', [\App\Http\Controllers\api_auth::class, 'encrypt_test']);
