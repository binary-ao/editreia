<?php

namespace Tests\Feature;

use App\Mail\NewContactMessage;
use App\Models\ContactMessage;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'type' => 'orcamento',
            'name' => 'Maria Domingos',
            'company' => 'Administração Municipal',
            'email' => 'Maria@Exemplo.ao',
            'phone' => '+244 923 000 000',
            'subject' => 'Reabilitação de escola',
            'message' => 'Pretendemos uma proposta para reabilitar uma escola.',
            'consent' => '1',
        ], $overrides);
    }

    /** Simula o visitante a abrir a página há tempo suficiente (anti-spam de tempo mínimo). */
    private function withStartedForm(): static
    {
        return $this->withSession(['contact_form_started_at' => now()->subMinute()->timestamp]);
    }

    public function test_submission_is_stored_and_admin_is_notified(): void
    {
        Mail::fake();
        app(Settings::class)->setMany(['contact.email' => 'geral@editreia.ao']);
        $service = $this->makeService();

        $this->withStartedForm()->post('/contactos', $this->validData(['service_id' => $service->id]))
            ->assertRedirect(route('contact'))
            ->assertSessionHas('contact_success');

        $message = ContactMessage::firstOrFail();
        $this->assertSame('maria@exemplo.ao', $message->email);
        $this->assertSame($service->title, $message->service_label);
        $this->assertNull($message->read_at);
        Mail::assertSent(NewContactMessage::class);
    }

    public function test_validation_errors_are_returned(): void
    {
        $this->withStartedForm()->post('/contactos', $this->validData(['email' => 'invalido', 'message' => 'curta', 'consent' => null]))
            ->assertSessionHasErrors(['email', 'message', 'consent']);
        $this->assertSame(0, ContactMessage::count());
    }

    public function test_html_is_stripped(): void
    {
        $this->withStartedForm()->post('/contactos', $this->validData(['message' => '<script>alert(1)</script>Mensagem com mais de dez caracteres']));
        $this->assertStringNotContainsString('<script>', ContactMessage::firstOrFail()->message);
    }

    public function test_honeypot_discards_spam_silently(): void
    {
        $this->withStartedForm()->post('/contactos', $this->validData(['website' => 'http://spam.example']))
            ->assertSessionHas('contact_success');
        $this->assertSame(0, ContactMessage::count());
    }

    public function test_too_fast_submission_is_discarded(): void
    {
        $this->withSession(['contact_form_started_at' => now()->timestamp])->post('/contactos', $this->validData());
        $this->assertSame(0, ContactMessage::count());
    }

    public function test_form_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->withStartedForm()->post('/contactos', $this->validData());
        }
        $this->withStartedForm()->post('/contactos', $this->validData())->assertStatus(429);
    }

    public function test_admin_reads_answers_and_archives_message(): void
    {
        $admin = $this->admin();
        $this->withStartedForm()->post('/contactos', $this->validData());
        $message = ContactMessage::firstOrFail();

        $this->actingAs($admin)->get('/admin/mensagens')->assertOk()->assertSee('Maria Domingos');
        $this->actingAs($admin)->get('/admin/mensagens/'.$message->id)->assertOk()->assertSee('Pretendemos uma proposta');
        $this->assertNotNull($message->fresh()->read_at, 'Abrir a mensagem marca-a como lida.');

        $this->actingAs($admin)->patch('/admin/mensagens/'.$message->id, ['action' => 'unread']);
        $this->assertNull($message->fresh()->read_at);

        $this->actingAs($admin)->patch('/admin/mensagens/'.$message->id, ['action' => 'answered']);
        $this->assertNotNull($message->fresh()->answered_at);

        $this->actingAs($admin)->patch('/admin/mensagens/'.$message->id, ['action' => 'archive']);
        $this->assertNotNull($message->fresh()->archived_at);
        $this->actingAs($admin)->get('/admin/mensagens?caixa=arquivo')->assertSee('Maria Domingos');

        $this->actingAs($admin)->delete('/admin/mensagens/'.$message->id)->assertRedirect();
        $this->assertModelMissing($message);
    }
}
