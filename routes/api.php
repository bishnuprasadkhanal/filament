<?php

use App\Http\Controllers\FrontController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::
// Route::prefix('front')->group(function () {

Route::get('banners', [FrontController::class, 'banners']);
Route::get('about', [FrontController::class, 'about']);
Route::get('site-settings', [FrontController::class, 'siteSettings']);
Route::get('categories', [FrontController::class, 'categories']);

Route::get('blogs',      [FrontController::class, 'blogs']);
Route::get('blogs/{blog:slug}',      [FrontController::class, 'blogDetail']);

Route::get('clients', [FrontController::class, 'clients']);

Route::get('services',   [FrontController::class, 'services']);
Route::get('services/{service:slug}',   [FrontController::class, 'serviceDetail']);

Route::get('teams',  [FrontController::class, 'team']);
Route::get('testimonials',  [FrontController::class, 'testimonials']);
Route::get('faqs',  [FrontController::class, 'faqs']);


//contact
Route::post('contact-us', [FrontController::class, 'contact']);

//newsletter
Route::post('newsletter', [FrontController::class, 'newsletter']);

// });
