<?php

namespace Tests\Feature;

use App\Models\GalleryImage;
use App\Models\Media;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryAndMediaTest extends TestCase
{
    use RefreshDatabase;

    public function test_upload_associate_sort_and_delete_gallery_images(): void
    {
        $editor = $this->editor();
        $project = $this->makeProject();

        $this->actingAs($editor)->post('/admin/galeria', [
            'files' => [UploadedFile::fake()->image('a.jpg', 900, 600), UploadedFile::fake()->image('b.jpg', 900, 600)],
            'title' => 'Obra em curso', 'alt' => 'Trabalhadores em obra', 'project_id' => $project->id,
        ])->assertRedirect(route('admin.gallery.index'));

        $this->assertSame(2, GalleryImage::count());
        $this->assertSame(2, $project->images()->count());
        $this->assertSame('Trabalhadores em obra', Media::first()->alt);

        // Visível no site
        $this->get('/galeria')->assertOk()->assertSee('Obra em curso');

        // Ordenação
        [$first, $second] = GalleryImage::orderBy('id')->get()->all();
        $this->actingAs($editor)->postJson('/admin/galeria/ordenar', ['ids' => [$second->id, $first->id]])->assertOk();
        $this->assertSame(0, $second->fresh()->sort_order);

        // Ocultar
        $this->actingAs($editor)->put('/admin/galeria/'.$first->id, [
            'title' => 'Oculta', 'is_published' => '0', 'show_in_gallery' => '1', 'project_id' => $project->id,
        ])->assertRedirect();
        $this->get('/galeria')->assertDontSee('Oculta');

        // Eliminar
        $this->actingAs($editor)->delete('/admin/galeria/'.$first->id)->assertRedirect();
        $this->assertModelMissing($first);
    }

    public function test_images_of_unpublished_projects_are_hidden_from_gallery(): void
    {
        $project = $this->makeProject(['status' => 'draft']);
        $this->actingAs($this->editor())->post('/admin/galeria', [
            'files' => [UploadedFile::fake()->image('c.jpg', 600, 400)], 'title' => 'Imagem privada', 'project_id' => $project->id,
        ]);

        $this->get('/galeria')->assertDontSee('Imagem privada');
    }

    public function test_media_in_use_cannot_be_deleted(): void
    {
        $editor = $this->editor();
        $this->actingAs($editor)->post('/admin/media', ['files' => [UploadedFile::fake()->image('capa.jpg', 800, 600)], 'folder' => 'projectos']);
        $media = Media::firstOrFail();
        $this->makeProject(['cover_id' => $media->id]);

        $this->actingAs($editor)->delete('/admin/media/'.$media->id)->assertSessionHas('error');
        $this->assertModelExists($media);
    }

    public function test_unused_media_can_be_deleted_with_files(): void
    {
        $editor = $this->editor();
        $this->actingAs($editor)->post('/admin/media', ['files' => [UploadedFile::fake()->image('x.jpg', 1400, 900)]]);
        $media = Media::firstOrFail();
        $paths = $media->allPaths();

        $this->actingAs($editor)->delete('/admin/media/'.$media->id)->assertRedirect(route('admin.media.index'));
        $this->assertModelMissing($media);
        foreach ($paths as $path) {
            Storage::disk('uploads')->assertMissing($path);
        }
    }

    public function test_replace_keeps_id_and_clears_placeholder_flag(): void
    {
        $editor = $this->editor();
        $this->actingAs($editor)->post('/admin/media', ['files' => [UploadedFile::fake()->image('ilustrativa.jpg', 800, 600)], 'is_placeholder' => '1']);
        $media = Media::firstOrFail();
        $this->assertTrue($media->is_placeholder);
        $oldPath = $media->path;

        $this->actingAs($editor)->post("/admin/media/{$media->id}/substituir", ['file' => UploadedFile::fake()->image('real.jpg', 1800, 1200)])->assertRedirect();

        $media->refresh();
        $this->assertFalse($media->is_placeholder);
        $this->assertNotSame($oldPath, $media->path);
        Storage::disk('uploads')->assertMissing($oldPath);
        Storage::disk('uploads')->assertExists($media->path);
    }

    public function test_svg_is_sanitized(): void
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"><script>alert(2)</script><rect width="10" height="10"/></svg>';
        $this->actingAs($this->editor())->post('/admin/media', [
            'files' => [UploadedFile::fake()->createWithContent('logo.svg', $svg)->mimeType('image/svg+xml')], 'folder' => 'logotipos',
        ])->assertRedirect();

        $stored = Storage::disk('uploads')->get(Media::firstOrFail()->path);
        $this->assertStringNotContainsString('<script', $stored);
        $this->assertStringNotContainsString('onload', $stored);
        $this->assertStringContainsString('<rect', $stored);
    }

    public function test_upload_rejects_executable_files(): void
    {
        $this->actingAs($this->editor())->post('/admin/media', [
            'files' => [UploadedFile::fake()->create('virus.exe', 10, 'application/x-msdownload')],
        ])->assertSessionHasErrors('files.0');
        $this->assertSame(0, Media::count());
    }
}
