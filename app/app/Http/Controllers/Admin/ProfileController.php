<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Dados e password do próprio utilizador.
 */
class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('admin.profile', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => ['required_with:password', 'nullable', 'current_password'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ], ['current_password.current_password' => 'A password actual está incorrecta.'], [
            'name' => 'nome', 'email' => 'e-mail', 'current_password' => 'password actual', 'password' => 'nova password',
        ]);

        $user->name = $data['name'];
        $user->email = mb_strtolower($data['email']);
        if (! empty($data['password'])) {
            $user->password = $data['password'];
            // Termina as outras sessões abertas.
            DB::table('sessions')->where('user_id', $user->id)->where('id', '!=', $request->session()->getId())->delete();
        }
        $user->save();
        ActivityLogger::log('updated', 'Actualizou o seu perfil', $user);

        return back()->with('success', 'Perfil actualizado.');
    }
}
