# Relatório de Inspecção — Website institucional e CMS da EDITREIA

Data da inspecção: 01/12/2026
Âmbito: todos os ficheiros da pasta de trabalho `c:\xampp\htdocs\editreia`.
Regra seguida: os originais não foram alterados. O template foi extraído para `_template_extraido/` e o PDF foi lido e convertido para imagens/texto numa pasta temporária.

---

## 1. Inventário de ficheiros

| Pasta | Ficheiro | Tipo | Observações |
|---|---|---|---|
| `01_TEMPLATE_RENOVA/` | `construction-industry-template-2026-06-03-11-14-52-utc (1).zip` (3,6 MB) | ZIP | Template HTML "Renova v1.2" (ThemeGenix) + documentação |
| `02_IDENTIDADE/` | `244504.png` (3286×740) | PNG transparente | Logótipo horizontal, petróleo `#007976` + amarelo, slogan preto. **Versão principal para fundos claros** |
| `02_IDENTIDADE/` | `244510.png` (3286×740) | PNG transparente | Logótipo horizontal, turquesa `#04BAC8`, slogan cinza claro. **Versão para fundos escuros** |
| `02_IDENTIDADE/` | `244512.png` (2476×1778) | PNG transparente | Logótipo vertical (símbolo + marca), petróleo, slogan preto |
| `02_IDENTIDADE/` | `244508.png` (2476×1778) | PNG transparente | Logótipo vertical, turquesa, slogan claro (fundos escuros) |
| `03_DOCUMENTOS/` | `CARTA DE APRESENTAÇÃO E DOCUMENTOS JURIDICOS EDITREIA 2026 IMS.pdf` (6,2 MB, 30 páginas) | PDF | Páginas 1–15: Carta de Apresentação. Páginas 16–30: documentos jurídicos (Diário da República, certidão comercial, NIF, alvarás IRCOP, certificado SNCP, INSS, AGT) |

Não foram fornecidos: certificados avulsos, fotografias soltas de obras, logótipos de clientes em ficheiro próprio, textos institucionais editáveis.

---

## 2. Análise técnica do template (Renova v1.2)

### 2.1. Estrutura
```
renova-v1.2/
├── *.html (25 páginas)
├── assets/css   bootstrap.min.css (Bootstrap 5), main.css (tema, 165 usos de var(--tg-…)),
│                default-icons.css + fontello.css (ícones "renova-*"), fontawesome-all.min.css (FA 5),
│                swiper-bundle, magnific-popup, aos, animate, odometer, jquery-ui, tg-cursor, spacing
├── assets/js    jquery 3.6.0, bootstrap, swiper, isotope + imagesloaded, magnific-popup, odometer + appear,
│                marquee, wow, aos, tween-max, svg-inject, jquery-ui, tg-cursor, ajax-form, main.js
├── assets/scss  SCSS fonte (utils/_colors, _typography, components/*, layout/*)
├── assets/fonts Font Awesome, fontello, flaticon
├── assets/img   137 imagens  ← TODAS são caixas cinzentas com as dimensões escritas (demo)
└── assets/mail.php  (script de e-mail de demonstração — não será usado)
```

### 2.2. Páginas existentes
`index` (5 variantes de homepage), `about`, `company` (valores), `history`, `office`, `clients`, `team`, `team-details`, `services`, `services-details`, `project` (grelha Isotope com filtros), `project-details`, `faq`, `appointment`, `contact` (mapa + formulário AJAX), `blog` ×3, `blog-details`, `shop`, `shop-details`.

### 2.3. Tecnologias e dependências
- **Framework CSS:** Bootstrap 5 (sem build), tema próprio em `main.css` baseado em variáveis CSS `--tg-*`.
- **JavaScript:** jQuery 3.6 + plugins. Sem framework SPA.
- **Animações:** AOS (scroll), WOW + animate.css, TweenMax (parallax do rato), preloader.
- **Fontes:** *Saira Semi Condensed* (Google Fonts via `@import` no `main.css` — recurso CDN). Ícones Font Awesome 5 + fonte própria `renova-*`.
- **Recursos externos (CDN):** apenas Google Fonts e o iframe do Google Maps em `contact.html`.

### 2.4. Componentes reutilizáveis identificados
| Componente | Classe(s) | Uso no projecto |
|---|---|---|
| Header com barra superior, menu sticky, menu mobile (clonado por JS), offcanvas, pesquisa | `tg-header__*`, `tgmobile__menu`, `offCanvas__info` | Layout público |
| Hero/slider com fundo | `slider__area`, `slider-active` (Swiper fade) | Hero da homepage |
| Cartões de "features" | `features__item` | Missão / Visão / Valores |
| Bloco "about" com lista de ícones | `about__area`, `about__list-box` | Apresentação da empresa |
| Contadores | `counter__area` + odometer | Indicadores (só com dados confirmados) |
| Serviços em acordeão horizontal | `services__area` `row-custom/col-custom` | Serviços em destaque |
| CTA com fundo | `cta__area` | Call to action |
| Carrossel de projectos | `project__area` `project-active` | Projectos destacados |
| Grelha filtrável (Isotope) | `project__area-two` `project__menu-nav` | Portfólio |
| Detalhe de projecto (info lateral + galeria) | `project__details-*` | Página de projecto |
| Detalhe de serviço | `services__details-*` | Página de serviço |
| Carrossel de marcas | `brand__area` `brand-active` | Clientes e parceiros |
| Breadcrumb com fundo | `breadcrumb__area` | Cabeçalho das páginas internas |
| Contactos + mapa + formulário | `contact__*`, `contact-map` | Página de contactos |
| Footer de 5 colunas | `footer__*` | Layout público |
| Lightbox | `popup-image` (Magnific) | Galeria |

### 2.5. Elementos a remover/modificar
- **Remover:** loja (shop, carrinho), blog, equipa (não há dados reais), FAQ, appointment, newsletter (sem serviço associado), cursor personalizado (`tg-cursor`), jQuery UI (só usado pelo slider de preços da loja), `ajax-form.js` + `mail.php` (substituídos por formulário Laravel), variantes index-2…5.
- **Modificar:** paleta (laranja `#F66300` → identidade EDITREIA), textos em inglês, links `#`/`javascript:void(0)` sem função, redes sociais genéricas, mapa de Nova Iorque, contadores fictícios ("3658 Satisfied Customers").
- **Problemas do template:** imagens de demonstração (caixas cinzentas), `lang="en"`, links mortos para páginas de demo, formulário de contacto sem protecção, Google Fonts carregado via `@import` (bloqueia render).

---

## 3. Tecnologias existentes no ambiente local

| Item | Estado |
|---|---|
| PHP | 8.2.12 (XAMPP) com gd, intl, mbstring, fileinfo, exif, openssl, pdo_mysql, zip |
| Servidor web | Apache (XAMPP) em execução |
| Base de dados | MariaDB 10.4.32 (XAMPP). **Estava parado e não arrancava** — ver §10 |
| Composer | não instalado globalmente; usado `composer.phar` |
| Rede | Packagist acessível; **GitHub inacessível** (downloads de pacotes) — ver §10 |

---

## 4. Conteúdos institucionais identificados (fonte: Carta de Apresentação, pp. 1–15)

- **Nome comercial:** EDITREIA. Slogan da marca: *"Sempre a diversificar!"*. Assinatura da carta: *"Construindo Sonhos. Transformando Espaços!"*. Frase de posicionamento: *"Na Editreia, qualquer trabalho abaixo da excelência é considerado um fracasso!"*
- **Quem somos:** sociedade comercial de direito angolano, especializada em Construção Civil, Obras Públicas, Saneamento Urbano e Elaboração e Fiscalização de Projectos de Engenharia e Arquitectura; compromisso com segurança estrutural, inovação tecnológica e rigor executivo.
- **Missão:** "Oferecer soluções integradas de qualidade e eficiência em cada projecto executado."
- **Visão:** "Ser referência nacional no sector de construção civil e infraestrutura."
- **Valores:** Qualidade (eficiência e rigor); Integridade (ética e honestidade); Credibilidade (confiança e fiabilidade); Compromisso (responsabilidade e entrega); Independência (transparência e imparcialidade).
- **Serviços:** Construção civil e obras públicas; Elaboração de projectos de arquitectura e urbanismo; Manutenção e conservação de infraestrutura; Projectos de reabilitação e requalificação de obras; Gerenciamento de obras; Fiscalização de obras.
- **Diferenciais:** Equipa especializada (engenheiros, arquitectos e técnicos); Serviços integrados; Inovação tecnológica; Entrega no prazo.
- **Projectos executados (3):**
  1. Reabilitação da Direcção Municipal da Educação de Cacuaco — Vila de Cacuaco, Luanda (requalificação de WC, sala de reuniões com equipamento de som e imagem, reparação de fissuras e infiltrações, pintura geral).
  2. Elaboração do Projecto Arquitectónico da Escola do I e II Ciclo N.º 8021 Palanca — Distrito Urbano do Palanca, Luanda (memória descritiva e justificativa).
  3. Construção de residência unifamiliar — Lar do Patriota, Luanda (estruturas e fundações, alvenaria, cobertura e impermeabilização, revestimentos, instalações hidráulicas e eléctricas, paisagismo).
- **Clientes ("Atendemos clientes como"):** Administração Municipal de Cacuaco; Administração Municipal do Lucira (Namibe); Ministério da Educação (Luanda); Administração Municipal do Sequele (Icolo e Bengo); Governo Provincial do Zaire. *(Sem logótipos fornecidos.)*
- **Parceiros (com logótipo na carta):** PROLAINE — Arquitectura & Urbanismo, Lda.; TUDO EM LUANDA — Consultoria e Gestão Imobiliária; A&F Serviços, Lda. — Fiscalização, Estudos e Projectos de Construção Civil.
- **Processo "Como trabalhar connosco":** 1. Consulta inicial; 2. Elaboração da proposta; 3. Parceria e suporte contínuo.
- **Contactos:** Centralidade do Sequele, Bloco 13, Prédio 2, Entrada A, 3.º andar, Apart. 301 · +244 926 004 470 · editreia@hotmail.com.

## 4.1. Dados jurídicos verificados (pp. 16–30)

| Elemento | Valor | Documento |
|---|---|---|
| Denominação social | EDITREIA EMPREENDIMENTOS – COMÉRCIO E SERVIÇOS (SU), LDA | Certidão comercial, NIF, alvarás |
| Tipo | Sociedade Unipessoal por Quotas | SNCP |
| NIF | 5000513326 | AGT / alvarás |
| Matrícula | 863-25052020-GO, constituição 25/05/2020 | Registo comercial |
| Alvará Construção Civil e Obras Públicas | N.º 1434/CCOP/IRCOP/SC/2025, **5.ª classe**, até 550.000.000,00 AKZ, válido até 14/10/2028 | IRCOP |
| Alvará Fiscalização de Obras | N.º 511/FO/IRCOP/SC/2025, 5.ª classe, até 100.000.000,00 AKZ, válido até 14/10/2028 | IRCOP |
| Alvará Projectos de Obras | N.º 124/PO/IRCOP/SC/2025, 5.ª classe, até 100.000.000,00 AKZ, válido até 14/10/2028 | IRCOP |
| Certificado de Fornecedor do Estado | N.º 284/SNCP/2024, emitido 14/06/2024, **validade 14/06/2025** | SNCP |
| Conformidade tributária | Certidão válida até 23/01/2027 | AGT |
| Segurança social | Situação contributiva regularizada (certidão de 04/10/2026) | INSS |

Categorias relevantes atribuídas pelo alvará de construção: edifícios de construção tradicional, estruturas de betão armado, estruturas metálicas, demolições, alvenarias, impermeabilizações, vias de circulação rodoviária, pavimentos rodoviários, parques e ajardinamentos, movimentação de terras, iluminação urbana, redes eléctricas de baixa e média tensão, telecomunicações, instalações hidráulicas prediais, AVAC, gás. **Não atribuídas** na construção: redes de abastecimento de água, drenagem de águas pluviais/residuais, estações de tratamento.
No alvará de projectos: sistemas de abastecimento de água e drenagem de águas pluviais e residuais **atribuídos**. No alvará de fiscalização: redes de abastecimento de água e estações de tratamento de águas residuais **atribuídas**.

---

## 5. Informações publicáveis

- Nome comercial, denominação social e NIF (identificação legal da empresa — habitual no rodapé).
- Missão, visão, valores, diferenciais, serviços, processo de trabalho.
- Os três projectos executados, com as fotografias da carta.
- Os três alvarás IRCOP (número, classe, actividade, validade) — credenciais públicas, verificáveis por QR code no documento original.
- Lista de clientes institucionais (texto, sem logótipos).
- Parceiros com os logótipos da carta.
- Contactos da carta (morada, telefone, e-mail).

**Não publicar:** nome, estado civil, morada e n.º de contribuinte pessoal do sócio-gerente; nomes de conservadores; BI; NISS; códigos de verificação/controlo; dados bancários; imagens dos documentos jurídicos; capital social.

---

## 6. Informações que necessitam de confirmação (divergências registadas, não decididas)

| # | Tema | Divergência | Tratamento adoptado |
|---|---|---|---|
| D1 | **Ano de fundação** | A carta diz "fundada em 2014… mais de uma década". O registo comercial indica **constituição em 25/05/2020** e o NIF registo em 25/05/2020 | O ano **não é publicado**. O campo "Ano de fundação" existe nas Configurações e fica vazio até confirmação. Textos redigidos sem referência a datas |
| D2 | **Certificação SNCP** | A carta apresenta a certificação SNCP como credencial; o certificado anexo (284/SNCP/2024) **expirou em 14/06/2025** | Credencial criada no CMS como **não publicada**, com nota. Publicar só após apresentação do certificado renovado |
| D3 | **Morada** | Carta: Centralidade do Sequele, Bloco 13… Alvarás: Bairro Maculusso/Maye-Maye, Quadra G, Casa G55, Sequele. Registo comercial (2020): Ingombota, Maculusso, Rua Joaquim Kapango, Ed. 37. SNCP: Município de Cacuaco, Bairro Maye-Maye, Quadra G, Casa G-55 | Publicada a morada **da carta** (documento comercial mais recente). Editável no CMS. Confirmar a morada oficial |
| D4 | **Nome do regulador** | Carta: "Instituto de Regulação e Fiscalização de Obras Públicas (IRCOP)". Alvarás: "Instituto Regulador da Construção e Obras Públicas" | Usada a designação **dos alvarás** |
| D5 | **Saneamento** | A carta refere "Saneamento Urbano" como área, mas não o lista nos serviços; o alvará de construção **não** atribui drenagem/abastecimento; os alvarás de projectos e fiscalização atribuem | Serviço "Saneamento" criado como **rascunho**. Publicar só após confirmação do âmbito (projecto e fiscalização vs. execução) |
| D6 | **Clientes vs. parceiros** | A página 11 da carta tem o título "Nossos parceiros" mas apresenta o texto "Nossos clientes… Atendemos clientes como" | Tratados como **clientes** (o texto é explícito) |
| D7 | Telefones | Carta: +244 926 004 470. SNCP acrescenta telemóvel 923 451 440 | Publicado o da carta; o segundo é configurável no CMS (campo vazio) |
| D8 | WhatsApp, horário, redes sociais | Não constam de nenhum documento | Campos vazios no CMS; os elementos só aparecem no site quando preenchidos |
| D9 | Certidão INSS | Emitida a 04/10/2026 mas indica "validade até 04/02/2026" | Interno, não publicado. Recomenda-se verificar |
| D10 | Projecto 2 — cliente | A carta não identifica o dono de obra da Escola N.º 8021 | Campo cliente vazio |
| D11 | Projecto 3 — fotografia final | A imagem da moradia acabada (p. 8) parece ser uma **renderização** (marca "litreia" no canto) | Legenda "Imagem ilustrativa do projecto"; confirmar se a obra está concluída |
| D12 | Portfólio online | A carta remete para `https://editreia.binary.ao/projects/` | Confirmar se o novo site substitui este endereço |

---

## 7. Recursos gráficos disponíveis

**Logótipo:** 4 variantes PNG de alta resolução (ver §1). Favicon gerado a partir do símbolo.

**Fotografias extraídas do PDF** (guardadas em `app/database/seeders/assets/`):

| Ficheiro de destino | Origem | Resolução | Natureza |
|---|---|---|---|
| `projecto-cacuaco-fachada-obra.jpg` | p. 6 | 606×882 | Real — obra Cacuaco, andaime |
| `projecto-cacuaco-edificio.jpg` | p. 6 | 712×452 | Real — edifício reabilitado |
| `projecto-cacuaco-fachada.jpg` | p. 6 | 712×452 | Real — fachada |
| `projecto-escola-palanca-render-1/2/3.jpg` | p. 7 | 606×882 / 712×452 | Renderizações do projecto arquitectónico (reais do projecto) |
| `projecto-residencia-obra-1/2.jpg` | p. 8 | 712×452 / 606×882 | Real — obra em curso |
| `projecto-residencia-render.jpg` | p. 8 | 712×622 | Renderização (D11) |
| `obra-residencia-alvenaria.jpg` | p. 1 | 800×798 | Real — obra |
| `equipa-editreia-estaleiro.jpg` | p. 4 | 1030×651 | Real — equipa com EPI |
| `equipa-editreia-betonagem.jpg` | p. 5 | 1067×882 | Real — colete EDITREIA |
| `equipa-editreia-serralharia.jpg` | p. 14 | 1320×1223 | Real — soldadura, colete EDITREIA |
| `ilustracao-gruas-cidade.jpg` | p. 1 | 1652×1524 | **Ilustrativa** (stock usada na carta) |
| `ilustracao-fiscalizacao.jpg` | p. 3 | 751×751 | **Ilustrativa** (stock usada na carta) |
| `ilustracao-reuniao-cliente.jpg`, `ilustracao-proposta.jpg`, `ilustracao-parceria.jpg` | p. 13 | ~400×300 | **Ilustrativas** (stock) |
| `parceiro-prolaine.jpg`, `parceiro-tudo-em-luanda.png`, `parceiro-af-servicos.png` | p. 10 | 574×288 / 330×151 / 277×109 | Logótipos de parceiros (baixa resolução) |

**Imagens em baixa qualidade:** todas as fotografias de projecto (≤ 712 px de largura) e os logótipos dos parceiros. Servem para cartões e galeria; **não** têm qualidade para fundos em ecrã inteiro.

## 8. Recursos gráficos em falta (lista para a EDITREIA fornecer)

1. Fotografias originais (máxima resolução) dos 3 projectos — antes/durante/depois.
2. Fotografia de destaque para o hero (≥ 1920×1080), idealmente de uma obra real.
3. Fotografias por serviço: obra pública, arquitectura/urbanismo, manutenção, reabilitação, gerenciamento, fiscalização, saneamento.
4. Fotografias da equipa e dos escritórios (com autorização das pessoas retratadas).
5. Logótipos oficiais dos clientes institucionais (com autorização de uso).
6. Logótipos dos parceiros em alta resolução (SVG/PNG).
7. Imagem Open Graph (1200×630) para partilha nas redes sociais.

> **Limitação deste ambiente:** não foi possível gerar imagens por IA nem descarregar bancos de imagens livres (acesso de rede restrito). As áreas sem fotografia própria usam as fotografias reais disponíveis e as imagens de stock que já constavam da carta, todas marcadas no CMS como **"Ilustrativa / a substituir"**. A substituição é feita só no CMS (ver `docs/CMS.md`).

---

## 9. Problemas identificados

1. Template sem imagens reais (caixas cinzentas) e com conteúdo em inglês.
2. Formulário do template (`mail.php`) inseguro e sem persistência.
3. Contadores e textos fictícios no template.
4. Divergências documentais D1–D12.
5. Fotografias reais em baixa resolução.
6. Ambiente: MariaDB do XAMPP não arrancava (corrupção Aria); Composer sem acesso ao GitHub.

## 10. Incidentes de ambiente resolvidos

- **MariaDB:** "Aria recovery failed" e `mysql.db` marcada como corrompida (a falha já existia antes desta intervenção, às 15:52). Foi feito backup integral de `data/mysql` e dos `aria_log.*` em `C:\xampp\mysql\backup_aria_20261201\`, seguido de `aria_chk -o -f` nas tabelas de sistema e remoção do `aria_log` antigo. O servidor arranca e todas as bases existentes estão presentes. **Nota:** a tabela `mysql.db` (privilégios por base de dados) ficou vazia após a recuperação; o utilizador `root` funciona. Se algum projecto usar utilizadores MySQL dedicados, reconfirmar os GRANTs.
- **Composer:** os downloads do GitHub estão bloqueados nesta rede. As dependências foram instaladas a partir da cache local do Composer (mesmas versões de outro projecto Laravel 12 da máquina). Em produção, `composer install` funciona normalmente.

---

## 11. Recomendações de arquitectura

- Laravel 12 (PHP 8.2) monolítico, MVC, Blade; CMS na mesma aplicação em `/admin`.
- Reaproveitar o CSS/JS do template como assets estáticos (sem Node/Vite), com uma folha `editreia.css` por cima para tokens e componentes próprios.
- Conteúdo 100 % em base de dados (serviços, projectos, clientes, parceiros, galeria, páginas, homepage, configurações).
- Biblioteca de media central com variantes (thumb/médio) geradas por Intervention Image, flag "ilustrativa" e controlo de utilização.
- Papéis `admin` e `editor` com Gates/Policies no backend.
- Uploads em `public/uploads` (sem symlink, compatível com cPanel) com bloqueio de execução de scripts.

Detalhe em `docs/ARQUITECTURA_TECNICA.md` e `docs/BASE_DE_DADOS.md`.

## 12. Plano de implementação

| Fase | Entregas |
|---|---|
| 1. Inspecção | Este relatório |
| 2. Arquitectura | `ARQUITECTURA_TECNICA.md`, `BASE_DE_DADOS.md`, design tokens |
| 3. Preparação | Projecto Laravel em `app/`, `.env`, base de dados `editreia`, assets do template |
| 4. Design system | `editreia.css`, layout, header, footer, componentes Blade |
| 5. Site público | Início, Empresa, Serviços (+detalhe), Projectos (+detalhe), Clientes e Parceiros, Galeria, Contactos, Política de Privacidade |
| 6. CMS | Login, dashboard, todos os módulos do §7 do caderno de encargos |
| 7. Integração | Rascunhos, publicação, destaques, ordenação, filtros, SEO, sitemap |
| 8. Testes | Testes automáticos (PHPUnit) + verificação manual HTTP |
| 9. Produção | `DEPLOY.md`, `.htaccess`, cache, checklist |
