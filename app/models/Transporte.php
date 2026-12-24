<?php
require_once __DIR__ . '/../core/Model.php';

class Transporte extends Model {
    protected $table = 'transportes';
    
    // Criar transporte
    public function create($data) {
        $sql = "INSERT INTO {$this->table} (id_pedido, id_empresa, id_produtor, origem, destino, data_retirada, valor_frete) 
                VALUES (:id_pedido, :id_empresa, :id_produtor, :origem, :destino, :data_retirada, :valor_frete)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id_pedido' => $data['id_pedido'],
            'id_empresa' => $data['id_empresa'],
            'id_produtor' => $data['id_produtor'],
            'origem' => $data['origem'],
            'destino' => $data['destino'],
            'data_retirada' => $data['data_retirada'],
            'valor_frete' => $data['valor_frete']
        ]);
    }
    
    // Atualizar status
    public function updateStatus($id, $status, $camionistaId = null) {
        $sql = "UPDATE {$this->table} SET status = :status, updated_at = NOW()";
        $params = ['status' => $status, 'id' => $id];
        
        if ($camionistaId && $status == 'aceito') {
            $sql .= ", id_camionista = :camionista_id";
            $params['camionista_id'] = $camionistaId;
        }
        
        $sql .= " WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
    
    // Buscar fretes disponíveis
    public function findFretesDisponiveis($regiao = null) {
        $sql = "SELECT t.*, 
                       p.id as pedido_id, p.quantidade_solicitada, p.valor_total,
                       prod.nome as produto_nome,
                       u_produtor.nome as produtor_nome, u_produtor.telefone as produtor_telefone,
                       u_empresa.nome as empresa_nome
                FROM {$this->table} t
                JOIN pedidos p ON t.id_pedido = p.id
                JOIN produtos prod ON p.id_produto = prod.id
                JOIN utilizadores u_produtor ON t.id_produtor = u_produtor.id
                JOIN utilizadores u_empresa ON t.id_empresa = u_empresa.id
                WHERE t.status = 'aguardando'";
        
        if ($regiao) {
            $sql .= " AND (t.origem LIKE :regiao OR t.destino LIKE :regiao)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['regiao' => "%$regiao%"]);
        } else {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
        }
        
        return $stmt->fetchAll();
    }
    
    // Buscar fretes do camionista
    public function findByCamionista($camionistaId) {
        $sql = "SELECT t.*, 
                       p.quantidade_solicitada,
                       prod.nome as produto_nome,
                       u_produtor.nome as produtor_nome,
                       u_empresa.nome as empresa_nome
                FROM {$this->table} t
                JOIN pedidos p ON t.id_pedido = p.id
                JOIN produtos prod ON p.id_produto = prod.id
                JOIN utilizadores u_produtor ON t.id_produtor = u_produtor.id
                JOIN utilizadores u_empresa ON t.id_empresa = u_empresa.id
                WHERE t.id_camionista = :id
                ORDER BY t.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $camionistaId]);
        return $stmt->fetchAll();
    }
    
    // Buscar transporte por pedido
    public function findByPedido($pedidoId) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id_pedido = :id LIMIT 1");
        $stmt->execute(['id' => $pedidoId]);
        return $stmt->fetch();
    }
    
    // Buscar transportes da empresa
    public function findByEmpresa($empresaId) {
        $sql = "SELECT t.*, p.id as pedido_id, prod.nome as produto_nome,
                       u_camionista.nome as camionista_nome,
                       u_produtor.nome as produtor_nome
                FROM {$this->table} t
                JOIN pedidos p ON t.id_pedido = p.id
                JOIN produtos prod ON p.id_produto = prod.id
                JOIN utilizadores u_produtor ON t.id_produtor = u_produtor.id
                LEFT JOIN utilizadores u_camionista ON t.id_camionista = u_camionista.id
                WHERE t.id_empresa = :id
                ORDER BY t.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $empresaId]);
        return $stmt->fetchAll();
    }
    
    // Buscar transportes do produtor
    public function findByProdutor($produtorId) {
        $sql = "SELECT t.*, p.id as pedido_id, prod.nome as produto_nome,
                       u_camionista.nome as camionista_nome,
                       u_empresa.nome as empresa_nome
                FROM {$this->table} t
                JOIN pedidos p ON t.id_pedido = p.id
                JOIN produtos prod ON p.id_produto = prod.id
                JOIN utilizadores u_empresa ON t.id_empresa = u_empresa.id
                LEFT JOIN utilizadores u_camionista ON t.id_camionista = u_camionista.id
                WHERE t.id_produtor = :id
                ORDER BY t.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $produtorId]);
        return $stmt->fetchAll();
    }
    
    // Contar fretes disponíveis
    public function countDisponiveis() {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM {$this->table} WHERE status = 'aguardando'");
        $stmt->execute();
        $result = $stmt->fetch();
        return $result ? $result['total'] : 0;
    }
    
    // Contar fretes do camionista
    public function countByCamionista($camionistaId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM {$this->table} WHERE id_camionista = :id");
        $stmt->execute(['id' => $camionistaId]);
        $result = $stmt->fetch();
        return $result ? $result['total'] : 0;
    }
}
?>