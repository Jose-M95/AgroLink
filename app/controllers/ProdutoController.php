<?php
require_once __DIR__ . '/../models/Produto.php';
require_once __DIR__ . '/../models/Historico.php';
require_once __DIR__ . '/../core/Auth.php';

class ProdutoController {
    private $produtoModel;
    private $historicoModel;
    
    public function __construct() {
        $this->produtoModel = new Produto();
        $this->historicoModel = new Historico();
    }
    
    // Listar produtos
    public function listar() {
        Auth::requireLogin();
        
        if (Auth::isProdutor()) {
            $produtos = $this->produtoModel->findByProdutor(Auth::user()['id']);
        } else {
            $filtros = [];
            if (!empty($_GET['regiao'])) $filtros['regiao'] = $_GET['regiao'];
            if (!empty($_GET['categoria'])) $filtros['categoria'] = $_GET['categoria'];
            if (!empty($_GET['min_preco'])) $filtros['min_preco'] = floatval($_GET['min_preco']);
            if (!empty($_GET['max_preco'])) $filtros['max_preco'] = floatval($_GET['max_preco']);
            
            $produtos = $this->produtoModel->findDisponiveis($filtros);
        }
        
        require_once __DIR__ . '/../views/produtos/listar.php';
    }
    
    // Cadastrar produto
    public function cadastrar() {
        Auth::requireRole('produtor');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = trim($_POST['nome'] ?? '');
            $descricao = trim($_POST['descricao'] ?? '');
            $preco_ton = floatval($_POST['preco_ton'] ?? 0);
            $quantidade_ton = floatval($_POST['quantidade_ton'] ?? 0);
            $regiao = $_POST['regiao'] ?? '';
            $categoria = $_POST['categoria'] ?? '';
            
            // Validações
            $errors = [];
            if (empty($nome)) $errors[] = 'Nome é obrigatório';
            if ($preco_ton <= 0) $errors[] = 'Preço deve ser maior que 0';
            if ($quantidade_ton <= 0) $errors[] = 'Quantidade deve ser maior que 0';
            if (empty($regiao)) $errors[] = 'Região é obrigatória';
            
            if (!empty($errors)) {
                $_SESSION['erro'] = implode('<br>', $errors);
                header('Location: index.php?route=produtos_cadastrar');
                return;
            }
            
            $data = [
                'id_produtor' => Auth::user()['id'],
                'nome' => $nome,
                'descricao' => $descricao,
                'preco_ton' => $preco_ton,
                'quantidade_ton' => $quantidade_ton,
                'regiao' => $regiao,
                'categoria' => $categoria
            ];
            
            if ($this->produtoModel->create($data)) {
                $this->historicoModel->register(Auth::user()['id'], 'criar_produto', "Cadastrou produto: {$nome}");
                $_SESSION['sucesso'] = 'Produto cadastrado com sucesso!';
                header('Location: index.php?route=produtos');
            } else {
                $_SESSION['erro'] = 'Erro ao cadastrar produto';
                header('Location: index.php?route=produtos_cadastrar');
            }
        } else {
            require_once __DIR__ . '/../views/produtos/cadastrar.php';
        }
    }
    
    // Editar produto
    public function editar($id) {
        Auth::requireRole('produtor');
        
        $produto = $this->produtoModel->findById($id);
        
        if (!$produto || $produto['id_produtor'] != Auth::user()['id']) {
            $_SESSION['erro'] = 'Produto não encontrado ou acesso negado';
            header('Location: index.php?route=produtos');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nome' => $_POST['nome'],
                'descricao' => $_POST['descricao'],
                'preco_ton' => floatval($_POST['preco_ton']),
                'quantidade_ton' => floatval($_POST['quantidade_ton']),
                'regiao' => $_POST['regiao'],
                'categoria' => $_POST['categoria']
            ];
            
            if ($this->produtoModel->update($id, $data)) {
                $this->historicoModel->register(Auth::user()['id'], 'editar_produto', "Editou produto: {$data['nome']}");
                $_SESSION['sucesso'] = 'Produto atualizado com sucesso!';
                header('Location: index.php?route=produtos');
            } else {
                $_SESSION['erro'] = 'Erro ao atualizar produto';
            }
        }
        
        require_once __DIR__ . '/../views/produtos/editar.php';
    }
    
    // Deletar produto
    public function deletar($id) {
        Auth::requireRole('produtor');
        
        $produto = $this->produtoModel->findById($id);
        
        if ($produto && $produto['id_produtor'] == Auth::user()['id']) {
            $nome = $produto['nome'];
            if ($this->produtoModel->delete($id)) {
                $this->historicoModel->register(Auth::user()['id'], 'deletar_produto', "Removeu produto: {$nome}");
                $_SESSION['sucesso'] = 'Produto removido com sucesso!';
            } else {
                $_SESSION['erro'] = 'Erro ao remover produto';
            }
        } else {
            $_SESSION['erro'] = 'Produto não encontrado';
        }
        
        header('Location: index.php?route=produtos');
    }
}
?>