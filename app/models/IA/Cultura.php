<?php
require_once __DIR__ . '/../core/Model.php';

class Cultura extends Model {
    protected $table = 'culturas';
    
    /**
     * Buscar todas as culturas ativas
     */
    public function findAllAtivas() {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE ativo = 1 ORDER BY nome ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Buscar cultura por ID
     */
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
}
?>