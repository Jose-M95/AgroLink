<?php
// NÃO colocar session_start() aqui! Já está no index.php

class Auth {
    
    // Realizar login
    public static function login($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nome'] = $user['nome'];
        $_SESSION['user_tipo'] = $user['tipo'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_telefone'] = $user['telefone'] ?? '';
        $_SESSION['user_regiao'] = $user['regiao'] ?? '';
        $_SESSION['login_time'] = time();
        return true;
    }
    
    // Realizar logout
    public static function logout() {
        $_SESSION = array();
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        return true;
    }
    
    // Verificar se está logado
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
    
    // Obter dados do usuário logado
    public static function user() {
        if (self::isLoggedIn()) {
            return [
                'id' => $_SESSION['user_id'] ?? null,
                'nome' => $_SESSION['user_nome'] ?? null,
                'tipo' => $_SESSION['user_tipo'] ?? null,
                'email' => $_SESSION['user_email'] ?? null,
                'telefone' => $_SESSION['user_telefone'] ?? null,
                'regiao' => $_SESSION['user_regiao'] ?? null
            ];
        }
        return null;
    }
    
    // Verificar se é produtor
    public static function isProdutor() {
        return self::isLoggedIn() && ($_SESSION['user_tipo'] ?? '') === 'produtor';
    }
    
    // Verificar se é empresa
    public static function isEmpresa() {
        return self::isLoggedIn() && ($_SESSION['user_tipo'] ?? '') === 'empresa';
    }
    
    // Verificar se é camionista
    public static function isCamionista() {
        return self::isLoggedIn() && ($_SESSION['user_tipo'] ?? '') === 'camionista';
    }
    
    // Verificar se é admin
    public static function isAdmin() {
        return self::isLoggedIn() && ($_SESSION['user_tipo'] ?? '') === 'admin';
    }
    
    // Exigir login
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            $_SESSION['erro'] = 'Faça login para acessar esta página';
            header('Location: index.php?route=login');
            exit();
        }
    }
    
    // Exigir papel específico
    public static function requireRole($role) {
        self::requireLogin();
        if (($_SESSION['user_tipo'] ?? '') !== $role) {
            $_SESSION['erro'] = 'Acesso negado. Você não tem permissão para acessar esta página.';
            header('Location: index.php?route=dashboard');
            exit();
        }
    }
}
?>