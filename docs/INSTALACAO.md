# Instalação local

## Requisitos
- PHP 8.2+ com as extensões `gd`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `intl`, `zip`
- MySQL 8 ou MariaDB 10.4+
- Composer 2
- (Opcional) XAMPP 8.2 — testado com PHP 8.2.12 e MariaDB 10.4.32

Não é necessário Node.js: os ficheiros CSS/JS são estáticos.

## Passos

```bash
cd app
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
```

Edite o `.env`:

```dotenv
APP_URL=http://127.0.0.1:8000
DB_DATABASE=editreia
DB_USERNAME=root
DB_PASSWORD=

# Administrador inicial (só é usado pelo seeder)
ADMIN_NAME="Nome do administrador"
ADMIN_EMAIL=admin@exemplo.ao
ADMIN_PASSWORD=UmaPasswordForte123
```

Crie a base de dados e carregue os dados:

```bash
mysql -u root -e "CREATE DATABASE editreia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
php artisan migrate --seed
```

## Executar

```bash
php artisan serve
```

- Website: http://127.0.0.1:8000
- CMS: http://127.0.0.1:8000/admin

Com o Apache e o MySQL do XAMPP iniciados, o site abre directamente em **http://localhost/editreia/** e o CMS em **http://localhost/editreia/admin**. Para isso servem dois ficheiros na raiz do projecto, usados só em desenvolvimento:
- `index.php`: encaminha os pedidos para `app/public/index.php`;
- `.htaccess`: serve os ficheiros estáticos de `app/public` e bloqueia `01_…`, `02_…`, `03_DOCUMENTOS`, `_template_extraido`, `docs` e `.git`.

`app/.htaccess` impede ainda o acesso directo a tudo o que não seja `app/public/` (`.env`, `vendor`, `storage`…).

## Testes

```bash
mysql -u root -e "CREATE DATABASE editreia_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
php artisan test
```

Os testes usam a base `editreia_test` (definida em `phpunit.xml`) e um disco de ficheiros falso: não alteram os dados nem os uploads de desenvolvimento.

## Comandos úteis

| Comando | Para quê |
|---|---|
| `php artisan migrate:fresh --seed` | Recriar a base de dados de raiz (**apaga todos os dados**) |
| `php artisan db:seed --class=InitialContentSeeder` | Repor conteúdo inicial em falta (não duplica) |
| `php artisan optimize:clear` | Limpar caches (configuração, rotas, views) |
| `vendor/bin/pint` | Formatar o código PHP |

## Notas sobre este ambiente
- Nesta máquina o Composer não acede ao GitHub; as dependências foram instaladas a partir da cache local do Composer. Numa rede normal, `composer install` funciona sem passos extra.
- O MariaDB do XAMPP estava com as tabelas de sistema Aria corrompidas; foram reparadas com backup em `C:\xampp\mysql\backup_aria_20261201\` (ver `RELATORIO_INSPECCAO.md`, §10).
