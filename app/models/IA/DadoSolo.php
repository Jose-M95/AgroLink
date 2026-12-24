<?php
require_once __DIR__ . '/../core/Model.php';

class DadoSolo extends Model {
    protected $table = 'dados_solo';
    
    /**
     * Buscar último dado de solo do produtor
     */
    public function getLastByProdutor($produtorId) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id_produtor = :id ORDER BY data_coleta DESC LIMIT 1");
        $stmt->execute(['id' => $produtorId]);
        return $stmt->fetch();
    }
}
?>