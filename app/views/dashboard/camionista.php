<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="container-fluid px-4">
    
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <h1 class="h2 fw-bold text-dark mb-1">Bem-vindo, <?= htmlspecialchars($_SESSION['user_nome']) ?>! 🚛</h1>
                            <p class="text-muted mb-0">Gerencie seus fretes e entregas</p>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                <i class="bi bi-calendar-check me-1"></i> <?= date('d/m/Y') ?>
                            </span>
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                                <i class="bi bi-truck me-1"></i> Camionista
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 hover-scale">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                            <i class="bi bi-truck fs-3 text-primary"></i>
                        </div>
                        <span class="badge bg-light text-dark">Disponíveis</span>
                    </div>
                    <h3 class="fw-bold mb-1"><?= $data['fretes_disponiveis'] ?? 0 ?></h3>
                    <p class="text-muted mb-0">Fretes Disponíveis</p>
                    <div class="mt-2">
                        <small class="text-success"><i class="bi bi-arrow-up me-1"></i> +5 novos hoje</small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 hover-scale">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <i class="bi bi-check-circle fs-3 text-success"></i>
                        </div>
                        <span class="badge bg-light text-dark">Aceitos</span>
                    </div>
                    <h3 class="fw-bold mb-1"><?= $data['meus_fretes'] ?? 0 ?></h3>
                    <p class="text-muted mb-0">Fretes Aceitos</p>
                    <div class="mt-2">
                        <small class="text-success"><i class="bi bi-check-circle me-1"></i> Em andamento</small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 hover-scale">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                            <i class="bi bi-cash-stack fs-3 text-warning"></i>
                        </div>
                        <span class="badge bg-light text-dark">Ganhos</span>
                    </div>
                    <h3 class="fw-bold mb-1">0.00 Kz</h3>
                    <p class="text-muted mb-0">Ganhos Totais</p>
                    <div class="mt-2">
                        <small class="text-warning"><i class="bi bi-clock me-1"></i> Em processamento</small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 hover-scale">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="bg-info bg-opacity-10 rounded-3 p-3">
                            <i class="bi bi-star fs-3 text-info"></i>
                        </div>
                        <span class="badge bg-light text-dark">Avaliação</span>
                    </div>
                    <h3 class="fw-bold mb-1">5.0</h3>
                    <p class="text-muted mb-0">Reputação</p>
                    <div class="mt-2">
                        <small class="text-success"><i class="bi bi-star-fill me-1 text-warning"></i> Excelente</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Freights & Actions -->
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-truck me-2 text-success"></i> Últimos Fretes
                        </h5>
                        <a href="index.php?route=meus_fretes" class="btn btn-sm btn-outline-success rounded-pill">Ver todos</a>
                    </div>
                </div>
                <div class="card-body p-4">
                    <?php if(empty($data['ultimos_fretes'])): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-truck fs-1 text-muted opacity-25"></i>
                            <p class="text-muted mt-3">Nenhum frete realizado</p>
                            <a href="index.php?route=fretes_disponiveis" class="btn btn-success mt-2 rounded-pill">
                                <i class="bi bi-search me-1"></i> Ver Fretes Disponíveis
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produto</th>
                                        <th>Origem → Destino</th>
                                        <th>Status</th>
                                        <th>Valor</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach(array_slice($data['ultimos_fretes'], 0, 5) as $frete): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-medium"><?= htmlspecialchars($frete['produto_nome']) ?></div>
                                                <small class="text-muted"><?= number_format($frete['quantidade_solicitada'], 2) ?> ton</small>
                                            </td>
                                            <td>
                                                <small>
                                                    <i class="bi bi-geo-alt-fill text-success me-1"></i>
                                                    <?= htmlspecialchars($frete['origem'] ?? '?') ?>
                                                    <i class="bi bi-arrow-right mx-1"></i>
                                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                                    <?= htmlspecialchars($frete['destino'] ?? '?') ?>
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge status-<?= $frete['status'] ?>">
                                                    <?= str_replace('_', ' ', $frete['status'] ?? 'aguardando') ?>
                                                </span>
                                            </td>
                                            <td class="fw-bold text-success"><?= number_format($frete['valor_frete'] ?? 0, 2) ?> Kz</td>
                                            <td>
                                                <a href="index.php?route=meus_fretes" class="btn btn-sm btn-light rounded-circle">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-lightning-charge me-2 text-warning"></i> Ações Rápidas
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="list-group list-group-flush">
                        <a href="index.php?route=fretes_disponiveis" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 border-0 rounded-3 hover-bg">
                            <span><i class="bi bi-search text-success me-2"></i> Ver Fretes Disponíveis</span>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                        <a href="index.php?route=meus_fretes" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 border-0 rounded-3 hover-bg">
                            <span><i class="bi bi-list-check text-primary me-2"></i> Meus Fretes</span>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                        <a href="index.php?route=mensagens" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 border-0 rounded-3 hover-bg">
                            <span><i class="bi bi-chat-dots text-info me-2"></i> Mensagens</span>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Status Card -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-2 text-success"></i> Status Atual</h6>
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-success me-2 p-2">
                            <i class="bi bi-circle-fill" style="font-size: 8px;"></i>
                        </span>
                        <span>Disponível para fretes</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Fretes este mês</span>
                        <span class="fw-bold"><?= $data['meus_fretes'] ?? 0 ?></span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Taxa de conclusão</span>
                        <span class="fw-bold text-success">100%</span>
                    </div>
                    <div class="d-flex justify-content-between py-2">
                        <span class="text-muted">Avaliação média</span>
                        <span class="fw-bold text-warning">⭐ 5.0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Mobile adjustments for dashboard cards */
@media (max-width: 576px) {
    .dashboard-stats .col-6 {
        padding: 6px !important;
    }
    
    .dashboard-stats .card-body {
        padding: 12px !important;
        text-align: center;
    }
    
    .dashboard-stats .display-4 {
        font-size: 1.8rem !important;
    }
    
    .dashboard-stats .text-muted {
        font-size: 0.65rem !important;
    }
    
    /* Quick actions list */
    .list-group-item {
        padding: 10px 12px !important;
        font-size: 0.85rem;
    }
    
    .list-group-item i {
        font-size: 1rem !important;
    }
    
    /* Table adjustments */
    .table td, .table th {
        white-space: nowrap;
        font-size: 0.7rem;
        padding: 6px 4px !important;
    }
    
    .table .btn-sm {
        padding: 2px 6px !important;
        font-size: 0.6rem !important;
    }
    
    .table .badge {
        font-size: 0.55rem !important;
        padding: 3px 6px !important;
    }
}
.hover-scale {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-scale:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.08) !important;
}
.hover-bg:hover {
    background-color: #f8f9fa !important;
}
</style>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>