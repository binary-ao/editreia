<?php

/*
|--------------------------------------------------------------------------
| Configurações geridas no CMS
|--------------------------------------------------------------------------
| Cada secção gera um formulário em /admin/configuracoes/{secção}.
| Tipos: text, textarea, email, url, tel, number, media, boolean.
| "ability": permissão necessária (Gate) para editar a secção.
| Os valores ficam na tabela "settings"; "default" é usado enquanto não existir valor.
*/

return [

    'settings' => [

        'geral' => [
            'title' => 'Geral e identidade',
            'icon' => 'fa-building',
            'ability' => 'manage-settings',
            'fields' => [
                'company.name' => ['label' => 'Nome comercial', 'type' => 'text', 'required' => true, 'default' => 'EDITREIA'],
                'company.legal_name' => ['label' => 'Denominação social', 'type' => 'text'],
                'company.nif' => ['label' => 'NIF', 'type' => 'text', 'help' => 'Mostrado no rodapé como identificação legal.'],
                'company.slogan' => ['label' => 'Slogan', 'type' => 'text', 'default' => 'Sempre a diversificar!'],
                'company.founded_year' => ['label' => 'Ano de fundação', 'type' => 'number', 'help' => 'Deixe vazio até confirmar (há divergência entre a carta, 2014, e o registo comercial, 2020). Só aparece no site quando preenchido.'],
                'company.short_description' => ['label' => 'Descrição curta (rodapé)', 'type' => 'textarea', 'max' => 300],
                'branding.logo' => ['label' => 'Logótipo (fundos claros)', 'type' => 'media', 'help' => 'PNG transparente ou SVG, horizontal.'],
                'branding.logo_light' => ['label' => 'Logótipo (fundos escuros)', 'type' => 'media'],
                'branding.favicon' => ['label' => 'Favicon', 'type' => 'media', 'help' => 'Imagem quadrada, mínimo 192×192 px.'],
            ],
        ],

        'contactos' => [
            'title' => 'Contactos',
            'icon' => 'fa-address-book',
            'ability' => 'manage-settings',
            'fields' => [
                'contact.address' => ['label' => 'Morada', 'type' => 'textarea', 'max' => 300],
                'contact.phone' => ['label' => 'Telefone principal', 'type' => 'tel'],
                'contact.phone_secondary' => ['label' => 'Telefone secundário', 'type' => 'tel'],
                'contact.whatsapp' => ['label' => 'WhatsApp', 'type' => 'tel', 'help' => 'Número com indicativo (ex.: +244 9XX XXX XXX). Vazio = botão escondido.'],
                'contact.email' => ['label' => 'E-mail público', 'type' => 'email'],
                'contact.hours' => ['label' => 'Horário de atendimento', 'type' => 'text', 'help' => 'Vazio = não é mostrado.'],
                'contact.map_query' => ['label' => 'Localização no mapa', 'type' => 'text', 'help' => 'Texto pesquisado no Google Maps (ex.: "Centralidade do Sequele, Luanda"). Vazio = mapa escondido.'],
                'contact.notify_email' => ['label' => 'E-mail que recebe as mensagens do site', 'type' => 'email', 'help' => 'Requer SMTP configurado no servidor. Vazio = usa o e-mail público.'],
            ],
        ],

        'redes' => [
            'title' => 'Redes sociais',
            'icon' => 'fa-share-alt',
            'ability' => 'manage-settings',
            'fields' => [
                'social.facebook' => ['label' => 'Facebook', 'type' => 'url'],
                'social.instagram' => ['label' => 'Instagram', 'type' => 'url'],
                'social.linkedin' => ['label' => 'LinkedIn', 'type' => 'url'],
                'social.youtube' => ['label' => 'YouTube', 'type' => 'url'],
            ],
        ],

        'seo' => [
            'title' => 'SEO global',
            'icon' => 'fa-search',
            'ability' => 'manage-settings',
            'fields' => [
                'seo.default_title' => ['label' => 'Título por omissão', 'type' => 'text', 'max' => 70, 'default' => 'EDITREIA — Engenharia, Construção e Obras Públicas em Angola'],
                'seo.title_suffix' => ['label' => 'Sufixo dos títulos', 'type' => 'text', 'max' => 30, 'default' => ' | EDITREIA'],
                'seo.default_description' => ['label' => 'Descrição por omissão', 'type' => 'textarea', 'max' => 170],
                'seo.og_image' => ['label' => 'Imagem de partilha (Open Graph)', 'type' => 'media', 'help' => 'Recomendado 1200×630 px.'],
                'seo.robots_index' => ['label' => 'Permitir indexação pelos motores de busca', 'type' => 'boolean', 'default' => '1', 'help' => 'Desligue em ambientes de teste.'],
                'seo.google_verification' => ['label' => 'Código de verificação Google Search Console', 'type' => 'text'],
            ],
        ],

        'homepage' => [
            'title' => 'Homepage',
            'icon' => 'fa-home',
            'ability' => 'manage-content',
            'fields' => [
                'home.hero_eyebrow' => ['label' => 'Hero — texto superior', 'type' => 'text', 'section' => 'Hero'],
                'home.hero_title' => ['label' => 'Hero — título', 'type' => 'text', 'required' => true, 'max' => 120],
                'home.hero_subtitle' => ['label' => 'Hero — subtítulo', 'type' => 'textarea', 'max' => 300],
                'home.hero_image' => ['label' => 'Hero — imagem de fundo', 'type' => 'media', 'help' => 'Mínimo recomendado 1920×1080 px.'],
                'home.cta_primary_label' => ['label' => 'Botão principal — texto', 'type' => 'text'],
                'home.cta_primary_url' => ['label' => 'Botão principal — ligação', 'type' => 'text', 'help' => 'Caminho do site (ex.: /projectos) ou URL completo.'],
                'home.cta_secondary_label' => ['label' => 'Botão secundário — texto', 'type' => 'text'],
                'home.cta_secondary_url' => ['label' => 'Botão secundário — ligação', 'type' => 'text'],

                'home.about_title' => ['label' => 'Apresentação — título', 'type' => 'text', 'section' => 'Apresentação da empresa'],
                'home.about_text' => ['label' => 'Apresentação — texto', 'type' => 'textarea', 'max' => 900],
                'home.about_image' => ['label' => 'Apresentação — imagem', 'type' => 'media'],

                'home.services_title' => ['label' => 'Título da secção de serviços', 'type' => 'text', 'section' => 'Títulos das secções'],
                'home.projects_title' => ['label' => 'Título da secção de projectos', 'type' => 'text'],
                'home.clients_title' => ['label' => 'Título da secção de clientes e parceiros', 'type' => 'text'],
                'home.news_title' => ['label' => 'Título da secção de notícias', 'type' => 'text'],
                'home.quote' => ['label' => 'Frase de destaque (secção de diferenciais)', 'type' => 'text', 'max' => 200],

                'home.cta_title' => ['label' => 'Chamada final — título', 'type' => 'text', 'section' => 'Chamada à acção'],
                'home.cta_text' => ['label' => 'Chamada final — texto', 'type' => 'textarea', 'max' => 300],
                'home.cta_image' => ['label' => 'Chamada final — imagem de fundo', 'type' => 'media'],

                'home.show_stats' => ['label' => 'Mostrar indicadores', 'type' => 'boolean', 'default' => '1', 'section' => 'Secções visíveis', 'help' => 'Só são mostrados indicadores publicados no módulo "Blocos institucionais".'],
                'home.show_areas' => ['label' => 'Mostrar áreas de actuação', 'type' => 'boolean', 'default' => '1'],
                'home.show_services' => ['label' => 'Mostrar serviços em destaque', 'type' => 'boolean', 'default' => '1'],
                'home.show_projects' => ['label' => 'Mostrar projectos em destaque', 'type' => 'boolean', 'default' => '1'],
                'home.show_differentials' => ['label' => 'Mostrar diferenciais', 'type' => 'boolean', 'default' => '1'],
                'home.show_process' => ['label' => 'Mostrar "Como trabalhamos"', 'type' => 'boolean', 'default' => '1'],
                'home.show_clients' => ['label' => 'Mostrar clientes e parceiros', 'type' => 'boolean', 'default' => '1'],
                'home.show_news' => ['label' => 'Mostrar últimas notícias', 'type' => 'boolean', 'default' => '1', 'help' => 'Mostra as notícias destacadas (ou as 3 mais recentes). Só aparece quando existirem notícias publicadas.'],
                'home.show_contact' => ['label' => 'Mostrar contactos resumidos', 'type' => 'boolean', 'default' => '1'],
            ],
        ],
    ],
];
