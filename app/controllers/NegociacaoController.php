<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Transporte.php';
require_once __DIR__ . '/../models/Mensagem.php';
require_once __DIR__ . '/../core/Auth.php';

class NegociacaoController {
    private $userModel;
    private $transporteModel;
    private $mensagemModel;
    
    public function __construct() {
        $this->userModel = new User();
        $this->transporteModel = new Transporte();
        $this->mensagemModel = new Mensagem();
    }
    
    /**
     * Mostrar camionistas disponíveis para um pedido
     */
    public function escolherCamionista() {
        Auth::requireRole('empresa');
        
        $pedidoId = intval($_GET['pedido_id'] ?? 0);
        
        if ($pedidoId <= 0) {
            $_SESSION['erro'] = 'Pedido não encontrado.';
            header('Location: index.php?route=pedidos');
            exit();
        }
        
        // Buscar camionistas disponíveis
        $camionistas = $this->userModel->findCamionistasDisponiveis();
        
        require_once __DIR__ . '/../views/negociacao/escolher_camionista.php';
    }
    
    /**
     * Iniciar conversa com um camionista específico
     */
    public function iniciarNegociacao() {
        Auth::requireRole('empresa');
        
        $pedidoId = intval($_GET['pedido_id'] ?? 0);
        $camionistaId = intval($_GET['camionista_id'] ?? 0);
        
        if ($pedidoId <= 0 || $camionistaId <= 0) {
            $_SESSION['erro'] = 'Dados inválidos.';
            header('Location: index.php?route=pedidos');
            exit();
        }
        
        // Verificar se o pedido pertence à empresa
        $pedido = $this->pedidoModel->findByIdWithDetails($pedidoId);
        if (!$pedido || $pedido['id_empresa'] != Auth::user()['id']) {
            $_SESSION['erro'] = 'Acesso negado.';
            header('Location: index.php?route=pedidos');
            exit();
        }
        
        // Verificar se o camionista existe
        $camionista = $this->userModel->findById($camionistaId);
        if (!$camionista || $camionista['tipo'] != 'camionista') {
            $_SESSION['erro'] = 'Camionista não encontrado.';
            header('Location: index.php?route=pedidos');
            exit();
        }
        
        // Salvar na sessão para usar na conversa
        $_SESSION['negociacao_pedido_id'] = $pedidoId;
        $_SESSION['negociacao_camionista_id'] = $camionistaId;
        
        // Redirecionar para a conversa
        header("Location: index.php?route=mensagens_conversa&id={$camionistaId}&negociacao=1");
        exit();
    }
    
    /**
     * Finalizar negociação e solicitar transporte
     */
    public function finalizarNegociacao() {
        Auth::requireRole('empresa');
        
        $pedidoId = intval($_POST['pedido_id'] ?? 0);
        $camionistaId = intval($_POST['camionista_id'] ?? 0);
        $valorCombinado = floatval($_POST['valor_combinado'] ?? 0);
        $origem = trim($_POST['origem'] ?? '');
        $destino = trim($_POST['destino'] ?? '');
        $data_retirada = $_POST['data_retirada'] ?? '';
        
        if ($pedidoId <= 0 || $camionistaId <= 0 || $valorCombinado <= 0) {
            $_SESSION['erro'] = 'Dados inválidos.';
            header('Location: index.php?route=pedidos');
            exit();
        }
        
        // Criar o transporte com o camionista escolhido
        $data = [
            'id_pedido' => $pedidoId,
            'id_empresa' => Auth::user()['id'],
            'id_produtor' => $this->pedidoModel->findById($pedidoId)['id_produtor'],
            'id_camionista' => $camionistaId,
            'origem' => $origem,
            'destino' => $destino,
            'data_retirada' => $data_retirada,
            'valor_frete' => $valorCombinado,
            'status' => 'aceito' // Já aceito pelo camionista
        ];
        
        // Atualizar transporte com o camionista escolhido
        // Primeiro criar o transporte
        if ($this->transporteModel->create($data)) {
            // Atualizar status do pedido
            $this->pedidoModel->updateStatus($pedidoId, 'em_transporte');
            
            // Registrar no histórico
            $this->historicoModel->register(
                Auth::user()['id'],
                'contratar_camionista',
                "Contratou camionista para pedido #{$pedidoId} - Valor: " . number_format($valorCombinado, 2) . " Kz"
            );
            
            $_SESSION['sucesso'] = '✅ Transporte contratado com sucesso! O camionista foi notificado.';
            header('Location: index.php?route=transportes_status');
        } else {
            $_SESSION['erro'] = 'Erro ao contratar transporte.';
            header("Location: index.php?route=negociacao_escolher&pedido_id={$pedidoId}");
        }
        exit();
    }
}
?>