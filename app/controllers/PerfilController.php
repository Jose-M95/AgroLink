<?php
require_once __DIR__ . '/../models/Perfil.php';
require_once __DIR__ . '/../models/Historico.php';
require_once __DIR__ . '/../core/Auth.php';

class PerfilController {
    private $perfilModel;
    private $historicoModel;
    
    public function __construct() {
        $this->perfilModel = new Perfil();
        $this->historicoModel = new Historico();
    }
    
    // Mostrar perfil
    public function index() {
        Auth::requireLogin();
        
        $userId = Auth::user()['id'];
        $user = Auth::user();
        $perfil = $this->perfilModel->getPerfil($userId);
        
        // Se não encontrou perfil, usar dados da sessão
        if (!$perfil) {
            $perfil = [
                'id' => $userId,
                'nome' => $user['nome'] ?? '',
                'email' => $user['email'] ?? '',
                'telefone' => $user['telefone'] ?? '',
                'tipo' => $user['tipo'] ?? '',
                'regiao' => $user['regiao'] ?? '',
                'reputacao' => 5.0,
                'foto_perfil' => null,
                'bio' => null,
                'endereco' => null,
                'created_at' => date('Y-m-d H:i:s')
            ];
        }
        
        // Estatísticas baseadas no tipo
        $stats = [];
        $tipo = $user['tipo'] ?? $perfil['tipo'] ?? '';
        
        if ($tipo == 'produtor') {
            $stats['total_produtos'] = $this->perfilModel->countProdutos($userId);
            $stats['total_vendas'] = $this->perfilModel->countVendas($userId);
        } elseif ($tipo == 'empresa') {
            $stats['total_compras'] = $this->perfilModel->countComprasRealizadas($userId);
        } elseif ($tipo == 'camionista') {
            $stats['total_fretes'] = $this->perfilModel->countFretesRealizados($userId);
        }
        
        require_once __DIR__ . '/../views/perfil/index.php';
    }
    
    // Editar perfil
    public function edit() {
        Auth::requireLogin();
        
        $userId = Auth::user()['id'];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nome' => trim($_POST['nome'] ?? ''),
                'telefone' => trim($_POST['telefone'] ?? ''),
                'regiao' => $_POST['regiao'] ?? '',
                'bio' => trim($_POST['bio'] ?? ''),
                'endereco' => trim($_POST['endereco'] ?? '')
            ];
            
            // Validações
            $errors = [];
            if (empty($data['nome'])) $errors[] = 'Nome é obrigatório';
            if (empty($data['telefone'])) $errors[] = 'Telefone é obrigatório';
            if (empty($data['regiao'])) $errors[] = 'Região é obrigatória';
            
            if (!empty($errors)) {
                $_SESSION['erro'] = implode('<br>', $errors);
                header('Location: index.php?route=perfil_edit');
                return;
            }
            
            if ($this->perfilModel->updatePerfil($userId, $data)) {
                // Atualizar sessão
                $_SESSION['user_nome'] = $data['nome'];
                $_SESSION['user_telefone'] = $data['telefone'];
                $_SESSION['user_regiao'] = $data['regiao'];
                
                $this->historicoModel->register($userId, 'editar_perfil', 'Atualizou informações do perfil');
                $_SESSION['sucesso'] = 'Perfil atualizado com sucesso!';
                header('Location: index.php?route=perfil');
            } else {
                $_SESSION['erro'] = 'Erro ao atualizar perfil';
                header('Location: index.php?route=perfil_edit');
            }
        } else {
            $perfil = $this->perfilModel->getPerfil($userId);
            require_once __DIR__ . '/../views/perfil/editar.php';
        }
    }
    
    // Upload de foto
    public function uploadFoto() {
        Auth::requireLogin();
        
        $userId = Auth::user()['id'];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto'])) {
            $arquivo = $_FILES['foto'];
            
            // Verificar se houve erro no upload
            if ($arquivo['error'] !== UPLOAD_ERR_OK) {
                $_SESSION['erro'] = 'Erro no upload do arquivo. Código: ' . $arquivo['error'];
                header('Location: index.php?route=perfil');
                return;
            }
            
            // Validações
            $tiposPermitidos = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
            $maxSize = 2 * 1024 * 1024; // 2MB
            
            if (!in_array($arquivo['type'], $tiposPermitidos)) {
                $_SESSION['erro'] = 'Formato de imagem inválido. Use JPG, PNG ou GIF.';
                header('Location: index.php?route=perfil');
                return;
            }
            
            if ($arquivo['size'] > $maxSize) {
                $_SESSION['erro'] = 'Imagem muito grande. Máximo 2MB.';
                header('Location: index.php?route=perfil');
                return;
            }
            
            // Criar pasta se não existir
            $uploadDir = __DIR__ . '/../../public/uploads/fotos/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // Remover foto antiga se existir
            $perfil = $this->perfilModel->getPerfil($userId);
            if ($perfil && !empty($perfil['foto_perfil'])) {
                $fotoAntiga = __DIR__ . '/../../public/' . $perfil['foto_perfil'];
                if (file_exists($fotoAntiga)) {
                    unlink($fotoAntiga);
                }
            }
            
            // Gerar nome único
            $extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
            $nomeArquivo = 'user_' . $userId . '_' . time() . '.' . $extensao;
            $caminhoCompleto = $uploadDir . $nomeArquivo;
            $caminhoBanco = 'uploads/fotos/' . $nomeArquivo;
            
            if (move_uploaded_file($arquivo['tmp_name'], $caminhoCompleto)) {
                $this->perfilModel->updateFoto($userId, $caminhoBanco);
                $this->historicoModel->register($userId, 'upload_foto', 'Atualizou foto de perfil');
                $_SESSION['sucesso'] = 'Foto atualizada com sucesso!';
            } else {
                $_SESSION['erro'] = 'Erro ao fazer upload da foto. Verifique as permissões da pasta.';
            }
        } else {
            $_SESSION['erro'] = 'Nenhum arquivo enviado.';
        }
        
        header('Location: index.php?route=perfil');
    }
    
    // Alterar senha
    public function changePassword() {
        Auth::requireLogin();
        
        $userId = Auth::user()['id'];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $senhaAtual = $_POST['senha_atual'] ?? '';
            $novaSenha = $_POST['nova_senha'] ?? '';
            $confirmarSenha = $_POST['confirmar_senha'] ?? '';
            
            $errors = [];
            
            if (empty($senhaAtual)) $errors[] = 'Senha atual é obrigatória';
            if (strlen($novaSenha) < 6) $errors[] = 'Nova senha deve ter no mínimo 6 caracteres';
            if ($novaSenha !== $confirmarSenha) $errors[] = 'Confirmação de senha não confere';
            
            if (!empty($errors)) {
                $_SESSION['erro'] = implode('<br>', $errors);
                header('Location: index.php?route=perfil_change_password');
                return;
            }
            
            if (!$this->perfilModel->verifySenha($userId, $senhaAtual)) {
                $_SESSION['erro'] = 'Senha atual incorreta';
                header('Location: index.php?route=perfil_change_password');
                return;
            }
            
            $novaSenhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);
            
            if ($this->perfilModel->updateSenha($userId, $novaSenhaHash)) {
                $this->historicoModel->register($userId, 'alterar_senha', 'Alterou a senha');
                $_SESSION['sucesso'] = 'Senha alterada com sucesso!';
                header('Location: index.php?route=perfil');
            } else {
                $_SESSION['erro'] = 'Erro ao alterar senha';
                header('Location: index.php?route=perfil_change_password');
            }
        } else {
            require_once __DIR__ . '/../views/perfil/alterar_senha.php';
        }
    }
    
    // Remover foto
    public function removerFoto() {
        Auth::requireLogin();
        
        $userId = Auth::user()['id'];
        $perfil = $this->perfilModel->getPerfil($userId);
        
        if ($perfil && !empty($perfil['foto_perfil'])) {
            $caminhoFisico = __DIR__ . '/../../public/' . $perfil['foto_perfil'];
            if (file_exists($caminhoFisico)) {
                unlink($caminhoFisico);
            }
        }
        
        $this->perfilModel->updateFoto($userId, null);
        $this->historicoModel->register($userId, 'remover_foto', 'Removeu foto de perfil');
        $_SESSION['sucesso'] = 'Foto removida com sucesso!';
        
        header('Location: index.php?route=perfil');
    }
}
?>