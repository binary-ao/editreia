<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_available(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Iniciar sessão');
    }

    public function test_user_can_login_with_correct_credentials(): void
    {
        $user = User::factory()->admin()->create(['password' => 'Segura12345']);

        $this->post('/admin/login', ['email' => $user->email, 'password' => 'Segura12345'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->create(['password' => 'Segura12345']);

        $this->from('/admin/login')->post('/admin/login', ['email' => $user->email, 'password' => 'errada'])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->inactive()->create(['password' => 'Segura12345']);

        $this->post('/admin/login', ['email' => $user->email, 'password' => 'Segura12345'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_deactivated_user_is_logged_out_on_next_request(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $user->update(['is_active' => false]);

        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_failures(): void
    {
        $user = User::factory()->create(['password' => 'Segura12345']);
        RateLimiter::clear(strtolower($user->email).'|127.0.0.1');

        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => $user->email, 'password' => 'errada']);
        }

        $this->post('/admin/login', ['email' => $user->email, 'password' => 'Segura12345'])
            ->assertSessionHasErrors('email');
        $this->assertStringContainsString('Demasiadas tentativas', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_logout(): void
    {
        $this->actingAs($this->admin())->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_guest_cannot_access_admin_area(): void
    {
        foreach (['/admin', '/admin/projectos', '/admin/mensagens', '/admin/utilizadores', '/admin/configuracoes/geral'] as $url) {
            $this->get($url)->assertRedirect(route('admin.login'));
        }
        $this->post('/admin/projectos', ['title' => 'x'])->assertRedirect(route('admin.login'));
    }
}
