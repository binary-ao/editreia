# Manual do painel de gestão (CMS)

Endereço: **https://(domínio)/admin** · Acesso com o e-mail e a password fornecidos pelo administrador.

## Perfis
| Perfil | Pode fazer |
|---|---|
| **Administrador** | Tudo: conteúdos, mensagens, configurações gerais e utilizadores |
| **Editor** | Conteúdos: homepage, projectos, serviços, clientes, parceiros, galeria, páginas, blocos, categorias e biblioteca de media |

Esqueceu-se da password? Use «Esqueceu-se?» no ecrã de entrada (requer o envio de e-mail configurado).

---

## Painel
Mostra os totais reais (projectos, serviços, mensagens não lidas, imagens ilustrativas por substituir), as últimas mensagens, os conteúdos alterados recentemente e o registo de actividade.

## Homepage
*Conteúdos → Homepage*
- **Hero:** texto superior, título, subtítulo, imagem de fundo e dois botões. Escreva `*texto*` no título para o destacar a amarelo.
- **Ligações dos botões:** caminho do site (ex.: `/projectos`) ou endereço completo (`https://…`).
- **Secções visíveis:** ligue ou desligue cada secção.
- Os serviços e projectos mostrados são os que têm a estrela ★ («destaque») nos respectivos módulos. Clientes e parceiros: opção «Mostrar na homepage».

## Projectos
*Conteúdos → Projectos*
1. **Novo projecto** → preencha o nome e os restantes campos (só os dados confirmados).
2. **Guardar rascunho** (não aparece no site) ou **Publicar**.
3. Depois de guardar, aparece a secção **Galeria do projecto**: arraste as fotografias, escreva legendas e textos alternativos, escolha a **Capa** e arraste as imagens para as ordenar.
4. Na lista: ★ destaca na homepage; **Publicar/Despublicar**; o caixote envia para o **Lixo** (pode **Restaurar**).

Campos importantes:
- **Mostrar o cliente no site** — active apenas com autorização do cliente.
- **Conteúdo ou imagens ilustrativas** — mostra um aviso discreto no site. Use-o enquanto não existirem fotografias reais confirmadas. **Não publique projectos fictícios.**
- **Trabalhos executados** — um item por linha.
- **Informações técnicas** — uma por linha, formato `Rótulo: valor`.
- **Data de publicação** — uma data futura agenda a publicação.

## Serviços
*Conteúdos → Serviços* — título, descrição curta (cartões), descrição detalhada, «O que inclui» (um item por linha), imagem, ícone (classe Font Awesome, ex.: `fas fa-tools`), categoria, estado e SEO. Arraste as linhas da lista para definir a ordem no site.

## Notícias
*Conteúdos → Notícias*
1. **Nova notícia** → título, resumo, texto (editor com títulos, listas e ligações) e imagem de capa.
2. **Guardar rascunho** (não aparece no site) ou **Publicar**. A «Data da notícia» é a data mostrada; uma data futura **agenda** a publicação.
3. ★ **Destacar na homepage**: as notícias destacadas aparecem na secção «Últimas notícias» da homepage. Sem destaques, aparecem as 3 mais recentes. A secção pode ser desligada em *Homepage → Secções visíveis*.
4. O caixote envia para o **Lixo**, de onde pode **Restaurar**.

No site, as notícias estão em **Comunicação → Notícias** (`/noticias`), mais recentes primeiro, com página própria, partilha (Facebook, LinkedIn, WhatsApp) e dados estruturados para o Google. O cabeçalho e o SEO da página de listagem editam-se em *Páginas → Notícias*.

**Notícias de exemplo:** `php artisan db:seed --class=DemoNewsSeeder` cria 4 notícias de demonstração (novo website, alvarás IRCOP, obra de Cacuaco, projecto da Escola N.º 8021 Palanca), escritas só com factos confirmados nos documentos da empresa. Não são criadas pelo seeder principal. Reveja-as antes de entrar em produção: edite, despublique ou envie-as para o Lixo no CMS.

## Clientes e Parceiros
Nome, localidade, descrição, website, logótipo, publicado, mostrar na homepage. Sem logótipo, o site mostra as iniciais. Publique apenas relações confirmadas e logótipos autorizados. Arraste para ordenar.

## Galeria
*Conteúdos → Galeria*
- Carregue várias imagens de uma vez, com título, texto alternativo, categoria (Projectos, Obras, Construção, Reabilitação, Equipamentos, Equipa) e, se quiser, o projecto associado.
- **Mostrar na página Galeria** desligado = a imagem aparece só na página do projecto.
- Imagens de projectos em rascunho nunca aparecem na Galeria pública.
- Sem filtros activos, arraste as imagens para as ordenar.

## Páginas institucionais
*Conteúdos → Páginas* — A Empresa (Quem somos), História, Missão, Visão, Capacidade técnica, Política de privacidade e cabeçalhos das páginas Serviços, Projectos, Galeria, Clientes e Contactos. Cada página indica **onde aparece** no site. As páginas do sistema não podem ser eliminadas, apenas ocultadas. Também pode criar páginas novas (ficam em `/p/endereco`).

Editor de texto: parágrafo, títulos H2/H3, negrito, itálico, listas e ligações. Ao colar texto, a formatação externa é removida.

## Blocos institucionais
*Conteúdos → Blocos institucionais* — pequenos conteúdos repetidos:
- **Áreas de actuação**, **Valores**, **Diferenciais competitivos**, **Como trabalhamos**
- **Credenciais e alvarás** — os três primeiros publicados aparecem por baixo do hero. Publique apenas credenciais **válidas** (o certificado SNCP está como não publicado porque o documento anexo expirou).
- **Indicadores** — números da homepage (ex.: obras concluídas). Só aparecem quando existirem indicadores publicados. **Publique apenas números confirmados.**

O campo «Nota interna» nunca é publicado (útil para registar pendências de confirmação).

## Categorias
Categorias de projectos (filtros do portfólio), de serviços e da galeria. Eliminar uma categoria não elimina conteúdos: ficam «sem categoria».

## Biblioteca de media
Todas as imagens do site.
- **Carregar:** JPG, PNG, WebP, GIF ou SVG, até 8 MB. As imagens são optimizadas automaticamente (miniaturas WebP, remoção de metadados).
- **Texto alternativo (ALT):** descreva o que a imagem mostra (acessibilidade e SEO).
- **Imagem ilustrativa:** marca as imagens temporárias. Filtro «Só ilustrativas» para as encontrar.
- **Onde é utilizado:** lista as páginas que usam o ficheiro. Ficheiros em uso não podem ser eliminados.

### Substituir uma imagem ilustrativa por uma fotografia real
1. *Biblioteca de media* → filtro **«Só ilustrativas»**.
2. Abra a imagem → **Substituir ficheiro** → escolha a fotografia real → **Substituir**.
3. Pronto: todas as páginas que usavam a imagem mostram a nova fotografia, e a marca «ilustrativa» é retirada automaticamente.

Em qualquer formulário, o botão **Escolher / carregar** abre a biblioteca para seleccionar uma imagem existente ou carregar uma nova.

## Mensagens (administrador)
*Comunicação → Mensagens* — caixas: Entrada, Não lidas, Respondidas, Arquivo. Pesquisa por nome, e-mail, empresa ou assunto e filtro por tipo (Contacto, Pedido de orçamento, Pedido de informação).
Abrir uma mensagem marca-a como lida. Acções: responder por e-mail, ligar, marcar como respondida/não lida, arquivar, eliminar.
Se o e-mail SMTP estiver configurado, cada nova mensagem é também enviada para o e-mail definido em *Configurações → Contactos*.

## Configurações (administrador)
- **Geral e identidade:** nome, denominação social, NIF, slogan, ano de fundação (deixar vazio até confirmar), descrição do rodapé, logótipos, favicon.
- **Contactos:** morada, telefones, WhatsApp, e-mail, horário, localização do mapa, e-mail que recebe as mensagens. Campos vazios não aparecem no site.
- **Redes sociais:** endereços completos; só as preenchidas aparecem.
- **SEO global:** título e descrição por omissão, imagem de partilha, indexação (desligar em ambientes de teste), verificação Google.

## Utilizadores (administrador)
Criar, editar, activar/desactivar e definir o perfil. Desactivar uma conta termina imediatamente o acesso. Não é possível eliminar ou despromover o último administrador.

## Perfil
Canto superior direito → nome e e-mail; mudar a password exige a password actual.

## SEO em cada conteúdo
Projectos, serviços e páginas têm um bloco **SEO**, com pré-visualização do resultado no Google: meta title, meta description, imagem de partilha, indexação e URL canónico. Campos vazios usam automaticamente o título, o resumo e a imagem principal.
