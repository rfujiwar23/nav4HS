<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home', ['title' => 'Home'])->name('home');
Route::view('/about', 'pages.about', ['title' => 'About'])->name('about');
Route::view('/product', 'pages.product', ['title' => 'Products'])->name('products');
Route::view('/contact', 'pages.contact', ['title' => 'Contact'])->name('contact');