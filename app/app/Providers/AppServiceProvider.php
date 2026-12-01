<?php

namespace App\Providers;

use App\Enums\Role;
use App\Models\ContactMessage;
use App\Models\Service;
use App\Models\User;
use App\Services\MediaService;
use App\Support\HtmlSanitizer;
use App\Support\Settings;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Settings::class);
        $this->app->singleton(HtmlSanitizer::class);
        $this->app->singleton(MediaService::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        Password::defaults(fn () => Password::min(10)->letters()->numbers());

        // Ligação do e-mail de recuperação aponta para a rota do CMS.
        ResetPassword::createUrlUsing(fn (User $user, string $token) => route('admin.password.reset', ['token' => $token, 'email' => $user->email]));

        $this->registerGates();
        $this->registerRateLimiters();

        // Serviços publicados no menu e no rodapé (uma consulta por pedido).
        View::composer(['site.partials.header', 'site.partials.footer'], function ($view) {
            $view->with('navServices', once(fn () => Service::published()->ordered()->get(['id', 'title', 'slug'])));
        });

        // Contador de mensagens novas na sidebar do CMS.
        View::composer('admin.layouts.app', function ($view) {
            $user = auth()->user();
            $view->with('unreadMessages', $user && Gate::forUser($user)->allows('manage-messages')
                ? ContactMessage::unread()->count()
                : 0);
        });
    }

    /**
     * Permissões. Aplicadas no backend (rotas e controllers); a interface apenas as reflecte.
     *
     * - admin: acesso total
     * - editor: conteúdos (projectos, serviços, categorias, clientes/parceiros, galeria,
     *           páginas, blocos, homepage, media)
     */
    private function registerGates(): void
    {
        Gate::define('manage-content', fn (User $user) => $user->is_active && in_array($user->role, [Role::Admin, Role::Editor], true));
        Gate::define('manage-users', fn (User $user) => $user->is_active && $user->isAdmin());
        Gate::define('manage-settings', fn (User $user) => $user->is_active && $user->isAdmin());
        Gate::define('manage-messages', fn (User $user) => $user->is_active && $user->isAdmin());
    }

    private function registerRateLimiters(): void
    {
        // Formulários públicos: 5 envios por 10 minutos por IP.
        RateLimiter::for('forms', fn (Request $request) => Limit::perMinutes(10, 5)->by($request->ip()));

        // Recuperação de password.
        RateLimiter::for('password-reset', fn (Request $request) => Limit::perMinutes(15, 3)->by($request->ip()));
    }
}
