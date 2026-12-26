<?php
require_once __DIR__ . '/../core/Model.php';

class Produto extends Model {
    protected $table = 'produtos';
    
    // Criar produto
    public function create($data) {
        $sql = "INSERT INTO {$this->table} (id_produtor, nome, descricao, preco_ton, quantidade_ton, regiao, categoria) 
                VALUES (:id_produtor, :nome, :descricao, :preco_ton, :quantidade_ton, :regiao, :categoria)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id_produtor' => $data['id_produtor'],
            'nome' => $data['nome'],
            'descricao' => $data['descricao'],
            'preco_ton' => $data['preco_ton'],
            'quantidade_ton' => $data['quantidade_ton'],
            'regiao' => $data['regiao'],
            'categoria' => $data['categoria']
        ]);
    }
    
    // Atualizar produto
    public function update($id, $data) {
        $sql = "UPDATE {$this->table} SET nome = :nome, descricao = :descricao, 
                preco_ton = :preco_ton, quantidade_ton = :quantidade_ton, 
                regiao = :regiao, categoria = :categoria WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(array_merge($data, ['id' => $id]));
    }
    
    // Buscar produtos do produtor
    public function findByProdutor($produtorId) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id_produtor = :id ORDER BY created_at DESC");
        $stmt->execute(['id' => $produtorId]);
        return $stmt->fetchAll();
    }
    
    // Buscar produtos disponíveis com filtros
    public function findDisponiveis($filtros = []) {
        $sql = "SELECT p.*, u.nome as produtor_nome, u.regiao as produtor_regiao, u.reputacao, u.telefone as produtor_telefone
                FROM {$this->table} p 
                JOIN utilizadores u ON p.id_produtor = u.id 
                WHERE p.status = 'disponivel' AND p.quantidade_ton > 0";
        
        $params = [];
        
        if (!empty($filtros['regiao'])) {
            $sql .= " AND (p.regiao LIKE :regiao OR u.regiao LIKE :regiao)";
            $params['regiao'] = '%' . $filtros['regiao'] . '%';
        }
        if (!empty($filtros['categoria'])) {
            $sql .= " AND p.categoria = :categoria";
            $params['categoria'] = $filtros['categoria'];
        }
        if (!empty($filtros['min_preco'])) {
            $sql .= " AND p.preco_ton >= :min_preco";
            $params['min_preco'] = $filtros['min_preco'];
        }
        if (!empty($filtros['max_preco'])) {
            $sql .= " AND p.preco_ton <= :max_preco";
            $params['max_preco'] = $filtros['max_preco'];
        }
        
        $sql .= " ORDER BY p.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
// Diminuir estoque
public function diminuirEstoque($id, $quantidade) {

    if (!is_numeric($quantidade) || $quantidade <= 0) {
        return false;
    }

    $sql = "UPDATE {$this->table}
            SET quantidade_ton = quantidade_ton - :quantidade
            WHERE id = :id
            AND quantidade_ton >= :quantidade_verificar";

    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
        'quantidade' => $quantidade,
        'id' => $id,
        'quantidade_verificar' => $quantidade
    ]);
 }

}?>