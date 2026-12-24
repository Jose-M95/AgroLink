<?php
class SateliteAPI {
    private $apiKey;
    private $baseUrl;
    
    public function __construct() {
        $this->apiKey = defined('GGPEN_API_KEY') ? GGPEN_API_KEY : '';
        $this->baseUrl = defined('GGPEN_API_URL') ? GGPEN_API_URL : 'https://api.ggpen.gov.ao/v1';
    }
    
    /**
     * Buscar dados de vegetação (NDVI) de uma área
     */
    public function getNDVI($latitude, $longitude, $raioKm = 5) {
        // Em produção, chamar API real do GGPEN
        // Exemplo de resposta simulada
        return [
            'status' => 'success',
            'data' => [
                'ndvi' => 0.65,
                'classificacao' => 'boa_vegetacao',
                'area' => $raioKm . 'km²',
                'ultima_atualizacao' => date('Y-m-d H:i:s')
            ]
        ];
    }
    
    /**
     * Buscar dados de solo da região
     */
    public function getDadosSolo($latitude, $longitude) {
        return [
            'status' => 'success',
            'data' => [
                'ph' => 6.2,
                'materia_organica' => 3.5,
                'nitrogenio' => 0.8,
                'fosforo' => 15.2,
                'potassio' => 120,
                'textura' => 'franco-argiloso'
            ]
        ];
    }
    
    /**
     * Buscar previsão climática
     */
    public function getPrevisaoClimatica($latitude, $longitude, $dias = 7) {
        return [
            'status' => 'success',
            'data' => [
                'dias' => $dias,
                'previsao' => [
                    ['data' => date('Y-m-d'), 'temp_min' => 18, 'temp_max' => 30, 'chuva' => 0],
                    ['data' => date('Y-m-d', strtotime('+1 day')), 'temp_min' => 19, 'temp_max' => 31, 'chuva' => 5]
                ]
            ]
        ];
    }
}
?>