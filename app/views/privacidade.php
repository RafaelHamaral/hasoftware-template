<?php
require BASE_PATH . '/app/views/partials/header.php';
?>

<section class="section legal" id="privacidade">
    <div class="container legal__container">
        <h1 class="section__title">Privacidade e cookies</h1>
        <p class="section__subtitle legal__lead">Como este site trata dados de visitantes. Sem rastreamento de anúncio.</p>

        <h2 class="legal__heading">Quem opera o site</h2>
        <p>O site institucional da H.A Consultoria &amp; Desenvolvimento de Software. Dados de contato oficiais estão no painel (e-mail de notificação e WhatsApp, quando cadastrados).</p>

        <h2 class="legal__heading">Formulário de contato</h2>
        <p>Nome, e-mail, empresa, WhatsApp, serviço, orçamento opcional e mensagem são gravados para atendimento na área restrita. Se o envio de e-mail estiver configurado, uma cópia vai ao endereço de notificação, com Reply-To do visitante.</p>

        <h2 class="legal__heading">Cookies e armazenamento local</h2>
        <ul class="legal__list">
            <li>Cookie de sessão, necessário para login, CSRF do formulário e área restrita.</li>
            <li>Aviso de cookies neste navegador (primeiro uso / “Entendi”).</li>
            <li>Rascunho da mensagem de contato em sessionStorage, só neste aparelho.</li>
        </ul>
        <p>Não usamos cookies de anúncio nem de medição de audiência.</p>

        <h2 class="legal__heading">Recursos de terceiros</h2>
        <p>Fontes (Google Fonts) e ícones (Font Awesome via Cloudflare) carregam para o visual da página. Não enviamos a eles o conteúdo do formulário.</p>

        <h2 class="legal__heading">Seus pedidos</h2>
        <p>Para atualizar ou apagar uma mensagem enviada, use o mesmo canal de contato do site. Não vendemos listas de visitantes.</p>

        <p><a href="<?= BASE_URL ?>#contato">Voltar ao contato</a></p>
    </div>
</section>

<?php require BASE_PATH . '/app/views/partials/footer.php'; ?>
