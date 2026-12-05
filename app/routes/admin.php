<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContentBlockController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\OrganizationController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ProjectImageController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CMS — prefixo /admin, nome "admin."
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->name('login.store');

    Route::get('recuperar-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('recuperar-password', [PasswordResetController::class, 'email'])
        ->middleware('throttle:password-reset')->name('password.email');
    Route::get('redefinir-password/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('redefinir-password', [PasswordResetController::class, 'update'])->name('password.update');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('perfil', [ProfileController::class, 'update'])->name('profile.update');

    // Conteúdos: administrador e editor.
    Route::middleware('can:manage-content')->group(function () {
        Route::resource('projectos', ProjectController::class)->except('show')
            ->parameters(['projectos' => 'project'])->names('projects');
        Route::patch('projectos/{project}/estado', [ProjectController::class, 'toggle'])->name('projects.toggle');
        Route::post('projectos/{id}/restaurar', [ProjectController::class, 'restore'])->name('projects.restore');

        Route::post('projectos/{project}/imagens', [ProjectImageController::class, 'store'])->name('projects.images.store');
        Route::post('projectos/{project}/imagens/ordenar', [ProjectImageController::class, 'sort'])->name('projects.images.sort');
        Route::put('projectos/{project}/imagens/{image}', [ProjectImageController::class, 'update'])->name('projects.images.update');
        Route::delete('projectos/{project}/imagens/{image}', [ProjectImageController::class, 'destroy'])->name('projects.images.destroy');
        Route::post('projectos/{project}/imagens/{image}/capa', [ProjectImageController::class, 'cover'])->name('projects.images.cover');

        Route::resource('noticias', NewsController::class)->except('show')
            ->parameters(['noticias' => 'news'])->names('news');
        Route::patch('noticias/{news}/estado', [NewsController::class, 'toggle'])->name('news.toggle');
        Route::post('noticias/{id}/restaurar', [NewsController::class, 'restore'])->name('news.restore');

        Route::resource('servicos', ServiceController::class)->except('show')
            ->parameters(['servicos' => 'service'])->names('services');
        Route::patch('servicos/{service}/estado', [ServiceController::class, 'toggle'])->name('services.toggle');
        Route::post('servicos/ordenar', [ServiceController::class, 'sort'])->name('services.sort');

        Route::resource('categorias', CategoryController::class)->except('show')
            ->parameters(['categorias' => 'category'])->names('categories');

        Route::get('organizacoes/{type}', [OrganizationController::class, 'index'])->name('organizations.index')->whereIn('type', ['clientes', 'parceiros']);
        Route::get('organizacoes/{type}/criar', [OrganizationController::class, 'create'])->name('organizations.create')->whereIn('type', ['clientes', 'parceiros']);
        Route::post('organizacoes/{type}', [OrganizationController::class, 'store'])->name('organizations.store')->whereIn('type', ['clientes', 'parceiros']);
        Route::get('organizacoes/item/{organization}/editar', [OrganizationController::class, 'edit'])->name('organizations.edit');
        Route::put('organizacoes/item/{organization}', [OrganizationController::class, 'update'])->name('organizations.update');
        Route::delete('organizacoes/item/{organization}', [OrganizationController::class, 'destroy'])->name('organizations.destroy');
        Route::post('organizacoes/{type}/ordenar', [OrganizationController::class, 'sort'])->name('organizations.sort')->whereIn('type', ['clientes', 'parceiros']);

        Route::get('galeria', [GalleryController::class, 'index'])->name('gallery.index');
        Route::post('galeria', [GalleryController::class, 'store'])->name('gallery.store');
        Route::get('galeria/{image}/editar', [GalleryController::class, 'edit'])->name('gallery.edit');
        Route::put('galeria/{image}', [GalleryController::class, 'update'])->name('gallery.update');
        Route::delete('galeria/{image}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
        Route::post('galeria/ordenar', [GalleryController::class, 'sort'])->name('gallery.sort');

        Route::resource('paginas', PageController::class)->except('show')
            ->parameters(['paginas' => 'page'])->names('pages');

        Route::resource('blocos', ContentBlockController::class)->except('show')
            ->parameters(['blocos' => 'block'])->names('blocks');
        Route::post('blocos/ordenar', [ContentBlockController::class, 'sort'])->name('blocks.sort');

        Route::get('media', [MediaController::class, 'index'])->name('media.index');
        Route::get('media/seleccionar', [MediaController::class, 'picker'])->name('media.picker');
        Route::post('media', [MediaController::class, 'store'])->name('media.store');
        Route::get('media/{media}', [MediaController::class, 'edit'])->name('media.edit');
        Route::put('media/{media}', [MediaController::class, 'update'])->name('media.update');
        Route::post('media/{media}/substituir', [MediaController::class, 'replace'])->name('media.replace');
        Route::delete('media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');

        Route::get('homepage', [SettingController::class, 'homepage'])->name('homepage.edit');
        Route::put('homepage', [SettingController::class, 'updateHomepage'])->name('homepage.update');
    });

    // Mensagens de contacto: administrador.
    Route::middleware('can:manage-messages')->group(function () {
        Route::get('mensagens', [MessageController::class, 'index'])->name('messages.index');
        Route::get('mensagens/{message}', [MessageController::class, 'show'])->name('messages.show');
        Route::patch('mensagens/{message}', [MessageController::class, 'update'])->name('messages.update');
        Route::delete('mensagens/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
    });

    // Configurações gerais: administrador.
    Route::middleware('can:manage-settings')->group(function () {
        Route::get('configuracoes/{section}', [SettingController::class, 'edit'])->name('settings.edit')
            ->whereIn('section', ['geral', 'contactos', 'redes', 'seo']);
        Route::put('configuracoes/{section}', [SettingController::class, 'update'])->name('settings.update')
            ->whereIn('section', ['geral', 'contactos', 'redes', 'seo']);
    });

    // Utilizadores: administrador.
    Route::middleware('can:manage-users')->group(function () {
        Route::resource('utilizadores', UserController::class)->except('show')
            ->parameters(['utilizadores' => 'user'])->names('users');
    });
});
