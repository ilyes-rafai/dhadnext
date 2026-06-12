<?php

use App\Livewire\AllPosts;
use App\Livewire\ShowPost;
use App\Livewire\About;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/posts', AllPosts::class)->name('posts.index');
Route::get('/about-us', About::class)->name('about');
Route::get('/posts/{post:slug}', ShowPost::class)->name('posts.show');

Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'fr', 'ar'])) {
        session()->put('locale', $locale);
    }
    // Redirecting to intended or home is safer with Livewire
    return redirect()->back();
})->name('locale.switch');
