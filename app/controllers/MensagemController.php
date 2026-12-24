<?php
require_once __DIR__ . '/../models/Mensagem.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../core/Auth.php';

class MensagemController {
    private $mensagemModel;
    private $userModel;
    
    public function __construct() {
        $this->mensagemModel = new Mensagem();
        $this->userModel = new User();
    }
    
    /**
     * Listar conversas
     */
    public function index() {
        Auth::requireLogin();
        
        $userId = Auth::user()['id'];
        $conversas = $this->mensagemModel->getLastConversations($userId);
        
        require_once __DIR__ . '/../views/mensagens/index.php';
    }
    
    /**
     * Ver conversa com um contato (COM AJAX)
     */
    public function conversa($contatoId) {
        Auth::requireLogin();
        
        $userId = Auth::user()['id'];
        $contatoId = (int)$contatoId;
        
        if ($contatoId <= 0) {
            if ($this->isAjax()) {
                $this->jsonResponse(false, 'Contato inválido');
            }
            $_SESSION['erro'] = 'Contato inválido';
            header('Location: index.php?route=mensagens');
            exit();
        }
        
        $contato = $this->userModel->findById($contatoId);
        
        if (!$contato) {
            if ($this->isAjax()) {
                $this->jsonResponse(false, 'Contato não encontrado');
            }
            $_SESSION['erro'] = 'Contato não encontrado';
            header('Location: index.php?route=mensagens');
            exit();
        }
        
        // ============================================
        // REQUISIÇÃO AJAX - Enviar mensagem
        // ============================================
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $this->isAjax()) {
            $mensagem = trim($_POST['mensagem'] ?? '');
            
            if (empty($mensagem)) {
                $this->jsonResponse(false, 'Mensagem vazia');
            }
            
            if ($this->mensagemModel->send($userId, $contatoId, $mensagem)) {
                $lastId = $this->mensagemModel->db->lastInsertId();
                $this->jsonResponse(true, 'Mensagem enviada', [
                    'mensagem' => $mensagem,
                    'id' => $lastId,
                    'time' => date('H:i')
                ]);
            } else {
                $this->jsonResponse(false, 'Erro ao enviar mensagem');
            }
            exit();
        }
        
        // ============================================
        // REQUISIÇÃO NORMAL - Carregar conversa
        // ============================================
        
        // Buscar conversa
        $mensagens = $this->mensagemModel->getConversation($userId, $contatoId);
        
        // Marcar mensagens como lidas
        if (!empty($mensagens)) {
            foreach ($mensagens as $msg) {
                if ($msg['id_destinatario'] == $userId && !$msg['lida']) {
                    $this->mensagemModel->markAsRead($msg['id']);
                }
            }
        }
        
        require_once __DIR__ . '/../views/mensagens/conversa.php';
    }
    
    /**
     * Buscar novas mensagens via AJAX (POLLING)
     */
    public function getNovasMensagens() {
        Auth::requireLogin();
        
        $userId = Auth::user()['id'];
        $contatoId = (int)($_GET['contato_id'] ?? 0);
        $lastId = (int)($_GET['last_id'] ?? 0);
        
        if ($contatoId <= 0) {
            $this->jsonResponse(false, 'Contato inválido');
        }
        
        // Buscar mensagens mais recentes
        $mensagens = $this->mensagemModel->getNovasMensagens($userId, $contatoId, $lastId);
        
        // Marcar como lidas
        if (!empty($mensagens)) {
            foreach ($mensagens as $msg) {
                if ($msg['id_destinatario'] == $userId && !$msg['lida']) {
                    $this->mensagemModel->markAsRead($msg['id']);
                }
            }
        }
        
        $this->jsonResponse(true, 'Mensagens encontradas', ['mensagens' => $mensagens]);
    }
    
    /**
     * Iniciar conversa com produtor
     */
    public function iniciarConversa() {
        Auth::requireLogin();
        
        $produtorId = (int)($_GET['produtor_id'] ?? 0);
        
        if ($produtorId <= 0) {
            $_SESSION['erro'] = 'Produtor não especificado';
            header('Location: index.php?route=produtos');
            exit();
        }
        
        $produtor = $this->userModel->findById($produtorId);
        
        if (!$produtor || $produtor['tipo'] != 'produtor') {
            $_SESSION['erro'] = 'Produtor não encontrado';
            header('Location: index.php?route=produtos');
            exit();
        }
        
        header("Location: index.php?route=mensagens_conversa&id={$produtorId}");
        exit();
    }
    
    /**
     * Helper para formatar tempo
     */
    public function timeAgo($timestamp) {
        $diff = time() - strtotime($timestamp);
        
        if ($diff < 60) {
            return 'agora';
        } elseif ($diff < 3600) {
            return floor($diff / 60) . 'min';
        } elseif ($diff < 86400) {
            return floor($diff / 3600) . 'h';
        } elseif ($diff < 604800) {
            return floor($diff / 86400) . 'd';
        } elseif ($diff < 2592000) {
            return floor($diff / 604800) . 'sem';
        } else {
            return date('d/m/Y', strtotime($timestamp));
        }
    }
    
    /**
     * Verificar se é requisição AJAX
     */
    private function isAjax() {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
    
    /**
     * Enviar resposta JSON padronizada
     */
    private function jsonResponse($success, $message, $data = []) {
        header('Content-Type: application/json');
        echo json_encode(array_merge([
            'success' => $success,
            'message' => $message
        ], $data));
        exit();
    }
}
?>