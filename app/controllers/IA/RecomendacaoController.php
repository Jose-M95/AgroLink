<?php
require_once __DIR__ . '/../../models/IA/Recomendacao.php';
require_once __DIR__ . '/../../models/IA/Cultura.php';
require_once __DIR__ . '/../../models/IA/DadoSolo.php';
require_once __DIR__ . '/../../core/Auth.php';

class RecomendacaoController {
    private $recomendacaoModel;
    private $culturaModel;
    private $soloModel;
    
    public function __construct() {
        $this->recomendacaoModel = new Recomendacao();
        $this->culturaModel = new Cultura();
        $this->soloModel = new DadoSolo();
    }
    
    /**
     * Dashboard de recomendações
     */
    public function dashboard() {
        Auth::requireLogin();
        Auth::requireRole('produtor');
        
        $userId = Auth::user()['id'];
        $recomendacoes = $this->recomendacaoModel->getRecomendacoes($userId);
        $culturas = $this->culturaModel->findAllAtivas();
        $solo = $this->soloModel->getLastByProdutor($userId);
        
        require_once __DIR__ . '/../../views/ia/recomendacoes.php';
    }
    
    /**
     * Gerar novas recomendações via IA
     */
    public function gerar() {
        Auth::requireLogin();
        Auth::requireRole('produtor');
        
        $userId = Auth::user()['id'];
        $regiao = $_POST['regiao'] ?? Auth::user()['regiao'] ?? 'Huíla';
        $area = (float)($_POST['area'] ?? 0);
        $orcamento = (float)($_POST['orcamento'] ?? 0);
        
        // Buscar dados do solo
        $solo = $this->soloModel->getLastByProdutor($userId);
        
        // Buscar dados climáticos
        $clima = $this->getDadosClimaticos($regiao);
        
        // Buscar todas as culturas
        $culturas = $this->culturaModel->findAllAtivas();
        
        $recomendacoes = [];
        
        foreach ($culturas as $cultura) {
            // Calcular pontuação
            $pontuacao = $this->calcularPontuacao($cultura, $solo, $clima);
            
            if ($pontuacao >= 40) {
                $nivel = $pontuacao >= 80 ? 'alto' : ($pontuacao >= 60 ? 'medio' : 'baixo');
                $recomendacoes[] = [
                    'id_cultura' => $cultura['id'],
                    'nome' => $cultura['nome'],
                    'pontuacao' => $pontuacao,
                    'nivel' => $nivel,
                    'motivacao' => $this->gerarMotivacao($cultura, $solo, $clima),
                    'produtividade_estimada' => $cultura['produtividade_media'] * (0.8 + ($pontuacao / 500)),
                    'preco_medio' => $cultura['preco_medio'],
                    'ciclo_dias' => $cultura['ciclo_dias']
                ];
            }
        }
        
        // Ordenar por pontuação (maior primeiro)
        usort($recomendacoes, function($a, $b) {
            return $b['pontuacao'] - $a['pontuacao'];
        });
        
        // Salvar recomendações (top 5)
        $this->salvarRecomendacoes($userId, array_slice($recomendacoes, 0, 5));
        
        $_SESSION['sucesso'] = '✅ Recomendações geradas com sucesso! ' . count($recomendacoes) . ' culturas analisadas.';
        header('Location: index.php?route=ia_recomendacoes');
        exit();
    }
    
    /**
     * Aceitar recomendação
     */
    public function aceitar($id) {
        Auth::requireLogin();
        Auth::requireRole('produtor');
        
        $id = (int)$id;
        
        if ($id <= 0) {
            $_SESSION['erro'] = 'Recomendação inválida';
            header('Location: index.php?route=ia_recomendacoes');
            exit();
        }
        
        // Buscar dados da recomendação
        $rec = $this->recomendacaoModel->findById($id);
        
        if ($rec) {
            // Atualizar status
            $stmt = $this->recomendacaoModel->db->prepare("UPDATE recomendacoes SET status = 'aceita' WHERE id = :id");
            $stmt->execute(['id' => $id]);
            
            // Registrar no histórico produtivo
            $stmt = $this->recomendacaoModel->db->prepare("INSERT INTO historico_produtivo (id_produtor, id_cultura, data_plantio, observacoes) VALUES (:produtor, :cultura, CURDATE(), 'Recomendação aceita via IA')");
            $stmt->execute([
                'produtor' => $rec['id_produtor'],
                'cultura' => $rec['id_cultura']
            ]);
            
            $_SESSION['sucesso'] = '✅ Recomendação aceita! Cultura registrada no seu histórico.';
        } else {
            $_SESSION['erro'] = 'Recomendação não encontrada';
        }
        
        header('Location: index.php?route=ia_recomendacoes');
        exit();
    }
    
    /**
     * Rejeitar recomendação
     */
    public function rejeitar($id) {
        Auth::requireLogin();
        Auth::requireRole('produtor');
        
        $id = (int)$id;
        
        if ($id <= 0) {
            $_SESSION['erro'] = 'Recomendação inválida';
            header('Location: index.php?route=ia_recomendacoes');
            exit();
        }
        
        $stmt = $this->recomendacaoModel->db->prepare("UPDATE recomendacoes SET status = 'rejeitada' WHERE id = :id");
        $stmt->execute(['id' => $id]);
        
        $_SESSION['sucesso'] = 'Recomendação rejeitada.';
        header('Location: index.php?route=ia_recomendacoes');
        exit();
    }
    
    /**
     * Buscar recomendações via AJAX
     */
    public function getRecomendacoesAjax() {
        Auth::requireLogin();
        header('Content-Type: application/json');
        
        $userId = Auth::user()['id'];
        $recomendacoes = $this->recomendacaoModel->getRecomendacoes($userId);
        
        echo json_encode([
            'success' => true,
            'data' => $recomendacoes
        ]);
        exit();
    }
    
    /**
     * Calcular pontuação da cultura
     */
    private function calcularPontuacao($cultura, $solo, $clima) {
        $pontuacao = 0;
        
        // 1. Temperatura (30 pontos)
        if ($clima && isset($clima['temp_media'])) {
            if ($clima['temp_media'] >= $cultura['temperatura_min'] && 
                $clima['temp_media'] <= $cultura['temperatura_max']) {
                $pontuacao += 30;
            } elseif ($clima['temp_media'] > $cultura['temperatura_min'] - 5 && 
                      $clima['temp_media'] < $cultura['temperatura_max'] + 5) {
                $pontuacao += 20;
            } else {
                $pontuacao += 10;
            }
        } else {
            $pontuacao += 20; // Valor padrão
        }
        
        // 2. Precipitação (25 pontos)
        if ($clima && isset($clima['precipitacao_anual'])) {
            if ($clima['precipitacao_anual'] >= $cultura['precipitacao_min'] && 
                $clima['precipitacao_anual'] <= $cultura['precipitacao_max']) {
                $pontuacao += 25;
            } elseif ($clima['precipitacao_anual'] > $cultura['precipitacao_min'] - 200 && 
                      $clima['precipitacao_anual'] < $cultura['precipitacao_max'] + 200) {
                $pontuacao += 15;
            } else {
                $pontuacao += 5;
            }
        } else {
            $pontuacao += 15; // Valor padrão
        }
        
        // 3. pH do solo (20 pontos)
        if ($solo && isset($solo['ph']) && $solo['ph'] > 0) {
            if ($solo['ph'] >= $cultura['ph_min'] && $solo['ph'] <= $cultura['ph_max']) {
                $pontuacao += 20;
            } elseif ($solo['ph'] > $cultura['ph_min'] - 1 && 
                      $solo['ph'] < $cultura['ph_max'] + 1) {
                $pontuacao += 10;
            }
        } else {
            $pontuacao += 10; // Valor padrão
        }
        
        // 4. Mercado (15 pontos)
        if ($cultura['preco_medio'] > 40000) {
            $pontuacao += 15;
        } elseif ($cultura['preco_medio'] > 30000) {
            $pontuacao += 10;
        } else {
            $pontuacao += 5;
        }
        
        // 5. Ciclo (10 pontos)
        if ($cultura['ciclo_dias'] <= 120) {
            $pontuacao += 10;
        } elseif ($cultura['ciclo_dias'] <= 180) {
            $pontuacao += 5;
        }
        
        return min($pontuacao, 100);
    }
    
    /**
     * Gerar motivação para a recomendação
     */
    private function gerarMotivacao($cultura, $solo, $clima) {
        $motivacoes = [];
        
        if ($clima && isset($clima['temp_media'])) {
            if ($clima['temp_media'] >= $cultura['temperatura_min'] && 
                $clima['temp_media'] <= $cultura['temperatura_max']) {
                $motivacoes[] = "🌡️ Temperatura média ({$clima['temp_media']}°C) ideal para {$cultura['nome']}.";
            }
        }
        
        if ($solo && isset($solo['ph']) && $solo['ph'] > 0) {
            if ($solo['ph'] >= $cultura['ph_min'] && $solo['ph'] <= $cultura['ph_max']) {
                $motivacoes[] = "🧪 pH do solo ({$solo['ph']}) dentro da faixa ideal.";
            }
        }
        
        if ($cultura['preco_medio'] > 40000) {
            $motivacoes[] = "💰 Preço de mercado em alta (" . number_format($cultura['preco_medio'], 0) . " Kz/ton).";
        }
        
        if ($cultura['ciclo_dias'] <= 120) {
            $motivacoes[] = "⏱️ Ciclo curto ({$cultura['ciclo_dias']} dias) permite até 3 colheitas/ano.";
        }
        
        if (empty($motivacoes)) {
            $motivacoes[] = "📈 Boa adaptação à sua região.";
        }
        
        return implode(' ', $motivacoes);
    }
    
    /**
     * Buscar dados climáticos da região
     */
    private function getDadosClimaticos($regiao) {
        // Em produção, buscar da API real
        // Dados simulados para Angola
        $dados = [
            'Huíla' => ['temp_media' => 24, 'precipitacao_anual' => 800],
            'Luanda' => ['temp_media' => 27, 'precipitacao_anual' => 600],
            'Benguela' => ['temp_media' => 26, 'precipitacao_anual' => 500],
            'Huambo' => ['temp_media' => 22, 'precipitacao_anual' => 900],
            'Bié' => ['temp_media' => 21, 'precipitacao_anual' => 1000],
            'Namibe' => ['temp_media' => 28, 'precipitacao_anual' => 300],
        ];
        
        return $dados[$regiao] ?? ['temp_media' => 25, 'precipitacao_anual' => 800];
    }
    
    /**
     * Salvar recomendações no banco
     */
    private function salvarRecomendacoes($produtorId, $recomendacoes) {
        // Limpar recomendações antigas pendentes
        $stmt = $this->recomendacaoModel->db->prepare("DELETE FROM recomendacoes WHERE id_produtor = :id AND status = 'pendente'");
        $stmt->execute(['id' => $produtorId]);
        
        $sql = "INSERT INTO recomendacoes (id_produtor, id_cultura, data_geracao, nivel_aptidao, pontuacao, motivacao, produtividade_estimada, praticas_recomendadas) 
                VALUES (:id_produtor, :id_cultura, CURDATE(), :nivel, :pontuacao, :motivacao, :produtividade, :praticas)";
        
        foreach ($recomendacoes as $rec) {
            $stmt = $this->recomendacaoModel->db->prepare($sql);
            $stmt->execute([
                'id_produtor' => $produtorId,
                'id_cultura' => $rec['id_cultura'],
                'nivel' => $rec['nivel'],
                'pontuacao' => $rec['pontuacao'],
                'motivacao' => $rec['motivacao'],
                'produtividade' => $rec['produtividade_estimada'],
                'praticas' => $this->gerarPraticasRecomendadas($rec['id_cultura'])
            ]);
        }
    }
    
    /**
     * Gerar práticas recomendadas
     */
    private function gerarPraticasRecomendadas($culturaId) {
        $stmt = $this->culturaModel->db->prepare("SELECT * FROM culturas WHERE id = :id");
        $stmt->execute(['id' => $culturaId]);
        $cultura = $stmt->fetch();
        
        if (!$cultura) return '';
        
        $praticas = [
            "🌱 Preparo do solo: Realize aração e gradagem adequadas.",
            "💧 Irrigação: Mantenha a umidade do solo ideal durante todo o ciclo.",
            "🧪 Adubação: Utilize adubo orgânico e mineral conforme análise de solo.",
            "🐛 Controle de pragas: Monitore regularmente e use controle biológico.",
            "📅 Colheita: Realize no ponto ideal de maturação para melhor rendimento."
        ];
        
        return implode('; ', $praticas);
    }
}
?>