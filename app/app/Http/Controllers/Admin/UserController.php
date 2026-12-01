<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', ['users' => User::orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new User(['role' => Role::Editor, 'is_active' => true])]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $user = User::create($request->validated());
        ActivityLogger::log('created', "Criou o utilizador {$user->email} ({$user->role->label()})", $user);

        return redirect()->route('admin.users.index')->with('success', 'Utilizador criado.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if ($response = $this->guardLastAdmin($request, $user, $data)) {
            return $response;
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        // Desactivar ou mudar a password termina as sessões abertas desse utilizador.
        if (! $user->is_active || isset($data['password'])) {
            DB::table('sessions')->where('user_id', $user->id)->where('id', '!=', $request->session()->getId())->delete();
        }

        ActivityLogger::log('updated', "Editou o utilizador {$user->email}", $user);

        return redirect()->route('admin.users.index')->with('success', 'Utilizador actualizado.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Não pode eliminar a sua própria conta.');
        }
        if ($user->isAdmin() && User::where('role', Role::Admin)->where('is_active', true)->count() <= 1) {
            return back()->with('error', 'Tem de existir pelo menos um administrador activo.');
        }

        $user->delete();
        ActivityLogger::log('deleted', "Eliminou o utilizador {$user->email}");

        return redirect()->route('admin.users.index')->with('success', 'Utilizador eliminado.');
    }

    /** Impede que o sistema fique sem administradores activos. */
    private function guardLastAdmin(Request $request, User $user, array $data): ?RedirectResponse
    {
        $losingAdmin = $user->isAdmin() && ($data['role'] !== Role::Admin->value || ! $data['is_active']);
        if (! $losingAdmin) {
            return null;
        }

        if ($user->id === $request->user()->id) {
            return back()->withInput()->with('error', 'Não pode retirar o seu próprio acesso de administrador.');
        }
        if (User::where('role', Role::Admin)->where('is_active', true)->count() <= 1) {
            return back()->withInput()->with('error', 'Tem de existir pelo menos um administrador activo.');
        }

        return null;
    }
}
