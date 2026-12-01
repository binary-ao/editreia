# Relatório de progresso

Última actualização: 01/12/2026 · **Fase actual: 9 — Preparação para produção (concluída a parte técnica; pendem decisões do cliente)**

## Fases

| Fase | Estado | Entregas |
|---|---|---|
| 1. Inspecção | ✅ Concluída | `RELATORIO_INSPECCAO.md` |
| 2. Arquitectura | ✅ Concluída | `ARQUITECTURA_TECNICA.md`, `BASE_DE_DADOS.md`, design tokens |
| 3. Preparação | ✅ Concluída | Laravel 12 em `app/`, `.env`, bases `editreia` e `editreia_test`, assets do template, fontes locais, Git inicializado (sem commits) |
| 4. Design system e layout | ✅ Concluída | `editreia.css` (tokens sobre o template), header, menu mobile, footer, componentes Blade |
| 5. Website público | ✅ Concluída | 9 páginas + detalhe de serviço/projecto, privacidade, 404/erros, sitemap, robots |
| 6. CMS | ✅ Concluída | 14 módulos (ver `CMS.md`) |
| 7. Integração | ✅ Concluída | Rascunhos, publicação agendada, destaques, ordenação por arrastar, filtros, SEO |
| 8. Testes | ✅ Concluída | 44 testes automáticos, 228 asserções, todos a passar + verificação visual desktop/mobile |
| 9. Produção | 🟡 Técnica concluída | `DEPLOY.md`, `.htaccess` reforçados, checklist. Falta: alojamento, domínio, SMTP |

## Funcionalidades implementadas e testadas

**Testes automáticos (`php artisan test`)**
- Autenticação: login correcto/incorrecto, logout, conta inactiva, desactivação com sessão aberta, bloqueio após 5 tentativas, acesso sem sessão.
- Permissões: editor sem acesso a utilizadores/configurações/mensagens (403), criação/desactivação de utilizadores, protecção do último administrador, passwords fracas.
- Projectos: criar rascunho (invisível no site), publicar, despublicar, destacar, editar e mudar slug, validação, sanitização de HTML, adicionar imagens com variantes, capa, ordenação, remover imagem, recusa de ficheiro falso, eliminar e restaurar.
- Serviços: ciclo completo (criar, publicar, editar, despublicar, eliminar), ícone inválido, ordenação.
- Galeria e media: upload múltiplo, associação a projecto, visibilidade, ordenação, eliminação, imagens de projectos em rascunho ocultas, media em uso protegida, substituição de ficheiro, SVG sanitizado, executáveis recusados.
- Contactos: armazenamento, notificação por e-mail, validação, remoção de HTML, honeypot, tempo mínimo, rate limit, leitura/não lida/respondida/arquivo/eliminação no painel.
- Configurações: telefone, e-mail, WhatsApp, redes sociais e logótipo reflectidos no site; validação de URLs; homepage editável pelo editor.
- SEO: sitemap (sem rascunhos), robots, meta description, canonical, Open Graph; cabeçalhos de segurança; página 404.

**Verificação manual**
- Todas as rotas públicas e as 38 páginas do CMS respondem 200 com sessão de administrador.
- Capturas a 1440 px e a 390 px: sem overflow horizontal (medido), menu mobile, hero, cartões, formulários.
- Apache/XAMPP em subpasta: site funcional; `.env`, `vendor`, `storage`, `composer.json` e `uploads/.htaccess` devolvem 403.

## Problemas encontrados e corrigidos
1. MariaDB do XAMPP não arrancava (corrupção Aria) → reparado com backup (ver relatório §10).
2. Composer sem acesso ao GitHub → dependências da cache local; dependências desnecessárias removidas.
3. Imagens do template eram caixas cinzentas de demonstração → substituídas por fotografias da carta.
4. Blade: `@switch` com espaço e mistura de `@php()`/`@php…@endphp` partiam a compilação → reescrito.
5. Ícone dos cartões de serviço cortado; hero/CTA sem margem lateral em mobile; texto do rodapé com pouco contraste → corrigidos.
6. Upload de ficheiro não-imagem com extensão de imagem gerava erro 500 → validação do conteúdo real (`getimagesize`) e mensagem de erro.
7. **`.env` acessível pelo Apache** com a app dentro de `htdocs` → `app/.htaccess` só permite `public/`.

## Pendências (dependem da EDITREIA)
1. **Confirmar divergências D1–D12** do relatório de inspecção, em especial: ano de fundação (2014 vs. 2020), morada oficial, certificado SNCP renovado, âmbito do serviço de saneamento.
2. **Fotografias:** 6 imagens estão marcadas como ilustrativas (stock da carta e renderização a confirmar). As fotografias reais têm resolução baixa (≤ 712 px) — pedir originais. Lista completa no relatório, §8.
3. Logótipos de clientes (com autorização) e versões em alta resolução dos parceiros.
4. WhatsApp, horário, redes sociais: preencher no CMS quando existirem.
5. Autorização para mostrar clientes nos projectos 2 e 3; ano/período das obras.
6. Indicadores numéricos: só publicar com dados confirmados (actualmente nenhum).
7. Alojamento, domínio, SMTP e certificado SSL → seguir `DEPLOY.md`.

## Limitações conhecidas
- Não foi possível gerar imagens por IA nem descarregar bancos de imagens neste ambiente; usaram-se as imagens da Carta de Apresentação.
- O mapa do Google não pôde ser verificado visualmente (sem acesso de rede no ambiente de testes); o iframe está configurado e permitido na CSP.
- O envio real de e-mail não foi testado (sem SMTP); o envio está coberto por teste com `Mail::fake()` e a falha de SMTP não impede o registo da mensagem.

## Próximos passos sugeridos
1. Rever o site com a EDITREIA e resolver as pendências acima.
2. Primeiro commit Git e repositório remoto privado.
3. Publicação em alojamento de testes (com indexação desligada) e, depois, em produção.
