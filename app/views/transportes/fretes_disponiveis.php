<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-dark">🚛 Fretes Disponíveis</h1>
            <p class="text-muted">Escolha um frete para transportar</p>
        </div>
        <span class="badge bg-success"><?= count($fretes ?? []) ?> fretes disponíveis</span>
    </div>
    
    <!-- Filtro -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="index.php" class="row g-3">
                <input type="hidden" name="route" value="fretes_disponiveis">
                <div class="col-md-10">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-geo-alt"></i></span>
                        <input type="text" name="regiao" class="form-control" placeholder="Filtrar por região" value="<?= htmlspecialchars($_GET['regiao'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i> Filtrar
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <?php if(empty($fretes)): ?>
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-truck fs-1 text-muted"></i>
                <p class="text-muted mt-3">Nenhum frete disponível no momento</p>
                <p class="text-muted small">Volte mais tarde para novas oportunidades</p>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach($fretes as $frete): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm h-100 hover-scale">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h5 class="fw-bold mb-0 text-success">
                                    <i class="bi bi-box-seal"></i> <?= htmlspecialchars($frete['produto_nome']) ?>
                                </h5>
                                <span class="badge bg-success">Disponível</span>
                            </div>
                            
                            <div class="mb-3">
                                <div class="d-flex align-items-center gap-2 mb-2 text-muted small">
                                    <i class="bi bi-geo-alt-fill text-primary"></i>
                                    <span><?= htmlspecialchars($frete['origem']) ?> → <?= htmlspecialchars($frete['destino']) ?></span>
                                </div>
                                <div class="d-flex align-items-center gap-2 mb-2 text-muted small">
                                    <i class="bi bi-person"></i>
                                    <span>Produtor: <?= htmlspecialchars($frete['produtor_nome']) ?></span>
                                </div>
                                <div class="d-flex align-items-center gap-2 mb-2 text-muted small">
                                    <i class="bi bi-building"></i>
                                    <span>Empresa: <?= htmlspecialchars($frete['empresa_nome']) ?></span>
                                </div>
                                <div class="d-flex align-items-center gap-2 mb-2 text-muted small">
                                    <i class="bi bi-box"></i>
                                    <span><?= number_format($frete['quantidade_solicitada'], 2) ?> toneladas</span>
                                </div>
                                <div class="d-flex align-items-center gap-2 mb-2 text-muted small">
                                    <i class="bi bi-calendar"></i>
                                    <span>Retirada: <?= date('d/m/Y', strtotime($frete['data_retirada'])) ?></span>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-muted">💰 Valor do Frete:</span>
                                <span class="h5 fw-bold text-success mb-0"><?= number_format($frete['valor_frete'], 2) ?> Kz</span>
                            </div>
                            
                            <a href="index.php?route=transporte_aceitar&id=<?= $frete['id'] ?>" 
                               onclick="return confirm('Confirmar aceite deste frete?')"
                               class="btn btn-success w-100">
                                <i class="bi bi-check-circle me-1"></i> Aceitar Frete
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>