<?php

namespace Tests\Feature;

use App\Enums\PublishStatus;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_service_lifecycle(): void
    {
        $editor = $this->editor();

        // Criar (rascunho)
        $this->actingAs($editor)->post('/admin/servicos', [
            'title' => 'Gerenciamento de obras', 'excerpt' => 'Planeamento.', 'highlights' => "Cronogramas\nCustos",
            'icon' => 'fas fa-tasks', 'action' => 'draft', 'robots_index' => '1',
        ])->assertRedirect();
        $service = Service::firstOrFail();
        $this->assertSame(PublishStatus::Draft, $service->status);
        $this->get('/servicos/gerenciamento-de-obras')->assertNotFound();

        // Publicar
        $this->actingAs($editor)->patch("/admin/servicos/{$service->id}/estado", ['action' => 'publish']);
        $this->get('/servicos/gerenciamento-de-obras')->assertOk()->assertSee('Cronogramas');
        $this->get('/servicos')->assertSee('Gerenciamento de obras');

        // Editar
        $this->actingAs($editor)->put('/admin/servicos/'.$service->id, [
            'title' => 'Gestão de obras', 'slug' => 'gerenciamento-de-obras', 'action' => 'publish', 'robots_index' => '1',
        ])->assertRedirect();
        $this->get('/servicos/gerenciamento-de-obras')->assertSee('Gestão de obras');

        // Despublicar
        $this->actingAs($editor)->patch("/admin/servicos/{$service->id}/estado", ['action' => 'unpublish']);
        $this->get('/servicos/gerenciamento-de-obras')->assertNotFound();

        // Eliminar
        $this->actingAs($editor)->delete('/admin/servicos/'.$service->id)->assertRedirect();
        $this->assertSoftDeleted($service);
    }

    public function test_invalid_icon_is_rejected(): void
    {
        $this->actingAs($this->editor())->post('/admin/servicos', [
            'title' => 'X', 'icon' => '"><script>', 'action' => 'draft',
        ])->assertSessionHasErrors('icon');
    }

    public function test_sorting_services(): void
    {
        $a = $this->makeService(['title' => 'A', 'sort_order' => 0]);
        $b = $this->makeService(['title' => 'B', 'sort_order' => 1]);

        $this->actingAs($this->editor())->postJson('/admin/servicos/ordenar', ['ids' => [$b->id, $a->id]])->assertOk();
        $this->assertSame(0, $b->fresh()->sort_order);
        $this->assertSame(1, $a->fresh()->sort_order);
    }
}
