<?php
require_once __DIR__ . '/../models/Pedido.php';
require_once __DIR__ . '/../models/Produto.php';
require_once __DIR__ . '/../models/Historico.php';
require_once __DIR__ . '/../core/Auth.php';

class PedidoController {
    private $pedidoModel;
    private $produtoModel;
    private $historicoModel;
    
    public function __construct() {
        $this->pedidoModel = new Pedido();
        $this->produtoModel = new Produto();
        $this->historicoModel = new Historico();
    }
    
    /**
     * Criar um novo pedido
     */
    public function criar() {
        // Verificar se é empresa
        if (!Auth::isEmpresa()) {
            $_SESSION['erro'] = 'Apenas empresas podem realizar compras';
            header('Location: index.php?route=produtos');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?route=produtos');
            exit();
        }
        
        $produtoId = intval($_POST['produto_id'] ?? 0);
        $quantidade = floatval($_POST['quantidade'] ?? 0);
        $observacao = trim($_POST['observacao'] ?? '');
        
        // Validação dos dados
        if ($produtoId <= 0) {
            $_SESSION['erro'] = 'Produto inválido';
            header('Location: index.php?route=produtos');
            exit();
        }
        
        if ($quantidade <= 0) {
            $_SESSION['erro'] = 'A quantidade deve ser maior que 0';
            header('Location: index.php?route=produtos');
            exit();
        }
        
        // Buscar produto
        $produto = $this->produtoModel->findById($produtoId);
        
        if (!$produto) {
            $_SESSION['erro'] = 'Produto não encontrado';
            header('Location: index.php?route=produtos');
            exit();
        }
        
        if ($produto['status'] != 'disponivel') {
            $_SESSION['erro'] = 'Produto não está disponível no momento';
            header('Location: index.php?route=produtos');
            exit();
        }
        
        if ($quantidade > $produto['quantidade_ton']) {
            $_SESSION['erro'] = 'Quantidade solicitada excede o estoque disponível. Disponível: ' . number_format($produto['quantidade_ton'], 2) . ' toneladas';
            header('Location: index.php?route=produtos');
            exit();
        }
        
        // Calcular valor total
        $valorTotal = $produto['preco_ton'] * $quantidade;
        
        // Criar pedido
        $pedidoData = [
            'id_empresa' => Auth::user()['id'],
            'id_produto' => $produtoId,
            'quantidade' => $quantidade,
            'valor_total' => $valorTotal,
            'observacao' => $observacao
        ];
        
        if ($this->pedidoModel->create($pedidoData)) {
            $pedidoId = $this->pedidoModel->getLastInsertId();
            
            // Registrar no histórico
            $this->historicoModel->register(
                Auth::user()['id'], 
                'criar_pedido', 
                "Solicitou compra de {$quantidade} toneladas do produto {$produto['nome']} - Pedido #{$pedidoId} - Valor: " . number_format($valorTotal, 2) . " Kz"
            );
            
            $_SESSION['sucesso'] = 'Pedido criado com sucesso! Clique em "Solicitar Transporte" para continuar.';
            header("Location: index.php?route=transporte_solicitar&pedido_id={$pedidoId}");
            exit();
        } else {
            $_SESSION['erro'] = 'Erro ao criar pedido. Tente novamente.';
            header('Location: index.php?route=produtos');
            exit();
        }
    }
    
    /**
     * Listar meus pedidos
     */
    public function meusPedidos() {
        Auth::requireLogin();
        
        $user = Auth::user();
        $pedidos = [];
        
        if ($user['tipo'] == 'empresa') {
            $pedidos = $this->pedidoModel->findByEmpresa($user['id']);
        } elseif ($user['tipo'] == 'produtor') {
            $pedidos = $this->pedidoModel->findByProdutor($user['id']);
        } elseif ($user['tipo'] == 'camionista') {
            $_SESSION['erro'] = 'Camionistas não têm pedidos. Acesse seus fretes.';
            header('Location: index.php?route=meus_fretes');
            exit();
        } else {
            $pedidos = [];
        }
        
        require_once __DIR__ . '/../views/pedidos/meus_pedidos.php';
    }
    
    /**
     * Detalhes do pedido
     */
    public function detalhes($id) {
        Auth::requireLogin();
        
        $id = intval($id);
        
        if ($id <= 0) {
            $_SESSION['erro'] = 'Pedido inválido';
            header('Location: index.php?route=pedidos');
            exit();
        }
        
        $pedido = $this->pedidoModel->findByIdWithDetails($id);
        
        if (!$pedido) {
            $_SESSION['erro'] = 'Pedido não encontrado';
            header('Location: index.php?route=pedidos');
            exit();
        }
        
        // Verificar permissão
        $user = Auth::user();
        $userTipo = $user['tipo'] ?? '';
        $userId = $user['id'] ?? 0;
        
        $isEmpresa = ($userTipo == 'empresa' && $pedido['id_empresa'] == $userId);
        $isProdutor = ($userTipo == 'produtor' && $pedido['id_produtor'] == $userId);
        $isAdmin = ($userTipo == 'admin');
        
        if (!$isEmpresa && !$isProdutor && !$isAdmin) {
            $_SESSION['erro'] = 'Acesso negado. Você não tem permissão para ver este pedido.';
            header('Location: index.php?route=dashboard');
            exit();
        }
        
        require_once __DIR__ . '/../views/pedidos/detalhes.php';
    }
    
    /**
     * Cancelar pedido
     */
    public function cancelar($id) {
        Auth::requireLogin();
        
        $id = intval($id);
        
        if ($id <= 0) {
            $_SESSION['erro'] = 'Pedido inválido';
            header('Location: index.php?route=pedidos');
            exit();
        }
        
        // Buscar o pedido completo com detalhes
        $pedido = $this->pedidoModel->findByIdWithDetails($id);
        
        if (!$pedido) {
            $_SESSION['erro'] = 'Pedido não encontrado';
            header('Location: index.php?route=pedidos');
            exit();
        }
        
        $user = Auth::user();
        $userId = $user['id'] ?? 0;
        $userTipo = $user['tipo'] ?? '';
        
        // Verificar permissão (apenas a empresa que criou ou admin)
        $isEmpresaDona = ($userTipo == 'empresa' && $pedido['id_empresa'] == $userId);
        $isAdmin = ($userTipo == 'admin');
        
        if (!$isEmpresaDona && !$isAdmin) {
            $_SESSION['erro'] = 'Acesso negado. Você não pode cancelar este pedido.';
            header('Location: index.php?route=pedidos');
            exit();
        }
        
        // Verificar se pode cancelar
        $statusPermitidosCancelar = ['pendente', 'aprovado'];
        
        if (!in_array($pedido['status'], $statusPermitidosCancelar)) {
            $mensagemStatus = [
                'entregue' => 'Pedido já entregue. Não é possível cancelar.',
                'cancelado' => 'Pedido já está cancelado.',
                'em_transporte' => 'Pedido está em transporte. Não é possível cancelar.'
            ];
            
            $_SESSION['erro'] = $mensagemStatus[$pedido['status']] ?? 'Não é possível cancelar este pedido no status atual.';
            header('Location: index.php?route=pedidos');
            exit();
        }
        
        if ($this->pedidoModel->updateStatus($id, 'cancelado')) {
            $this->historicoModel->register(
                $userId, 
                'cancelar_pedido', 
                "Cancelou pedido #{$id} - Produto: {$pedido['produto_nome']}"
            );
            $_SESSION['sucesso'] = 'Pedido cancelado com sucesso!';
        } else {
            $_SESSION['erro'] = 'Erro ao cancelar pedido. Tente novamente.';
        }
        
        header('Location: index.php?route=pedidos');
        exit();
    }
}
?>