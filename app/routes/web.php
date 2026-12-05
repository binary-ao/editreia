<?php

use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\GalleryController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\NewsController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\ProjectController;
use App\Http\Controllers\Site\SeoController;
use App\Http\Controllers\Site\ServiceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Website público
|--------------------------------------------------------------------------
*/

Route::get('/', HomeController::class)->name('home');

Route::get('/empresa', [PageController::class, 'company'])->name('company');
Route::get('/clientes-e-parceiros', [PageController::class, 'clients'])->name('clients');

Route::get('/servicos', [ServiceController::class, 'index'])->name('services.index');
Route::get('/servicos/{slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/projectos', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projectos/{slug}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('/noticias', [NewsController::class, 'index'])->name('news.index');
Route::get('/noticias/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/galeria', GalleryController::class)->name('gallery');

Route::get('/contactos', [ContactController::class, 'show'])->name('contact');
Route::post('/contactos', [ContactController::class, 'store'])
    ->middleware('throttle:forms')
    ->name('contact.store');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// Páginas institucionais adicionais criadas no CMS (ex.: política de privacidade).
Route::get('/p/{slug}', [PageController::class, 'show'])->name('pages.show');
