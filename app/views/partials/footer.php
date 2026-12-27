<?php
$base = defined('BASE_URL') ? BASE_URL : '';
?>
    </main>

    <footer class="footer">
        <div class="container footer__grid">
            <div class="footer__brand">
                <img
                    class="footer__brand-mark"
                    src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>assets/images/brand/logo-ha-icon.png"
                    alt=""
                    width="118"
                    height="42"
                    decoding="async"
                >
                <p class="footer__brand-text">Consultoria e desenvolvimento de software sob medida.</p>
            </div>
            <nav class="footer__nav" aria-label="Rodapé">
                <span class="footer__nav-label">Navegação</span>
                <div class="footer__links">
                    <a href="<?= $base ? $base . '#inicio' : 'index.php#inicio' ?>">Início</a>
                    <a href="<?= $base ? $base . '#sobre' : 'index.php#sobre' ?>">Sobre</a>
                    <a href="<?= $base ? $base . '#servicos' : 'index.php#servicos' ?>">Serviços</a>
                    <a href="<?= $base ? $base . '#metodologia' : 'index.php#metodologia' ?>">Metodologia</a>
                    <a href="<?= $base ?>projetos">Projetos</a>
                    <a href="<?= $base ? $base . '#faq' : 'index.php#faq' ?>">FAQ</a>
                    <a href="<?= $base ? $base . '#contato' : 'index.php#contato' ?>">Contato</a>
                </div>
            </nav>
            <div class="footer__meta">
                <span class="footer__meta-label">Legal</span>
                <div class="footer__links">
                    <a href="<?= $base ?>privacidade">Privacidade</a>
                    <a href="#cookie-banner" id="cookiePreferencesLink">Preferências de cookies</a>
                </div>
                <?php if (!empty($siteSocialLinks) && is_array($siteSocialLinks)): ?>
                <div class="footer__social">
                    <?php foreach ($siteSocialLinks as $social): ?>
                        <a
                            href="<?= htmlspecialchars((string) ($social['url'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                        ><?= htmlspecialchars((string) ($social['label'] ?? ''), ENT_QUOTES, 'UTF-8') ?></a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <p class="footer__copy">&copy; <span id="currentYear"></span> H.A Consultoria. Todos os direitos reservados.</p>
            </div>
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
                    Detalhes em <a href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>privacidade">Privacidade e cookies</a>.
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
