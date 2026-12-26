
<?php
require_once __DIR__ . '/../core/Model.php';

class Pedido extends Model {
    protected $table = 'pedidos';

    // Criar pedido
    public function create($data) {
        $sql = "INSERT INTO {$this->table} (id_empresa, id_produto, quantidade_solicitada, valor_total, observacao)
                VALUES (:id_empresa, :id_produto, :quantidade, :valor_total, :observacao)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id_empresa' => $data['id_empresa'],
            'id_produto' => $data['id_produto'],
            'quantidade' => $data['quantidade'],
            'valor_total' => $data['valor_total'],
            'observacao' => $data['observacao'] ?? null
        ]);
    }

    // Obter último ID inserido
    public function getLastInsertId() {
        return $this->db->lastInsertId();
    }

    // Buscar pedido por ID
    public function findById($id) {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1"
        );

        $stmt->execute(['id' => $id]);

        $result = $stmt->fetch();

        return $result ? $result : null;
    }

    // Obter ID do produtor através do produto associado ao pedido
    public function getProdutorId($pedidoId) {
        $sql = "SELECT prod.id_produtor
                FROM {$this->table} p
                INNER JOIN produtos prod ON p.id_produto = prod.id
                WHERE p.id = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $pedidoId]);

        $result = $stmt->fetch();

        return $result ? (int) $result['id_produtor'] : null;
    }

    // Atualizar status
    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table}
             SET status = :status, updated_at = NOW()
             WHERE id = :id"
        );

        return $stmt->execute([
            'status' => $status,
            'id' => $id
        ]);
    }

    // Buscar pedido com detalhes
    public function findByIdWithDetails($id) {
        $sql = "SELECT p.*,
                       prod.nome as produto_nome,
                       prod.preco_ton,
                       prod.id_produtor,
                       prod.quantidade_ton as produto_estoque,
                       u_produtor.nome as produtor_nome,
                       u_produtor.telefone as produtor_telefone,
                       u_produtor.regiao as produtor_regiao,
                       u_produtor.email as produtor_email,
                       u_empresa.nome as empresa_nome,
                       u_empresa.telefone as empresa_telefone,
                       u_empresa.email as empresa_email
                FROM {$this->table} p
                JOIN produtos prod ON p.id_produto = prod.id
                JOIN utilizadores u_produtor ON prod.id_produtor = u_produtor.id
                JOIN utilizadores u_empresa ON p.id_empresa = u_empresa.id
                WHERE p.id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    // Buscar pedidos da empresa
    public function findByEmpresa($empresaId) {
        $sql = "SELECT p.*, prod.nome as produto_nome, u.nome as produtor_nome
                FROM {$this->table} p
                JOIN produtos prod ON p.id_produto = prod.id
                JOIN utilizadores u ON prod.id_produtor = u.id
                WHERE p.id_empresa = :id
                ORDER BY p.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $empresaId]);

        return $stmt->fetchAll();
    }

    // Buscar pedidos do produtor
    public function findByProdutor($produtorId) {
        $sql = "SELECT p.*, prod.nome as produto_nome, u.nome as empresa_nome
                FROM {$this->table} p
                JOIN produtos prod ON p.id_produto = prod.id
                JOIN utilizadores u ON p.id_empresa = u.id
                WHERE prod.id_produtor = :id
                ORDER BY p.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $produtorId]);

        return $stmt->fetchAll();
    }

    // Buscar pedidos por status
    public function findByStatus($status) {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table}
             WHERE status = :status
             ORDER BY created_at DESC"
        );

        $stmt->execute(['status' => $status]);

        return $stmt->fetchAll();
    }

    // Buscar pedidos do produtor por status
    public function findByProdutorAndStatus($produtorId, $status) {
        $sql = "SELECT p.*, prod.nome as produto_nome, u.nome as empresa_nome
                FROM {$this->table} p
                JOIN produtos prod ON p.id_produto = prod.id
                JOIN utilizadores u ON p.id_empresa = u.id
                WHERE prod.id_produtor = :id AND p.status = :status
                ORDER BY p.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $produtorId,
            'status' => $status
        ]);

        return $stmt->fetchAll();
    }

    // Buscar pedidos da empresa por status
    public function findByEmpresaAndStatus($empresaId, $status) {
        $sql = "SELECT p.*, prod.nome as produto_nome, u.nome as produtor_nome
                FROM {$this->table} p
                JOIN produtos prod ON p.id_produto = prod.id
                JOIN utilizadores u ON prod.id_produtor = u.id
                WHERE p.id_empresa = :id AND p.status = :status
                ORDER BY p.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $empresaId,
            'status' => $status
        ]);

        return $stmt->fetchAll();
    }

    // Contar todos os pedidos do sistema
    public function countAll() {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) as total FROM {$this->table}"
        );

        $stmt->execute();
        $result = $stmt->fetch();

        return $result ? (int) $result['total'] : 0;
    }

    // Contar pedidos por status
    public function countByStatus($status) {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) as total FROM {$this->table}
             WHERE status = :status"
        );

        $stmt->execute(['status' => $status]);
        $result = $stmt->fetch();

        return $result ? (int) $result['total'] : 0;
    }

    // Contar vendas do produtor
    public function countVendasByProdutor($produtorId) {
        $sql = "SELECT COUNT(*) as total
                FROM {$this->table} p
                JOIN produtos prod ON p.id_produto = prod.id
                WHERE prod.id_produtor = :id
                AND p.status = 'entregue'";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $produtorId]);

        $result = $stmt->fetch();

        return $result ? (int) $result['total'] : 0;
    }

    // Contar pedidos pendentes do produtor
    public function countPendentesByProdutor($produtorId) {
        $sql = "SELECT COUNT(*) as total
                FROM {$this->table} p
                JOIN produtos prod ON p.id_produto = prod.id
                WHERE prod.id_produtor = :id
                AND p.status IN ('pendente', 'aprovado', 'em_transporte')";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $produtorId]);

        $result = $stmt->fetch();

        return $result ? (int) $result['total'] : 0;
    }

    // Contar compras da empresa
    public function countComprasByEmpresa($empresaId) {
        $sql = "SELECT COUNT(*) as total
                FROM {$this->table}
                WHERE id_empresa = :id
                AND status = 'entregue'";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $empresaId]);

        $result = $stmt->fetch();

        return $result ? (int) $result['total'] : 0;
    }

    // Contar pedidos ativos da empresa
    public function countAtivosByEmpresa($empresaId) {
        $sql = "SELECT COUNT(*) as total
                FROM {$this->table}
                WHERE id_empresa = :id
                AND status IN ('pendente', 'aprovado', 'em_transporte')";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $empresaId]);

        $result = $stmt->fetch();

        return $result ? (int) $result['total'] : 0;
    }

    // Calcular valor total de vendas do produtor
    public function sumVendasByProdutor($produtorId) {
        $sql = "SELECT SUM(p.valor_total) as total
                FROM {$this->table} p
                JOIN produtos prod ON p.id_produto = prod.id
                WHERE prod.id_produtor = :id
                AND p.status = 'entregue'";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $produtorId]);

        $result = $stmt->fetch();

        return $result ? (float) $result['total'] : 0;
    }

    // Verificar se pedido pertence a um usuário
    public function belongsToUser($pedidoId, $userId) {
        $sql = "SELECT COUNT(*) as total
                FROM {$this->table} p
                INNER JOIN produtos prod ON p.id_produto = prod.id
                WHERE p.id = :pedido
                AND (
                    p.id_empresa = :user_empresa
                    OR prod.id_produtor = :user_produtor
                )";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'pedido' => $pedidoId,
            'user_empresa' => $userId,
            'user_produtor' => $userId
        ]);

        $result = $stmt->fetch();

        return $result ? (int) $result['total'] > 0 : false;
    }
}
?>
