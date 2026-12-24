<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="container-fluid px-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <h1 class="h2 fw-bold text-dark mb-1">🤖 AgroLink IA</h1>
                            <p class="text-muted mb-0">Recomendações inteligentes para sua produção agrícola</p>
                        </div>
                        <div>
                            <button class="btn btn-success rounded-pill" data-bs-toggle="modal" data-bs-target="#modalGerarRecomendacao">
                                <i class="bi bi-plus-circle me-1"></i> Gerar Nova Recomendação
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                            <i class="bi bi-robot fs-3 text-primary"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-1"><?= count($recomendacoes ?? []) ?></h3>
                    <p class="text-muted mb-0">Recomendações Ativas</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <i class="bi bi-check-circle fs-3 text-success"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-1"><?= count(array_filter($recomendacoes ?? [], function($r) { return $r['status'] == 'aceita'; })) ?></h3>
                    <p class="text-muted mb-0">Recomendações Aceitas</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                            <i class="bi bi-clock fs-3 text-warning"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-1"><?= count(array_filter($recomendacoes ?? [], function($r) { return $r['status'] == 'pendente'; })) ?></h3>
                    <p class="text-muted mb-0">Pendentes</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="bg-info bg-opacity-10 rounded-3 p-3">
                            <i class="bi bi-cloud-sun fs-3 text-info"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-1"><?= date('d/m/Y') ?></h3>
                    <p class="text-muted mb-0">Última Atualização</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recomendações -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-lightbulb me-2 text-warning"></i> Recomendações Personalizadas
                    </h5>
                </div>
                <div class="card-body p-4">
                    <?php if(empty($recomendacoes)): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-robot fs-1 text-muted opacity-25"></i>
                            <p class="text-muted mt-3">Nenhuma recomendação disponível</p>
                            <button class="btn btn-success mt-2 rounded-pill" data-bs-toggle="modal" data-bs-target="#modalGerarRecomendacao">
                                <i class="bi bi-plus-circle me-1"></i> Gerar Primeira Recomendação
                            </button>
                        </div>
                    <?php else: ?>
                        <div class="row g-4">
                            <?php foreach($recomendacoes as $rec): ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="card h-100 border-0 shadow-sm hover-scale">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <h5 class="fw-bold mb-0"><?= htmlspecialchars($rec['cultura_nome']) ?></h5>
                                                <span class="badge bg-<?= $rec['nivel_aptidao'] == 'alto' ? 'success' : ($rec['nivel_aptidao'] == 'medio' ? 'warning' : 'danger') ?>">
                                                    <?= ucfirst($rec['nivel_aptidao']) ?>
                                                </span>
                                            </div>
                                            <div class="mb-3">
                                                <div class="progress" style="height: 8px;">
                                                    <div class="progress-bar bg-success" style="width: <?= $rec['pontuacao'] ?>%;"></div>
                                                </div>
                                                <small class="text-muted">Aptidão: <?= $rec['pontuacao'] ?>%</small>
                                            </div>
                                            <p class="text-muted small"><?= htmlspecialchars(substr($rec['motivacao'] ?? '', 0, 100)) ?>...</p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-success">
                                                    <i class="bi bi-arrow-up-right me-1"></i>
                                                    <?= number_format($rec['produtividade_estimada'] ?? 0, 2) ?> ton/ha
                                                </small>
                                                <?php if($rec['status'] == 'pendente'): ?>
                                                    <a href="index.php?route=ia_aceitar&id=<?= $rec['id'] ?>" class="btn btn-sm btn-success rounded-pill">
                                                        <i class="bi bi-check-lg me-1"></i> Aceitar
                                                    </a>
                                                <?php else: ?>
                                                    <span class="badge bg-<?= $rec['status'] == 'aceita' ? 'success' : 'secondary' ?>">
                                                        <?= ucfirst($rec['status']) ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Gerar Recomendação -->
<div class="modal fade" id="modalGerarRecomendacao" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="index.php?route=ia_gerar" method="POST">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-robot me-2"></i> Gerar Recomendações
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Região</label>
                        <input type="text" name="regiao" class="form-control" value="<?= Auth::user()['regiao'] ?? 'Huíla' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Área Disponível (hectares)</label>
                        <input type="number" name="area" class="form-control" step="0.1" placeholder="Ex: 5.0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Orçamento (Kz)</label>
                        <input type="number" name="orcamento" class="form-control" placeholder="Ex: 500000">
                    </div>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        O sistema analisará dados de solo, clima e mercado para recomendar as melhores culturas.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-robot me-1"></i> Gerar Recomendações
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.hover-scale {
    transition: all 0.3s ease;
}
.hover-scale:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.08) !important;
}
</style>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>