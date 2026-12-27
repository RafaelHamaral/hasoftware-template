<?php
/**
 * Controller da página inicial.
 */

require_once BASE_PATH . '/app/models/ConfigModel.php';
require_once BASE_PATH . '/app/models/MensagemModel.php';

class HomeController
{
    public function index(): void
    {
        require_once BASE_PATH . '/app/helpers/experience.php';

        $companyStartYear = 2024;
        $experienceYears = company_experience_years($companyStartYear);
        $experienceLabel = $experienceYears < 1
            ? 'Desde ' . $companyStartYear
            : $experienceYears . ($experienceYears === 1 ? ' ano' : ' anos') . ' de atuação';

        $title = 'H.A Consultoria & Desenvolvimento | Soluções Profissionais';
        $metaDescription = 'Consultoria e desenvolvimento de software sob medida: sites, e-commerce, sistemas, automação, dashboards e suporte. Peça um orçamento.';

        $model = new ConfigModel();

        $data = [
            'contato' => $model->getContato(),
            'sobre' => $model->getSobreNos(),
            'inicio' => $model->getDadosInicio(),
        ];

        $whatsAppNumber = preg_replace(
            '/\D/',
            '',
            $data['contato']['whatsapp'] ?? ''
        );

        $whatsAppMessage = 'Olá, gostaria de agendar uma consultoria.';

        $whatsAppUrl = !empty($whatsAppNumber)
            ? 'https://wa.me/' . $whatsAppNumber . '?text=' . urlencode($whatsAppMessage)
            : '#contato';

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        $csrfToken = $_SESSION['csrf_token'];
        $saveError = $_SESSION['contato_form_error'] ?? '';
        $saveSuccess = $_SESSION['contato_form_success'] ?? '';
        $contactDraft = $_SESSION['contato_form_draft'] ?? [];
        unset($_SESSION['contato_form_error'], $_SESSION['contato_form_success'], $_SESSION['contato_form_draft']);
        if (!is_array($contactDraft)) {
            $contactDraft = [];
        }

        require_once BASE_PATH . '/app/helpers/demo_sales.php';
        $painelCtaMessage = demo_sales_cta_message();
        $automacaoCtaMessage = 'Olá, quero automatizar uma tarefa repetitiva do meu negócio.';
        $interesse = (string) ($_GET['interesse'] ?? '');
        $contactMessage = (string) ($contactDraft['message'] ?? '');
        if ($contactMessage === '' && $interesse === 'painel') {
            $contactMessage = $painelCtaMessage;
        } elseif ($contactMessage === '' && $interesse === 'automacao') {
            $contactMessage = $automacaoCtaMessage;
        }

        $mensagemModel = new MensagemModel();
        $servicoOpcoes = $mensagemModel->servicoLabels();
        $orcamentoOpcoes = $mensagemModel->orcamentoLabels();
        $contactServico = (string) ($contactDraft['servico'] ?? '');
        if ($contactServico === '' && $interesse === 'automacao') {
            $contactServico = 'automacao';
        } elseif ($contactServico === '' && $interesse === 'painel') {
            $contactServico = 'dashboards';
        }

        require BASE_PATH . '/app/views/home.php';
    }

    public function enviarContato(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '#contato');
            exit;
        }

        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            $_SESSION['contato_form_error'] = 'Sessão expirada. Tente novamente.';
            header('Location: ' . BASE_URL . '#contato');
            exit;
        }

        $attempts = $_SESSION['contato_form_attempts'] ?? 0;
        $last = $_SESSION['contato_form_last'] ?? 0;
        if ($attempts >= 5 && (time() - $last) < 300) {
            $_SESSION['contato_form_error'] = 'Muitas tentativas. Aguarde alguns minutos.';
            header('Location: ' . BASE_URL . '#contato');
            exit;
        }
        if ((time() - $last) >= 300) {
            $attempts = 0;
        }

        $nome = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? $_POST['email_login'] ?? ''));
        $empresa = trim((string) ($_POST['empresa'] ?? ''));
        $whatsappRaw = preg_replace('/\D/', '', (string) ($_POST['whatsapp'] ?? '')) ?? '';
        $servico = trim((string) ($_POST['servico'] ?? ''));
        $orcamento = trim((string) ($_POST['orcamento'] ?? ''));
        $mensagem = trim((string) ($_POST['message'] ?? ''));

        $_SESSION['contato_form_draft'] = [
            'name' => $nome,
            'email' => $email,
            'empresa' => $empresa,
            'whatsapp' => (string) ($_POST['whatsapp'] ?? ''),
            'servico' => $servico,
            'orcamento' => $orcamento,
            'message' => $mensagem,
        ];

        $mensagemModel = new MensagemModel();
        $servicos = $mensagemModel->servicoLabels();
        $orcamentos = $mensagemModel->orcamentoLabels();

        if (mb_strlen($nome) > 180 || mb_strlen($email) > 180) {
            $_SESSION['contato_form_error'] = 'Nome ou e-mail são longos demais.';
            header('Location: ' . BASE_URL . '#contato');
            exit;
        }

        if ($nome === '' || $email === '' || $empresa === '' || $whatsappRaw === '' || $servico === '' || $mensagem === '') {
            $_SESSION['contato_form_error'] = 'Preencha nome, e-mail, empresa, WhatsApp, serviço e mensagem. O orçamento é opcional.';
            header('Location: ' . BASE_URL . '#contato');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['contato_form_error'] = 'Informe um e-mail válido.';
            header('Location: ' . BASE_URL . '#contato');
            exit;
        }

        if (mb_strlen($empresa) > 180) {
            $_SESSION['contato_form_error'] = 'O nome da empresa é longo demais.';
            header('Location: ' . BASE_URL . '#contato');
            exit;
        }

        if (strlen($whatsappRaw) < 10 || strlen($whatsappRaw) > 13) {
            $_SESSION['contato_form_error'] = 'Informe um WhatsApp válido, com DDD.';
            header('Location: ' . BASE_URL . '#contato');
            exit;
        }

        if (!isset($servicos[$servico])) {
            $_SESSION['contato_form_error'] = 'Selecione o serviço desejado.';
            header('Location: ' . BASE_URL . '#contato');
            exit;
        }

        if ($orcamento !== '' && !isset($orcamentos[$orcamento])) {
            $_SESSION['contato_form_error'] = 'Selecione uma faixa de orçamento válida, ou deixe em branco.';
            header('Location: ' . BASE_URL . '#contato');
            exit;
        }

        if (mb_strlen($mensagem) > 5000) {
            $_SESSION['contato_form_error'] = 'A mensagem é longa demais.';
            header('Location: ' . BASE_URL . '#contato');
            exit;
        }

        $payload = [
            'nome' => $nome,
            'email' => $email,
            'empresa' => $empresa,
            'whatsapp' => $whatsappRaw,
            'servico_desejado' => $servico,
            'orcamento' => $orcamento,
            'mensagem' => $mensagem,
        ];

        try {
            $saved = $mensagemModel->save($payload);
        } catch (Throwable $e) {
            error_log('Erro ao salvar mensagem de contato: ' . $e->getMessage());
            $saved = false;
        }

        if (!$saved) {
            $_SESSION['contato_form_attempts'] = $attempts + 1;
            $_SESSION['contato_form_last'] = time();
            $_SESSION['contato_form_error'] = 'Não foi possível enviar a mensagem. Tente novamente.';
            header('Location: ' . BASE_URL . '#contato');
            exit;
        }

        require_once BASE_PATH . '/app/helpers/contact_mail.php';
        $config = new ConfigModel();
        $mailPayload = $payload;
        $mailPayload['servico_desejado'] = $mensagemModel->servicoLabel($servico);
        $mailPayload['orcamento'] = $orcamento !== '' ? $mensagemModel->orcamentoLabel($orcamento) : '';
        contact_notification_send($mailPayload, $config->getContato());

        unset($_SESSION['contato_form_attempts'], $_SESSION['contato_form_last'], $_SESSION['contato_form_draft']);
        $_SESSION['contato_form_success'] = 'Mensagem enviada com sucesso.';
        header('Location: ' . BASE_URL . '#contato');
        exit;
    }
}
