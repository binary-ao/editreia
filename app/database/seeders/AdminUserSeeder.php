<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Cria o administrador inicial a partir das variáveis ADMIN_NAME, ADMIN_EMAIL e ADMIN_PASSWORD do .env.
 * Não existem credenciais no código: sem estas variáveis, nenhum utilizador é criado.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            $this->command?->warn('ADMIN_EMAIL/ADMIN_PASSWORD não definidos no .env: administrador não criado.');

            return;
        }

        if (strlen($password) < 10) {
            $this->command?->error('ADMIN_PASSWORD deve ter pelo menos 10 caracteres.');

            return;
        }

        User::firstOrCreate(
            ['email' => mb_strtolower($email)],
            ['name' => env('ADMIN_NAME', 'Administrador'), 'password' => $password, 'role' => Role::Admin, 'is_active' => true],
        );

        $this->command?->info("Administrador: $email");
    }
}
