<?php
require_once __DIR__ . '/../core/Model.php';

class Mensagem extends Model {
    protected $table = 'mensagens';
    
    /**
     * Enviar mensagem
     */
    public function send($remetenteId, $destinatarioId, $conteudo) {
        if (!$remetenteId || !$destinatarioId || empty($conteudo)) {
            return false;
        }
        
        try {
            $stmt = $this->db->prepare("INSERT INTO mensagens (id_remetente, id_destinatario, conteudo) 
                                        VALUES (:remetente, :destinatario, :conteudo)");
            return $stmt->execute([
                ':remetente' => $remetenteId,
                ':destinatario' => $destinatarioId,
                ':conteudo' => $conteudo
            ]);
        } catch (PDOException $e) {
            error_log("Erro ao enviar mensagem: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Buscar conversa entre dois usuários
     */
    public function getConversation($user1Id, $user2Id) {
        if (!$user1Id || !$user2Id) {
            return [];
        }
        
        $user1 = (int)$user1Id;
        $user2 = (int)$user2Id;
        
        $sql = "SELECT m.*, u.nome as remetente_nome
                FROM mensagens m
                JOIN utilizadores u ON m.id_remetente = u.id
                WHERE (m.id_remetente = ? AND m.id_destinatario = ?)
                   OR (m.id_remetente = ? AND m.id_destinatario = ?)
                ORDER BY m.created_at ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$user1, $user2, $user2, $user1]);
        return $stmt->fetchAll();
    }
    
    /**
     * Buscar novas mensagens (após um ID) - PARA POLLING
     */
    public function getNovasMensagens($userId, $contatoId, $lastId = 0) {
        if (!$userId || !$contatoId) {
            return [];
        }
        
        $user = (int)$userId;
        $contato = (int)$contatoId;
        $last = (int)$lastId;
        
        $sql = "SELECT m.*, u.nome as remetente_nome
                FROM mensagens m
                JOIN utilizadores u ON m.id_remetente = u.id
                WHERE ((m.id_remetente = ? AND m.id_destinatario = ?)
                   OR (m.id_remetente = ? AND m.id_destinatario = ?))
                   AND m.id > ?
                ORDER BY m.created_at ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$user, $contato, $contato, $user, $last]);
        return $stmt->fetchAll();
    }
    
    /**
     * Marcar mensagem como lida
     */
    public function markAsRead($mensagemId) {
        if (!$mensagemId) {
            return false;
        }
        
        $id = (int)$mensagemId;
        $stmt = $this->db->prepare("UPDATE mensagens SET lida = 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    /**
     * Marcar todas as mensagens de um remetente como lidas
     */
    public function markAllAsRead($destinatarioId, $remetenteId) {
        if (!$destinatarioId || !$remetenteId) {
            return false;
        }
        
        $destinatario = (int)$destinatarioId;
        $remetente = (int)$remetenteId;
        
        $stmt = $this->db->prepare("UPDATE mensagens SET lida = 1 
                                    WHERE id_destinatario = ? AND id_remetente = ? AND lida = 0");
        return $stmt->execute([$destinatario, $remetente]);
    }
    
    /**
     * Contar mensagens não lidas
     */
    public function getUnreadCount($userId) {
        if (!$userId) {
            return 0;
        }
        
        try {
            $id = (int)$userId;
            $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM mensagens 
                                        WHERE id_destinatario = ? AND lida = 0");
            $stmt->execute([$id]);
            $result = $stmt->fetch();
            return $result ? (int)$result['total'] : 0;
        } catch (PDOException $e) {
            return 0;
        }
    }
    
    /**
     * Buscar últimas conversas
     */
    public function getLastConversations($userId) {
        if (!$userId) {
            return [];
        }
        
        $user = (int)$userId;
        
        $sql = "SELECT 
                    CASE 
                        WHEN m.id_remetente = ? THEN m.id_destinatario
                        ELSE m.id_remetente
                    END as contato_id,
                    u.nome as contato_nome,
                    u.tipo as contato_tipo,
                    MAX(m.created_at) as ultima_mensagem,
                    (SELECT conteudo FROM mensagens m2 
                     WHERE (m2.id_remetente = contato_id AND m2.id_destinatario = ?)
                        OR (m2.id_remetente = ? AND m2.id_destinatario = contato_id)
                     ORDER BY m2.created_at DESC LIMIT 1) as ultimo_conteudo,
                    (SELECT COUNT(*) FROM mensagens m3 
                     WHERE m3.id_destinatario = ? AND m3.id_remetente = contato_id AND m3.lida = 0) as nao_lidas
                FROM mensagens m
                JOIN utilizadores u ON (u.id = m.id_remetente OR u.id = m.id_destinatario)
                WHERE (m.id_remetente = ? OR m.id_destinatario = ?) AND u.id != ?
                GROUP BY contato_id
                ORDER BY ultima_mensagem DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$user, $user, $user, $user, $user, $user, $user]);
        return $stmt->fetchAll();
    }
}
?>