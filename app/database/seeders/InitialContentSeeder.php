<?php

namespace Database\Seeders;

use App\Enums\BlockGroup;
use App\Enums\CategoryType;
use App\Enums\OrganizationType;
use App\Enums\ProjectStatus;
use App\Enums\PublishStatus;
use App\Models\Category;
use App\Models\ContentBlock;
use App\Models\GalleryImage;
use App\Models\Media;
use App\Models\Organization;
use App\Models\Page;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Services\MediaService;
use App\Support\HtmlSanitizer;
use App\Support\Settings;
use Illuminate\Database\Seeder;

/**
 * Conteúdo inicial do website, extraído da Carta de Apresentação e dos documentos jurídicos
 * da EDITREIA (ver docs/RELATORIO_INSPECCAO.md). Pode ser executado mais de uma vez:
 * os registos são identificados por slug/chave e não são duplicados.
 */
class InitialContentSeeder extends Seeder
{
    /** @var array<string, Media> */
    private array $media = [];

    public function run(MediaService $mediaService, Settings $settings, HtmlSanitizer $html): void
    {
        $this->importMedia($mediaService);
        $this->seedSettings($settings);
        $categories = $this->seedCategories();
        $this->seedPages($html);
        $this->seedBlocks();
        $services = $this->seedServices($html);
        $this->seedProjects($html, $categories, $services);
        $this->seedOrganizations();
        $this->seedGallery($categories);
    }

    /* ------------------------------------------------------------------ */

    private function importMedia(MediaService $service): void
    {
        $dir = database_path('seeders/assets');

        // ficheiro => [pasta, título, texto alternativo, ilustrativa?]
        $files = [
            'logo-editreia-horizontal.png' => ['logotipos', 'Logótipo EDITREIA (horizontal)', 'EDITREIA — Sempre a diversificar!', false],
            'logo-editreia-horizontal-turquesa.png' => ['logotipos', 'Logótipo EDITREIA (fundos escuros)', 'EDITREIA — Sempre a diversificar!', false],
            'logo-editreia-vertical.png' => ['logotipos', 'Logótipo EDITREIA (vertical)', 'EDITREIA', false],
            'ilustracao-gruas-cidade.jpg' => ['homepage', 'Gruas e edifícios em construção (ilustrativa)', 'Gruas e edifícios em construção ao entardecer', true],
            'equipa-editreia-estaleiro.jpg' => ['institucional', 'Equipa EDITREIA no estaleiro', 'Técnicos da EDITREIA com equipamento de protecção individual no estaleiro', false],
            'equipa-editreia-betonagem.jpg' => ['institucional', 'Equipa EDITREIA em trabalhos de betonagem', 'Trabalhadores da EDITREIA a executar trabalhos de betonagem', false],
            'equipa-editreia-serralharia.jpg' => ['institucional', 'Trabalhos de serralharia', 'Técnico da EDITREIA a executar trabalhos de soldadura', false],
            'ilustracao-fiscalizacao.jpg' => ['servicos', 'Fiscalização de obra (ilustrativa)', 'Técnicos a analisar um projecto num tablet em obra', true],
            'ilustracao-reuniao-cliente.jpg' => ['servicos', 'Reunião com cliente (ilustrativa)', 'Reunião de trabalho com cliente', true],
            'ilustracao-proposta.jpg' => ['servicos', 'Elaboração de proposta (ilustrativa)', 'Análise de documentos e gráficos de uma proposta', true],
            'ilustracao-parceria.jpg' => ['servicos', 'Parceria (ilustrativa)', 'Aperto de mão após reunião', true],
            'obra-residencia-alvenaria.jpg' => ['projectos', 'Obra de residência unifamiliar — alvenaria', 'Execução de alvenaria e cofragem numa residência unifamiliar', false],
            'projecto-cacuaco-fachada-obra.jpg' => ['projectos', 'Direcção Municipal da Educação de Cacuaco — pintura da fachada', 'Trabalhos de pintura da fachada com andaime na Direcção Municipal da Educação de Cacuaco', false],
            'projecto-cacuaco-edificio.jpg' => ['projectos', 'Direcção Municipal da Educação de Cacuaco — edifício', 'Edifício da Direcção Municipal da Educação de Cacuaco após reabilitação', false],
            'projecto-cacuaco-fachada.jpg' => ['projectos', 'Direcção Municipal da Educação de Cacuaco — fachada', 'Fachada principal da Direcção Municipal da Educação de Cacuaco', false],
            'projecto-escola-palanca-render-1.jpg' => ['projectos', 'Escola N.º 8021 Palanca — renderização da entrada', 'Renderização da entrada da Escola do I e II Ciclo N.º 8021 Palanca', false],
            'projecto-escola-palanca-render-2.jpg' => ['projectos', 'Escola N.º 8021 Palanca — renderização do pátio', 'Renderização do pátio interior e galerias da escola', false],
            'projecto-escola-palanca-render-3.jpg' => ['projectos', 'Escola N.º 8021 Palanca — renderização exterior', 'Renderização da vista exterior da escola a partir da rua', false],
            'projecto-residencia-obra-1.jpg' => ['projectos', 'Residência unifamiliar — obra', 'Residência unifamiliar em fase de acabamentos', false],
            'projecto-residencia-obra-2.jpg' => ['projectos', 'Residência unifamiliar — estrutura', 'Técnicos da EDITREIA junto à estrutura e cofragens da residência', false],
            'projecto-residencia-render.jpg' => ['projectos', 'Residência unifamiliar — imagem do projecto (a confirmar)', 'Imagem da fachada da residência unifamiliar', true],
            'parceiro-prolaine.jpg' => ['logotipos', 'Logótipo Prolaine', 'Prolaine — Arquitectura & Urbanismo', false],
            'parceiro-tudo-em-luanda.png' => ['logotipos', 'Logótipo Tudo em Luanda', 'Tudo em Luanda — Consultoria e Gestão Imobiliária', false],
            'parceiro-af-servicos.png' => ['logotipos', 'Logótipo A&F Serviços', 'A&F Serviços, Lda.', false],
        ];

        foreach ($files as $file => [$folder, $title, $alt, $placeholder]) {
            $existing = Media::where('original_name', $file)->first();
            if ($existing) {
                $this->media[$file] = $existing;

                continue;
            }
            $this->media[$file] = $service->importLocal("$dir/$file", [
                'folder' => $folder, 'title' => $title, 'alt' => $alt, 'is_placeholder' => $placeholder,
            ]);
        }
    }

    private function m(string $file): ?int
    {
        return $this->media[$file]->id ?? null;
    }

    /* ------------------------------------------------------------------ */

    private function seedSettings(Settings $settings): void
    {
        $values = [
            'company.name' => 'EDITREIA',
            'company.legal_name' => 'EDITREIA Empreendimentos – Comércio e Serviços (SU), Lda.',
            'company.nif' => '5000513326',
            'company.slogan' => 'Sempre a diversificar!',
            'company.founded_year' => null, // divergência D1: confirmar antes de publicar
            'company.short_description' => 'Sociedade de direito angolano especializada em construção civil, obras públicas e elaboração e fiscalização de projectos de engenharia e arquitectura.',
            'branding.logo' => $this->m('logo-editreia-horizontal.png'),
            'branding.logo_light' => $this->m('logo-editreia-horizontal-turquesa.png'),

            'contact.address' => "Centralidade do Sequele, Bloco 13, Prédio 2,\nEntrada A, 3.º andar, Apart. 301 — Luanda, Angola",
            'contact.phone' => '+244 926 004 470',
            'contact.email' => 'editreia@hotmail.com',
            'contact.map_query' => 'Centralidade do Sequele, Luanda, Angola',

            'seo.default_title' => 'EDITREIA — Engenharia, Construção e Obras Públicas em Angola',
            'seo.title_suffix' => ' | EDITREIA',
            'seo.default_description' => 'Construção civil, obras públicas, projectos de arquitectura e fiscalização de obras em Angola. Alvarás IRCOP de 5.ª classe.',
            'seo.og_image' => $this->m('equipa-editreia-estaleiro.jpg'),
            'seo.robots_index' => '1',

            'home.hero_eyebrow' => 'Engenharia · Construção · Obras Públicas',
            'home.hero_title' => 'Construímos o futuro. *Transformamos ideias em realidade.*',
            'home.hero_subtitle' => 'Soluções integradas de engenharia, construção civil, obras públicas e arquitectura, com compromisso com a qualidade, o rigor e a excelência.',
            'home.hero_image' => $this->m('ilustracao-gruas-cidade.jpg'),
            'home.cta_primary_label' => 'Conheça os nossos projectos',
            'home.cta_primary_url' => '/projectos',
            'home.cta_secondary_label' => 'Solicite uma proposta',
            'home.cta_secondary_url' => '/contactos?tipo=orcamento#formulario',
            'home.about_title' => 'Rigor técnico em cada obra',
            'home.about_text' => 'A EDITREIA é uma sociedade comercial de direito angolano especializada em construção civil, obras públicas e elaboração e fiscalização de projectos de engenharia e arquitectura. Trabalhamos com segurança estrutural, inovação tecnológica e rigor executivo, no estrito cumprimento das normas legais em vigor na República de Angola.',
            'home.about_image' => $this->m('equipa-editreia-estaleiro.jpg'),
            'home.services_title' => 'Serviços integrados de engenharia e construção',
            'home.projects_title' => 'Projectos executados',
            'home.clients_title' => 'Clientes e parceiros',
            'home.quote' => 'Na EDITREIA, qualquer trabalho abaixo da excelência é considerado um fracasso.',
            'home.cta_title' => 'Tem um projecto em mente?',
            'home.cta_text' => 'Conte-nos o que pretende construir, reabilitar ou fiscalizar. Preparamos uma proposta à medida, com eficiência e boa relação custo-benefício.',
            'home.cta_image' => $this->m('equipa-editreia-betonagem.jpg'),
        ];

        // Não sobrescrever valores já editados no CMS.
        $existing = Setting::pluck('key')->all();
        $settings->setMany(array_diff_key($values, array_flip($existing)));
    }

    /** @return array<string, Category> */
    private function seedCategories(): array
    {
        $defs = [
            [CategoryType::Project, 'Reabilitação e requalificação', 'reabilitacao'],
            [CategoryType::Project, 'Projectos de arquitectura', 'arquitectura'],
            [CategoryType::Project, 'Construção residencial', 'construcao-residencial'],
            [CategoryType::Service, 'Execução de obras', 'execucao-de-obras'],
            [CategoryType::Service, 'Projectos, gestão e fiscalização', 'projectos-gestao-fiscalizacao'],
            [CategoryType::Gallery, 'Projectos', 'projectos'],
            [CategoryType::Gallery, 'Obras', 'obras'],
            [CategoryType::Gallery, 'Construção', 'construcao'],
            [CategoryType::Gallery, 'Reabilitação', 'reabilitacao'],
            [CategoryType::Gallery, 'Equipamentos', 'equipamentos'],
            [CategoryType::Gallery, 'Equipa', 'equipa'],
        ];

        $result = [];
        foreach ($defs as $i => [$type, $name, $slug]) {
            $result[$type->value.':'.$slug] = Category::firstOrCreate(
                ['type' => $type->value, 'slug' => $slug],
                ['name' => $name, 'sort_order' => $i],
            );
        }

        return $result;
    }

    private function seedPages(HtmlSanitizer $html): void
    {
        $pages = [
            'empresa' => [
                'title' => 'A Empresa',
                'subtitle' => 'Engenharia, construção e obras públicas com rigor executivo.',
                'excerpt' => 'Construindo sonhos. Transformando espaços.',
                'body' => "A EDITREIA é uma sociedade comercial de direito angolano especializada no sector da construção civil, obras públicas e elaboração e fiscalização de projectos de engenharia e arquitectura.\n\nConsolidámos a nossa presença no mercado nacional através de um compromisso firme com a segurança estrutural, a inovação tecnológica e o rigor executivo, pautando a nossa actividade pelo estrito cumprimento das normas legais vigentes na República de Angola.\n\nA empresa está registada e classificada no Instituto Regulador da Construção e Obras Públicas (IRCOP) com alvarás de 5.ª classe para Construção Civil e Obras Públicas, Fiscalização de Obras e Projectos de Obras.",
                'image_id' => $this->m('equipa-editreia-estaleiro.jpg'),
                'is_system' => true,
                'meta_description' => 'Conheça a EDITREIA: construção civil, obras públicas, projectos e fiscalização em Angola, com alvarás IRCOP de 5.ª classe.',
            ],
            'historia' => [
                'title' => 'A nossa história',
                'body' => null,
                'is_published' => false, // sem dados confirmados (ver divergência D1 sobre o ano de fundação)
                'is_system' => true,
            ],
            'missao' => [
                'title' => 'Missão',
                'excerpt' => 'Oferecer soluções integradas de qualidade e eficiência em cada projecto executado.',
                'is_system' => true,
            ],
            'visao' => [
                'title' => 'Visão',
                'excerpt' => 'Ser referência nacional no sector da construção civil e infraestrutura.',
                'is_system' => true,
            ],
            'capacidade-tecnica' => [
                'title' => 'Habilitados para obra pública',
                'body' => "A EDITREIA dispõe das credenciais necessárias para a execução, projecto e fiscalização de obras, emitidas pelo Instituto Regulador da Construção e Obras Públicas (IRCOP) ao abrigo do Decreto Presidencial n.º 146/20, de 27 de Maio.\n\nA nossa equipa técnica é composta por engenheiros, arquitectos e técnicos qualificados, que acompanham cada obra desde a concepção até à entrega.",
                'is_system' => true,
            ],
            'servicos' => [
                'title' => 'Serviços',
                'subtitle' => 'Soluções integradas, da concepção do projecto à execução e fiscalização da obra.',
                'is_system' => true,
                'image_id' => $this->m('equipa-editreia-betonagem.jpg'),
                'meta_description' => 'Construção civil e obras públicas, projectos de arquitectura e urbanismo, reabilitação, manutenção, gerenciamento e fiscalização de obras.',
            ],
            'projectos' => [
                'title' => 'Projectos',
                'subtitle' => 'Obras e projectos desenvolvidos pela EDITREIA.',
                'is_system' => true,
                'image_id' => $this->m('projecto-cacuaco-edificio.jpg'),
                'meta_description' => 'Portfólio de projectos da EDITREIA: reabilitação de edifícios públicos, projectos de arquitectura escolar e construção residencial.',
            ],
            'noticias' => [
                'title' => 'Notícias',
                'subtitle' => 'Novidades, obras e actividade da EDITREIA.',
                'is_system' => true,
                'image_id' => $this->m('equipa-editreia-estaleiro.jpg'),
                'meta_description' => 'Notícias e novidades da EDITREIA: obras, projectos e actividade da empresa em Angola.',
            ],
            'galeria' => [
                'title' => 'Galeria',
                'subtitle' => 'Imagens das nossas obras, projectos e equipa.',
                'is_system' => true,
                'image_id' => $this->m('equipa-editreia-serralharia.jpg'),
            ],
            'clientes-e-parceiros' => [
                'title' => 'Clientes e Parceiros',
                'subtitle' => 'Instituições governamentais e educacionais que contam com a EDITREIA.',
                'body' => 'Temos orgulho de contar com a confiança de diversas instituições governamentais e educacionais. A título de referência, atendemos clientes como:',
                'is_system' => true,
                'image_id' => $this->m('projecto-cacuaco-fachada.jpg'),
            ],
            'contactos' => [
                'title' => 'Contactos',
                'subtitle' => 'Peça uma proposta ou esclareça as suas dúvidas. Respondemos com brevidade.',
                'is_system' => true,
                'meta_description' => 'Contacte a EDITREIA: pedidos de orçamento, informações e propostas para obras de construção civil, projectos e fiscalização em Angola.',
            ],
            'politica-de-privacidade' => [
                'title' => 'Política de Privacidade',
                'body' => '<h2>Responsável pelo tratamento</h2><p>EDITREIA Empreendimentos – Comércio e Serviços (SU), Lda., NIF 5000513326.</p>'
                    .'<h2>Dados recolhidos</h2><p>Através do formulário de contacto recolhemos nome, empresa (opcional), e-mail, telefone, assunto, tipo de serviço e mensagem, bem como o endereço IP e o navegador utilizado, para efeitos de segurança e prevenção de spam.</p>'
                    .'<h2>Finalidade</h2><p>Os dados são utilizados exclusivamente para responder ao seu pedido de contacto, informação ou orçamento. Não são cedidos a terceiros nem utilizados para fins de marketing sem o seu consentimento.</p>'
                    .'<h2>Conservação</h2><p>As mensagens são conservadas pelo período necessário ao acompanhamento do pedido e eliminadas quando deixarem de ser necessárias.</p>'
                    .'<h2>Direitos</h2><p>Pode solicitar o acesso, a rectificação ou a eliminação dos seus dados através dos contactos indicados neste website.</p>'
                    .'<h2>Cookies</h2><p>Este website utiliza apenas os cookies técnicos necessários ao seu funcionamento (sessão e protecção de formulários).</p>',
                'is_system' => true,
                'robots_index' => false,
            ],
        ];

        foreach ($pages as $slug => $data) {
            if (Page::where('slug', $slug)->exists()) {
                continue;
            }
            $data['body'] = isset($data['body']) ? $html->clean($data['body']) : null;
            Page::create(array_merge(['slug' => $slug, 'is_published' => true], $data));
        }
    }

    private function seedBlocks(): void
    {
        if (ContentBlock::exists()) {
            return;
        }

        $blocks = [
            BlockGroup::Areas->value => [
                ['title' => 'Construção civil', 'icon' => 'fas fa-building', 'body' => 'Edifícios de construção tradicional, estruturas de betão armado e metálicas, alvenarias, coberturas e acabamentos.'],
                ['title' => 'Obras públicas', 'icon' => 'fas fa-road', 'body' => 'Vias de circulação, pavimentos, arranjos exteriores, iluminação urbana e redes eléctricas de baixa e média tensão.'],
                ['title' => 'Projectos de engenharia e arquitectura', 'icon' => 'fas fa-drafting-compass', 'body' => 'Elaboração de projectos de arquitectura, urbanismo, estruturas e instalações técnicas.'],
                ['title' => 'Fiscalização de obras', 'icon' => 'fas fa-clipboard-check', 'body' => 'Acompanhamento técnico independente de obras, garantindo qualidade, prazos e conformidade.'],
                ['title' => 'Saneamento urbano', 'icon' => 'fas fa-water', 'body' => 'Projecto e fiscalização de sistemas de abastecimento de água e drenagem.', 'is_published' => false, 'notes' => 'Divergência D5: confirmar o âmbito (projecto/fiscalização vs. execução) antes de publicar.'],
            ],
            BlockGroup::Values->value => [
                ['title' => 'Qualidade', 'body' => 'Eficiência e rigor.', 'icon' => 'fas fa-medal'],
                ['title' => 'Integridade', 'body' => 'Ética e honestidade.', 'icon' => 'fas fa-balance-scale'],
                ['title' => 'Credibilidade', 'body' => 'Confiança e fiabilidade.', 'icon' => 'fas fa-handshake'],
                ['title' => 'Compromisso', 'body' => 'Responsabilidade e entrega.', 'icon' => 'fas fa-user-check'],
                ['title' => 'Independência', 'body' => 'Transparência e imparcialidade.', 'icon' => 'fas fa-shield-alt'],
            ],
            BlockGroup::Differentials->value => [
                ['title' => 'Equipa especializada', 'body' => 'A nossa equipa técnica é composta por engenheiros, arquitectos e técnicos qualificados.', 'icon' => 'fas fa-hard-hat', 'media_id' => $this->m('equipa-editreia-serralharia.jpg')],
                ['title' => 'Serviços integrados', 'body' => 'Um portfólio completo, com soluções eficazes e centralizadas num único parceiro.', 'icon' => 'fas fa-project-diagram'],
                ['title' => 'Inovação tecnológica', 'body' => 'Ferramentas e metodologias modernas para garantir precisão e eficiência.', 'icon' => 'fas fa-microchip'],
                ['title' => 'Entrega no prazo', 'body' => 'Compromisso com os cronogramas e os custos previamente estabelecidos.', 'icon' => 'far fa-calendar-check'],
            ],
            BlockGroup::Process->value => [
                ['title' => 'Consulta inicial', 'body' => 'Identificamos as suas necessidades específicas e o enquadramento do projecto.'],
                ['title' => 'Elaboração da proposta', 'body' => 'Criamos uma solução personalizada, com eficiência e boa relação custo-benefício.'],
                ['title' => 'Parceria e suporte contínuo', 'body' => 'Acompanhamos a execução dos serviços, garantindo a qualidade e os ajustes necessários.'],
            ],
            BlockGroup::Credentials->value => [
                ['title' => 'Construção Civil e Obras Públicas', 'subtitle' => 'Alvará IRCOP de 5.ª classe', 'icon' => 'fas fa-hard-hat', 'body' => 'Alvará n.º 1434/CCOP/IRCOP/SC/2025, para obras até 550 milhões de kwanzas. Válido até 14/10/2028.'],
                ['title' => 'Fiscalização de Obras', 'subtitle' => 'Alvará IRCOP de 5.ª classe', 'icon' => 'fas fa-clipboard-check', 'body' => 'Alvará n.º 511/FO/IRCOP/SC/2025. Válido até 14/10/2028.'],
                ['title' => 'Projectos de Obras', 'subtitle' => 'Alvará IRCOP de 5.ª classe', 'icon' => 'fas fa-drafting-compass', 'body' => 'Alvará n.º 124/PO/IRCOP/SC/2025. Válido até 14/10/2028.'],
                ['title' => 'Fornecedor do Estado', 'subtitle' => 'Certificado SNCP', 'icon' => 'fas fa-landmark', 'body' => 'Habilitada para concorrer a procedimentos de contratação pública.', 'is_published' => false, 'notes' => 'Divergência D2: o certificado anexo (284/SNCP/2024) expirou em 14/06/2025. Publicar só com o certificado renovado.'],
            ],
        ];

        foreach ($blocks as $group => $items) {
            foreach ($items as $i => $item) {
                ContentBlock::create(array_merge(['group' => $group, 'sort_order' => $i, 'is_published' => true], $item));
            }
        }
    }

    /** @return array<string, Service> */
    private function seedServices(HtmlSanitizer $html): array
    {
        $exec = Category::where('type', 'service')->where('slug', 'execucao-de-obras')->value('id');
        $proj = Category::where('type', 'service')->where('slug', 'projectos-gestao-fiscalizacao')->value('id');

        $defs = [
            'construcao-civil-e-obras-publicas' => [
                'title' => 'Construção civil e obras públicas', 'icon' => 'fas fa-building', 'category_id' => $exec,
                'image_id' => $this->m('equipa-editreia-betonagem.jpg'), 'is_featured' => true,
                'excerpt' => 'Execução de edifícios e obras públicas, das fundações aos acabamentos, com alvará IRCOP de 5.ª classe.',
                'body' => "Executamos obras de construção civil e obras públicas com equipas próprias e acompanhamento técnico permanente, desde as fundações e estruturas até aos revestimentos e acabamentos.\n\nA EDITREIA está habilitada pelo Instituto Regulador da Construção e Obras Públicas com alvará de 5.ª classe, que permite a execução de obras até 550 milhões de kwanzas.",
                'highlights' => "Edifícios de construção tradicional\nEstruturas de betão armado e estruturas metálicas\nAlvenarias, rebocos, estuques e pinturas\nImpermeabilizações e isolamentos\nVias de circulação rodoviária e pavimentos\nParques, passeios e ajardinamentos\nInstalações hidráulicas prediais e redes eléctricas de baixa e média tensão",
            ],
            'projectos-de-arquitectura-e-urbanismo' => [
                'title' => 'Projectos de arquitectura e urbanismo', 'icon' => 'fas fa-drafting-compass', 'category_id' => $proj,
                'image_id' => $this->m('projecto-escola-palanca-render-2.jpg'), 'is_featured' => true,
                'excerpt' => 'Concepção e elaboração de projectos de arquitectura, urbanismo e especialidades.',
                'body' => "Elaboramos projectos de arquitectura e urbanismo, incluindo memórias descritivas e justificativas, critérios de concepção e condições técnicas gerais, ajustados às necessidades de cada cliente e às normas aplicáveis.\n\nA empresa dispõe de alvará IRCOP de 5.ª classe para Projectos de Obras.",
                'highlights' => "Projectos de arquitectura para edifícios públicos e privados\nArruamentos, paisagismo e arranjos exteriores\nEstruturas, armaduras e cofragens\nInfra-estruturas eléctricas e de iluminação exterior\nSistemas de abastecimento de água e de drenagem\nPlanos de manutenção e planos de segurança e saúde",
            ],
            'manutencao-e-conservacao-de-infraestruturas' => [
                'title' => 'Manutenção e conservação de infraestruturas', 'icon' => 'fas fa-tools', 'category_id' => $exec,
                'image_id' => $this->m('projecto-cacuaco-fachada-obra.jpg'), 'is_featured' => true,
                'excerpt' => 'Manutenção preventiva e correctiva de edifícios e infraestruturas, prolongando a sua vida útil.',
                'body' => 'Asseguramos a manutenção e a conservação de edifícios e infraestruturas: reparação de fissuras e infiltrações, pinturas interiores e exteriores, impermeabilizações, instalações hidráulicas e eléctricas e intervenções correctivas.',
                'highlights' => "Reparação de fissuras e infiltrações\nPinturas interiores e exteriores\nImpermeabilizações\nManutenção de instalações hidráulicas e eléctricas",
            ],
            'reabilitacao-e-requalificacao-de-obras' => [
                'title' => 'Reabilitação e requalificação de obras', 'icon' => 'fas fa-hammer', 'category_id' => $exec,
                'image_id' => $this->m('projecto-cacuaco-edificio.jpg'), 'is_featured' => true,
                'excerpt' => 'Recuperação e modernização de edifícios existentes, adaptando-os às necessidades actuais.',
                'body' => 'Desenvolvemos e executamos projectos de reabilitação e requalificação de edifícios, recuperando a sua funcionalidade, segurança e imagem. Exemplo disso é a reabilitação da Direcção Municipal da Educação de Cacuaco, com requalificação de instalações sanitárias, da sala de reuniões e pintura geral.',
                'highlights' => "Diagnóstico do estado de conservação\nRequalificação de espaços interiores e instalações sanitárias\nReparação de patologias construtivas\nModernização de equipamentos e acabamentos",
            ],
            'gerenciamento-de-obras' => [
                'title' => 'Gerenciamento de obras', 'icon' => 'fas fa-tasks', 'category_id' => $proj,
                'image_id' => $this->m('equipa-editreia-estaleiro.jpg'), 'is_featured' => true,
                'excerpt' => 'Planeamento e coordenação de obras para cumprir prazos, custos e qualidade.',
                'body' => 'Planeamos e coordenamos a execução das obras em nome do dono de obra: preparação, cronogramas, controlo de custos, coordenação de especialidades e acompanhamento até à entrega, com compromisso com os prazos e orçamentos estabelecidos.',
                'highlights' => "Planeamento e cronogramas\nControlo de custos\nCoordenação de equipas e especialidades\nRelatórios de progresso",
            ],
            'fiscalizacao-de-obras' => [
                'title' => 'Fiscalização de obras', 'icon' => 'fas fa-clipboard-check', 'category_id' => $proj,
                'image_id' => $this->m('ilustracao-fiscalizacao.jpg'), 'is_featured' => true,
                'excerpt' => 'Fiscalização técnica independente, com alvará IRCOP de 5.ª classe.',
                'body' => 'Fiscalizamos obras de forma independente e imparcial, verificando a conformidade com o projecto, a qualidade dos materiais e da execução, o cumprimento do prazo e das normas de segurança. A EDITREIA dispõe de alvará IRCOP de 5.ª classe para Fiscalização de Obras.',
                'highlights' => "Edifícios de construção tradicional, com estrutura metálica e em madeira\nReabilitação e conservação de edifícios\nVias de circulação rodoviária, parques e arranjos exteriores\nRedes de abastecimento de água e estações de tratamento de águas residuais",
            ],
            'saneamento' => [
                'title' => 'Saneamento', 'icon' => 'fas fa-water', 'category_id' => $proj,
                'excerpt' => 'Projecto e fiscalização de sistemas de abastecimento de água e drenagem.',
                'body' => 'Rascunho: confirmar o âmbito deste serviço antes de publicar (ver relatório de inspecção, divergência D5).',
                'status' => PublishStatus::Draft,
            ],
        ];

        $result = [];
        $i = 0;
        foreach ($defs as $slug => $data) {
            $data['body'] = $html->clean($data['body']);
            $result[$slug] = Service::withTrashed()->firstOrCreate(['slug' => $slug], array_merge([
                'status' => PublishStatus::Published, 'sort_order' => $i++,
            ], $data));
        }

        return $result;
    }

    /**
     * Os três projectos executados indicados na Carta de Apresentação.
     */
    private function seedProjects(HtmlSanitizer $html, array $categories, array $services): void
    {
        $defs = [
            'reabilitacao-direccao-municipal-educacao-cacuaco' => [
                'data' => [
                    'title' => 'Reabilitação da Direcção Municipal da Educação de Cacuaco',
                    'category_id' => $categories['project:reabilitacao']->id,
                    'client_name' => 'Direcção Municipal da Educação de Cacuaco',
                    'show_client' => true,
                    'location' => 'Vila de Cacuaco, Luanda — Angola',
                    'project_status' => ProjectStatus::Completed,
                    'excerpt' => 'Reabilitação e requalificação do edifício da Direcção Municipal da Educação de Cacuaco.',
                    'description' => 'Intervenção de reabilitação no edifício da Direcção Municipal da Educação de Cacuaco, com requalificação de espaços interiores, reparação de patologias e pintura geral alinhada com a identidade visual da instituição.',
                    'scope' => "Requalificação das instalações sanitárias\nRequalificação da sala de reuniões com equipamentos tecnológicos modernos de som e imagem\nReparação de fissuras e infiltrações nas paredes\nPintura geral do interior e exterior, alinhada com a identidade visual da Direcção Municipal da Educação de Cacuaco",
                    'cover_id' => $this->m('projecto-cacuaco-edificio.jpg'),
                    'is_featured' => true,
                    'sort_order' => 0,
                ],
                'services' => ['reabilitacao-e-requalificacao-de-obras', 'manutencao-e-conservacao-de-infraestruturas'],
                'images' => [
                    ['projecto-cacuaco-edificio.jpg', 'Edifício após a intervenção', 'reabilitacao'],
                    ['projecto-cacuaco-fachada.jpg', 'Fachada principal', 'reabilitacao'],
                    ['projecto-cacuaco-fachada-obra.jpg', 'Pintura da fachada em curso', 'obras'],
                ],
            ],
            'projecto-arquitectonico-escola-8021-palanca' => [
                'data' => [
                    'title' => 'Projecto Arquitectónico da Escola do I e II Ciclo N.º 8021 Palanca',
                    'category_id' => $categories['project:arquitectura']->id,
                    'location' => 'Distrito Urbano do Palanca, Luanda — Angola',
                    'project_status' => ProjectStatus::Design,
                    'excerpt' => 'Elaboração do projecto arquitectónico de uma escola do I e II ciclo.',
                    'description' => 'Elaboração do projecto arquitectónico da Escola do I e II Ciclo N.º 8021, no Distrito Urbano do Palanca. As imagens apresentadas são renderizações do projecto.',
                    'scope' => "Memória descritiva e justificativa\nCritérios gerais de concepção do edifício\nElementos de base\nCondições técnicas gerais",
                    'cover_id' => $this->m('projecto-escola-palanca-render-2.jpg'),
                    'is_featured' => true,
                    'sort_order' => 1,
                ],
                'services' => ['projectos-de-arquitectura-e-urbanismo'],
                'images' => [
                    ['projecto-escola-palanca-render-2.jpg', 'Renderização — pátio interior e galerias', 'projectos'],
                    ['projecto-escola-palanca-render-1.jpg', 'Renderização — entrada principal', 'projectos'],
                    ['projecto-escola-palanca-render-3.jpg', 'Renderização — vista exterior', 'projectos'],
                ],
            ],
            'construcao-residencia-unifamiliar-lar-do-patriota' => [
                'data' => [
                    'title' => 'Construção de residência unifamiliar',
                    'category_id' => $categories['project:construcao-residencial']->id,
                    'location' => 'Lar do Patriota, Luanda — Angola',
                    'excerpt' => 'Construção integral de uma moradia unifamiliar, das fundações ao paisagismo.',
                    'description' => 'Construção de uma residência unifamiliar no Lar do Patriota, com execução de todas as fases da obra, das estruturas e fundações aos acabamentos e arranjos exteriores.',
                    'scope' => "Estruturas e fundações\nAlvenaria e fechamentos\nCobertura e impermeabilização\nRevestimentos e acabamentos\nInstalações hidráulicas e eléctricas\nPaisagismo e urbanização",
                    'cover_id' => $this->m('projecto-residencia-obra-1.jpg'),
                    'is_featured' => true,
                    'is_illustrative' => true, // inclui imagem de projecto a confirmar (divergência D11)
                    'sort_order' => 2,
                ],
                'services' => ['construcao-civil-e-obras-publicas'],
                'images' => [
                    ['projecto-residencia-obra-1.jpg', 'Residência em fase de acabamentos', 'construcao'],
                    ['projecto-residencia-obra-2.jpg', 'Estrutura e cofragens', 'construcao'],
                    ['obra-residencia-alvenaria.jpg', 'Execução de alvenarias', 'obras'],
                    ['projecto-residencia-render.jpg', 'Imagem do projecto', 'projectos'],
                ],
            ],
        ];

        foreach ($defs as $slug => $def) {
            if (Project::withTrashed()->where('slug', $slug)->exists()) {
                continue;
            }
            $def['data']['description'] = $html->clean($def['data']['description']);
            $project = Project::create(array_merge(['slug' => $slug, 'status' => PublishStatus::Published], $def['data']));
            $project->services()->sync(collect($def['services'])->map(fn ($s) => $services[$s]->id)->all());

            foreach ($def['images'] as $i => [$file, $title, $cat]) {
                GalleryImage::create([
                    'media_id' => $this->m($file),
                    'project_id' => $project->id,
                    'category_id' => Category::where('type', 'gallery')->where('slug', $cat)->value('id'),
                    'title' => $title,
                    'sort_order' => $i,
                    'is_published' => true,
                    'show_in_gallery' => true,
                ]);
            }
        }
    }

    private function seedOrganizations(): void
    {
        if (Organization::exists()) {
            return;
        }

        $clients = [
            ['Administração Municipal de Cacuaco', 'Cacuaco, Luanda'],
            ['Administração Municipal do Lucira', 'Lucira, Namibe'],
            ['Ministério da Educação', 'Luanda'],
            ['Administração Municipal do Sequele', 'Sequele, Icolo e Bengo'],
            ['Governo Provincial do Zaire', 'Zaire'],
        ];
        foreach ($clients as $i => [$name, $region]) {
            Organization::create(['type' => OrganizationType::Client, 'name' => $name, 'region' => $region, 'sort_order' => $i]);
        }

        $partners = [
            ['Prolaine — Arquitectura & Urbanismo, Lda.', 'Arquitectura e urbanismo.', 'parceiro-prolaine.jpg'],
            ['Tudo em Luanda', 'Consultoria e gestão imobiliária.', 'parceiro-tudo-em-luanda.png'],
            ['A&F Serviços, Lda.', 'Fiscalização, estudos e projectos de construção civil.', 'parceiro-af-servicos.png'],
        ];
        foreach ($partners as $i => [$name, $desc, $logo]) {
            Organization::create(['type' => OrganizationType::Partner, 'name' => $name, 'description' => $desc, 'logo_id' => $this->m($logo), 'sort_order' => $i]);
        }
    }

    /** Imagens da galeria não associadas a projectos (equipa, obras). */
    private function seedGallery(array $categories): void
    {
        $items = [
            ['equipa-editreia-estaleiro.jpg', 'Equipa EDITREIA no estaleiro', 'equipa'],
            ['equipa-editreia-betonagem.jpg', 'Trabalhos de betonagem', 'obras'],
            ['equipa-editreia-serralharia.jpg', 'Trabalhos de serralharia', 'equipa'],
        ];

        foreach ($items as $i => [$file, $title, $cat]) {
            GalleryImage::firstOrCreate(
                ['media_id' => $this->m($file), 'project_id' => null],
                ['title' => $title, 'category_id' => $categories['gallery:'.$cat]->id, 'sort_order' => 100 + $i],
            );
        }
    }
}
