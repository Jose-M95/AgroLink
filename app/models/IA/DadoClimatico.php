<?php
require_once __DIR__ . '/../core/Model.php';

class DadoClimatico extends Model {
    protected $table = 'dados_climaticos';
    
    /**
     * Buscar previsão climática (simulada)
     */
    public function getPrevisao($regiao, $dias = 7) {
        $previsao = [];
        for ($i = 0; $i < $dias; $i++) {
            $data = date('Y-m-d', strtotime("+$i days"));
            $previsao[] = [
                'data' => $data,
                'temp_min' => round(18 + rand(-3, 5), 1),
                'temp_max' => round(28 + rand(-3, 5), 1),
                'precipitacao' => round(max(0, rand(-2, 15)), 1),
                'humidade' => round(min(100, max(40, 60 + rand(-15, 15))), 1),
                'vento' => rand(5, 20)
            ];
        }
        return $previsao;
    }
    
    /**
     * Buscar média climática da região
     */
    public function getMediaClimatica($regiao) {
        return [
            'temp_min_media' => 20,
            'temp_max_media' => 30,
            'precipitacao_media' => 800,
            'humidade_media' => 60,
            'vento_media' => 10
        ];
    }
    
    /**
     * Buscar alertas climáticos
     */
    public function getAlertasClimaticos($regiao) {
        // Simular alguns alertas
        $alertas = [];
        
        // Verificar se há previsão de chuva forte
        if (rand(0, 1)) {
            $alertas[] = [
                'data' => date('Y-m-d', strtotime('+2 days')),
                'tipo' => 'chuva_forte',
                'mensagem' => 'Previsão de chuva forte para os próximos dias',
                'nivel' => 'aviso'
            ];
        }
        
        // Verificar se há previsão de calor extremo
        if (rand(0, 1)) {
            $alertas[] = [
                'data' => date('Y-m-d', strtotime('+1 day')),
                'tipo' => 'calor_extremo',
                'mensagem' => 'Temperatura acima de 35°C prevista',
                'nivel' => 'aviso'
            ];
        }
        
        return $alertas;
    }
}
?>