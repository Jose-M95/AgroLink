<?php
require_once __DIR__ . '/../core/Model.php';

class Historico extends Model {
    protected $table = 'historico';
    
    // Registrar ação
    public function register($userId, $tipo, $descricao) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (id_utilizador, tipo_acao, descricao) 
                                    VALUES (:id, :tipo, :desc)");
        return $stmt->execute([
            'id' => $userId,
            'tipo' => $tipo,
            'desc' => $descricao
        ]);
    }
    
    // Buscar histórico do usuário
    public function getUserHistory($userId, $limit = 50) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} 
                                    WHERE id_utilizador = :id 
                                    ORDER BY created_at DESC 
                                    LIMIT :limit");
        $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>