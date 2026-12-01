<?php

namespace Tests\Feature;

use App\Enums\PublishStatus;
use App\Models\GalleryImage;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectManagementTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Reabilitação de escola primária',
            'excerpt' => 'Reabilitação geral.',
            'description' => '<p>Texto <strong>rico</strong></p><script>alert(1)</script>',
            'location' => 'Cacuaco, Luanda',
            'scope' => "Pintura\nCoberturas",
            'robots_index' => '1',
        ], $overrides);
    }

    public function test_create_project_as_draft_is_not_public(): void
    {
        $this->actingAs($this->editor())->post('/admin/projectos', $this->payload(['action' => 'draft']))->assertRedirect();

        $project = Project::firstOrFail();
        $this->assertSame(PublishStatus::Draft, $project->status);
        $this->assertSame('reabilitacao-de-escola-primaria', $project->slug);
        $this->assertStringNotContainsString('<script>', $project->description);
        $this->assertStringContainsString('<strong>rico</strong>', $project->description);

        $this->get('/projectos/'.$project->slug)->assertNotFound();
        $this->get('/projectos')->assertDontSee('Reabilitação de escola primária');
    }

    public function test_publish_unpublish_and_feature(): void
    {
        $editor = $this->editor();
        $this->actingAs($editor)->post('/admin/projectos', $this->payload(['action' => 'publish']));
        $project = Project::firstOrFail();

        $this->get('/projectos/'.$project->slug)->assertOk()->assertSee('Reabilitação de escola primária')->assertSee('Pintura');
        $this->assertNotNull($project->published_at);

        $this->actingAs($editor)->patch("/admin/projectos/{$project->id}/estado", ['action' => 'feature']);
        $this->assertTrue($project->fresh()->is_featured);
        $this->get('/')->assertSee('Reabilitação de escola primária');

        $this->actingAs($editor)->patch("/admin/projectos/{$project->id}/estado", ['action' => 'unpublish']);
        $this->get('/projectos/'.$project->slug)->assertNotFound();
    }

    public function test_edit_project(): void
    {
        $project = $this->makeProject();

        $this->actingAs($this->editor())->put('/admin/projectos/'.$project->id, $this->payload([
            'title' => 'Título actualizado', 'slug' => 'novo-endereco', 'action' => 'publish',
        ]))->assertRedirect(route('admin.projects.edit', $project));

        $this->assertSame('Título actualizado', $project->fresh()->title);
        $this->get('/projectos/novo-endereco')->assertOk();
    }

    public function test_validation_errors(): void
    {
        $this->actingAs($this->editor())->post('/admin/projectos', ['title' => '', 'action' => 'draft'])
            ->assertSessionHasErrors('title');
    }

    public function test_add_images_set_cover_and_remove_image(): void
    {
        $editor = $this->editor();
        $project = $this->makeProject();

        $this->actingAs($editor)->post("/admin/projectos/{$project->id}/imagens", [
            'files' => [UploadedFile::fake()->image('obra1.jpg', 1600, 1000), UploadedFile::fake()->image('obra2.png', 800, 600)],
        ])->assertRedirect();

        $project->refresh();
        $this->assertCount(2, $project->images);
        $this->assertSame($project->images->first()->media_id, $project->cover_id, 'A primeira imagem passa a capa.');
        Storage::disk('uploads')->assertExists($project->images->first()->media->path);
        $this->assertArrayHasKey('thumb', $project->images->first()->media->variants);

        $second = $project->images->last();
        $this->actingAs($editor)->post("/admin/projectos/{$project->id}/imagens/{$second->id}/capa");
        $this->assertSame($second->media_id, $project->fresh()->cover_id);

        $this->actingAs($editor)->postJson("/admin/projectos/{$project->id}/imagens/ordenar", ['ids' => [$second->id, $project->images->first()->id]])->assertOk();
        $this->assertSame(0, $second->fresh()->sort_order);

        $this->actingAs($editor)->delete("/admin/projectos/{$project->id}/imagens/{$second->id}")->assertRedirect();
        $this->assertModelMissing($second);
        $this->assertNull($project->fresh()->cover_id);
        $this->assertDatabaseHas('media', ['id' => $second->media_id]); // o ficheiro continua na biblioteca
    }

    public function test_rejects_non_image_upload(): void
    {
        $project = $this->makeProject();
        $fake = UploadedFile::fake()->createWithContent('shell.php.jpg', '<?php system($_GET["c"]); ?>');

        $this->actingAs($this->editor())->post("/admin/projectos/{$project->id}/imagens", ['files' => [$fake]])
            ->assertSessionHasErrors('files');
        $this->assertSame(0, GalleryImage::count());
    }

    public function test_delete_and_restore_project(): void
    {
        $editor = $this->editor();
        $project = $this->makeProject();

        $this->actingAs($editor)->delete('/admin/projectos/'.$project->id)->assertRedirect(route('admin.projects.index'));
        $this->assertSoftDeleted($project);
        $this->get('/projectos/'.$project->slug)->assertNotFound();

        $this->actingAs($editor)->post("/admin/projectos/{$project->id}/restaurar")->assertRedirect();
        $this->assertNotSoftDeleted($project);
    }
}
