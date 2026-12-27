<?php
/**
 * Catálogo público de projetos e demonstração do painel de vendas.
 */

class ProjetosController
{
    public function index(): void
    {
        require_once BASE_PATH . '/app/helpers/demo_sales.php';
        require_once BASE_PATH . '/app/models/ProjetoCatalogoModel.php';

        $month = demo_sales_normalize_month(isset($_GET['mes']) ? (string) $_GET['mes'] : null);
        $metrics = demo_sales_metrics(demo_sales_opportunities(), $month);
        $months = demo_sales_months();
        $ctaMessage = demo_sales_cta_message();
        $ctaUrl = BASE_URL . '?interesse=painel#contato';

        $statuses = [
            'demonstracao' => 'Demonstração',
            'em_andamento' => 'Em andamento',
            'publicado' => 'Publicado',
        ];

        $catalog = [];
        try {
            $catalog = (new ProjetoCatalogoModel())->listPublic();
        } catch (Throwable $e) {
            error_log('Catálogo de projetos indisponível: ' . $e->getMessage());
        }

        $builtinDemo = [
            'id' => 0,
            'titulo' => 'Painel de vendas',
            'descricao' => 'Demonstração interativa com dados fictícios de faturamento, ticket médio e conversão. Não representa cliente real.',
            'tecnologias' => 'PHP, MySQL, HTML',
            'status' => 'demonstracao',
            'imagem' => '',
            'demo_url' => '#demonstracao',
        ];

        $items = array_merge([$builtinDemo], $catalog);
        $title = 'Projetos | H.A Consultoria';
        $metaDescription = 'Catálogo de demonstrações e trabalhos cadastrados. O painel de vendas usa dados fictícios e não representa cliente real.';

        require BASE_PATH . '/app/views/projetos.php';
    }
}
