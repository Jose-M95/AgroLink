
<?php
// Iniciar sessão APENAS UMA VEZ
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ativar exibição de erros (remover em produção)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/core/Auth.php';

// Auto-load de classes
spl_autoload_register(function($class) {
    $paths = [
        __DIR__ . '/../app/controllers/',
        __DIR__ . '/../app/models/'
    ];

    foreach($paths as $path) {
        $file = $path . $class . '.php';

        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$route = $_GET['route'] ?? 'login';

// Rotas públicas
$publicRoutes = [
    'login',
    'login_post',
    'register',
    'register_post'
];

// Rotas privadas
$authRoutes = [
    'logout',
    'dashboard',
    'perfil',
    'perfil_edit',
    'perfil_upload_foto',
    'perfil_change_password',
    'perfil_remover_foto',
    'produtos',
    'produtos_cadastrar',
    'produtos_editar',
    'produtos_deletar',
    'pedidos',
    'pedido_criar',
    'pedido_detalhes',
    'pedido_cancelar',
    'mensagens',
    'mensagens_conversa',
    'conversa_iniciar',
    'transportes_status',
    'fretes_disponiveis',
    'meus_fretes',
    'transporte_solicitar',
    'transporte_aceitar',
    'transporte_confirmar_entrega',
    'notificacoes',
    'notificacoes_nao_lidas',
    'notificacao_marcar_lida',
    'notificacao_marcar_todas',
    'mensagens_novas',
    'negociacao_escolher',
    'negociacao_iniciar',
    'negociacao_finalizar',
    'negociacao_aceitar',
    'negociacao_rejeitar',

    // IA - Recomendações
    'ia_recomendacoes',
    'ia_gerar',
    'ia_aceitar',
    'ia_rejeitar',
    'ia_get_recomendacoes',

    // IA - Previsões
    'ia_previsoes',
    'ia_get_previsao',
    'ia_get_alertas',

    // IA - Monitoramento
    'ia_monitoramento',
    'ia_dados_monitoramento'
];

// Verificar autenticação
if (!in_array($route, $publicRoutes) && !Auth::isLoggedIn()) {
    header('Location: index.php?route=login');
    exit();
}

// Controller e método
$controllerClass = '';
$method = '';
$param = null;

switch($route) {

    // ==================== AUTENTICAÇÃO ====================

    case 'login':
        $controllerClass = 'AuthController';
        $method = 'showLogin';
        break;

    case 'login_post':
        $controllerClass = 'AuthController';
        $method = 'login';
        break;

    case 'register':
        $controllerClass = 'AuthController';
        $method = 'showRegister';
        break;

    case 'register_post':
        $controllerClass = 'AuthController';
        $method = 'register';
        break;

    case 'logout':
        $controllerClass = 'AuthController';
        $method = 'logout';
        break;

    // ==================== DASHBOARD ====================

    case 'dashboard':
        $controllerClass = 'DashboardController';
        $method = 'index';
        break;

    // ==================== PRODUTOS ====================

    case 'produtos':
        $controllerClass = 'ProdutoController';
        $method = 'listar';
        break;

    case 'produtos_cadastrar':
        $controllerClass = 'ProdutoController';
        $method = 'cadastrar';
        break;

    case 'produtos_editar':
        $controllerClass = 'ProdutoController';
        $method = 'editar';
        $param = (int)($_GET['id'] ?? 0);
        break;

    case 'produtos_deletar':
        $controllerClass = 'ProdutoController';
        $method = 'deletar';
        $param = (int)($_GET['id'] ?? 0);
        break;

    // ==================== IA - RECOMENDAÇÕES ====================

    case 'ia_recomendacoes':
        $controllerClass = 'RecomendacaoController';
        $method = 'dashboard';
        break;

    case 'ia_gerar':
        $controllerClass = 'RecomendacaoController';
        $method = 'gerar';
        break;

    case 'ia_aceitar':
        $controllerClass = 'RecomendacaoController';
        $method = 'aceitar';
        $param = (int)($_GET['id'] ?? 0);
        break;

    case 'ia_rejeitar':
        $controllerClass = 'RecomendacaoController';
        $method = 'rejeitar';
        $param = (int)($_GET['id'] ?? 0);
        break;

    case 'ia_get_recomendacoes':
        $controllerClass = 'RecomendacaoController';
        $method = 'getRecomendacoesAjax';
        break;

    // ==================== IA - PREVISÕES ====================

    case 'ia_previsoes':
        $controllerClass = 'PredicaoController';
        $method = 'dashboard';
        break;

    case 'ia_get_previsao':
        $controllerClass = 'PredicaoController';
        $method = 'getPrevisao';
        break;

    case 'ia_get_alertas':
        $controllerClass = 'PredicaoController';
        $method = 'getAlertas';
        break;

    // ==================== IA - MONITORAMENTO ====================

    case 'ia_monitoramento':
        $controllerClass = 'MonitoramentoController';
        $method = 'dashboard';
        break;

    case 'ia_dados_monitoramento':
        $controllerClass = 'MonitoramentoController';
        $method = 'getDados';
        break;

    // ==================== PEDIDOS ====================

    case 'pedido_criar':
        $controllerClass = 'PedidoController';
        $method = 'criar';
        break;

    case 'pedidos':
        $controllerClass = 'PedidoController';
        $method = 'meusPedidos';
        break;

    case 'pedido_detalhes':
        $controllerClass = 'PedidoController';
        $method = 'detalhes';
        $param = (int)($_GET['id'] ?? 0);
        break;

    case 'pedido_cancelar':
        $controllerClass = 'PedidoController';
        $method = 'cancelar';
        $param = (int)($_GET['id'] ?? 0);
        break;

    // ==================== TRANSPORTES ====================

    case 'transporte_solicitar':
        $controllerClass = 'TransporteController';
        $method = 'solicitar';
        break;

    case 'fretes_disponiveis':
        $controllerClass = 'TransporteController';
        $method = 'fretesDisponiveis';
        break;

    case 'transporte_aceitar':
        $controllerClass = 'TransporteController';
        $method = 'aceitarFrete';
        $param = (int)($_GET['id'] ?? 0);
        break;

    case 'meus_fretes':
        $controllerClass = 'TransporteController';
        $method = 'meusFretes';
        break;

    case 'transporte_confirmar_entrega':
        $controllerClass = 'TransporteController';
        $method = 'confirmarEntrega';
        $param = (int)($_GET['id'] ?? 0);
        break;

    case 'transportes_status':
        $controllerClass = 'TransporteController';
        $method = 'statusTransportes';
        break;

    // ==================== MENSAGENS ====================

    case 'mensagens':
        $controllerClass = 'MensagemController';
        $method = 'index';
        break;

    case 'mensagens_conversa':
        $controllerClass = 'MensagemController';
        $method = 'conversa';
        $param = (int)($_GET['id'] ?? 0);
        break;

    case 'conversa_iniciar':
        $controllerClass = 'MensagemController';
        $method = 'iniciarConversa';
        break;

    // ==================== NOVAS MENSAGENS AJAX ====================

    case 'mensagens_novas':
        $controllerClass = 'MensagemController';
        $method = 'getNovasMensagens';
        break;

    // ==================== NEGOCIAÇÃO ====================

    case 'negociacao_escolher':
        $controllerClass = 'NegociacaoController';
        $method = 'escolherCamionista';
        break;

    case 'negociacao_iniciar':
        $controllerClass = 'NegociacaoController';
        $method = 'iniciarNegociacao';
        break;

    case 'negociacao_finalizar':
        $controllerClass = 'NegociacaoController';
        $method = 'finalizarNegociacao';
        break;

    case 'negociacao_aceitar':
        $controllerClass = 'NegociacaoController';
        $method = 'aceitarProposta';
        $param = (int)($_GET['id'] ?? 0);
        break;

    case 'negociacao_rejeitar':
        $controllerClass = 'NegociacaoController';
        $method = 'rejeitarProposta';
        $param = (int)($_GET['id'] ?? 0);
        break;

    // ==================== PERFIL ====================

    case 'perfil':
        $controllerClass = 'PerfilController';
        $method = 'index';
        break;

    case 'perfil_edit':
        $controllerClass = 'PerfilController';
        $method = 'edit';
        break;

    case 'perfil_upload_foto':
        $controllerClass = 'PerfilController';
        $method = 'uploadFoto';
        break;

    case 'perfil_change_password':
        $controllerClass = 'PerfilController';
        $method = 'changePassword';
        break;

    case 'perfil_remover_foto':
        $controllerClass = 'PerfilController';
        $method = 'removerFoto';
        break;

    // ==================== NOTIFICAÇÕES ====================

    case 'notificacoes':
        $controllerClass = 'NotificacaoController';
        $method = 'index';
        break;

    case 'notificacoes_nao_lidas':
        $controllerClass = 'NotificacaoController';
        $method = 'getNaoLidas';
        break;

    case 'notificacao_marcar_lida':
        $controllerClass = 'NotificacaoController';
        $method = 'markAsRead';
        break;

    case 'notificacao_marcar_todas':
        $controllerClass = 'NotificacaoController';
        $method = 'markAllAsRead';
        break;

    // ==================== PÁGINA PADRÃO ====================

    default:
        header('Location: index.php?route=dashboard');
        exit();
}

// Executar controller e método
if ($controllerClass && class_exists($controllerClass)) {

    $controller = new $controllerClass();

    if ($param !== null) {
        $controller->$method($param);
    } else {
        $controller->$method();
    }

} else {

    header('Location: index.php?route=dashboard');
    exit();

}
?>
