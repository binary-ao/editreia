<?php

namespace Tests\Feature;

use App\Enums\PublishStatus;
use App\Models\NewsPost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsManagementTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'EDITREIA conclui reabilitação em Cacuaco',
            'excerpt' => 'Obra entregue à Direcção Municipal da Educação.',
            'body' => '<p>Texto da <strong>notícia</strong></p><script>alert(1)</script>',
            'robots_index' => '1',
        ], $overrides);
    }

    public function test_full_news_lifecycle(): void
    {
        $editor = $this->editor();

        // Rascunho: invisível no site
        $this->actingAs($editor)->post('/admin/noticias', $this->payload(['action' => 'draft']))->assertRedirect();
        $post = NewsPost::firstOrFail();
        $this->assertSame(PublishStatus::Draft, $post->status);
        $this->assertStringNotContainsString('<script>', $post->body);
        $this->get('/noticias/'.$post->slug)->assertNotFound();
        $this->get('/noticias')->assertSee('Ainda não existem notícias');

        // Publicar
        $this->actingAs($editor)->put('/admin/noticias/'.$post->id, $this->payload(['action' => 'publish']))->assertRedirect();
        $this->assertNotNull($post->fresh()->published_at);
        $this->get('/noticias')->assertSee('EDITREIA conclui reabilitação em Cacuaco');
        $this->get('/noticias/'.$post->slug)->assertOk()->assertSee('<strong>notícia</strong>', false)->assertSee('NewsArticle');
        $this->get('/sitemap.xml')->assertSee('/noticias/'.$post->slug, false);

        // Homepage mostra as mais recentes; destaque funciona
        $this->get('/')->assertSee('Últimas notícias')->assertSee('EDITREIA conclui reabilitação em Cacuaco');
        $this->actingAs($editor)->patch("/admin/noticias/{$post->id}/estado", ['action' => 'feature']);
        $this->assertTrue($post->fresh()->is_featured);

        // Despublicar, eliminar e restaurar
        $this->actingAs($editor)->patch("/admin/noticias/{$post->id}/estado", ['action' => 'unpublish']);
        $this->get('/noticias/'.$post->slug)->assertNotFound();

        $this->actingAs($editor)->delete('/admin/noticias/'.$post->id)->assertRedirect(route('admin.news.index'));
        $this->assertSoftDeleted($post);
        $this->actingAs($editor)->post("/admin/noticias/{$post->id}/restaurar")->assertRedirect();
        $this->assertNotSoftDeleted($post);
    }

    public function test_scheduled_news_is_hidden_until_its_date(): void
    {
        $post = NewsPost::create(['title' => 'Notícia agendada', 'status' => PublishStatus::Published, 'published_at' => now()->addDay()]);

        $this->get('/noticias/'.$post->slug)->assertNotFound();
        $this->get('/noticias')->assertDontSee('Notícia agendada');
    }

    public function test_news_are_listed_newest_first(): void
    {
        NewsPost::create(['title' => 'Notícia antiga', 'status' => PublishStatus::Published, 'published_at' => now()->subMonth()]);
        NewsPost::create(['title' => 'Notícia recente', 'status' => PublishStatus::Published, 'published_at' => now()->subDay()]);

        $this->get('/noticias')->assertSeeInOrder(['Notícia recente', 'Notícia antiga']);
    }

    public function test_validation_and_guest_protection(): void
    {
        $this->post('/admin/noticias', $this->payload(['action' => 'publish']))->assertRedirect(route('admin.login'));
        $this->actingAs($this->editor())->post('/admin/noticias', ['title' => '', 'action' => 'draft'])->assertSessionHasErrors('title');
    }

    public function test_menu_groups_news_gallery_and_contacts_under_comunicacao(): void
    {
        $html = $this->get('/noticias')->assertOk()->getContent();

        $this->assertStringContainsString('Comunicação', $html);
        $menu = substr($html, strpos($html, '>Comunicação</a>'));
        $menu = substr($menu, 0, strpos($menu, '</ul>'));
        foreach ([route('news.index'), route('gallery'), route('contact')] as $url) {
            $this->assertStringContainsString('href="'.$url.'"', $menu);
        }
    }
}
