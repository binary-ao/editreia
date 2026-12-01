# Arquitectura Técnica — EDITREIA

## 1. Stack escolhida

| Camada | Tecnologia | Justificação |
|---|---|---|
| Linguagem | PHP 8.2+ | Disponível no XAMPP local e na generalidade dos alojamentos cPanel |
| Framework | Laravel 12 | MVC maduro, autenticação, validação (Form Requests), Policies, rate limiting, CSRF, migrations, filas e mail nativos. Suporte de segurança até 2027 |
| Templates | Blade + componentes Blade | Server-side rendering: bom para SEO, sem build de JavaScript |
| Base de dados | MySQL 8 / MariaDB 10.4+ | Padrão em alojamento convencional. Migrations com chaves estrangeiras e índices |
| CSS/JS público | Assets do template Renova (Bootstrap 5, jQuery, Swiper, Isotope, Magnific Popup, AOS) + `editreia.css`/`editreia.js` | Reaproveitamento máximo do template, sem Node/Vite. Os ficheiros servem-se tal como estão |
| CSS/JS do CMS | Bootstrap 5 (o mesmo ficheiro do template) + `admin.css`/`admin.js` próprios | Uma única framework CSS em todo o projecto |
| Imagens | `intervention/image` v3 (driver GD) | Redimensionamento, variantes thumb/médio, remoção de metadados EXIF, conversão segura |
| Sanitização HTML | `symfony/html-sanitizer` | Conteúdo rico das páginas institucionais (lista branca de tags) |
| E-mail | Mailer do Laravel por SMTP (`.env`) | Notificação de novas mensagens; recuperação de password |
| Cache | Driver `file` (ou `database`) | Configurações do site guardadas em cache, invalidadas ao gravar |

**Não utilizados, por decisão:** React/Vue/SPA, Tailwind, Node/Vite, pacotes de admin (Filament/Nova) e o spatie/permission. Dois papéis fixos resolvem-se com Gates/Policies nativos, com menos dependências.

## 2. Arquitectura da aplicação

```
Navegador ──► public/index.php ──► Router
                                   ├── web.php      (site público)       → Controllers\Site\*
                                   └── admin.php    (/admin, auth+active) → Controllers\Admin\*
Controllers ──► Form Requests (validação) ──► Models (Eloquent) ──► MySQL
            └─► Services (MediaService, ActivityLogger, Settings)
Views: resources/views/site/*  (layout do template Renova)
       resources/views/admin/* (layout do CMS)
       resources/views/components/* (componentes Blade partilhados)
```

### Estrutura de pastas relevante
```
editreia/
├── 01_TEMPLATE_RENOVA/ 02_IDENTIDADE/ 03_DOCUMENTOS/   (originais, intocados)
├── docs/                                               (documentação)
└── app/                                                (aplicação Laravel)
    ├── app/
    │   ├── Enums/                 Role, PublishStatus, MessageStatus, CategoryType…
    │   ├── Http/Controllers/Site  HomeController, PageController, ServiceController, ProjectController,
    │   │                          GalleryController, ContactController, SitemapController
    │   ├── Http/Controllers/Admin DashboardController, ProjectController, ServiceController, … (1 por módulo)
    │   ├── Http/Controllers/Auth  LoginController, PasswordResetController
    │   ├── Http/Requests/Admin    1 Form Request por formulário
    │   ├── Http/Middleware        EnsureUserIsActive, SecurityHeaders
    │   ├── Models/                User, Media, Category, Service, Project, GalleryImage, Organization,
    │   │                          Page, ContentBlock, Setting, ContactMessage, ActivityLog
    │   ├── Models/Concerns        HasSeo, HasSlug, Publishable
    │   ├── Policies/              regras de acesso por modelo
    │   ├── Services/              MediaService (uploads), ActivityLogger
    │   ├── Support/               Settings (cache de configurações), HtmlSanitizer
    │   └── Mail/                  NewContactMessage
    ├── database/migrations, seeders (+ seeders/assets: imagens iniciais)
    ├── public/assets/             CSS/JS/fontes do template + editreia.css/js + admin.css/js
    ├── public/uploads/            ficheiros enviados pelo CMS (bloqueio de execução via .htaccess)
    ├── resources/views/
    └── routes/web.php, routes/admin.php
```

## 3. Fluxo frontend/backend
1. O pedido público chega a um controller `Site\*`, que lê **só conteúdo publicado** (scopes `published()`), ordenado por `sort_order`.
2. As views Blade usam o layout `site.layouts.app`, que injecta `setting()` (contactos, redes sociais, SEO global) e o componente `<x-seo>` (title, description, canonical, Open Graph, robots, JSON-LD).
3. Formulários públicos: `POST /contactos` → `ContactRequest` (validação + honeypot + tempo mínimo) → `ContactMessage` → e-mail ao administrador (se o SMTP estiver configurado) → redirect com mensagem de sucesso (padrão PRG, que evita reenvios).

## 4. Base de dados
Ver `docs/BASE_DE_DADOS.md` (diagrama ER e descrição das tabelas).

## 5. Autenticação e autorização
- Login próprio (`/admin/login`) com `Auth::attempt`, regeneração de sessão, `remember me` opcional.
- **Rate limiting:** 5 tentativas por minuto por e-mail+IP (`RateLimiter`), com mensagem de bloqueio.
- Utilizadores desactivados (`is_active = false`) não entram e são desligados no pedido seguinte (middleware `active`).
- Recuperação de password pelo broker nativo do Laravel (exige SMTP).
- **Papéis:** `admin` (tudo) e `editor` (conteúdos: projectos, serviços, categorias, clientes/parceiros, galeria, páginas, homepage, media). Só o `admin` acede a utilizadores, configurações gerais e mensagens de contacto.
  - Aplicado no backend por `Gate::define('manage-users' | 'manage-settings' | 'manage-messages')` + middleware `can:` nas rotas. A sidebar só esconde o que já está proibido no servidor.
- Passwords com `bcrypt` (12 rondas) e política mínima de 10 caracteres com letras e números.

## 6. CMS
Módulos em `/admin`: Dashboard, Projectos, Serviços, Categorias, Clientes & Parceiros, Galeria, Páginas, Blocos institucionais (valores, diferenciais, processo, credenciais, indicadores), Homepage, Mensagens, Biblioteca de media, Utilizadores, Configurações (geral, contactos, redes sociais, SEO), Registo de actividade (no dashboard).
Os campos SEO comuns (meta title, meta description, OG image, robots index, canonical) são um partial Blade único reutilizado em serviços, projectos e páginas.

## 7. Uploads e imagens
- Disco `uploads` → `public/uploads/AAAA/MM/` (sem symlink, compatível com cPanel).
- Validação: extensões `jpg,jpeg,png,webp,gif,svg`, MIME real (fileinfo), máximo de 8 MB, dimensões mínimas e máximas. O SVG é aceite só para logótipos e é sanitizado (removidos `<script>`, `on*` e `href` javascript).
- Nome de ficheiro aleatório (`Str::uuid`), nunca o nome original. O original fica apenas registado em base de dados.
- Variantes: `thumb` (480 px) e `medium` (1200 px), em WebP, mais o original redimensionado (máx. 2400 px) sem EXIF.
- `public/uploads/.htaccess` impede a execução de PHP/CGI e a listagem de directórios.
- Cada media tem `alt`, `title`, `is_placeholder` ("ilustrativa / a substituir") e contagem de utilização. Não se pode apagar media em uso.
- A substituição de uma imagem ilustrativa por uma real pode ser feita no próprio media ("Substituir ficheiro"). Todas as páginas que a usam passam a mostrar a nova imagem, sem alterar código.

## 8. Segurança (resumo; detalhe em `SEGURANCA.md`)
CSRF em todos os formulários, Eloquent/Query Builder com bindings (sem SQL raw com input), escape Blade `{{ }}` por omissão (`{!! !!}` só em HTML sanitizado), Policies/Gates, rate limiting no login e nos formulários públicos, honeypot + tempo mínimo anti-spam, cabeçalhos de segurança (CSP básica, X-Frame-Options, X-Content-Type-Options, Referrer-Policy), cookies `secure`/`httponly`/`samesite=lax` em produção, `.env` fora do document root, `APP_DEBUG=false` em produção.

## 9. Estratégia de deployment
Ver `docs/DEPLOY.md`. Resumo: carregar `app/` para fora do `public_html`, apontar o document root (ou copiar `public/` para `public_html` e ajustar `index.php`), configurar `.env`, correr `php artisan migrate --force --seed` uma única vez, depois `config:cache`, `route:cache` e `view:cache`. HTTPS forçado por `.htaccess`.

## 10. Compatibilidade com o template
- O CSS do template (`main.css`) é mantido intacto. A identidade EDITREIA aplica-se **redefinindo as variáveis `--tg-*`** e adicionando componentes em `editreia.css`, o que facilita actualizar o template.
- O `main.js` do template foi reduzido aos módulos usados (`site.js`): menu sticky, menu mobile, sliders Swiper, Isotope, Magnific Popup, AOS e odometer. Foram retirados a loja, o jQuery UI, o cursor personalizado e o TweenMax.
- A fonte do template, **Saira Semi Condensed**, é mantida nos títulos (geométrica e técnica, coerente com o logótipo). O texto corrido usa **Inter** para melhor legibilidade.

## 11. Design system (tokens)

| Token | Valor | Uso |
|---|---|---|
| `--ed-primary` | `#007976` (petróleo do logótipo) | Botões, links, títulos de destaque — contraste 5,1:1 sobre branco |
| `--ed-primary-dark` | `#00524F` | Hover, fundos escuros |
| `--ed-secondary` | `#0B2E33` (azul-petróleo escuro) | Footer, faixas escuras, hero overlay |
| `--ed-accent` | `#04BAC8` (turquesa do logótipo) | Detalhes, ícones sobre fundo escuro, linhas |
| `--ed-highlight` | `#FFBB01` (amarelo do logótipo) | Uso pontual: sublinhados, marcadores, número de passos |
| `--ed-bg` | `#FFFFFF` | Fundo |
| `--ed-surface` | `#F3F7F7` | Secções alternadas, cartões |
| `--ed-text` | `#14262A` | Texto |
| `--ed-muted` | `#5B6B6E` | Texto secundário (contraste 5,6:1) |
| `--ed-border` | `#DCE6E6` | Bordas |
| `--ed-success` / `--ed-warning` / `--ed-danger` | `#1E8E5A` / `#B7791F` / `#C0392B` | Estados |

Elementos gráficos: grelha técnica subtil (linhas de 1 px em `--ed-border`, estilo papel milimétrico) em fundos de secção; a barra amarela do logótipo usada como sublinhado de títulos; o losango do símbolo como marcador.
