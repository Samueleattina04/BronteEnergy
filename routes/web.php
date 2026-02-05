<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Main landing page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Contact form submission
Route::post('/contatti', [HomeController::class, 'sendContact'])->name('contact.send');

// Privacy policy
Route::get('/privacy-policy', [HomeController::class, 'privacy'])->name('privacy');

// Sitemap for SEO
Route::get('/sitemap.xml', function () {
    $content = view('sitemap');
    return response($content, 200)->header('Content-Type', 'application/xml');
})->name('sitemap');
