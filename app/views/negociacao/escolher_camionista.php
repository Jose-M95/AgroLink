<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h2 fw-bold text-dark">
                <i class="bi bi-truck me-2 text-success"></i>Escolher Camionista
            </h1>
            <p class="text-muted">Selecione um camionista para negociar o frete</p>
        </div>
        <div class="col-auto">
            <a href="index.php?route=pedidos" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Voltar
            </a>
        </div>
    </div>
    
    <?php if(empty($camionistas)): ?>
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-truck fs-1 text-muted"></i>
                <h5 class="mt-3">Nenhum camionista disponível</h5>
                <p class="text-muted">No momento não há camionistas disponíveis para frete.</p>
                <a href="index.php?route=pedidos" class="btn btn-secondary mt-3">
                    <i class="bi bi-arrow-left me-1"></i> Voltar aos pedidos
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach($camionistas as $camionista): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm h-100 hover-scale">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="fw-bold mb-1"><?= htmlspecialchars($camionista['nome']) ?></h5>
                                    <span class="badge bg-success">Disponível</span>
                                </div>
                                <div class="text-center">
                                    <div class="text-warning">
                                        <i class="bi bi-star-fill"></i>
                                        <span class="fw-bold"><?= number_format($camionista['reputacao'] ?? 5.0, 1) ?></span>
                                    </div>
                                    <small class="text-muted">Reputação</small>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="d-flex align-items-center gap-2 mb-2 text-muted small">
                                    <i class="bi bi-geo-alt"></i>
                                    <span><?= htmlspecialchars($camionista['regiao'] ?? 'Não definida') ?></span>
                                </div>
                                <div class="d-flex align-items-center gap-2 mb-2 text-muted small">
                                    <i class="bi bi-telephone"></i>
                                    <span><?= htmlspecialchars($camionista['telefone'] ?? 'Não informado') ?></span>
                                </div>
                                <div class="d-flex align-items-center gap-2 mb-2 text-muted small">
                                    <i class="bi bi-truck"></i>
                                    <span><?= htmlspecialchars($camionista['veiculo'] ?? 'Veículo não informado') ?></span>
                                </div>
                                <div class="d-flex align-items-center gap-2 text-muted small">
                                    <i class="bi bi-box"></i>
                                    <span>Capacidade: <?= $camionista['capacidade_ton'] ? number_format($camionista['capacidade_ton'], 2) . ' ton' : 'Não informada' ?></span>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <a href="index.php?route=negociacao_iniciar&pedido_id=<?= $_GET['pedido_id'] ?>&camionista_id=<?= $camionista['id'] ?>" 
                                   class="btn btn-success">
                                    <i class="bi bi-chat-dots me-1"></i> Negociar Frete
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>