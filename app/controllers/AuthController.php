<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Historico.php';
require_once __DIR__ . '/../core/Auth.php';

class AuthController {
    private $userModel;
    private $historicoModel;
    
    public function __construct() {
        $this->userModel = new User();
        $this->historicoModel = new Historico();
    }
    
    // Mostrar página de login
    public function showLogin() {
        if (Auth::isLoggedIn()) {
            header('Location: index.php?route=dashboard');
            exit();
        }
        require_once __DIR__ . '/../views/auth/login.php';
    }
    
    // Mostrar página de cadastro
    public function showRegister() {
        if (Auth::isLoggedIn()) {
            header('Location: index.php?route=dashboard');
            exit();
        }
        require_once __DIR__ . '/../views/auth/register.php';
    }
    
    // Processar login
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?route=login');
            return;
        }
        
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        
        if (empty($email) || empty($senha)) {
            $_SESSION['erro'] = 'Preencha todos os campos';
            header('Location: index.php?route=login');
            return;
        }
        
        $user = $this->userModel->findByEmail($email);
        
        if ($user && password_verify($senha, $user['senha_hash'])) {
            if (!$user['ativo']) {
                $_SESSION['erro'] = 'Conta desativada. Contate o administrador.';
                header('Location: index.php?route=login');
                return;
            }
            
            Auth::login($user);
            
            // Registrar no histórico
            $this->historicoModel->register($user['id'], 'login', 'Usuário fez login no sistema');
            
            // Redirecionar baseado no tipo
            switch($user['tipo']) {
                case 'produtor':
                    header('Location: index.php?route=dashboard');
                    break;
                case 'empresa':
                    header('Location: index.php?route=dashboard');
                    break;
                case 'camionista':
                    header('Location: index.php?route=dashboard');
                    break;
                default:
                    header('Location: index.php?route=dashboard');
            }
        } else {
            $_SESSION['erro'] = 'Email ou senha inválidos';
            header('Location: index.php?route=login');
        }
    }
    
    // Processar cadastro
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?route=register');
            return;
        }
        
        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $telefone = trim($_POST['telefone'] ?? '');
        $tipo = $_POST['tipo'] ?? '';
        $regiao = $_POST['regiao'] ?? '';
        
        // Validações
        $errors = [];
        
        if (empty($nome)) $errors[] = 'Nome é obrigatório';
        if (empty($email)) $errors[] = 'Email é obrigatório';
        if (strlen($senha) < 6) $errors[] = 'Senha deve ter no mínimo 6 caracteres';
        if (empty($telefone)) $errors[] = 'Telefone é obrigatório';
        if (empty($tipo)) $errors[] = 'Tipo de conta é obrigatório';
        if (empty($regiao)) $errors[] = 'Região é obrigatória';
        
        // Verificar email duplicado
        if ($this->userModel->findByEmail($email)) {
            $errors[] = 'Email já cadastrado';
        }
        
        if (!empty($errors)) {
            $_SESSION['erro'] = implode('<br>', $errors);
            header('Location: index.php?route=register');
            return;
        }
        
        $data = [
            'nome' => $nome,
            'email' => $email,
            'senha' => $senha,
            'telefone' => $telefone,
            'tipo' => $tipo,
            'regiao' => $regiao
        ];
        
        if ($this->userModel->create($data)) {
            $_SESSION['sucesso'] = 'Cadastro realizado com sucesso! Faça login.';
            header('Location: index.php?route=login');
        } else {
            $_SESSION['erro'] = 'Erro ao cadastrar. Tente novamente.';
            header('Location: index.php?route=register');
        }
    }
    
    // Processar logout
    public function logout() {
        $userId = Auth::user()['id'] ?? null;
        if ($userId) {
            $this->historicoModel->register($userId, 'logout', 'Usuário fez logout');
        }
        Auth::logout();
        $_SESSION['sucesso'] = 'Você saiu do sistema';
        header('Location: index.php?route=login');
    }
}
?>