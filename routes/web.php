<?php

// 🏠 HOME
$router->get('', [HomeController::class, 'index']);
$router->get('/', [HomeController::class, 'index']);
$router->get('/index.php', [HomeController::class, 'index']);
$router->post('/contato/enviar', [HomeController::class, 'enviarContato']);
$router->get('/projetos', [ProjetosController::class, 'index']);
$router->get('/privacidade', [PageController::class, 'privacidade']);

// 🔐 AUTENTICAÇÃO
$router->get('/login', [AuthController::class, 'login']);
$router->get('/login.php', [AuthController::class, 'login']);

$router->post('/authenticate', [AuthController::class, 'authenticate']);
$router->post('/authenticate.php', [AuthController::class, 'authenticate']);

$router->get('/logout', [AuthController::class, 'logout']);
$router->get('/logout.php', [AuthController::class, 'logout']);

// 📊 DASHBOARD
$router->get('/area-restrita', [DashboardController::class, 'index']);
$router->get('/area-restrita.php', [DashboardController::class, 'index']);

// ⚙️ CONFIG
$router->get('/config/mensagens', [ConfigController::class, 'mensagens']);
$router->get('/config/mensagem', [ConfigController::class, 'mensagemDetalhe']);
$router->post('/config/salvar-mensagem-atendimento', [ConfigController::class, 'salvarMensagemAtendimento']);
$router->get('/config/email-template', [ConfigController::class, 'emailTemplate']);
$router->get('/config/contato', [ConfigController::class, 'contato']);
$router->post('/config/salvar-contato', [ConfigController::class, 'salvarContato']);
$router->get('/config/sobre', [ConfigController::class, 'sobre']);
$router->post('/config/salvar-sobre-nos', [ConfigController::class, 'salvarSobreNos']);
$router->get('/config/usuarios', [ConfigController::class, 'usuarios']);
$router->post('/config/salvar-usuario-tipo', [ConfigController::class, 'salvarUsuarioTipo']);
$router->post('/config/criar-usuario', [ConfigController::class, 'criarUsuario']);
$router->post('/config/excluir-usuario', [ConfigController::class, 'excluirUsuario']);
$router->get('/config/propostas', [ConfigController::class, 'propostas']);
$router->post('/config/salvar-proposta', [ConfigController::class, 'salvarProposta']);
$router->post('/config/atualizar-proposta', [ConfigController::class, 'atualizarProposta']);
$router->post('/config/excluir-proposta', [ConfigController::class, 'excluirProposta']);
$router->post('/config/gerar-proposta-pdf', [ConfigController::class, 'gerarPropostaPdf']);
$router->post('/config/salvar-resumo-proposta-pdf', [ConfigController::class, 'salvarResumoPropostaPdf']);
$router->post('/config/gerar-link-proposta', [ConfigController::class, 'gerarLinkProposta']);
$router->post('/config/revogar-link-proposta', [ConfigController::class, 'revogarLinkProposta']);
$router->get('/proposta', [PropostaPublicaController::class, 'mostrar']);
$router->post('/proposta/solicitar-ajuste', [PropostaPublicaController::class, 'solicitarAjuste']);
$router->get('/config/inicio', [ConfigController::class, 'inicio']);
$router->post('/config/salvar-dados-inicio', [ConfigController::class, 'salvarInicio']);
$router->get('/config/projetos-catalogo', [ConfigController::class, 'projetosCatalogo']);
$router->post('/config/salvar-projeto-catalogo', [ConfigController::class, 'salvarProjetoCatalogo']);
$router->post('/config/atualizar-projeto-catalogo', [ConfigController::class, 'atualizarProjetoCatalogo']);
$router->post('/config/excluir-projeto-catalogo', [ConfigController::class, 'excluirProjetoCatalogo']); 