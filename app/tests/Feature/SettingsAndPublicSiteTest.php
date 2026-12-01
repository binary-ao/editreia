<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SettingsAndPublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render(): void
    {
        Page::create(['slug' => 'empresa', 'title' => 'A Empresa', 'body' => '<p>Quem somos</p>', 'is_system' => true]);
        $service = $this->makeService();
        $project = $this->makeProject();

        foreach (['/', '/empresa', '/servicos', '/servicos/'.$service->slug, '/projectos', '/projectos/'.$project->slug,
            '/clientes-e-parceiros', '/galeria', '/contactos'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_settings_changes_are_reflected_on_the_website(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->put('/admin/configuracoes/contactos', [
            'contact__phone' => '+244 999 111 222',
            'contact__email' => 'geral@editreia.ao',
            'contact__whatsapp' => '+244 999 111 223',
        ])->assertRedirect(route('admin.settings.edit', 'contactos'));

        $this->actingAs($admin)->put('/admin/configuracoes/redes', [
            'social__linkedin' => 'https://www.linkedin.com/company/editreia',
        ])->assertRedirect();

        // Logótipo
        $this->actingAs($admin)->post('/admin/media', ['files' => [UploadedFile::fake()->image('novo-logo.png', 520, 120)], 'folder' => 'logotipos']);
        $logo = Media::firstOrFail();
        $this->actingAs($admin)->put('/admin/configuracoes/geral', [
            'company__name' => 'EDITREIA', 'branding__logo' => $logo->id,
        ])->assertRedirect();

        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('+244 999 111 222', $html);
        $this->assertStringContainsString('geral@editreia.ao', $html);
        $this->assertStringContainsString('https://www.linkedin.com/company/editreia', $html);
        $this->assertStringContainsString('wa.me/244999111223', $html);
        $this->assertStringContainsString($logo->url(), $html);
    }

    public function test_settings_validation(): void
    {
        $this->actingAs($this->admin())->put('/admin/configuracoes/redes', ['social__facebook' => 'javascript:alert(1)'])
            ->assertSessionHasErrors('social__facebook');
        $this->actingAs($this->admin())->put('/admin/homepage', ['home__hero_title' => 'Título', 'home__cta_primary_url' => 'javascript:alert(1)'])
            ->assertSessionHasErrors('home__cta_primary_url');
    }

    public function test_homepage_editor_can_change_hero(): void
    {
        $this->actingAs($this->editor())->put('/admin/homepage', [
            'home__hero_title' => 'Novo título do hero', 'home__show_stats' => '0',
        ])->assertRedirect(route('admin.homepage.edit'));

        $this->get('/')->assertSee('Novo título do hero');
    }

    public function test_seo_endpoints(): void
    {
        $project = $this->makeProject(['meta_description' => 'Descrição SEO do projecto']);
        $this->makeProject(['title' => 'Oculto', 'status' => 'draft']);

        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('/projectos/'.$project->slug, false)
            ->assertDontSee('/projectos/oculto', false);

        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin')->assertSee('Sitemap:');

        $this->get('/projectos/'.$project->slug)
            ->assertSee('<meta name="description" content="Descrição SEO do projecto">', false)
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('property="og:image"', false);
    }

    public function test_security_headers_and_admin_noindex(): void
    {
        $this->get('/')->assertHeader('X-Frame-Options', 'SAMEORIGIN')->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->get('/admin/login')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_unknown_page_returns_404_page(): void
    {
        $this->get('/nao-existe')->assertNotFound()->assertSee('Página não encontrada');
    }
}
