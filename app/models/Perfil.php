<?php
require_once __DIR__ . '/../core/Model.php';

class Perfil extends Model {
    protected $table = 'utilizadores';
    
    // Buscar perfil do usuário
    public function getPerfil($userId) {
        $stmt = $this->db->prepare("SELECT * FROM utilizadores WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $userId]);
        return $stmt->fetch();
    }
    
    // Atualizar perfil
    public function updatePerfil($userId, $data) {
        $sql = "UPDATE utilizadores SET 
                    nome = :nome,
                    telefone = :telefone,
                    regiao = :regiao,
                    bio = :bio,
                    endereco = :endereco
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'nome' => $data['nome'],
            'telefone' => $data['telefone'],
            'regiao' => $data['regiao'],
            'bio' => $data['bio'],
            'endereco' => $data['endereco'],
            'id' => $userId
        ]);
    }
    
    // Atualizar foto de perfil
    public function updateFoto($userId, $fotoPath) {
        $stmt = $this->db->prepare("UPDATE utilizadores SET foto_perfil = :foto WHERE id = :id");
        return $stmt->execute(['foto' => $fotoPath, 'id' => $userId]);
    }
    
    // Atualizar senha
    public function updateSenha($userId, $novaSenhaHash) {
        $stmt = $this->db->prepare("UPDATE utilizadores SET senha_hash = :senha WHERE id = :id");
        return $stmt->execute(['senha' => $novaSenhaHash, 'id' => $userId]);
    }
    
    // Verificar senha atual
    public function verifySenha($userId, $senhaAtual) {
        $stmt = $this->db->prepare("SELECT senha_hash FROM utilizadores WHERE id = :id");
        $stmt->execute(['id' => $userId]);
        $user = $stmt->fetch();
        return password_verify($senhaAtual, $user['senha_hash']);
    }
    
    // Contar produtos do produtor
    public function countProdutos($userId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM produtos WHERE id_produtor = :id");
        $stmt->execute(['id' => $userId]);
        return $stmt->fetch()['total'];
    }
    
    // Contar vendas do produtor
    public function countVendas($userId) {
        $sql = "SELECT COUNT(*) as total FROM pedidos p
                JOIN produtos prod ON p.id_produto = prod.id
                WHERE prod.id_produtor = :id AND p.status = 'entregue'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $userId]);
        return $stmt->fetch()['total'];
    }
    
    // Contar fretes realizados (camionista)
    public function countFretesRealizados($userId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM transportes 
                                    WHERE id_camionista = :id AND status = 'entregue'");
        $stmt->execute(['id' => $userId]);
        return $stmt->fetch()['total'];
    }
    
    // Contar compras realizadas (empresa)
    public function countComprasRealizadas($userId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM pedidos 
                                    WHERE id_empresa = :id AND status = 'entregue'");
        $stmt->execute(['id' => $userId]);
        return $stmt->fetch()['total'];
    }
}
?>