
<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Transporte.php';
require_once __DIR__ . '/../models/Pedido.php';
require_once __DIR__ . '/../models/Historico.php';
require_once __DIR__ . '/../models/Mensagem.php';
require_once __DIR__ . '/../core/Auth.php';

class NegociacaoController {

    private $userModel;
    private $transporteModel;
    private $pedidoModel;
    private $historicoModel;
    private $mensagemModel;

    public function __construct() {
        $this->userModel = new User();
        $this->transporteModel = new Transporte();
        $this->pedidoModel = new Pedido();
        $this->historicoModel = new Historico();
        $this->mensagemModel = new Mensagem();
    }

    private function voltarPedidos($mensagem, $tipo = 'erro') {
        $_SESSION[$tipo] = $mensagem;
        header('Location: index.php?route=pedidos');
        exit();
    }

    // Registar evento e detectar possíveis falhas
    private function registarHistorico($userId, $tipo, $descricao, $transporteId) {

        try {
            $resultado = $this->historicoModel->register(
                $userId,
                $tipo,
                $descricao,
                $transporteId
            );

            if (!$resultado) {
                error_log(
                    "AgroLink: não foi possível registar o histórico. " .
                    "Acção: {$tipo}; Transporte: {$transporteId}"
                );
                return false;
            }

            return true;

        } catch (Throwable $e) {

            error_log(
                "AgroLink - Erro no histórico: " . $e->getMessage()
            );

            return false;
        }
    }

    // Escolher camionista
    public function escolherCamionista() {

        Auth::requireRole('empresa');

        $pedidoId = (int)($_GET['pedido_id'] ?? 0);
        $pedido = $this->pedidoModel->findByIdWithDetails($pedidoId);

        if (!$pedido || $pedido['id_empresa'] != Auth::user()['id']) {
            $this->voltarPedidos('Pedido não encontrado ou sem autorização.');
        }

        if (in_array($pedido['status'], ['cancelado', 'entregue', 'em_transporte'])) {
            $this->voltarPedidos('Este pedido não está disponível para negociação.');
        }

        $camionistas = $this->userModel->findCamionistasDisponiveis();

        require_once __DIR__ . '/../views/negociacao/escolher_camionista.php';
    }

    // Iniciar negociação
    public function iniciarNegociacao() {

        Auth::requireRole('empresa');

        $pedidoId = (int)($_GET['pedido_id'] ?? 0);
        $camionistaId = (int)($_GET['camionista_id'] ?? 0);

        $pedido = $this->pedidoModel->findByIdWithDetails($pedidoId);
        $camionista = $this->userModel->findById($camionistaId);

        if (!$pedido || $pedido['id_empresa'] != Auth::user()['id']) {
            $this->voltarPedidos('Pedido inválido ou sem autorização.');
        }

        if (!$camionista || $camionista['tipo'] !== 'camionista' || empty($camionista['ativo'])) {
            $this->voltarPedidos('Camionista indisponível.');
        }

        if (empty($camionista['disponivel_para_frete'])) {
            $this->voltarPedidos('Este camionista não está disponível.');
        }

        $_SESSION['negociacao_pedido_id'] = $pedidoId;
        $_SESSION['negociacao_camionista_id'] = $camionistaId;

        header("Location: index.php?route=mensagens_conversa&id={$camionistaId}&negociacao=1");
        exit();
    }

    // Enviar proposta de transporte
    public function finalizarNegociacao() {

        Auth::requireRole('empresa');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->voltarPedidos('Utilize o formulário para enviar a proposta.');
        }

        $pedidoId = (int)($_POST['pedido_id'] ?? $_SESSION['negociacao_pedido_id'] ?? 0);
        $camionistaId = (int)($_POST['camionista_id'] ?? $_SESSION['negociacao_camionista_id'] ?? 0);

        $valor = (float)($_POST['valor_combinado'] ?? 0);
        $origem = trim($_POST['origem'] ?? '');
        $destino = trim($_POST['destino'] ?? '');
        $dataRetirada = $_POST['data_retirada'] ?? '';

        $pedido = $this->pedidoModel->findByIdWithDetails($pedidoId);
        $camionista = $this->userModel->findById($camionistaId);

        if (!$pedido || $pedido['id_empresa'] != Auth::user()['id']) {
            $this->voltarPedidos('Pedido inválido ou sem autorização.');
        }

        if (!$camionista || $camionista['tipo'] !== 'camionista' || empty($camionista['ativo'])) {
            $this->voltarPedidos('Camionista não encontrado ou indisponível.');
        }

        if (empty($camionista['disponivel_para_frete'])) {
            $this->voltarPedidos('Este camionista não está disponível.');
        }

        if ($valor <= 0 || $origem === '' || $destino === '' || $dataRetirada === '') {
            $_SESSION['erro'] = 'Preencha todos os campos correctamente.';
            header("Location: index.php?route=mensagens_conversa&id={$camionistaId}&negociacao=1");
            exit();
        }

        $data = DateTime::createFromFormat('Y-m-d', $dataRetirada);

        if (!$data || $data->format('Y-m-d') !== $dataRetirada || $dataRetirada < date('Y-m-d')) {
            $_SESSION['erro'] = 'A data de retirada é inválida.';
            header("Location: index.php?route=mensagens_conversa&id={$camionistaId}&negociacao=1");
            exit();
        }

        if (in_array($pedido['status'], ['cancelado', 'entregue', 'em_transporte'])) {
            $this->voltarPedidos('Este pedido não pode receber outra proposta.');
        }

        if ($this->transporteModel->findByPedido($pedidoId)) {
            $this->voltarPedidos('Já existe um transporte associado a este pedido.');
        }

        $proposta = [
            'id_pedido' => $pedidoId,
            'id_empresa' => Auth::user()['id'],
            'id_produtor' => $pedido['id_produtor'],
            'id_camionista' => $camionistaId,
            'origem' => $origem,
            'destino' => $destino,
            'data_retirada' => $dataRetirada,
            'valor_frete' => $valor
        ];

        // Agora createProposta devolve directamente o ID
        $transporteId = $this->transporteModel->createProposta($proposta);

        if (!$transporteId) {
            $this->voltarPedidos('Não foi possível criar a proposta de transporte.');
        }

        // Registar proposta associada ao ID exacto
        $historicoRegistado = $this->registarHistorico(
            Auth::user()['id'],
            'proposta_transporte',
            "A empresa enviou uma proposta de frete ao camionista {$camionista['nome']}. Valor: " .
            number_format($valor, 2, ',', '.') . " Kz.",
            $transporteId
        );

        unset(
            $_SESSION['negociacao_pedido_id'],
            $_SESSION['negociacao_camionista_id']
        );

        if ($historicoRegistado) {
            $_SESSION['sucesso'] = 'Proposta enviada e registada no histórico com sucesso.';
        } else {
            $_SESSION['sucesso'] = 'Proposta enviada, mas houve uma falha ao registar o histórico.';
        }

        header('Location: index.php?route=transportes_status');
        exit();
    }

    // Aceitar proposta
    public function aceitarProposta($id) {

        Auth::requireRole('camionista');

        $id = (int)$id;
        $camionistaId = Auth::user()['id'];

        $transporte = $this->transporteModel->findById($id);

        if (!$transporte || (int)$transporte['id_camionista'] !== (int)$camionistaId) {
            $_SESSION['erro'] = 'Proposta não encontrada ou não pertence a si.';
            header('Location: index.php?route=meus_fretes');
            exit();
        }

        if ($transporte['status'] !== 'aguardando') {
            $_SESSION['erro'] = 'Esta proposta já não está pendente.';
            header('Location: index.php?route=meus_fretes');
            exit();
        }

        if ($this->transporteModel->camionistaTemTransporteAtivo($camionistaId)) {
            $_SESSION['erro'] = 'Já possui um transporte activo.';
            header('Location: index.php?route=meus_fretes');
            exit();
        }

        if (!$this->transporteModel->aceitarProposta($id, $camionistaId)) {
            $_SESSION['erro'] = 'A proposta já foi alterada ou não está disponível.';
            header('Location: index.php?route=meus_fretes');
            exit();
        }

        $this->pedidoModel->updateStatus($transporte['id_pedido'], 'em_transporte');

        $historicoRegistado = $this->registarHistorico(
            $camionistaId,
            'aceitar_proposta',
            "O camionista aceitou o transporte #{$id}.",
            $id
        );

        if ($historicoRegistado) {
            $_SESSION['sucesso'] = 'Proposta aceite e registada no histórico.';
        } else {
            $_SESSION['sucesso'] = 'Proposta aceite, mas houve uma falha ao registar o histórico.';
        }

        header('Location: index.php?route=meus_fretes');
        exit();
    }

    // Rejeitar proposta
    public function rejeitarProposta($id) {

        Auth::requireRole('camionista');

        $id = (int)$id;
        $camionistaId = Auth::user()['id'];

        $transporte = $this->transporteModel->findById($id);

        if (!$transporte || (int)$transporte['id_camionista'] !== (int)$camionistaId) {
            $_SESSION['erro'] = 'Proposta não encontrada ou sem autorização.';
            header('Location: index.php?route=meus_fretes');
            exit();
        }

        if ($transporte['status'] !== 'aguardando') {
            $_SESSION['erro'] = 'Esta proposta já não está pendente.';
            header('Location: index.php?route=meus_fretes');
            exit();
        }

        if (!$this->transporteModel->updateStatus($id, 'cancelado')) {
            $_SESSION['erro'] = 'Não foi possível rejeitar a proposta.';
        } else {

            $historicoRegistado = $this->registarHistorico(
                $camionistaId,
                'rejeitar_proposta',
                "O camionista rejeitou a proposta de transporte #{$id}.",
                $id
            );

            if ($historicoRegistado) {
                $_SESSION['sucesso'] = 'Proposta rejeitada e registada no histórico.';
            } else {
                $_SESSION['sucesso'] = 'Proposta rejeitada, mas houve uma falha ao registar o histórico.';
            }
        }

        header('Location: index.php?route=meus_fretes');
        exit();
    }
}
?>
