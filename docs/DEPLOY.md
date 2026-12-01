# Publicação em alojamento web / cPanel

## 1. Pré-requisitos do alojamento
- PHP 8.2+ (seleccionar em *MultiPHP Manager*) com `gd`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `intl`
- MySQL 8 / MariaDB 10.4+
- Acesso SSH (recomendado) ou, em alternativa, o Gestor de Ficheiros
- Certificado SSL (AutoSSL / Let's Encrypt)

## 2. Estrutura recomendada

O código **não** deve ficar dentro de `public_html`. Só o conteúdo de `public/` é público:

```
/home/UTILIZADOR/
├── editreia/              ← conteúdo da pasta app/ (sem a pasta public)
│   ├── app/ bootstrap/ config/ database/ lang/ resources/ routes/ storage/ vendor/
│   ├── .env
│   └── artisan
└── public_html/           ← conteúdo de app/public/
    ├── index.php  .htaccess  assets/  uploads/  favicon.ico …
```

Edite `public_html/index.php` e ajuste os dois caminhos:

```php
if (file_exists($maintenance = __DIR__.'/../editreia/storage/framework/maintenance.php')) { … }
require __DIR__.'/../editreia/vendor/autoload.php';
$app = require_once __DIR__.'/../editreia/bootstrap/app.php';
$app->usePublicPath(__DIR__);   // linha nova: a pasta pública passa a ser public_html (uploads incluídos)
$app->handleRequest(Request::capture());
```

> **Alternativa** (se o cPanel permitir mudar o *document root* do domínio): carregue a pasta `app/` inteira e aponte o domínio para `app/public`. Não é preciso alterar o `index.php`.

## 3. Base de dados
1. cPanel → *MySQL Databases*: criar a base, o utilizador (password forte) e atribuir **todos os privilégios** sobre essa base.
2. Configurar o `.env` (ver §4).
3. Por SSH, na pasta `editreia/`:

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force --seed     # só na primeira instalação
```

Sem SSH: exporte a base local (`mysqldump editreia > editreia.sql`), importe-a no phpMyAdmin do cPanel e carregue também `public/uploads/`.

## 4. `.env` de produção

```dotenv
APP_NAME=EDITREIA
APP_ENV=production
APP_DEBUG=false
APP_URL=https://www.dominio.ao
APP_TIMEZONE=Africa/Luanda

LOG_LEVEL=warning

DB_HOST=localhost
DB_DATABASE=utilizador_editreia
DB_USERNAME=utilizador_editreia
DB_PASSWORD=********

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
SESSION_ENCRYPT=true

MAIL_MAILER=smtp
MAIL_HOST=mail.dominio.ao
MAIL_PORT=465
MAIL_SCHEME=smtps
MAIL_USERNAME=no-reply@dominio.ao
MAIL_PASSWORD=********
MAIL_FROM_ADDRESS=no-reply@dominio.ao
MAIL_FROM_NAME="EDITREIA"
ADMIN_NOTIFY_EMAIL=geral@dominio.ao

ADMIN_EMAIL=...        # só para o primeiro seed; depois pode ser apagado do .env
ADMIN_PASSWORD=...
```

- Gerar uma chave nova: `php artisan key:generate` (nunca reutilizar a chave local).
- Depois do primeiro `db:seed`, **remova `ADMIN_PASSWORD` do `.env`** e altere a password no CMS (*Perfil*).

## 5. Permissões
```bash
chmod -R 775 storage bootstrap/cache
chmod -R 775 ../public_html/uploads
chmod 640 .env
```

## 6. HTTPS
Em `public_html/.htaccess`, descomente o bloco *«Produção: forçar HTTPS»*. Em produção o Laravel já gera todos os URLs em `https` (`URL::forceScheme`) e envia `Strict-Transport-Security`.

## 7. Optimização
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
Repita estes três comandos (ou `php artisan optimize`) depois de cada actualização. Para limpar: `php artisan optimize:clear`.

## 8. E-mail
Teste o envio com o formulário de contactos. Se o SMTP falhar, a mensagem **fica sempre guardada** no CMS e o erro é registado em `storage/logs/laravel.log`.

## 9. Backups
- **Base de dados:** cópia diária (cPanel → *Backup* ou cron com `mysqldump`).
- **Ficheiros:** `public_html/uploads/` e `.env` (guardar o `.env` fora do servidor, em local seguro).
- Exemplo de cron diário:
  ```bash
  0 2 * * * mysqldump -u UTIL -p'PASS' BASE | gzip > ~/backups/editreia-$(date +\%F).sql.gz
  ```
  Nunca guarde backups dentro de `public_html`.

## 10. Actualizações
```bash
php artisan down
# carregar os ficheiros novos
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
php artisan up
```

## 11. Lista de verificação final
- [ ] `APP_DEBUG=false`, `APP_ENV=production`, nova `APP_KEY`
- [ ] `https://dominio.ao/.env` devolve 403/404
- [ ] HTTPS activo e redireccionamento a funcionar
- [ ] Login no `/admin` e password do administrador alterada
- [ ] Configurações → Contactos e SEO revistas (permitir indexação **ligado** só em produção)
- [ ] Formulário de contacto testado e e-mail recebido
- [ ] `https://dominio.ao/sitemap.xml` submetido no Google Search Console
- [ ] Imagens ilustrativas substituídas ou aprovadas (Biblioteca de media → filtro «Só ilustrativas»)
- [ ] Backups agendados
