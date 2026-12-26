
<?php
require_once __DIR__ . '/../core/Model.php';

class Transporte extends Model {

    protected $table = 'transportes';

    // Criar frete público, ainda sem camionista atribuído
    public function create($data) {

        $sql = "INSERT INTO {$this->table}
                (id_pedido, id_empresa, id_produtor, origem, destino,
                 data_retirada, valor_frete)
                VALUES
                (:id_pedido, :id_empresa, :id_produtor, :origem, :destino,
                 :data_retirada, :valor_frete)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id_pedido' => $data['id_pedido'],
            'id_empresa' => $data['id_empresa'],
            'id_produtor' => $data['id_produtor'],
            'origem' => $data['origem'],
            'destino' => $data['destino'],
            'data_retirada' => !empty($data['data_retirada'])
                ? $data['data_retirada'] : null,
            'valor_frete' => $data['valor_frete']
        ]);
    }

    // Criar proposta e devolver directamente o ID do transporte criado
    public function createProposta($data) {

        $sql = "INSERT INTO {$this->table}
                (id_pedido, id_empresa, id_produtor, id_camionista,
                 origem, destino, data_retirada, valor_frete, status)
                VALUES
                (:id_pedido, :id_empresa, :id_produtor, :id_camionista,
                 :origem, :destino, :data_retirada, :valor_frete, 'aguardando')";

        $stmt = $this->db->prepare($sql);

        $executado = $stmt->execute([
            'id_pedido' => $data['id_pedido'],
            'id_empresa' => $data['id_empresa'],
            'id_produtor' => $data['id_produtor'],
            'id_camionista' => $data['id_camionista'],
            'origem' => $data['origem'],
            'destino' => $data['destino'],
            'data_retirada' => !empty($data['data_retirada'])
                ? $data['data_retirada'] : null,
            'valor_frete' => $data['valor_frete']
        ]);

        if (!$executado) {
            return false;
        }

        $id = (int)$this->db->lastInsertId();

        return $id > 0 ? $id : false;
    }

    // Actualizar estado de um transporte
    public function updateStatus($id, $status, $camionistaId = null) {

        if ($status === 'aceito' && $camionistaId !== null) {
            return $this->aceitarProposta($id, $camionistaId);
        }

        $sql = "UPDATE {$this->table}
                SET status = :status, updated_at = NOW()
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'status' => $status,
            'id' => $id
        ]);
    }

    // Aceitar proposta de forma segura
    public function aceitarProposta($id, $camionistaId) {

        $sql = "UPDATE {$this->table}
                SET status = 'aceito',
                    id_camionista = :camionista_id,
                    updated_at = NOW()
                WHERE id = :id
                AND status = 'aguardando'
                AND (
                    id_camionista IS NULL
                    OR id_camionista = :camionista_verificacao
                )";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'camionista_id' => $camionistaId,
            'id' => $id,
            'camionista_verificacao' => $camionistaId
        ]);

        return $stmt->rowCount() > 0;
    }

    // Buscar fretes públicos disponíveis
    public function findFretesDisponiveis($regiao = null) {

        $sql = "SELECT t.*,
                       p.id AS pedido_id,
                       p.quantidade_solicitada,
                       p.valor_total,
                       prod.nome AS produto_nome,
                       u_produtor.nome AS produtor_nome,
                       u_produtor.telefone AS produtor_telefone,
                       u_empresa.nome AS empresa_nome,
                       u_empresa.telefone AS empresa_telefone
                FROM {$this->table} t
                JOIN pedidos p ON t.id_pedido = p.id
                JOIN produtos prod ON p.id_produto = prod.id
                JOIN utilizadores u_produtor ON t.id_produtor = u_produtor.id
                JOIN utilizadores u_empresa ON t.id_empresa = u_empresa.id
                WHERE t.status = 'aguardando'
                AND t.id_camionista IS NULL";

        if ($regiao) {
            $sql .= " AND (t.origem LIKE :regiao OR t.destino LIKE :regiao)";
        }

        $sql .= " ORDER BY t.created_at DESC";

        $stmt = $this->db->prepare($sql);

        if ($regiao) {
            $stmt->execute([
                'regiao' => "%{$regiao}%"
            ]);
        } else {
            $stmt->execute();
        }

        return $stmt->fetchAll();
    }

    // Buscar fretes e propostas de um camionista
    public function findByCamionista($camionistaId) {

        $sql = "SELECT t.*,
                       p.quantidade_solicitada,
                       p.valor_total,
                       prod.nome AS produto_nome,
                       u_produtor.nome AS produtor_nome,
                       u_produtor.telefone AS produtor_telefone,
                       u_empresa.nome AS empresa_nome,
                       u_empresa.telefone AS empresa_telefone
                FROM {$this->table} t
                JOIN pedidos p ON t.id_pedido = p.id
                JOIN produtos prod ON p.id_produto = prod.id
                JOIN utilizadores u_produtor ON t.id_produtor = u_produtor.id
                JOIN utilizadores u_empresa ON t.id_empresa = u_empresa.id
                WHERE t.id_camionista = :id
                ORDER BY t.created_at DESC";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id' => $camionistaId
        ]);

        return $stmt->fetchAll();
    }

    // Buscar transporte activo por pedido
    // Propostas canceladas não bloqueiam novas negociações
    public function findByPedido($pedidoId) {

        $sql = "SELECT *
                FROM {$this->table}
                WHERE id_pedido = :id
                AND status <> 'cancelado'
                ORDER BY id DESC
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id' => $pedidoId
        ]);

        return $stmt->fetch();
    }

    // Buscar transporte por ID
    public function findById($id) {

        $stmt = $this->db->prepare(
            "SELECT *
             FROM {$this->table}
             WHERE id = :id
             LIMIT 1"
        );

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch();
    }

    // Buscar transportes da empresa com contactos e dados do pedido
    public function findByEmpresa($empresaId) {

        $sql = "SELECT t.*,
                       p.id AS pedido_id,
                       p.quantidade_solicitada,
                       p.valor_total,
                       prod.nome AS produto_nome,

                       u_camionista.nome AS camionista_nome,
                       u_camionista.telefone AS camionista_telefone,

                       u_produtor.nome AS produtor_nome,
                       u_produtor.telefone AS produtor_telefone,

                       u_empresa.nome AS empresa_nome,
                       u_empresa.telefone AS empresa_telefone

                FROM {$this->table} t

                JOIN pedidos p ON t.id_pedido = p.id
                JOIN produtos prod ON p.id_produto = prod.id

                JOIN utilizadores u_produtor
                    ON t.id_produtor = u_produtor.id

                JOIN utilizadores u_empresa
                    ON t.id_empresa = u_empresa.id

                LEFT JOIN utilizadores u_camionista
                    ON t.id_camionista = u_camionista.id

                WHERE t.id_empresa = :id

                ORDER BY t.created_at DESC";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id' => $empresaId
        ]);

        return $stmt->fetchAll();
    }

    // Buscar transportes do produtor com contactos e dados do pedido
    public function findByProdutor($produtorId) {

        $sql = "SELECT t.*,
                       p.id AS pedido_id,
                       p.quantidade_solicitada,
                       p.valor_total,
                       prod.nome AS produto_nome,

                       u_camionista.nome AS camionista_nome,
                       u_camionista.telefone AS camionista_telefone,

                       u_empresa.nome AS empresa_nome,
                       u_empresa.telefone AS empresa_telefone,

                       u_produtor.nome AS produtor_nome,
                       u_produtor.telefone AS produtor_telefone

                FROM {$this->table} t

                JOIN pedidos p ON t.id_pedido = p.id
                JOIN produtos prod ON p.id_produto = prod.id

                JOIN utilizadores u_empresa
                    ON t.id_empresa = u_empresa.id

                JOIN utilizadores u_produtor
                    ON t.id_produtor = u_produtor.id

                LEFT JOIN utilizadores u_camionista
                    ON t.id_camionista = u_camionista.id

                WHERE t.id_produtor = :id

                ORDER BY t.created_at DESC";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id' => $produtorId
        ]);

        return $stmt->fetchAll();
    }

    // Contar fretes públicos disponíveis
    public function countDisponiveis() {

        $stmt = $this->db->prepare(
            "SELECT COUNT(*) AS total
             FROM {$this->table}
             WHERE status = 'aguardando'
             AND id_camionista IS NULL"
        );

        $stmt->execute();

        $result = $stmt->fetch();

        return $result ? (int)$result['total'] : 0;
    }

    // Contar transportes e propostas do camionista
    public function countByCamionista($camionistaId) {

        $stmt = $this->db->prepare(
            "SELECT COUNT(*) AS total
             FROM {$this->table}
             WHERE id_camionista = :id"
        );

        $stmt->execute([
            'id' => $camionistaId
        ]);

        $result = $stmt->fetch();

        return $result ? (int)$result['total'] : 0;
    }

    // Verificar se o camionista tem transporte activo
    public function camionistaTemTransporteAtivo($camionistaId) {

        $sql = "SELECT COUNT(*) AS total
                FROM {$this->table}
                WHERE id_camionista = :id
                AND status IN ('aceito', 'em_rota')";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id' => $camionistaId
        ]);

        $result = $stmt->fetch();

        return $result ? (int)$result['total'] > 0 : false;
    }
}
?>
