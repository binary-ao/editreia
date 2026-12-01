# Segurança

## Medidas implementadas

| Área | Implementação | Verificado em teste |
|---|---|---|
| CSRF | Token em todos os formulários (`@csrf`); pedidos AJAX enviam `X-CSRF-TOKEN` | — (middleware nativo) |
| SQL injection | Só Eloquent/Query Builder com bindings; pesquisas `LIKE` com `%`/`_` escapados | — |
| XSS | Escape automático `{{ }}`; HTML rico apenas depois de `HtmlSanitizer` (lista branca, `rel=noopener`); valor reenviado no editor também sanitizado; formulário público remove tags | `ProjectManagementTest`, `ContactFormTest` |
| Autenticação | Login próprio, sessão regenerada, `remember me` opcional, utilizadores desactivados bloqueados e desligados no pedido seguinte | `AuthenticationTest` |
| Força bruta | 5 tentativas/minuto por e-mail+IP; recuperação de password limitada a 3 por 15 min; resposta que não revela se o e-mail existe | `AuthenticationTest` |
| Passwords | bcrypt (12 rondas), mínimo 10 caracteres com letras e números; mudar password termina as outras sessões | `PermissionsTest` |
| Autorização | Gates `manage-content`, `manage-users`, `manage-settings`, `manage-messages` aplicados nas **rotas** (middleware `can:`) e nos Form Requests; nunca apenas na interface | `PermissionsTest` |
| Integridade de administração | Impossível remover o último administrador activo ou retirar o próprio acesso | `PermissionsTest` |
| Uploads | Extensão + MIME real + `getimagesize()`; máximo 8 MB; nome aleatório (UUID); imagens re-codificadas (remove EXIF/GPS e conteúdo embutido); SVG sanitizado; `public/uploads/.htaccess` impede a execução de scripts | `GalleryAndMediaTest`, `ProjectManagementTest` |
| Formulários públicos | Validação no browser e no servidor, honeypot, tempo mínimo de preenchimento, limite de 5 envios/10 min por IP, padrão PRG e botão bloqueado após envio | `ContactFormTest` |
| Cabeçalhos HTTP | CSP, `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, HSTS em HTTPS; `/admin` com `noindex` e `no-store` | `SettingsAndPublicSiteTest` |
| Ficheiros sensíveis | `.env`, `vendor`, `storage` fora do document root; `app/.htaccess` nega tudo excepto `public/`; `public/.htaccess` bloqueia ficheiros ocultos, `.sql`, `.log`, `.zip`, `composer.*` | Verificado manualmente no Apache |
| Erros | Páginas 403/404/419/429/500/503 próprias, sem detalhes técnicos; erros registados em `storage/logs` | `SettingsAndPublicSiteTest` |
| Credenciais | Nenhuma password, chave ou SMTP no código; administrador inicial criado a partir do `.env` | — |
| Dados pessoais | Não são publicados dados pessoais do sócio, BI, NISS nem imagens de documentos jurídicos | Revisão de conteúdo |

## Recomendações para produção
1. `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, `SESSION_ENCRYPT=true`, HTTPS forçado.
2. Remover `ADMIN_PASSWORD` do `.env` depois do primeiro seed e trocar a password no CMS.
3. Contas nominais (uma por pessoa); desactivar contas de quem sai da empresa.
4. Manter PHP e dependências actualizados (`composer update` com testes) e rever `composer audit` periodicamente.
5. Backups diários da base de dados e de `uploads/`, fora do document root.
6. Considerar um captcha (ex.: Cloudflare Turnstile) se o spam aumentar — a estrutura do formulário já o permite.
7. Limitar o acesso a `/admin` por IP no `.htaccess` se a equipa trabalhar sempre a partir de locais fixos.

## Observações do ambiente local
- O Apache do XAMPP serve toda a pasta `htdocs`. A pasta `03_DOCUMENTOS/` (com documentos jurídicos e dados pessoais) fica acessível em `http://localhost/editreia/03_DOCUMENTOS/…` enquanto estiver dentro de `htdocs`. **Recomenda-se mover os originais para fora de `htdocs`.** Não foram movidos por serem os ficheiros originais do cliente.
- A política CSP permite `'unsafe-inline'` em scripts e estilos, por compatibilidade com o template e com atributos `style` pontuais. Pode ser endurecida com nonces numa fase posterior.
