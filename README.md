# EDITREIA — Website institucional e CMS

Website institucional da **EDITREIA Empreendimentos – Comércio e Serviços (SU), Lda.** (engenharia, construção civil, obras públicas, projectos e fiscalização, Angola), com painel de gestão de conteúdos próprio.

- **Site público:** Início, A Empresa, Serviços (+ detalhe), Projectos (portfólio com filtros, pesquisa e paginação + detalhe), Clientes e Parceiros, Galeria (lightbox), Contactos (formulário de contacto/orçamento/informação), Política de privacidade, sitemap.xml e robots.txt.
- **CMS (`/admin`):** dashboard, projectos (rascunho/publicação/destaque/galeria/lixo), serviços, categorias, clientes, parceiros, galeria, páginas, blocos institucionais, homepage, mensagens, biblioteca de media (com substituição de imagens ilustrativas), configurações, SEO, utilizadores e perfis (administrador/editor).

## Tecnologias
PHP 8.2 · Laravel 12 · MySQL/MariaDB · Blade · Bootstrap 5 e plugins do template **Renova** (Swiper, Magnific Popup, AOS) · Intervention Image (GD) · Symfony HTML Sanitizer. Sem Node.js nem build de front-end.

## Estrutura
```
editreia/
├── app/        Aplicação Laravel (código, migrations, seeders, views, testes)
├── docs/       Documentação do projecto
├── 01_TEMPLATE_RENOVA/ 02_IDENTIDADE/ 03_DOCUMENTOS/   Materiais originais (não versionados)
└── _template_extraido/   Template descompactado para consulta (não versionado)
```

## Início rápido
```bash
cd app
composer install
cp .env.example .env && php artisan key:generate
# configurar DB_* e ADMIN_EMAIL / ADMIN_PASSWORD no .env
php artisan migrate --seed
php artisan serve
```
Site: http://127.0.0.1:8000 · CMS: http://127.0.0.1:8000/admin

Testes: `php artisan test` (base `editreia_test`).

## Documentação
| Documento | Conteúdo |
|---|---|
| [docs/RELATORIO_INSPECCAO.md](docs/RELATORIO_INSPECCAO.md) | Inventário, análise do template, conteúdos verificados, **divergências a confirmar** |
| [docs/ARQUITECTURA_TECNICA.md](docs/ARQUITECTURA_TECNICA.md) | Stack, arquitectura, design system |
| [docs/BASE_DE_DADOS.md](docs/BASE_DE_DADOS.md) | Tabelas e relações |
| [docs/INSTALACAO.md](docs/INSTALACAO.md) | Instalação local e comandos |
| [docs/DEPLOY.md](docs/DEPLOY.md) | Publicação em cPanel |
| [docs/CMS.md](docs/CMS.md) | Manual do painel |
| [docs/SEGURANCA.md](docs/SEGURANCA.md) | Medidas de segurança e recomendações |
| [docs/PROGRESSO.md](docs/PROGRESSO.md) | Estado do desenvolvimento e pendências |
