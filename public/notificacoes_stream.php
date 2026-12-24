<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/models/Notificacao.php';

if (!Auth::isLoggedIn()) {
    header('HTTP/1.1 403 Forbidden');
    exit();
}

$userId = Auth::user()['id'];
$notificacaoModel = new Notificacao();

header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');
header('X-Accel-Buffering: no');

set_time_limit(0);

// Último ID de notificação recebido
$lastId = isset($_GET['lastId']) ? intval($_GET['lastId']) : 0;

while (true) {
    // Buscar notificações não lidas
    $notificacoes = $notificacaoModel->getNaoLidas($userId);
    $totalNaoLidas = $notificacaoModel->countNaoLidas($userId);
    
    // Buscar notificações novas desde o último ID
    $novas = [];
    foreach ($notificacoes as $notif) {
        if ($notif['id'] > $lastId) {
            $novas[] = $notif;
        }
    }
    
    if (!empty($novas) || $totalNaoLidas > 0) {
        $data = [
            'total' => $totalNaoLidas,
            'notificacoes' => $notificacoes,
            'novas' => $novas,
            'timestamp' => time()
        ];
        
        echo "event: notificacao\n";
        echo "data: " . json_encode($data) . "\n\n";
        ob_flush();
        flush();
        
        // Atualizar último ID
        if (!empty($novas)) {
            $lastId = $novas[0]['id'];
        }
    }
    
    sleep(3);
}
?>