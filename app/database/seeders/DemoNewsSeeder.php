<?php

namespace Database\Seeders;

use App\Enums\PublishStatus;
use App\Models\Media;
use App\Models\NewsPost;
use App\Support\HtmlSanitizer;
use Illuminate\Database\Seeder;

/**
 * Notícias de exemplo para demonstrar a secção Comunicação → Notícias.
 *
 * O conteúdo baseia-se apenas em factos confirmados na Carta de Apresentação e nos
 * documentos jurídicos (projectos, alvarás e serviços). Não indica datas de
 * acontecimentos: a data de publicação é relativa ao dia em que o seeder é executado.
 *
 * Não é executado pelo DatabaseSeeder. Uso:
 *   php artisan db:seed --class=DemoNewsSeeder
 * Para remover: CMS → Notícias → enviar para o Lixo (ou eliminar os slugs abaixo).
 */
class DemoNewsSeeder extends Seeder
{
    public function run(HtmlSanitizer $html): void
    {
        $news = [
            'editreia-lanca-novo-website' => [
                'title' => 'EDITREIA lança o novo website institucional',
                'excerpt' => 'O novo website reúne os serviços, os projectos e os contactos da EDITREIA num só lugar, com pedidos de proposta online.',
                'cover' => 'equipa-editreia-estaleiro.jpg',
                'days_ago' => 1,
                'body' => <<<'HTML'
                    <p>A EDITREIA tem um novo website institucional. O objectivo é simples: tornar mais fácil conhecer a empresa, os serviços que presta e as obras que executa.</p>
                    <h2>O que pode encontrar</h2>
                    <ul>
                        <li><strong>Serviços</strong> — construção civil e obras públicas, projectos de arquitectura e urbanismo, reabilitação, manutenção, gerenciamento e fiscalização de obras.</li>
                        <li><strong>Projectos</strong> — o portfólio de obras e projectos, com fotografias e a descrição dos trabalhos executados.</li>
                        <li><strong>Comunicação</strong> — notícias, galeria de imagens e contactos.</li>
                    </ul>
                    <h2>Pedidos de proposta online</h2>
                    <p>Na página Contactos pode enviar um pedido de orçamento ou de informação. A nossa equipa responde com brevidade.</p>
                    HTML,
            ],
            'editreia-habilitada-com-alvaras-ircop-de-5-classe' => [
                'title' => 'EDITREIA habilitada com três alvarás IRCOP de 5.ª classe',
                'excerpt' => 'A empresa está habilitada para construção civil e obras públicas, fiscalização de obras e projectos de obras, com alvarás válidos até 2028.',
                'cover' => 'equipa-editreia-betonagem.jpg',
                'days_ago' => 8,
                'body' => <<<'HTML'
                    <p>A EDITREIA dispõe de três alvarás de 5.ª classe emitidos pelo Instituto Regulador da Construção e Obras Públicas (IRCOP), que a habilitam a actuar em todas as fases de uma obra.</p>
                    <ul>
                        <li><strong>Construção Civil e Obras Públicas</strong> — alvará n.º 1434/CCOP/IRCOP/SC/2025, para obras até 550 milhões de kwanzas.</li>
                        <li><strong>Fiscalização de Obras</strong> — alvará n.º 511/FO/IRCOP/SC/2025.</li>
                        <li><strong>Projectos de Obras</strong> — alvará n.º 124/PO/IRCOP/SC/2025.</li>
                    </ul>
                    <p>Os três alvarás são válidos até 14 de Outubro de 2028.</p>
                    <h2>Um parceiro para todo o ciclo da obra</h2>
                    <p>Com estas habilitações, a EDITREIA pode acompanhar o cliente desde a elaboração do projecto até à execução e à fiscalização da obra, centralizando os serviços num único parceiro.</p>
                    HTML,
            ],
            'reabilitacao-da-direccao-municipal-da-educacao-de-cacuaco' => [
                'title' => 'Reabilitação da Direcção Municipal da Educação de Cacuaco',
                'excerpt' => 'A EDITREIA executou a reabilitação e requalificação do edifício da Direcção Municipal da Educação de Cacuaco.',
                'cover' => 'projecto-cacuaco-fachada.jpg',
                'days_ago' => 16,
                'body' => <<<'HTML'
                    <p>A EDITREIA concluiu a reabilitação do edifício da Direcção Municipal da Educação de Cacuaco, na Vila de Cacuaco, em Luanda.</p>
                    <h2>Trabalhos executados</h2>
                    <ul>
                        <li>Requalificação das instalações sanitárias;</li>
                        <li>Requalificação da sala de reuniões, com equipamentos modernos de som e imagem;</li>
                        <li>Reparação de fissuras e infiltrações nas paredes;</li>
                        <li>Pintura geral do interior e do exterior, alinhada com a identidade visual da instituição.</li>
                    </ul>
                    <p>As fotografias da obra podem ser vistas na secção Projectos e na Galeria.</p>
                    HTML,
            ],
            'projecto-arquitectonico-da-escola-8021-palanca' => [
                'title' => 'EDITREIA elabora o projecto arquitectónico da Escola N.º 8021 Palanca',
                'excerpt' => 'O projecto da Escola do I e II Ciclo N.º 8021, no Distrito Urbano do Palanca, inclui memória descritiva, critérios de concepção e condições técnicas.',
                'cover' => 'projecto-escola-palanca-render-2.jpg',
                'days_ago' => 27,
                'body' => <<<'HTML'
                    <p>A EDITREIA é responsável pela elaboração do projecto arquitectónico da Escola do I e II Ciclo N.º 8021, no Distrito Urbano do Palanca, em Luanda.</p>
                    <h2>O que inclui o projecto</h2>
                    <ul>
                        <li>Memória descritiva e justificativa;</li>
                        <li>Critérios gerais de concepção do edifício;</li>
                        <li>Elementos de base;</li>
                        <li>Condições técnicas gerais.</li>
                    </ul>
                    <p>As imagens apresentadas são renderizações do projecto.</p>
                    HTML,
            ],
        ];

        foreach ($news as $slug => $item) {
            if (NewsPost::withTrashed()->where('slug', $slug)->exists()) {
                continue;
            }

            $coverId = Media::where('original_name', $item['cover'])->value('id');

            NewsPost::create([
                'slug' => $slug,
                'title' => $item['title'],
                'excerpt' => $item['excerpt'],
                'body' => $html->clean($item['body']),
                'cover_id' => $coverId,
                'status' => PublishStatus::Published,
                'published_at' => now()->subDays($item['days_ago'])->setTime(10, 0),
                'robots_index' => true,
            ]);
        }
    }
}
