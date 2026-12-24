<?php
require_once __DIR__ . '/../../core/Auth.php';

class MonitoramentoController {
    
    /**
     * Dashboard de monitoramento
     */
    public function dashboard() {
        Auth::requireLogin();
        Auth::requireRole('produtor');
        
        require_once __DIR__ . '/../../views/ia/monitoramento.php';
    }
    
    /**
     * Buscar dados de monitoramento via AJAX
     */
    public function getDados() {
        Auth::requireLogin();
        header('Content-Type: application/json');
        
        $dados = [
            'culturas_ativas' => 3,
            'ndvi' => 0.65,
            'umidade_solo' => '62%',
            'temperatura' => '28°C',
            'alertas' => [
                [
                    'nivel' => 'aviso',
                    'titulo' => 'Chuva forte prevista',
                    'mensagem' => 'Previsão de chuva forte para os próximos 3 dias'
                ]
            ]
        ];
        
        echo json_encode([
            'success' => true,
            'data' => $dados
        ]);
        exit();
    }
}
?>