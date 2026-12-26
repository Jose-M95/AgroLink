
<?php
require_once __DIR__ . '/../core/Model.php';

class Historico extends Model {

    protected $table = 'historico';

    // Registar uma acção, opcionalmente associada a um transporte
    public function register($userId, $tipo, $descricao, $transporteId = null) {

        $sql = "INSERT INTO {$this->table}
                (id_utilizador, id_transporte, tipo_acao, descricao)
                VALUES
                (:id_utilizador, :id_transporte, :tipo_acao, :descricao)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id_utilizador' => $userId,
            'id_transporte' => $transporteId,
            'tipo_acao' => $tipo,
            'descricao' => $descricao
        ]);
    }

    // Buscar histórico de um utilizador
    public function getUserHistory($userId, $limit = 50) {

        $limit = max(1, min((int)$limit, 200));

        $sql = "SELECT *
                FROM {$this->table}
                WHERE id_utilizador = :id
                ORDER BY created_at DESC
                LIMIT :limite";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limite', $limit, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Buscar histórico de um transporte
    public function getTransportHistory($transporteId, $limit = 50) {

        $limit = max(1, min((int)$limit, 200));

        $sql = "SELECT
                    h.id,
                    h.id_utilizador,
                    h.id_transporte,
                    h.tipo_acao,
                    h.descricao,
                    h.created_at,
                    u.nome AS utilizador_nome

                FROM {$this->table} h

                LEFT JOIN utilizadores u
                    ON h.id_utilizador = u.id

                WHERE h.id_transporte = :transporte_id

                ORDER BY h.created_at DESC, h.id DESC

                LIMIT :limite";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':transporte_id', $transporteId, PDO::PARAM_INT);
        $stmt->bindValue(':limite', $limit, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll();
    }
}
?>
