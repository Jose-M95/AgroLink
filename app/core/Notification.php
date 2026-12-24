<?php
require_once __DIR__ . '/../models/Notificacao.php';

class Notification {
    private static $notificacaoModel;
    private static $instance;
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
            self::$notificacaoModel = new Notificacao();
        }
        return self::$instance;
    }
    
    /**
     * Notificar um único usuário
     */
    public static function send($idUsuario, $idRemetente, $tipo, $titulo, $mensagem, $link = null) {
        self::getInstance();
        return self::$notificacaoModel->criar($idUsuario, $idRemetente, $tipo, $titulo, $mensagem, $link);
    }
    
    /**
     * Notificar múltiplos usuários
     */
    public static function sendToMany($usuarios, $idRemetente, $tipo, $titulo, $mensagem, $link = null) {
        self::getInstance();
        $success = true;
        foreach ($usuarios as $usuario) {
            if (!self::$notificacaoModel->criar($usuario['id'], $idRemetente, $tipo, $titulo, $mensagem, $link)) {
                $success = false;
            }
        }
        return $success;
    }
    
    /**
     * NOTIFICAR CAMIONISTAS SOBRE NOVO FRETE
     */
    public static function notificarCamionistasNovoFrete($frete, $produtor, $empresa) {
        self::getInstance();
        
        $notificacaoModel = self::$notificacaoModel;
        
        // Buscar camionistas da região
        $regiao = $frete['origem'] ?? 'Huíla';
        $camionistas = $notificacaoModel->getCamionistasPorRegiao($regiao);
        
        if (empty($camionistas)) {
            // Se não encontrar camionistas na região, buscar todos
            $camionistas = $notificacaoModel->getCamionistasPorRegiao('');
        }
        
        $titulo = '🚛 Novo Frete Disponível!';
        $mensagem = "A empresa {$empresa['nome']} solicitou transporte para {$frete['quantidade_solicitada']} toneladas de {$frete['produto_nome']}. 
                     \nOrigem: {$frete['origem']}
                     \nDestino: {$frete['destino']}
                     \nValor: " . number_format($frete['valor_frete'], 2) . " Kz
                     \nData de retirada: " . date('d/m/Y', strtotime($frete['data_retirada']));
        
        $link = 'index.php?route=fretes_disponiveis';
        
        // Enviar para todos os camionistas
        $enviados = 0;
        foreach ($camionistas as $camionista) {
            $result = self::send(
                $camionista['id'],
                $empresa['id'],
                'novo_frete',
                $titulo,
                $mensagem,
                $link
            );
            if ($result) $enviados++;
        }
        
        return [
            'total_camionistas' => count($camionistas),
            'notificados' => $enviados,
            'camionistas' => $camionistas
        ];
    }
    
    /**
     * Notificar quando camionista aceitar o frete
     */
    public static function freteAceito($frete, $camionista, $produtor, $empresa) {
        self::getInstance();
        
        // Notificar o produtor
        if ($produtor) {
            self::send(
                $produtor['id'],
                $camionista['id'],
                'frete_aceito',
                '🚚 Frete Aceito!',
                "O camionista {$camionista['nome']} aceitou o frete para retirada do produto {$frete['produto_nome']}.
                 \nContato: {$camionista['telefone']}
                 \nData: " . date('d/m/Y', strtotime($frete['data_retirada'])),
                'index.php?route=transportes_status'
            );
        }
        
        // Notificar a empresa
        if ($empresa) {
            self::send(
                $empresa['id'],
                $camionista['id'],
                'frete_aceito',
                '🚚 Frete Aceito!',
                "O camionista {$camionista['nome']} aceitou o frete para entrega do produto {$frete['produto_nome']}.
                 \nContato: {$camionista['telefone']}
                 \nPrevisão: " . date('d/m/Y', strtotime($frete['data_retirada'])),
                'index.php?route=transportes_status'
            );
        }
        
        // Confirmar para o camionista
        self::send(
            $camionista['id'],
            $camionista['id'],
            'frete_aceito',
            '✅ Frete Aceito com Sucesso!',
            "Você aceitou o frete do produto {$frete['produto_nome']}.
             \nEntre em contato com o produtor: {$produtor['nome']} - {$produtor['telefone']}
             \nPara retirada em: " . date('d/m/Y', strtotime($frete['data_retirada'])),
            'index.php?route=meus_fretes'
        );
    }
    
    /**
     * Notificar quando transporte for solicitado (empresa)
     */
    public static function transporteSolicitado($transporte, $produtor, $empresa) {
        self::getInstance();
        
        // Notificar o produtor
        if ($produtor) {
            self::send(
                $produtor['id'],
                $empresa['id'],
                'transporte_solicitado',
                '📦 Pedido Aguardando Transporte',
                "A empresa {$empresa['nome']} solicitou transporte para seu produto {$transporte['produto_nome']}.
                 \nAguardando camionista aceitar o frete.",
                'index.php?route=transportes_status'
            );
        }
        
        // Notificar a empresa (confirmação)
        self::send(
            $empresa['id'],
            $empresa['id'],
            'transporte_solicitado',
            '🚛 Transporte Solicitado!',
            "Seu transporte para o produto {$transporte['produto_nome']} foi solicitado.
             \nAguardando um camionista aceitar o frete.
             \nValor do frete: " . number_format($transporte['valor_frete'], 2) . " Kz",
            'index.php?route=transportes_status'
        );
    }
    
    /**
     * Notificar entrega confirmada
     */
    public static function entregaConfirmada($frete, $camionista, $produtor, $empresa) {
        self::getInstance();
        
        if ($produtor) {
            self::send(
                $produtor['id'],
                $camionista['id'],
                'entrega_confirmada',
                '✅ Entrega Confirmada!',
                "O camionista {$camionista['nome']} confirmou a entrega do produto {$frete['produto_nome']}.
                 \nVenda concluída com sucesso!",
                'index.php?route=pedidos'
            );
        }
        
        if ($empresa) {
            self::send(
                $empresa['id'],
                $camionista['id'],
                'entrega_confirmada',
                '✅ Produto Recebido!',
                "O produto {$frete['produto_nome']} foi entregue com sucesso pelo camionista {$camionista['nome']}.",
                'index.php?route=transportes_status'
            );
        }
    }
    
    /**
     * Buscar notificações não lidas
     */
    public static function getNaoLidas($idUsuario) {
        self::getInstance();
        return self::$notificacaoModel->getNaoLidas($idUsuario);
    }
    
    /**
     * Contar notificações não lidas
     */
    public static function countNaoLidas($idUsuario) {
        self::getInstance();
        return self::$notificacaoModel->countNaoLidas($idUsuario);
    }
}
?>