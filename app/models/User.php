<?php
require_once __DIR__ . '/../core/Model.php';

class User extends Model {
    protected $table = 'utilizadores';
    
    // Buscar por email
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }
    
    // Buscar por ID
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    // Criar novo usuário
    public function create($data) {
        $sql = "INSERT INTO {$this->table} (nome, email, senha_hash, telefone, tipo, regiao) 
                VALUES (:nome, :email, :senha_hash, :telefone, :tipo, :regiao)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'nome' => $data['nome'],
            'email' => $data['email'],
            'senha_hash' => password_hash($data['senha'], PASSWORD_DEFAULT),
            'telefone' => $data['telefone'],
            'tipo' => $data['tipo'],
            'regiao' => $data['regiao']
        ]);
    }
    
    // Atualizar reputação
    public function updateReputacao($userId, $novaReputacao) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET reputacao = :reputacao WHERE id = :id");
        return $stmt->execute(['reputacao' => $novaReputacao, 'id' => $userId]);
    }
    
    // Atualizar perfil
    public function update($id, $data) {
        $sql = "UPDATE {$this->table} SET nome = :nome, telefone = :telefone, regiao = :regiao WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'nome' => $data['nome'],
            'telefone' => $data['telefone'],
            'regiao' => $data['regiao'],
            'id' => $id
        ]);
    }
    
    /**
     * Buscar camionistas por região
     */
    public function findCamionistasByRegiao($regiao) {
        $sql = "SELECT id, nome, email, telefone, regiao, reputacao 
                FROM utilizadores 
                WHERE tipo = 'camionista' 
                AND ativo = 1 
                AND (regiao LIKE :regiao OR regiao IS NULL OR regiao = '')
                ORDER BY nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['regiao' => '%' . $regiao . '%']);
        return $stmt->fetchAll();
    }
    
    /**
     * Buscar todos os camionistas
     */
    public function findAllCamionistas() {
        $sql = "SELECT id, nome, email, telefone, regiao, reputacao 
                FROM utilizadores 
                WHERE tipo = 'camionista' 
                AND ativo = 1 
                ORDER BY nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Buscar camionistas por região específica (exata)
     */
    public function findCamionistasByRegiaoExata($regiao) {
        $sql = "SELECT id, nome, email, telefone, regiao, reputacao 
                FROM utilizadores 
                WHERE tipo = 'camionista' 
                AND ativo = 1 
                AND regiao = :regiao
                ORDER BY nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['regiao' => $regiao]);
        return $stmt->fetchAll();
    }
    
    /**
     * Contar camionistas por região
     */
    public function countCamionistasByRegiao($regiao) {
        $sql = "SELECT COUNT(*) as total 
                FROM utilizadores 
                WHERE tipo = 'camionista' 
                AND ativo = 1 
                AND (regiao LIKE :regiao OR regiao IS NULL OR regiao = '')";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['regiao' => '%' . $regiao . '%']);
        $result = $stmt->fetch();
        return $result ? (int)$result['total'] : 0;
    }
    
    /**
     * Buscar usuários por tipo
     */
    public function findByTipo($tipo) {
        $sql = "SELECT id, nome, email, telefone, regiao, reputacao 
                FROM utilizadores 
                WHERE tipo = :tipo 
                AND ativo = 1 
                ORDER BY nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['tipo' => $tipo]);
        return $stmt->fetchAll();
    }
    
    /**
     * Buscar usuários por região
     */
    public function findByRegiao($regiao) {
        $sql = "SELECT id, nome, email, telefone, tipo, regiao, reputacao 
                FROM utilizadores 
                WHERE regiao LIKE :regiao 
                AND ativo = 1 
                ORDER BY nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['regiao' => '%' . $regiao . '%']);
        return $stmt->fetchAll();
    }
    
    /**
     * Verificar se usuário é camionista
     */
    public function isCamionista($userId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM utilizadores WHERE id = :id AND tipo = 'camionista' AND ativo = 1");
        $stmt->execute(['id' => $userId]);
        $result = $stmt->fetch();
        return $result ? (int)$result['total'] > 0 : false;
    }
    
    /**
     * Verificar se usuário é produtor
     */
    public function isProdutor($userId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM utilizadores WHERE id = :id AND tipo = 'produtor' AND ativo = 1");
        $stmt->execute(['id' => $userId]);
        $result = $stmt->fetch();
        return $result ? (int)$result['total'] > 0 : false;
    }
    
    /**
     * Verificar se usuário é empresa
     */
    public function isEmpresa($userId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM utilizadores WHERE id = :id AND tipo = 'empresa' AND ativo = 1");
        $stmt->execute(['id' => $userId]);
        $result = $stmt->fetch();
        return $result ? (int)$result['total'] > 0 : false;
    }
    
    /**
     * ============================================
     * NOVOS MÉTODOS PARA NEGOCIAÇÃO COM CAMIONISTAS
     * ============================================
     */
    
    /**
     * Buscar camionistas disponíveis para frete
     */
    public function findCamionistasDisponiveis() {
        $sql = "SELECT id, nome, email, telefone, regiao, reputacao, 
                       veiculo, capacidade_ton, disponivel_para_frete
                FROM utilizadores 
                WHERE tipo = 'camionista' 
                AND ativo = 1 
                AND disponivel_para_frete = 1
                ORDER BY reputacao DESC, nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Buscar camionistas disponíveis com filtros
     */
    public function findCamionistasDisponiveisComFiltros($regiao = null, $capacidadeMinima = null) {
        $sql = "SELECT id, nome, email, telefone, regiao, reputacao, 
                       veiculo, capacidade_ton, disponivel_para_frete
                FROM utilizadores 
                WHERE tipo = 'camionista' 
                AND ativo = 1 
                AND disponivel_para_frete = 1";
        
        $params = [];
        
        if ($regiao) {
            $sql .= " AND (regiao LIKE :regiao OR regiao IS NULL OR regiao = '')";
            $params['regiao'] = '%' . $regiao . '%';
        }
        
        if ($capacidadeMinima) {
            $sql .= " AND (capacidade_ton >= :capacidade OR capacidade_ton IS NULL)";
            $params['capacidade'] = $capacidadeMinima;
        }
        
        $sql .= " ORDER BY reputacao DESC, nome ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Atualizar disponibilidade do camionista
     */
    public function atualizarDisponibilidade($userId, $disponivel) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET disponivel_para_frete = :disponivel WHERE id = :id");
        return $stmt->execute(['disponivel' => $disponivel ? 1 : 0, 'id' => $userId]);
    }
    
    /**
     * Atualizar informações do veículo do camionista
     */
    public function atualizarVeiculo($userId, $veiculo, $capacidade) {
        $sql = "UPDATE {$this->table} SET veiculo = :veiculo, capacidade_ton = :capacidade WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'veiculo' => $veiculo,
            'capacidade' => $capacidade,
            'id' => $userId
        ]);
    }
    
    /**
     * Buscar camionista com detalhes completos
     */
    public function findCamionistaCompleto($id) {
        $sql = "SELECT id, nome, email, telefone, regiao, reputacao, 
                       veiculo, capacidade_ton, disponivel_para_frete,
                       foto_perfil, created_at
                FROM utilizadores 
                WHERE id = :id 
                AND tipo = 'camionista' 
                AND ativo = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    /**
     * Contar camionistas disponíveis
     */
    public function countCamionistasDisponiveis() {
        $sql = "SELECT COUNT(*) as total 
                FROM utilizadores 
                WHERE tipo = 'camionista' 
                AND ativo = 1 
                AND disponivel_para_frete = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result ? (int)$result['total'] : 0;
    }
    
    /**
     * Buscar camionistas por reputação (melhores primeiro)
     */
    public function findCamionistasByReputacao($minReputacao = 4.0) {
        $sql = "SELECT id, nome, email, telefone, regiao, reputacao, 
                       veiculo, capacidade_ton, disponivel_para_frete
                FROM utilizadores 
                WHERE tipo = 'camionista' 
                AND ativo = 1 
                AND reputacao >= :min_reputacao
                ORDER BY reputacao DESC, nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['min_reputacao' => $minReputacao]);
        return $stmt->fetchAll();
    }
    
    /**
     * Atualizar última localização do camionista
     */
    public function atualizarLocalizacao($userId, $localizacao) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET ultima_localizacao = :localizacao WHERE id = :id");
        return $stmt->execute(['localizacao' => $localizacao, 'id' => $userId]);
    }
}
?>