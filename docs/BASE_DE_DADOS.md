# Base de Dados — EDITREIA

MySQL 8 / MariaDB 10.4+, `utf8mb4_unicode_ci`. Todas as tabelas são criadas por migrations em `app/database/migrations/`.

## Diagrama de relações

```mermaid
erDiagram
    users ||--o{ media : "uploaded_by"
    users ||--o{ activity_logs : "user_id"
    users ||--o{ services : "created_by / updated_by"
    users ||--o{ projects : "created_by / updated_by"
    users ||--o{ pages : "updated_by"

    categories ||--o{ services : "category_id (type=service)"
    categories ||--o{ projects : "category_id (type=project)"
    categories ||--o{ gallery_images : "category_id (type=gallery)"

    media ||--o{ services : "image_id, og_image_id"
    media ||--o{ projects : "cover_id, og_image_id"
    media ||--o{ gallery_images : "media_id (RESTRICT)"
    media ||--o{ organizations : "logo_id"
    media ||--o{ pages : "image_id, og_image_id"
    media ||--o{ content_blocks : "media_id"

    media ||--o{ news_posts : "cover_id, og_image_id"
    projects ||--o{ gallery_images : "project_id (CASCADE)"
    projects }o--o{ services : "project_service"
    services ||--o{ contact_messages : "service_id"
```

`settings` guarda pares chave/valor. As chaves do tipo *media* (logótipo, imagem do hero, etc.) contêm o `id` de um registo de `media`; a ligação é verificada em `Media::usages()`.

## Tabelas

| Tabela | Finalidade | Notas |
|---|---|---|
| `users` | Utilizadores do CMS | `role` (`admin`/`editor`), `is_active`, `last_login_at/ip`. Password em bcrypt |
| `password_reset_tokens`, `sessions` | Recuperação de password e sessões | Padrão Laravel |
| `cache`, `cache_locks`, `jobs`… | Infra-estrutura Laravel | Padrão |
| `media` | Biblioteca de ficheiros | `path` + `variants` (JSON: `thumb`, `medium`), dimensões, `alt`, `folder`, **`is_placeholder`** (imagem ilustrativa a substituir) |
| `categories` | Categorias de projectos, serviços e galeria | `type` + `slug` únicos em conjunto |
| `services` | Serviços | `status` (`draft`/`published`), `published_at`, `is_featured` (homepage), `sort_order`, campos SEO, *soft delete* |
| `projects` | Portfólio | Ficha (cliente + `show_client`, localização, ano/período, `project_status`), textos (descrição, desafio, solução, trabalhos, info técnica), `cover_id`, `is_featured`, **`is_illustrative`**, SEO, *soft delete* |
| `project_service` | Serviços envolvidos em cada projecto | Chave primária composta, CASCADE |
| `news_posts` | Notícias (secção Comunicação) | `status`, `published_at` (data mostrada e agendamento), `is_featured` (homepage), `cover_id`, SEO, *soft delete* |
| `gallery_images` | Imagens da galeria e das galerias de projecto | `project_id` opcional, `category_id`, `sort_order`, `is_published`, `show_in_gallery` |
| `organizations` | Clientes **e** parceiros | `type` (`client`/`partner`) — mesma estrutura, uma só tabela |
| `pages` | Páginas institucionais | `slug` único, `is_system` (usadas pelo site, não elimináveis), SEO |
| `content_blocks` | Blocos curtos geridos no CMS | `group`: `areas`, `values`, `differentials`, `process`, `credentials`, `stats`; `notes` = nota interna |
| `settings` | Configurações do site e da homepage | Definidas em `config/site.php`, em cache |
| `contact_messages` | Mensagens dos formulários | `type` (`contacto`/`orcamento`/`informacao`), `read_at`, `answered_at`, `archived_at`, IP |
| `activity_logs` | Registo de acções no CMS | Mostrado no dashboard |

## Campos SEO (serviços, projectos, páginas)
`meta_title` (70), `meta_description` (170), `og_image_id`, `robots_index`, `canonical_url`.

## Integridade
- Chaves estrangeiras em todas as relações. Media referenciada por conteúdos é `nullOnDelete`; por `gallery_images` é `restrictOnDelete`. Além disso, a aplicação bloqueia a eliminação de media em uso.
- Slugs únicos (serviços e projectos incluem os eliminados para evitar colisões ao restaurar).
- Índices em estado + ordem, destaques, grupos, datas de mensagens.

## Decisões
- **Clientes e parceiros numa tabela** (`organizations`): os campos são idênticos (nome, logótipo, descrição, website, ordem, estado). Evita duplicar código e tabelas.
- **Galeria e galeria de projecto na mesma tabela** (`gallery_images`): uma imagem associada a um projecto pode também aparecer na página Galeria (`show_in_gallery`), sem duplicar dados.
- **Homepage em `settings`**, não numa tabela própria: são campos únicos (sem linhas repetidas). Os destaques vêm de `is_featured` em cada módulo.

## Dados iniciais (seeders)
- `AdminUserSeeder`: administrador a partir de `ADMIN_EMAIL`/`ADMIN_PASSWORD` do `.env` (sem credenciais no código).
- `InitialContentSeeder`: conteúdo verificado na Carta de Apresentação e nos documentos jurídicos (serviços, 3 projectos reais, clientes, parceiros, valores, alvarás, configurações) e importação das imagens de `database/seeders/assets/`. Pode ser executado de novo sem duplicar registos.
