<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermissionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_can_manage_content(): void
    {
        $editor = $this->editor();

        foreach (['/admin', '/admin/projectos', '/admin/servicos', '/admin/galeria', '/admin/paginas', '/admin/media', '/admin/homepage'] as $url) {
            $this->actingAs($editor)->get($url)->assertOk();
        }
    }

    public function test_editor_cannot_access_admin_only_areas(): void
    {
        $editor = $this->editor();
        $message = ContactMessage::create(['name' => 'A', 'email' => 'a@b.ao', 'subject' => 'x', 'message' => 'mensagem longa']);

        $this->actingAs($editor)->get('/admin/utilizadores')->assertForbidden();
        $this->actingAs($editor)->get('/admin/configuracoes/geral')->assertForbidden();
        $this->actingAs($editor)->get('/admin/mensagens')->assertForbidden();
        $this->actingAs($editor)->get('/admin/mensagens/'.$message->id)->assertForbidden();
        $this->actingAs($editor)->put('/admin/configuracoes/contactos', ['contact__phone' => '+244 900 000 000'])->assertForbidden();
        $this->actingAs($editor)->post('/admin/utilizadores', [
            'name' => 'Intruso', 'email' => 'x@y.ao', 'role' => 'admin', 'password' => 'Segura12345', 'password_confirmation' => 'Segura12345',
        ])->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'x@y.ao']);
    }

    public function test_admin_can_create_editor_and_deactivate_it(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/utilizadores', [
            'name' => 'Editora', 'email' => 'editora@editreia.ao', 'role' => 'editor', 'is_active' => '1',
            'password' => 'Segura12345', 'password_confirmation' => 'Segura12345',
        ])->assertRedirect(route('admin.users.index'));

        $editor = User::where('email', 'editora@editreia.ao')->firstOrFail();
        $this->assertFalse($editor->isAdmin());

        $this->actingAs($admin)->put('/admin/utilizadores/'.$editor->id, [
            'name' => 'Editora', 'email' => 'editora@editreia.ao', 'role' => 'editor', 'is_active' => '0',
        ])->assertRedirect();
        $this->assertFalse($editor->fresh()->is_active);
    }

    public function test_last_admin_cannot_be_demoted_or_deleted(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->put('/admin/utilizadores/'.$admin->id, [
            'name' => $admin->name, 'email' => $admin->email, 'role' => 'editor', 'is_active' => '1',
        ])->assertSessionHas('error');
        $this->assertTrue($admin->fresh()->isAdmin());

        $this->actingAs($admin)->delete('/admin/utilizadores/'.$admin->id)->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_weak_passwords_are_rejected(): void
    {
        $this->actingAs($this->admin())->post('/admin/utilizadores', [
            'name' => 'X', 'email' => 'fraca@editreia.ao', 'role' => 'editor',
            'password' => '123', 'password_confirmation' => '123',
        ])->assertSessionHasErrors('password');
    }
}
