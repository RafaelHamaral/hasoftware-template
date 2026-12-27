<?php
$base = defined('BASE_URL') ? BASE_URL : '';
?>
    </main>

    <footer class="footer">
        <div class="container footer__container">
            <div class="footer__links">
                <a href="<?= $base ? $base . '#inicio' : 'index.php#inicio' ?>">Início</a>
                <a href="<?= $base ? $base . '#sobre' : 'index.php#sobre' ?>">Sobre</a>
                <a href="<?= $base ? $base . '#servicos' : 'index.php#servicos' ?>">Serviços</a>
                <a href="<?= $base ? $base . '#metodologia' : 'index.php#metodologia' ?>">Metodologia</a>
                <a href="<?= $base ?>projetos">Projetos</a>
                <a href="<?= $base ? $base . '#contato' : 'index.php#contato' ?>">Contato</a>
                <a href="#cookie-banner" id="cookiePreferencesLink">Preferências de cookies</a>
            </div>
            <div class="footer__social">
                <a href="#" aria-label="Instagram">Instagram</a>
                <a href="#" aria-label="LinkedIn">LinkedIn</a>
                <a href="#" aria-label="Facebook">Facebook</a>
            </div>
            <p class="footer__copy">&copy; <span id="currentYear"></span> Rafael H. Amaral. Todos os direitos reservados.</p>
        </div>
    </footer>

    <div
        class="cookie-banner"
        id="cookie-banner"
        hidden
        role="region"
        aria-labelledby="cookieBannerTitle"
        aria-describedby="cookieBannerText"
        tabindex="-1"
    >
        <div class="cookie-banner__inner">
            <div class="cookie-banner__copy">
                <p class="cookie-banner__title" id="cookieBannerTitle">Cookies neste site</p>
                <p class="cookie-banner__text" id="cookieBannerText">
                    Usamos um cookie de sessão, necessário para o login, a proteção do formulário de contato e a área restrita.
                    Também guardamos, só neste navegador, um rascunho da mensagem de contato.
                    Fontes e ícones vêm da Google Fonts e da Font Awesome (Cloudflare) para o visual da página.
                    Não usamos cookies de anúncio nem de medição.
                </p>
            </div>
            <div class="cookie-banner__actions">
                <button type="button" class="cookie-banner__btn" id="cookieBannerAck">Entendi</button>
            </div>
        </div>
    </div>

    <script src="<?= $base ?>js/script.js"></script>
</body>
</html>
