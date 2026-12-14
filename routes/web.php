<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.beranda')->name('home');
Route::view('/profil', 'pages.profil')->name('profil');
Route::view('/data-guru', 'pages.data-guru')->name('data-guru');
Route::view('/jadwal', 'pages.jadwal')->name('jadwal');
Route::view('/login', 'pages.login')->name('login');
