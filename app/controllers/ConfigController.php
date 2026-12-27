<?php

require_once BASE_PATH . '/app/models/ConfigModel.php';

class ConfigController
{
    private function checkAuth()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . 'login');
            exit;
        }
    }

    private function sessionType(): string
    {
        $type = (string) ($_SESSION['user_type'] ?? '');
        return in_array($type, ['admin', 'editor', 'viewer'], true) ? $type : 'viewer';
    }

    private function isAdmin()
    {
        return $this->sessionType() === 'admin';
    }

    private function canEditContato(): bool
    {
        return in_array($this->sessionType(), ['admin', 'editor'], true);
    }

    private function requireAdmin()
    {
        $this->checkAuth();

        if (!$this->isAdmin()) {
            header('Location: ' . BASE_URL . 'area-restrita');
            exit;
        }
    }

    private function requireContatoEditor()
    {
        $this->checkAuth();

        if (!$this->canEditContato()) {
            header('Location: ' . BASE_URL . 'area-restrita');
            exit;
        }
    }

    private function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    private function consumeFlash(): array
    {
        $saveError = $_SESSION['config_flash_error'] ?? '';
        $saveSuccess = $_SESSION['config_flash_success'] ?? '';
        unset($_SESSION['config_flash_error'], $_SESSION['config_flash_success']);

        return [$saveError, $saveSuccess];
    }

    private function requirePostCsrf(string $redirectPath): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . $redirectPath);
            exit;
        }

        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            $_SESSION['config_flash_error'] = 'Sessão expirada. Tente novamente.';
            header('Location: ' . BASE_URL . $redirectPath);
            exit;
        }
    }

    public function mensagens()
    {
        $this->checkAuth();

        require_once BASE_PATH . '/app/models/MensagemModel.php';
        $model = new MensagemModel();
        [$saveError, $saveSuccess] = $this->consumeFlash();

        $status = trim((string) ($_GET['status'] ?? ''));
        if ($status !== '' && !$model->isAllowedStatus($status)) {
            $status = '';
        }
        $pendingReturns = isset($_GET['retornos']) && (string) $_GET['retornos'] === '1';

        $data = [
            'mensagens' => $model->listFiltered($status, $pendingReturns),
            'statusLabels' => $model->statusLabels(),
            'servicoLabels' => $model->servicoLabels(),
            'filtroStatus' => $status,
            'filtroRetornos' => $pendingReturns,
            'canEdit' => $this->canEditContato(),
            'userName' => $_SESSION['user_name'],
        ];

        $isRestricted = true;
        require BASE_PATH . '/app/views/config/mensagens.php';
    }

    public function mensagemDetalhe()
    {
        $this->checkAuth();

        require_once BASE_PATH . '/app/models/MensagemModel.php';
        $model = new MensagemModel();
        $id = (int) ($_GET['id'] ?? 0);
        $item = $model->getById($id);

        if ($item === null) {
            $_SESSION['config_flash_error'] = 'Solicitação não encontrada.';
            header('Location: ' . BASE_URL . 'config/mensagens');
            exit;
        }

        $csrfToken = $this->csrfToken();
        [$saveError, $saveSuccess] = $this->consumeFlash();

        $data = [
            'item' => $item,
            'historico' => $model->listHistory($id),
            'statusLabels' => $model->statusLabels(),
            'servicoLabels' => $model->servicoLabels(),
            'orcamentoLabels' => $model->orcamentoLabels(),
            'canEdit' => $this->canEditContato(),
            'userName' => $_SESSION['user_name'],
        ];

        $isRestricted = true;
        require BASE_PATH . '/app/views/config/mensagem-detalhe.php';
    }

    public function salvarMensagemAtendimento()
    {
        $this->requireContatoEditor();

        $id = (int) ($_POST['id'] ?? 0);
        $redirect = $id > 0 ? 'config/mensagem?id=' . $id : 'config/mensagens';
        $this->requirePostCsrf($redirect);

        require_once BASE_PATH . '/app/models/MensagemModel.php';
        $model = new MensagemModel();
        $result = $model->updateAtendimento($id, [
            'status' => (string) ($_POST['status'] ?? ''),
            'anotacao_interna' => (string) ($_POST['anotacao_interna'] ?? ''),
            'proximo_contato' => (string) ($_POST['proximo_contato'] ?? ''),
        ], (int) ($_SESSION['user_id'] ?? 0) ?: null);

        if (empty($result['ok'])) {
            $_SESSION['config_flash_error'] = $result['error'] ?? 'Não foi possível salvar o atendimento.';
            header('Location: ' . BASE_URL . $redirect);
            exit;
        }

        $_SESSION['config_flash_success'] = 'Atendimento atualizado.';
        header('Location: ' . BASE_URL . $redirect);
        exit;
    }

    public function emailTemplate()
    {
        header('Location: ' . BASE_URL . 'config/mensagens');
        exit;
    }

    public function contato()
    {
        $this->requireContatoEditor();

        $model = new ConfigModel();
        $csrfToken = $this->csrfToken();
        [$saveError, $saveSuccess] = $this->consumeFlash();

        $data = [
            'contato' => $model->getContato(),
            'userName' => $_SESSION['user_name']
        ];

        $isRestricted = true;
        require BASE_PATH . '/app/views/config/contato.php';
    }

    public function salvarContato()
    {
        $this->requireContatoEditor();
        $this->requirePostCsrf('config/contato');

        require_once BASE_PATH . '/app/helpers/site_social.php';

        $payload = [
            'titulo'    => trim((string) ($_POST['titulo'] ?? '')),
            'descricao' => trim((string) ($_POST['descricao'] ?? '')),
            'email'     => trim((string) ($_POST['email'] ?? '')),
            'telefone'  => trim((string) ($_POST['tel1'] ?? '')),
            'whatsapp'  => trim((string) ($_POST['tel2'] ?? '')),
            'instagram' => trim((string) ($_POST['instagram'] ?? '')),
            'linkedin'  => trim((string) ($_POST['linkedin'] ?? '')),
            'facebook'  => trim((string) ($_POST['facebook'] ?? '')),
        ];

        if ($payload['titulo'] === '' || $payload['descricao'] === '' || $payload['email'] === '') {
            $_SESSION['config_flash_error'] = 'Preencha título, descrição e e-mail.';
            header('Location: ' . BASE_URL . 'config/contato');
            exit;
        }

        if (!filter_var($payload['email'], FILTER_VALIDATE_EMAIL)) {
            $_SESSION['config_flash_error'] = 'Informe um e-mail válido.';
            header('Location: ' . BASE_URL . 'config/contato');
            exit;
        }

        foreach (['instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'facebook' => 'Facebook'] as $field => $label) {
            $raw = $payload[$field];
            if ($raw === '') {
                continue;
            }
            $clean = site_social_sanitize_url($raw);
            if ($clean === '') {
                $_SESSION['config_flash_error'] = 'O ' . $label . ' deve ser um endereço https:// ou ficar em branco.';
                header('Location: ' . BASE_URL . 'config/contato');
                exit;
            }
            $payload[$field] = $clean;
        }

        $model = new ConfigModel();
        $saved = $model->saveContato($payload);

        if (!$saved) {
            $_SESSION['config_flash_error'] = 'Não foi possível salvar os dados de contato.';
            header('Location: ' . BASE_URL . 'config/contato');
            exit;
        }

        $_SESSION['config_flash_success'] = 'Dados de contato salvos com sucesso.';
        header('Location: ' . BASE_URL . 'config/contato');
        exit;
    }

    public function usuarios()
    {
        $this->requireAdmin();

        $model = new ConfigModel();
        $csrfToken = $this->csrfToken();
        [$saveError, $saveSuccess] = $this->consumeFlash();

        $data = [
            'usuarios' => $model->getUsuarios(),
            'userName' => $_SESSION['user_name'],
            'currentUserId' => (int) ($_SESSION['user_id'] ?? 0),
        ];

        $isRestricted = true;
        require BASE_PATH . '/app/views/config/usuarios.php';
    }

    public function salvarUsuarioTipo()
    {
        $this->requireAdmin();
        $this->requirePostCsrf('config/usuarios');

        $userId = (int) ($_POST['user_id'] ?? 0);
        $type = (string) ($_POST['type'] ?? '');
        $currentId = (int) ($_SESSION['user_id'] ?? 0);

        if ($userId <= 0 || !in_array($type, (new ConfigModel())->allowedUserTypes(), true)) {
            $_SESSION['config_flash_error'] = 'Selecione um tipo válido (admin, editor ou viewer).';
            header('Location: ' . BASE_URL . 'config/usuarios');
            exit;
        }

        if ($userId === $currentId) {
            $_SESSION['config_flash_error'] = 'Você não pode alterar o próprio tipo de acesso.';
            header('Location: ' . BASE_URL . 'config/usuarios');
            exit;
        }

        $model = new ConfigModel();
        $saved = $model->updateUserType($userId, $type);

        if (!$saved) {
            $_SESSION['config_flash_error'] = 'Não foi possível atualizar o tipo do usuário.';
            header('Location: ' . BASE_URL . 'config/usuarios');
            exit;
        }

        $_SESSION['config_flash_success'] = 'Tipo de usuário atualizado com sucesso.';
        header('Location: ' . BASE_URL . 'config/usuarios');
        exit;
    }

    public function criarUsuario()
    {
        $this->requireAdmin();
        $this->requirePostCsrf('config/usuarios');

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $type = (string) ($_POST['type'] ?? '');
        $model = new ConfigModel();

        if ($name === '' || $email === '' || $password === '') {
            $_SESSION['config_flash_error'] = 'Preencha nome, e-mail e senha.';
            header('Location: ' . BASE_URL . 'config/usuarios');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['config_flash_error'] = 'Informe um e-mail válido.';
            header('Location: ' . BASE_URL . 'config/usuarios');
            exit;
        }

        if (strlen($password) < 8) {
            $_SESSION['config_flash_error'] = 'A senha deve ter no mínimo 8 caracteres.';
            header('Location: ' . BASE_URL . 'config/usuarios');
            exit;
        }

        if (!in_array($type, $model->allowedUserTypes(), true)) {
            $_SESSION['config_flash_error'] = 'Selecione um tipo válido (admin, editor ou viewer).';
            header('Location: ' . BASE_URL . 'config/usuarios');
            exit;
        }

        if ($model->emailExists($email)) {
            $_SESSION['config_flash_error'] = 'Já existe um usuário com este e-mail.';
            header('Location: ' . BASE_URL . 'config/usuarios');
            exit;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $created = $model->createUser($name, $email, $hash, $type);

        if (!$created) {
            $_SESSION['config_flash_error'] = 'Não foi possível criar o usuário.';
            header('Location: ' . BASE_URL . 'config/usuarios');
            exit;
        }

        $_SESSION['config_flash_success'] = 'Usuário criado com sucesso.';
        header('Location: ' . BASE_URL . 'config/usuarios');
        exit;
    }

    public function excluirUsuario()
    {
        $this->requireAdmin();
        $this->requirePostCsrf('config/usuarios');

        $userId = (int) ($_POST['user_id'] ?? 0);
        $currentId = (int) ($_SESSION['user_id'] ?? 0);
        $model = new ConfigModel();

        if ($userId <= 0) {
            $_SESSION['config_flash_error'] = 'Usuário inválido.';
            header('Location: ' . BASE_URL . 'config/usuarios');
            exit;
        }

        if ($userId === $currentId) {
            $_SESSION['config_flash_error'] = 'Você não pode excluir o próprio usuário.';
            header('Location: ' . BASE_URL . 'config/usuarios');
            exit;
        }

        $user = $model->getUserById($userId);
        if ($user === null) {
            $_SESSION['config_flash_error'] = 'Usuário não encontrado.';
            header('Location: ' . BASE_URL . 'config/usuarios');
            exit;
        }

        if (($user['type'] ?? '') === 'admin' && $model->countAdmins() <= 1) {
            $_SESSION['config_flash_error'] = 'Não é possível excluir o último administrador.';
            header('Location: ' . BASE_URL . 'config/usuarios');
            exit;
        }

        if (!$model->deleteUser($userId)) {
            $_SESSION['config_flash_error'] = 'Não foi possível excluir o usuário.';
            header('Location: ' . BASE_URL . 'config/usuarios');
            exit;
        }

        $_SESSION['config_flash_success'] = 'Usuário excluído com sucesso.';
        header('Location: ' . BASE_URL . 'config/usuarios');
        exit;
    }

    public function propostas()
    {
        $this->requireContatoEditor();

        require_once BASE_PATH . '/app/models/PropostaModel.php';
        $model = new PropostaModel();
        $csrfToken = $this->csrfToken();
        [$saveError, $saveSuccess] = $this->consumeFlash();

        $estagios = $model->allowedStages();
        $porEstagio = [];
        $contagemStatus = [];
        foreach (array_keys($estagios) as $chave) {
            $porEstagio[$chave] = [];
            $contagemStatus[$chave] = 0;
        }

        $faturado = 0.0;
        $horasTrabalhadas = 0.0;

        foreach ($model->listAll() as $item) {
            $chave = (string) ($item['estagio'] ?? 'aguardando_confirmacao');
            if ($chave === 'excluido') {
                continue;
            }
            if (!isset($porEstagio[$chave])) {
                $chave = 'aguardando_confirmacao';
            }
            $porEstagio[$chave][] = $item;
            $contagemStatus[$chave]++;

            if ($chave === 'fechado') {
                $faturado += (float) ($item['valor_proposta'] ?? 0);
                $horasTrabalhadas += (float) ($item['quantidade_horas'] ?? 0);
            }
        }

        $ids = [];
        foreach ($porEstagio as $itens) {
            foreach ($itens as $item) {
                $ids[] = (int) ($item['id'] ?? 0);
            }
        }
        $linksPorProposta = [];
        foreach ($ids as $propostaId) {
            if ($propostaId > 0) {
                $linksPorProposta[$propostaId] = $model->listShareLinks($propostaId);
            }
        }

        $config = new ConfigModel();
        $shareUrl = (string) ($_SESSION['proposta_share_url'] ?? '');
        unset($_SESSION['proposta_share_url']);
        $data = [
            'propostasPorEstagio' => $porEstagio,
            'estagios' => $estagios,
            'contagemStatus' => $contagemStatus,
            'faturado' => $faturado,
            'horasTrabalhadas' => $horasTrabalhadas,
            'userName' => $_SESSION['user_name'],
            'marca' => $this->propostaMarca($config),
            'ajustesPorProposta' => $model->listAdjustmentsByProposals($ids),
            'linksPorProposta' => $linksPorProposta,
            'shareUrl' => $shareUrl,
        ];

        $isRestricted = true;
        require BASE_PATH . '/app/views/config/propostas.php';
    }

    public function salvarProposta()
    {
        $this->requireContatoEditor();
        $this->requirePostCsrf('config/propostas');

        require_once BASE_PATH . '/app/models/PropostaModel.php';
        $model = new PropostaModel();
        $payload = $this->propostaPayload($model);

        if ($payload === null) {
            header('Location: ' . BASE_URL . 'config/propostas');
            exit;
        }

        if (!$model->create($payload)) {
            $_SESSION['config_flash_error'] = 'Não foi possível salvar a proposta.';
            header('Location: ' . BASE_URL . 'config/propostas');
            exit;
        }

        $_SESSION['config_flash_success'] = 'Proposta registrada com sucesso.';
        header('Location: ' . BASE_URL . 'config/propostas');
        exit;
    }

    public function gerarLinkProposta()
    {
        $this->requireContatoEditor();
        $this->requirePostCsrf('config/propostas');

        require_once BASE_PATH . '/app/models/PropostaModel.php';
        $model = new PropostaModel();
        $id = (int) ($_POST['id'] ?? 0);
        $days = (int) ($_POST['validade_dias'] ?? 7);
        $created = $model->createShareLink($id, $days);

        if ($created === null) {
            $_SESSION['config_flash_error'] = 'Não foi possível gerar o link. Confira a proposta e a validade (1, 7 ou 30 dias).';
            header('Location: ' . BASE_URL . 'config/propostas');
            exit;
        }

        $_SESSION['proposta_share_url'] = BASE_URL . 'proposta?t=' . $created['token'];
        $_SESSION['config_flash_success'] = 'Link privado gerado. Copie agora; o token não é gravado em texto e não será mostrado de novo.';
        header('Location: ' . BASE_URL . 'config/propostas');
        exit;
    }

    public function revogarLinkProposta()
    {
        $this->requireContatoEditor();
        $this->requirePostCsrf('config/propostas');

        require_once BASE_PATH . '/app/models/PropostaModel.php';
        $model = new PropostaModel();
        $propostaId = (int) ($_POST['id'] ?? 0);
        $linkId = (int) ($_POST['link_id'] ?? 0);

        if (!$model->revokeShareLink($linkId, $propostaId)) {
            $_SESSION['config_flash_error'] = 'Não foi possível revogar o link.';
            header('Location: ' . BASE_URL . 'config/propostas');
            exit;
        }

        $_SESSION['config_flash_success'] = 'Link revogado. O cliente não consegue mais abrir essa URL.';
        header('Location: ' . BASE_URL . 'config/propostas');
        exit;
    }

    public function atualizarProposta()
    {
        $this->requireContatoEditor();
        $this->requirePostCsrf('config/propostas');

        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['config_flash_error'] = 'Proposta inválida.';
            header('Location: ' . BASE_URL . 'config/propostas');
            exit;
        }

        require_once BASE_PATH . '/app/models/PropostaModel.php';
        $model = new PropostaModel();
        $payload = $this->propostaPayload($model);

        if ($payload === null) {
            header('Location: ' . BASE_URL . 'config/propostas');
            exit;
        }

        if (!$model->update($id, $payload)) {
            $_SESSION['config_flash_error'] = 'Não foi possível atualizar a proposta.';
            header('Location: ' . BASE_URL . 'config/propostas');
            exit;
        }

        $_SESSION['config_flash_success'] = 'Proposta atualizada com sucesso.';
        header('Location: ' . BASE_URL . 'config/propostas');
        exit;
    }

    public function excluirProposta()
    {
        $this->requireContatoEditor();
        $this->requirePostCsrf('config/propostas');

        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['config_flash_error'] = 'Proposta inválida.';
            header('Location: ' . BASE_URL . 'config/propostas');
            exit;
        }

        require_once BASE_PATH . '/app/models/PropostaModel.php';
        $model = new PropostaModel();

        if (!$model->softDelete($id)) {
            $_SESSION['config_flash_error'] = 'Não foi possível excluir a proposta.';
            header('Location: ' . BASE_URL . 'config/propostas');
            exit;
        }

        $_SESSION['config_flash_success'] = 'Proposta excluída do acompanhamento.';
        header('Location: ' . BASE_URL . 'config/propostas');
        exit;
    }

    public function salvarResumoPropostaPdf()
    {
        $this->requireContatoEditor();
        $this->requirePostCsrf('config/propostas');

        $id = (int) ($_POST['id'] ?? 0);
        $resumo = trim((string) ($_POST['resumo'] ?? ''));

        if ($id <= 0) {
            $_SESSION['config_flash_error'] = 'Salve a proposta no acompanhamento antes de gravar o resumo do PDF.';
            header('Location: ' . BASE_URL . 'config/propostas');
            exit;
        }

        if ($resumo === '') {
            $_SESSION['config_flash_error'] = 'Preencha o resumo do projeto para salvar.';
            header('Location: ' . BASE_URL . 'config/propostas?pdf=' . $id);
            exit;
        }

        require_once BASE_PATH . '/app/models/PropostaModel.php';
        $model = new PropostaModel();

        if (!$model->updateResumo($id, $resumo)) {
            $_SESSION['config_flash_error'] = 'Não foi possível salvar o resumo da proposta.';
            header('Location: ' . BASE_URL . 'config/propostas?pdf=' . $id);
            exit;
        }

        $_SESSION['config_flash_success'] = 'Resumo da proposta salvo. Você já pode baixar o PDF atualizado.';
        header('Location: ' . BASE_URL . 'config/propostas?pdf=' . $id);
        exit;
    }

    public function gerarPropostaPdf()
    {
        $this->requireContatoEditor();
        $this->requirePostCsrf('config/propostas');

        $nome = trim((string) ($_POST['nome_cliente'] ?? ''));
        $titulo = trim((string) ($_POST['titulo_projeto'] ?? ''));
        // $status = trim((string) ($_POST['status'] ?? ''));
        $valor = trim((string) ($_POST['valor_proposta'] ?? ''));
        $horas = trim((string) ($_POST['quantidade_horas'] ?? ''));
        $inicio = trim((string) ($_POST['prazo_inicio'] ?? ''));
        $final = trim((string) ($_POST['prazo_final'] ?? ''));
        $resumo = trim((string) ($_POST['resumo'] ?? ''));

        if ($nome === '' || $titulo === '' || $resumo === '') {
            $_SESSION['config_flash_error'] = 'Preencha cliente, título e resumo para gerar o PDF.';
            header('Location: ' . BASE_URL . 'config/propostas');
            exit;
        }

        $valorLabel = $valor === '' ? '—' : (str_contains(mb_strtolower($valor), 'r$') ? $valor : 'R$ ' . $valor);
        $marca = $this->propostaMarca(new ConfigModel());

        $pdf = new SimplePdf();
        $pdf->composeProposal([
            'logo' => $marca['logoPath'],
            'data' => date('d/m/Y'),
            'cliente' => $nome,
            'projeto' => $titulo,
            // 'status' => $status === '' ? '—' : $status,
            'valor' => $valorLabel,
            'horas' => $horas === '' ? '—' : $horas,
            'inicio' => $inicio === '' ? '—' : $inicio,
            'final' => $final === '' ? '—' : $final,
            'resumo' => $resumo,
            'contato' => $marca['contatoLinha'],
        ]);

        $slug = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', $nome), '-'));
        $pdf->output('proposta-' . ($slug !== '' ? $slug : 'cliente') . '.pdf');
        exit;
    }

    /**
     * @return array{logoUrl:string,logoPath:string,contatoLinha:string,subtitulo:string}
     */
    private function propostaMarca(ConfigModel $model): array
    {
        $inicio = $model->getDadosInicio();
        $contato = $model->getContato();
        $logoPath = BASE_PATH . '/public/assets/images/brand/logo-ha.png';

        $parts = [];
        $email = trim((string) ($contato['email'] ?? ''));
        $telefone = trim((string) ($contato['telefone'] ?? ''));
        $whatsapp = trim((string) ($contato['whatsapp'] ?? ''));
        if ($email !== '') {
            $parts[] = $email;
        }
        if ($telefone !== '') {
            $parts[] = 'Tel. ' . $telefone;
        }
        if ($whatsapp !== '') {
            $parts[] = 'WhatsApp ' . $whatsapp;
        }

        return [
            'logoUrl' => BASE_URL . 'assets/images/brand/logo-ha.png',
            'logoPath' => is_file($logoPath) ? $logoPath : '',
            'contatoLinha' => $parts !== [] ? implode('  |  ', $parts) : 'H. A Consultoria & Desenvolvimento',
            'subtitulo' => trim((string) ($inicio['subtitulo'] ?? '')) ?: 'Soluções em tecnologia para o seu negócio',
        ];
    }

    private function propostaPayload(PropostaModel $model): ?array
    {
        $nome = trim((string) ($_POST['nome_cliente'] ?? ''));
        $tituloProjeto = trim((string) ($_POST['titulo_projeto'] ?? ''));
        $estagio = (string) ($_POST['estagio'] ?? '');
        $resumo = trim((string) ($_POST['resumo'] ?? ''));
        $valorRaw = $this->parseDecimal((string) ($_POST['valor_proposta'] ?? ''));
        $horasRaw = $this->parseDecimal((string) ($_POST['quantidade_horas'] ?? ''));
        $prazoInicio = $this->parseDate((string) ($_POST['prazo_inicio'] ?? ''));
        $prazoFinal = $this->parseDate((string) ($_POST['prazo_final'] ?? ''));

        if ($nome === '' || $tituloProjeto === '' || $resumo === '') {
            $_SESSION['config_flash_error'] = 'Preencha o nome do cliente, o título e o resumo do projeto.';
            return null;
        }

        if (!isset($model->allowedStages()[$estagio])) {
            $_SESSION['config_flash_error'] = 'Selecione um estágio válido.';
            return null;
        }

        if ($valorRaw === null || $valorRaw < 0) {
            $_SESSION['config_flash_error'] = 'Informe um valor de proposta válido.';
            return null;
        }

        if ($horasRaw === null || $horasRaw < 0) {
            $_SESSION['config_flash_error'] = 'Informe a quantidade de horas.';
            return null;
        }

        if ($prazoInicio === null || $prazoFinal === null) {
            $_SESSION['config_flash_error'] = 'Informe o prazo de início e o prazo final.';
            return null;
        }

        if ($prazoFinal < $prazoInicio) {
            $_SESSION['config_flash_error'] = 'O prazo final não pode ser anterior ao início.';
            return null;
        }

        return [
            'nome_cliente'     => $nome,
            'titulo_projeto'   => $tituloProjeto,
            'estagio'          => $estagio,
            'valor_proposta'   => number_format($valorRaw, 2, '.', ''),
            'quantidade_horas' => number_format($horasRaw, 2, '.', ''),
            'resumo'           => $resumo,
            'prazo_inicio'     => $prazoInicio,
            'prazo_final'      => $prazoFinal,
        ];
    }

    private function parseDate(string $raw): ?string
    {
        $raw = trim($raw);
        if ($raw === '') {
            return null;
        }
        $date = DateTime::createFromFormat('Y-m-d', $raw);
        if ($date === false) {
            return null;
        }

        return $date->format('Y-m-d');
    }

    private function parseDecimal(string $raw): ?float
    {
        $raw = trim($raw);
        if ($raw === '') {
            return null;
        }
        if (str_contains($raw, ',')) {
            $raw = str_replace('.', '', $raw);
            $raw = str_replace(',', '.', $raw);
        }
        if (!is_numeric($raw)) {
            return null;
        }

        return (float) $raw;
    }

    public function sobre()
    {
        $this->requireContatoEditor();
        $model = new ConfigModel();
        $csrfToken = $this->csrfToken();
        [$saveError, $saveSuccess] = $this->consumeFlash();
        $data = [
            'sobre' => $model->getSobreNos(),
        ];

        $isRestricted = true;
        require BASE_PATH . '/app/views/config/sobre.php';
    }

    public function salvarSobreNos()
    {
        $this->requireContatoEditor();
        $this->requirePostCsrf('config/sobre');

        require_once BASE_PATH . '/app/helpers/safe_html.php';

        $payload = [
            'titulo'    => trim((string) ($_POST['titulo'] ?? '')),
            'subtitulo' => trim((string) ($_POST['subtitulo'] ?? '')),
            'descricao' => html_sanitize_fragment((string) ($_POST['descricao'] ?? '')),
        ];

        if ($payload['titulo'] === '' || $payload['subtitulo'] === '' || trim(strip_tags($payload['descricao'])) === '') {
            $_SESSION['config_flash_error'] = 'Preencha título, subtítulo e descrição.';
            header('Location: ' . BASE_URL . 'config/sobre');
            exit;
        }

        $model = new ConfigModel();
        $saved = $model->saveSobreNos($payload);

        if (!$saved) {
            $_SESSION['config_flash_error'] = 'Não foi possível salvar os dados de sobre nós.';
            header('Location: ' . BASE_URL . 'config/sobre');
            exit;
        }

        $_SESSION['config_flash_success'] = 'Dados de sobre nós salvos com sucesso.';
        header('Location: ' . BASE_URL . 'config/sobre');
        exit;
    }

    public function projetosCatalogo(): void
    {
        $this->requireContatoEditor();
        require_once BASE_PATH . '/app/models/ProjetoCatalogoModel.php';

        $csrfToken = $this->csrfToken();
        [$saveError, $saveSuccess] = $this->consumeFlash();
        $model = new ProjetoCatalogoModel();
        $edit = null;
        $itens = [];
        $statuses = $model->allowedStatuses();

        try {
            $editId = (int) ($_GET['id'] ?? 0);
            $edit = $editId > 0 ? $model->findById($editId) : null;
            $itens = $model->listAll();
        } catch (Throwable $e) {
            error_log('Catálogo de projetos: ' . $e->getMessage());
            if ($saveError === '') {
                $saveError = 'Aplique a migration do catálogo (php bin/migrate.php migrate).';
            }
        }

        $data = [
            'itens' => $itens,
            'edit' => $edit,
            'statuses' => $statuses,
        ];
        $isRestricted = true;
        require BASE_PATH . '/app/views/config/projetos-catalogo.php';
    }

    public function salvarProjetoCatalogo(): void
    {
        $this->requireContatoEditor();
        $this->requirePostCsrf('config/projetos-catalogo');
        require_once BASE_PATH . '/app/models/ProjetoCatalogoModel.php';
        $model = new ProjetoCatalogoModel();
        $payload = $this->projetoCatalogoPayload($model, '');
        if ($payload === null) {
            header('Location: ' . BASE_URL . 'config/projetos-catalogo');
            exit;
        }
        if (!$model->create($payload)) {
            $_SESSION['config_flash_error'] = 'Não foi possível salvar o projeto.';
            header('Location: ' . BASE_URL . 'config/projetos-catalogo');
            exit;
        }
        $_SESSION['config_flash_success'] = 'Projeto incluído no catálogo.';
        header('Location: ' . BASE_URL . 'config/projetos-catalogo');
        exit;
    }

    public function atualizarProjetoCatalogo(): void
    {
        $this->requireContatoEditor();
        $this->requirePostCsrf('config/projetos-catalogo');
        require_once BASE_PATH . '/app/models/ProjetoCatalogoModel.php';
        $model = new ProjetoCatalogoModel();
        $id = (int) ($_POST['id'] ?? 0);
        $atual = $model->findById($id);
        if ($atual === null) {
            $_SESSION['config_flash_error'] = 'Projeto não encontrado.';
            header('Location: ' . BASE_URL . 'config/projetos-catalogo');
            exit;
        }
        $payload = $this->projetoCatalogoPayload($model, (string) ($atual['imagem'] ?? ''));
        if ($payload === null) {
            header('Location: ' . BASE_URL . 'config/projetos-catalogo?id=' . $id);
            exit;
        }
        if (!$model->update($id, $payload)) {
            $_SESSION['config_flash_error'] = 'Não foi possível atualizar o projeto.';
            header('Location: ' . BASE_URL . 'config/projetos-catalogo?id=' . $id);
            exit;
        }
        $_SESSION['config_flash_success'] = 'Projeto atualizado.';
        header('Location: ' . BASE_URL . 'config/projetos-catalogo');
        exit;
    }

    public function excluirProjetoCatalogo(): void
    {
        $this->requireContatoEditor();
        $this->requirePostCsrf('config/projetos-catalogo');
        require_once BASE_PATH . '/app/models/ProjetoCatalogoModel.php';
        $id = (int) ($_POST['id'] ?? 0);
        $model = new ProjetoCatalogoModel();
        if (!$model->delete($id)) {
            $_SESSION['config_flash_error'] = 'Não foi possível excluir o projeto.';
            header('Location: ' . BASE_URL . 'config/projetos-catalogo');
            exit;
        }
        $_SESSION['config_flash_success'] = 'Projeto excluído do catálogo.';
        header('Location: ' . BASE_URL . 'config/projetos-catalogo');
        exit;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function projetoCatalogoPayload(ProjetoCatalogoModel $model, string $imagemAtual): ?array
    {
        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        $descricao = trim((string) ($_POST['descricao'] ?? ''));
        $tecnologias = trim((string) ($_POST['tecnologias'] ?? ''));
        $status = (string) ($_POST['status'] ?? '');
        $demoRaw = trim((string) ($_POST['demo_url'] ?? ''));
        $ordem = (int) ($_POST['ordem'] ?? 0);
        $visivel = isset($_POST['visivel']);

        if ($titulo === '' || $descricao === '') {
            $_SESSION['config_flash_error'] = 'Preencha título e descrição.';
            return null;
        }
        if (!isset($model->allowedStatuses()[$status])) {
            $_SESSION['config_flash_error'] = 'Selecione um status válido.';
            return null;
        }
        $demoUrl = $this->sanitizeDemoUrl($demoRaw);
        if ($demoRaw !== '' && $demoUrl === '') {
            $_SESSION['config_flash_error'] = 'A demonstração deve ser um âncora (#), um caminho do site (/) ou um endereço https.';
            return null;
        }
        $upload = $this->salvarImagemInicio($imagemAtual, 'catalogo-');
        if ($upload === false) {
            return null;
        }

        return [
            'titulo' => $titulo,
            'descricao' => $descricao,
            'tecnologias' => $tecnologias,
            'status' => $status,
            'imagem' => $upload,
            'demo_url' => $demoUrl,
            'ordem' => $ordem,
            'visivel' => $visivel,
        ];
    }

    private function sanitizeDemoUrl(string $raw): string
    {
        if ($raw === '') {
            return '';
        }
        if (str_starts_with($raw, '#') && !str_contains($raw, ':')) {
            return $raw;
        }
        if (str_starts_with($raw, '/') && !str_starts_with($raw, '//')) {
            return $raw;
        }
        if (preg_match('#^https://#i', $raw) === 1) {
            return $raw;
        }

        return '';
    }

    public function inicio()
        {
            $this->requireContatoEditor();
            $model = new ConfigModel();
            $csrfToken = $this->csrfToken();
            [$saveError, $saveSuccess] = $this->consumeFlash();
            $data = [
                'inicio' => $model->getDadosInicio(),
            ];
            $isRestricted = true;
            require BASE_PATH . '/app/views/config/inicio.php';
        }

    public function salvarInicio()
    {
        $this->requireContatoEditor();
        $this->requirePostCsrf('config/inicio');

        $model = new ConfigModel();
        $atual = $model->getDadosInicio();
        $imagemAtual = (string) ($atual['imagem'] ?? '');

        $upload = $this->salvarImagemInicio($imagemAtual);
        if ($upload === false) {
            header('Location: ' . BASE_URL . 'config/inicio');
            exit;
        }

        $payload = [
            'titulo' => trim((string) ($_POST['titulo'] ?? '')),
            'subtitulo' => trim((string) ($_POST['subtitulo'] ?? '')),
            'botao_inicio' => trim((string) ($_POST['botao_inicio'] ?? '')),
            'imagem' => $upload,
        ];

        $saved = $model->saveDadosInicio($payload);

        if (!$saved) {
            $_SESSION['config_flash_error'] = 'Não foi possível salvar os dados de início.';
            header('Location: ' . BASE_URL . 'config/inicio');
            exit;
        }

        $_SESSION['config_flash_success'] = 'Dados de início salvos com sucesso.';
        header('Location: ' . BASE_URL . 'config/inicio');
        exit;
    }

    /**
     * @return string|false Nome do arquivo a persistir, ou false em erro de upload.
     */
    private function salvarImagemInicio(string $imagemAtual, string $prefix = 'inicio-')
    {
        $file = $_FILES['imagem'] ?? null;
        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return $imagemAtual;
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            $_SESSION['config_flash_error'] = 'Não foi possível enviar a imagem.';
            return false;
        }

        $tmp = (string) ($file['tmp_name'] ?? '');
        if ($tmp === '' || !is_uploaded_file($tmp)) {
            $_SESSION['config_flash_error'] = 'Arquivo de imagem inválido.';
            return false;
        }

        $info = @getimagesize($tmp);
        $mime = is_array($info) ? (string) ($info['mime'] ?? '') : '';
        $extensoes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
        ];
        if (!isset($extensoes[$mime])) {
            $_SESSION['config_flash_error'] = 'Envie uma imagem JPG, PNG, WEBP ou GIF.';
            return false;
        }

        $dir = BASE_PATH . '/public/uploads';
        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            $_SESSION['config_flash_error'] = 'Não foi possível criar a pasta de uploads.';
            return false;
        }

        $safePrefix = preg_match('/^[a-z0-9-]+$/i', $prefix) === 1 ? $prefix : 'inicio-';
        $nome = $safePrefix . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $extensoes[$mime];
        $destino = $dir . '/' . $nome;
        if (!move_uploaded_file($tmp, $destino)) {
            $_SESSION['config_flash_error'] = 'Não foi possível salvar a imagem.';
            return false;
        }

        return $nome;
    }
}
