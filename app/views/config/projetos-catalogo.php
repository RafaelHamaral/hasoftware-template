<?php require BASE_PATH . '/app/views/partials/header.php'; ?>
<?php require BASE_PATH . '/app/views/partials/config-flash.php'; ?>

<?php
$edit = $data['edit'] ?? null;
$isEdit = is_array($edit);
$statuses = $data['statuses'] ?? [];
$items = $data['itens'] ?? [];
$formAction = $isEdit
    ? BASE_URL . 'config/atualizar-projeto-catalogo'
    : BASE_URL . 'config/salvar-projeto-catalogo';
?>

<div class="config-container">
    <?php require BASE_PATH . '/app/views/partials/config-voltar.php'; ?>
    <h1>Catálogo de projetos</h1>
    <p class="config-hint">Itens visíveis aparecem em /projetos. O painel de vendas fictício continua na página, mesmo sem cadastro aqui.</p>

    <h2><?= $isEdit ? 'Editar projeto' : 'Novo projeto' ?></h2>
    <form
        class="config-form"
        method="POST"
        action="<?= htmlspecialchars($formAction, ENT_QUOTES, 'UTF-8') ?>"
        enctype="multipart/form-data"
        data-confirm="Confirma salvar este projeto?"
    >
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>">
        <?php endif; ?>

        <label for="catalogoTitulo">Título</label>
        <input class="config-input" id="catalogoTitulo" type="text" name="titulo" required maxlength="180" value="<?= htmlspecialchars((string) ($edit['titulo'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">

        <label for="catalogoDescricao">Descrição</label>
        <textarea class="config-input" id="catalogoDescricao" name="descricao" rows="4" required><?= htmlspecialchars((string) ($edit['descricao'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>

        <label for="catalogoTech">Tecnologias (separadas por vírgula)</label>
        <input class="config-input" id="catalogoTech" type="text" name="tecnologias" maxlength="255" value="<?= htmlspecialchars((string) ($edit['tecnologias'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="PHP, MySQL, JavaScript">

        <label for="catalogoStatus">Status</label>
        <select class="config-input config-select" id="catalogoStatus" name="status" required>
            <?php
            $currentStatus = (string) ($edit['status'] ?? 'publicado');
            foreach ($statuses as $value => $label):
            ?>
                <option value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>"<?= $value === $currentStatus ? ' selected' : '' ?>>
                    <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="catalogoDemo">URL da demonstração (opcional)</label>
        <input class="config-input" id="catalogoDemo" type="text" name="demo_url" maxlength="500" value="<?= htmlspecialchars((string) ($edit['demo_url'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="#demonstracao ou https://…">

        <label for="catalogoOrdem">Ordem</label>
        <input class="config-input" id="catalogoOrdem" type="number" name="ordem" value="<?= (int) ($edit['ordem'] ?? 0) ?>">

        <label>
            <input type="checkbox" name="visivel" value="1"<?= !empty($edit['visivel']) || !$isEdit ? ' checked' : '' ?>>
            Visível no site
        </label>

        <label for="catalogoImagem">Imagem (opcional)</label>
        <input class="config-input" id="catalogoImagem" type="file" name="imagem" accept="image/*">
        <?php if (!empty($edit['imagem'])): ?>
            <img src="<?= BASE_URL ?>uploads/<?= htmlspecialchars((string) $edit['imagem'], ENT_QUOTES, 'UTF-8') ?>" alt="" width="160" height="90" class="config-image">
        <?php endif; ?>

        <button class="config-button" type="submit"><?= $isEdit ? 'Atualizar' : 'Salvar' ?></button>
        <?php if ($isEdit): ?>
            <a class="config-button config-back__link" href="<?= BASE_URL ?>config/projetos-catalogo">Cancelar edição</a>
        <?php endif; ?>
    </form>

    <h2>Cadastrados</h2>
    <div class="config-table-wrap">
        <table class="config-table">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Status</th>
                    <th>Visível</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="4">Nenhum projeto cadastrado. O card de demonstração do painel de vendas continua público.</td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($items as $item): ?>
                    <?php
                    $itemId = (int) ($item['id'] ?? 0);
                    $statusKey = (string) ($item['status'] ?? '');
                    ?>
                    <tr>
                        <td><?= htmlspecialchars((string) ($item['titulo'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) ($statuses[$statusKey] ?? $statusKey), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= !empty($item['visivel']) ? 'Sim' : 'Não' ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>config/projetos-catalogo?id=<?= $itemId ?>">Editar</a>
                            <form method="POST" action="<?= BASE_URL ?>config/excluir-projeto-catalogo" data-confirm="Excluir este projeto do catálogo?" style="display:inline">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="id" value="<?= $itemId ?>">
                                <button class="config-button" type="submit">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require BASE_PATH . '/app/views/partials/footer.php'; ?>
