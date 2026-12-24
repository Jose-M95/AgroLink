<?php
require_once __DIR__ . '/../core/Model.php';

class Notificacao extends Model {
    protected $table = 'notificacoes';
    
    /**
     * Criar uma nova notificação
     */
    public function criar($idUsuario, $idRemetente, $tipo, $titulo, $mensagem, $link = null) {
        $sql = "INSERT INTO {$this->table} (id_usuario, id_remetente, tipo, titulo, mensagem, link) 
                VALUES (:id_usuario, :id_remetente, :tipo, :titulo, :mensagem, :link)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id_usuario' => $idUsuario,
            'id_remetente' => $idRemetente,
            'tipo' => $tipo,
            'titulo' => $titulo,
            'mensagem' => $mensagem,
            'link' => $link
        ]);
    }
    
    /**
     * Buscar notificações não lidas de um usuário
     */
    public function getNaoLidas($idUsuario, $limite = 20) {
        $sql = "SELECT n.*, u.nome as remetente_nome, u.foto_perfil as remetente_foto
                FROM {$this->table} n
                JOIN utilizadores u ON n.id_remetente = u.id
                WHERE n.id_usuario = :id_usuario AND n.lida = 0
                ORDER BY n.created_at DESC
                LIMIT :limite";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id_usuario', $idUsuario, PDO::PARAM_INT);
        $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Buscar todas as notificações de um usuário
     */
    public function getTodas($idUsuario, $limite = 50) {
        $sql = "SELECT n.*, u.nome as remetente_nome, u.foto_perfil as remetente_foto
                FROM {$this->table} n
                JOIN utilizadores u ON n.id_remetente = u.id
                WHERE n.id_usuario = :id_usuario
                ORDER BY n.created_at DESC
                LIMIT :limite";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id_usuario', $idUsuario, PDO::PARAM_INT);
        $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Buscar notificações por tipo
     */
    public function getByTipo($idUsuario, $tipo) {
        $sql = "SELECT n.*, u.nome as remetente_nome
                FROM {$this->table} n
                JOIN utilizadores u ON n.id_remetente = u.id
                WHERE n.id_usuario = :id_usuario AND n.tipo = :tipo
                ORDER BY n.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_usuario' => $idUsuario, 'tipo' => $tipo]);
        return $stmt->fetchAll();
    }
    
    /**
     * Marcar notificação como lida
     */
    public function marcarComoLida($idNotificacao, $idUsuario) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET lida = 1, lida_em = NOW() WHERE id = :id AND id_usuario = :usuario");
        return $stmt->execute(['id' => $idNotificacao, 'usuario' => $idUsuario]);
    }
    
    /**
     * Marcar todas as notificações como lidas
     */
    public function marcarTodasComoLidas($idUsuario) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET lida = 1, lida_em = NOW() WHERE id_usuario = :usuario AND lida = 0");
        return $stmt->execute(['usuario' => $idUsuario]);
    }
    
    /**
     * Contar notificações não lidas
     */
    public function countNaoLidas($idUsuario) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM {$this->table} WHERE id_usuario = :usuario AND lida = 0");
        $stmt->execute(['usuario' => $idUsuario]);
        $result = $stmt->fetch();
        return $result ? (int)$result['total'] : 0;
    }
    
    /**
     * Buscar camionistas de uma região para notificar
     */
    public function getCamionistasPorRegiao($regiao) {
        $sql = "SELECT id, nome, email, telefone, regiao 
                FROM utilizadores 
                WHERE tipo = 'camionista' AND ativo = 1 
                AND (regiao LIKE :regiao OR regiao IS NULL)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['regiao' => '%' . $regiao . '%']);
        return $stmt->fetchAll();
    }
    
    /**
     * Deletar notificações antigas
     */
    public function deletarAntigas() {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)");
        return $stmt->execute();
    }
}
?>