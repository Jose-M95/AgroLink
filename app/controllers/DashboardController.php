<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/Produto.php';
require_once __DIR__ . '/../models/Pedido.php';
require_once __DIR__ . '/../models/Transporte.php';
require_once __DIR__ . '/../models/Mensagem.php';

class DashboardController {
    
    public function index() {
        Auth::requireLogin();
        
        $user = Auth::user();
        
        // Se não tem tipo definido, redirecionar para login
        if (!$user || !isset($user['tipo'])) {
            header('Location: index.php?route=login');
            exit();
        }
        
        $tipo = $user['tipo'];
        $data = [];
        
        // Carregar modelo de mensagens para todos
        $mensagemModel = new Mensagem();
        $data['mensagens_nao_lidas'] = $mensagemModel->getUnreadCount($user['id']);
        
        switch($tipo) {
            case 'produtor':
                $produtoModel = new Produto();
                $pedidoModel = new Pedido();
                $data['total_produtos'] = count($produtoModel->findByProdutor($user['id']));
                $data['total_vendas'] = $pedidoModel->countVendasByProdutor($user['id']);
                $data['pedidos_pendentes'] = $pedidoModel->countPendentesByProdutor($user['id']);
                $data['ultimos_produtos'] = $produtoModel->findByProdutor($user['id']);
                $viewFile = 'produtor.php';
                break;
                
            case 'empresa':
                $pedidoModel = new Pedido();
                $data['total_compras'] = $pedidoModel->countComprasByEmpresa($user['id']);
                $data['pedidos_ativos'] = $pedidoModel->countAtivosByEmpresa($user['id']);
                $data['ultimos_pedidos'] = $pedidoModel->findByEmpresa($user['id']);
                $viewFile = 'empresa.php';
                break;
                
            case 'camionista':
                $transporteModel = new Transporte();
                $data['fretes_disponiveis'] = $transporteModel->countDisponiveis();
                $data['meus_fretes'] = $transporteModel->countByCamionista($user['id']);
                $data['ultimos_fretes'] = $transporteModel->findByCamionista($user['id']);
                $viewFile = 'camionista.php';
                break;
                
            default:
                $viewFile = 'default.php';
        }
        
        $viewPath = __DIR__ . "/../views/dashboard/{$viewFile}";
        
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            // Se o arquivo específico não existe, carrega o default
            require_once __DIR__ . '/../views/dashboard/default.php';
        }
    }
}
?>