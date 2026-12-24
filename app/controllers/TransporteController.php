<?php
require_once __DIR__ . '/../models/Transporte.php';
require_once __DIR__ . '/../models/Pedido.php';
require_once __DIR__ . '/../models/Produto.php';
require_once __DIR__ . '/../models/Historico.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../core/Auth.php';
// Remover Notification por enquanto para evitar erros
// require_once __DIR__ . '/../core/Notification.php';

class TransporteController {
    private $transporteModel;
    private $pedidoModel;
    private $produtoModel;
    private $historicoModel;
    private $userModel;
    
    public function __construct() {
        $this->transporteModel = new Transporte();
        $this->pedidoModel = new Pedido();
        $this->produtoModel = new Produto();
        $this->historicoModel = new Historico();
        $this->userModel = new User();
    }
    
    /**
     * Solicitar transporte para um pedido
     */
    public function solicitar() {
        Auth::requireRole('empresa');
        
        $pedidoId = intval($_GET['pedido_id'] ?? 0);
        if ($pedidoId <= 0 && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $pedidoId = intval($_POST['pedido_id'] ?? 0);
        }
        
        if ($pedidoId <= 0) {
            $_SESSION['erro'] = 'Pedido não encontrado.';
            header('Location: index.php?route=pedidos');
            exit();
        }
        
        $pedido = $this->pedidoModel->findByIdWithDetails($pedidoId);
        
        if (!$pedido) {
            $_SESSION['erro'] = 'Pedido não encontrado.';
            header('Location: index.php?route=pedidos');
            exit();
        }
        
        if ($pedido['id_empresa'] != Auth::user()['id']) {
            $_SESSION['erro'] = 'Acesso negado.';
            header('Location: index.php?route=pedidos');
            exit();
        }
        
        if ($pedido['status'] == 'cancelado' || $pedido['status'] == 'entregue') {
            $_SESSION['erro'] = 'Este pedido não pode mais ser transportado.';
            header('Location: index.php?route=pedidos');
            exit();
        }
        
        // Verificar se já existe transporte
        $transporteExistente = $this->transporteModel->findByPedido($pedidoId);
        if ($transporteExistente) {
            $_SESSION['erro'] = 'Transporte já solicitado para este pedido.';
            header('Location: index.php?route=transportes_status');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $origem = trim($_POST['origem'] ?? '');
            $destino = trim($_POST['destino'] ?? '');
            $data_retirada = $_POST['data_retirada'] ?? '';
            $valor_frete = floatval($_POST['valor_frete'] ?? 0);
            
            $errors = [];
            if (empty($origem)) $errors[] = 'Origem é obrigatória';
            if (empty($destino)) $errors[] = 'Destino é obrigatório';
            if (empty($data_retirada)) $errors[] = 'Data de retirada é obrigatória';
            if ($valor_frete <= 0) $errors[] = 'Valor do frete deve ser maior que 0';
            
            if (!empty($errors)) {
                $_SESSION['erro'] = implode('<br>', $errors);
                header("Location: index.php?route=transporte_solicitar&pedido_id={$pedidoId}");
                exit();
            }
            
            $data = [
                'id_pedido' => $pedidoId,
                'id_empresa' => Auth::user()['id'],
                'id_produtor' => $pedido['id_produtor'],
                'origem' => $origem,
                'destino' => $destino,
                'data_retirada' => $data_retirada,
                'valor_frete' => $valor_frete
            ];
            
            if ($this->transporteModel->create($data)) {
                // Atualizar status do pedido para APROVADO
                $this->pedidoModel->updateStatus($pedidoId, 'aprovado');
                
                // Registrar no histórico
                $this->historicoModel->register(
                    Auth::user()['id'],
                    'solicitar_transporte',
                    "Solicitou transporte para pedido #{$pedidoId} - Valor: " . number_format($valor_frete, 2) . " Kz"
                );
                
                $_SESSION['sucesso'] = '✅ Transporte solicitado com sucesso! Aguardando camionista.';
                header('Location: index.php?route=transportes_status');
                exit();
            } else {
                $_SESSION['erro'] = 'Erro ao solicitar transporte. Tente novamente.';
                header("Location: index.php?route=transporte_solicitar&pedido_id={$pedidoId}");
                exit();
            }
        }
        
        require_once __DIR__ . '/../views/transportes/solicitar.php';
    }
    
    /**
     * Listar fretes disponíveis para camionista
     */
    public function fretesDisponiveis() {
        Auth::requireRole('camionista');
        
        $regiao = $_GET['regiao'] ?? null;
        $fretes = $this->transporteModel->findFretesDisponiveis($regiao);
        
        require_once __DIR__ . '/../views/transportes/fretes_disponiveis.php';
    }
    
    /**
     * Aceitar frete (camionista)
     */
    public function aceitarFrete($id) {
        Auth::requireRole('camionista');
        
        $id = intval($id);
        
        if ($id <= 0) {
            $_SESSION['erro'] = 'Frete inválido';
            header('Location: index.php?route=fretes_disponiveis');
            exit();
        }
        
        $transporte = $this->transporteModel->findById($id);
        
        if (!$transporte) {
            $_SESSION['erro'] = 'Frete não encontrado';
            header('Location: index.php?route=fretes_disponiveis');
            exit();
        }
        
        if ($transporte['status'] != 'aguardando') {
            $_SESSION['erro'] = 'Este frete não está mais disponível.';
            header('Location: index.php?route=fretes_disponiveis');
            exit();
        }
        
        if ($this->transporteModel->updateStatus($id, 'aceito', Auth::user()['id'])) {
            $this->pedidoModel->updateStatus($transporte['id_pedido'], 'em_transporte');
            
            $this->historicoModel->register(
                Auth::user()['id'],
                'aceitar_frete',
                "Aceitou frete #{$id} - Pedido #{$transporte['id_pedido']}"
            );
            
            $_SESSION['sucesso'] = '✅ Frete aceito com sucesso! Entre em contato com o produtor para retirada.';
        } else {
            $_SESSION['erro'] = 'Erro ao aceitar frete. Tente novamente.';
        }
        
        header('Location: index.php?route=meus_fretes');
        exit();
    }
    
    /**
     * Meus fretes (camionista)
     */
    public function meusFretes() {
        Auth::requireRole('camionista');
        
        $fretes = $this->transporteModel->findByCamionista(Auth::user()['id']);
        
        require_once __DIR__ . '/../views/transportes/meus_fretes.php';
    }
    
    /**
     * Confirmar entrega (camionista)
     */
    public function confirmarEntrega($id) {
        Auth::requireRole('camionista');
        
        $id = intval($id);
        
        if ($id <= 0) {
            $_SESSION['erro'] = 'Frete inválido';
            header('Location: index.php?route=meus_fretes');
            exit();
        }
        
        $transporte = $this->transporteModel->findById($id);
        
        if (!$transporte) {
            $_SESSION['erro'] = 'Frete não encontrado';
            header('Location: index.php?route=meus_fretes');
            exit();
        }
        
        if ($transporte['id_camionista'] != Auth::user()['id']) {
            $_SESSION['erro'] = 'Acesso negado. Este frete não pertence a você.';
            header('Location: index.php?route=meus_fretes');
            exit();
        }
        
        if (!in_array($transporte['status'], ['aceito', 'em_rota'])) {
            $_SESSION['erro'] = 'Não é possível confirmar entrega deste frete. Status atual: ' . $transporte['status'];
            header('Location: index.php?route=meus_fretes');
            exit();
        }
        
        if ($this->transporteModel->updateStatus($id, 'entregue')) {
            $this->pedidoModel->updateStatus($transporte['id_pedido'], 'entregue');
            
            // Diminuir estoque
            $pedido = $this->pedidoModel->findById($transporte['id_pedido']);
            if ($pedido) {
                $this->produtoModel->diminuirEstoque($pedido['id_produto'], $pedido['quantidade_solicitada']);
            }
            
            $this->historicoModel->register(
                Auth::user()['id'],
                'confirmar_entrega',
                "Confirmou entrega do frete #{$id}"
            );
            
            $_SESSION['sucesso'] = '✅ Entrega confirmada com sucesso!';
        } else {
            $_SESSION['erro'] = 'Erro ao confirmar entrega. Tente novamente.';
        }
        
        header('Location: index.php?route=meus_fretes');
        exit();
    }
    
    /**
     * Status dos transportes (empresa e produtor)
     */
    public function statusTransportes() {
        Auth::requireLogin();
        
        $user = Auth::user();
        $transportes = [];
        
        if ($user['tipo'] == 'empresa') {
            $transportes = $this->transporteModel->findByEmpresa($user['id']);
        } elseif ($user['tipo'] == 'produtor') {
            $transportes = $this->transporteModel->findByProdutor($user['id']);
        } elseif ($user['tipo'] == 'camionista') {
            $transportes = $this->transporteModel->findByCamionista($user['id']);
        } else {
            $transportes = [];
        }
        
        require_once __DIR__ . '/../views/transportes/status.php';
    }
}
?>