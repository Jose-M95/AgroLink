<?php
require_once __DIR__ . '/../../models/IA/DadoClimatico.php';
require_once __DIR__ . '/../../core/Auth.php';

class PredicaoController {
    
    /**
     * Dashboard de previsões
     */
    public function dashboard() {
        Auth::requireLogin();
        Auth::requireRole('produtor');
        
        $regiao = Auth::user()['regiao'] ?? 'Huíla';
        $climaModel = new DadoClimatico();
        
        $previsaoClima = $climaModel->getPrevisao($regiao, 7);
        $alertas = $climaModel->getAlertasClimaticos($regiao);
        $media = $climaModel->getMediaClimatica($regiao);
        
        require_once __DIR__ . '/../../views/ia/previsoes.php';
    }
}
?>