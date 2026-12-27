<?php

class PageController
{
    public function privacidade(): void
    {
        $title = 'Privacidade e cookies | H.A Consultoria';
        $metaDescription = 'Como o site da H.A Consultoria trata dados do formulário, cookies essenciais e recursos de terceiros. Sem rastreamento de anúncio.';
        require BASE_PATH . '/app/views/privacidade.php';
    }
}
