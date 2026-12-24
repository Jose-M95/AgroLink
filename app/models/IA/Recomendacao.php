<?php
require_once __DIR__ . '/../core/Model.php';

class Recomendacao extends Model {
    protected $table = 'recomendacoes';
    
    /**
     * Buscar recomendações do produtor
     */
    public function getRecomendacoes($produtorId) {
        $sql = "SELECT r.*, c.nome as cultura_nome, c.tipo, c.imagem, c.ciclo_dias, c.preco_medio
                FROM {$this->table} r
                JOIN culturas c ON r.id_cultura = c.id
                WHERE r.id_produtor = :id
                ORDER BY r.pontuacao DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $produtorId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Buscar recomendação por ID
     */
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
}
?>