<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;
use Throwable;

/**
 * Recuperação de password por e-mail (requer SMTP configurado no .env).
 */
class PasswordResetController extends Controller
{
    public function request(): View
    {
        return view('admin.auth.forgot-password');
    }

    public function email(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email', 'max:150']], [], ['email' => 'e-mail']);

        try {
            Password::sendResetLink(['email' => mb_strtolower($request->input('email')), 'is_active' => true]);
        } catch (Throwable $e) {
            Log::error('Recuperação de password: falha no envio de e-mail. '.$e->getMessage());

            return back()->withErrors(['email' => 'Não foi possível enviar o e-mail. Verifique a configuração SMTP ou contacte o administrador.']);
        }

        // Resposta idêntica exista ou não a conta (não revela e-mails registados).
        return back()->with('status', 'Se existir uma conta activa com esse e-mail, receberá uma ligação para redefinir a password.');
    }

    public function reset(Request $request, string $token): View
    {
        return view('admin.auth.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::defaults()],
        ], [], ['email' => 'e-mail', 'password' => 'nova password']);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('admin.login')->with('status', 'Password redefinida. Já pode iniciar sessão.')
            : back()->withErrors(['email' => 'A ligação é inválida ou expirou. Peça uma nova.']);
    }
}
