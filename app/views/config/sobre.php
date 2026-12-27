<?php require BASE_PATH . '/app/views/partials/header.php'; ?>
<?php require BASE_PATH . '/app/views/partials/config-flash.php'; ?>

<div class="config-container">
    <?php require BASE_PATH . '/app/views/partials/config-voltar.php'; ?>
    <h1>Sobre nós</h1>

    <form class="config-form" method="POST" action="<?= BASE_URL ?>config/salvar-sobre-nos" data-confirm="Confirma salvar dados?">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8') ?>">

        <label>Título</label>
        <input
            class="config-input"
            type="text"
            name="titulo"
            value="<?= htmlspecialchars($data['sobre']['titulo'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            required
        >

    <label>Subtítulo</label>
    <input
        class="config-input"
        type="text"
        name="subtitulo"
        value="<?= htmlspecialchars($data['sobre']['subtitulo'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        required
    >

    <label>Descrição</label>
    <p class="config-hint">Prefira um ou dois parágrafos curtos: na home, experiência, especialidades e diferenciais já aparecem ao lado. Aceita HTML seguro: listas (<code>&lt;ul&gt;</code>, <code>&lt;ol&gt;</code>, <code>&lt;li&gt;</code>), parágrafos, <code>&lt;strong&gt;</code>, <code>&lt;em&gt;</code>, links, <code>&lt;h3&gt;</code> e <code>&lt;blockquote&gt;</code>. Scripts e atributos perigosos são removidos ao salvar.</p>
    <textarea
        class="config-input config-input--html"
        name="descricao"
        rows="12"
        required
    ><?= htmlspecialchars($data['sobre']['descricao'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

    <button class="config-button" type="submit">
        <?= !empty($data['sobre']['id']) ? 'Atualizar' : 'Salvar' ?>
    </button>

</form>

</div>

<?php require BASE_PATH . '/app/views/partials/footer.php'; ?>
