<?php

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Dashboard;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

// Guest-facing auth screens. (Already-authenticated users are redirected to the
// dashboard from each component's mount().)
Route::get('/register', Register::class)->name('register');
Route::get('/login', Login::class)->name('login');

// Authenticated area.
Route::get('/dashboard', Dashboard::class)->middleware('auth')->name('dashboard');
