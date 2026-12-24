<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="container-fluid px-4">
    
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <h1 class="h2 fw-bold text-dark mb-1">Bem-vindo, <?= htmlspecialchars($_SESSION['user_nome']) ?>! 🏢</h1>
                            <p class="text-muted mb-0">Gerencie suas compras e transportes</p>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                <i class="bi bi-calendar-check me-1"></i> <?= date('d/m/Y') ?>
                            </span>
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                                <i class="bi bi-building me-1"></i> Empresa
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
                            <i class="bi bi-cart-check fs-3 text-primary"></i>
                        </div>
                        <span class="badge bg-light text-dark">Total</span>
                    </div>
                    <h3 class="fw-bold mb-1"><?= $data['total_compras'] ?? 0 ?></h3>
                    <p class="text-muted mb-0">Compras Realizadas</p>
                    <div class="mt-2">
                        <small class="text-success"><i class="bi bi-arrow-up me-1"></i> +15% este mês</small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 hover-scale">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                            <i class="bi bi-clock-history fs-3 text-warning"></i>
                        </div>
                        <span class="badge bg-light text-dark">Em Andamento</span>
                    </div>
                    <h3 class="fw-bold mb-1"><?= $data['pedidos_ativos'] ?? 0 ?></h3>
                    <p class="text-muted mb-0">Pedidos Ativos</p>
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
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <i class="bi bi-truck fs-3 text-success"></i>
                        </div>
                        <span class="badge bg-light text-dark">Entregues</span>
                    </div>
                    <h3 class="fw-bold mb-1"><?= $data['total_compras'] ?? 0 ?></h3>
                    <p class="text-muted mb-0">Pedidos Entregues</p>
                    <div class="mt-2">
                        <small class="text-success"><i class="bi bi-check-circle me-1"></i> Concluídos</small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 hover-scale">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="bg-info bg-opacity-10 rounded-3 p-3">
                            <i class="bi bi-chat-dots fs-3 text-info"></i>
                        </div>
                        <span class="badge bg-light text-dark">Novas</span>
                    </div>
                    <h3 class="fw-bold mb-1"><?= $data['mensagens_nao_lidas'] ?? 0 ?></h3>
                    <p class="text-muted mb-0">Mensagens Não Lidas</p>
                    <div class="mt-2">
                        <small class="text-info"><i class="bi bi-envelope me-1"></i> Ver mensagens</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders & Actions -->
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-cart me-2 text-success"></i> Últimos Pedidos
                        </h5>
                        <a href="index.php?route=pedidos" class="btn btn-sm btn-outline-success rounded-pill">Ver todos</a>
                    </div>
                </div>
                <div class="card-body p-4">
                    <?php if(empty($data['ultimos_pedidos'])): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-cart-x fs-1 text-muted opacity-25"></i>
                            <p class="text-muted mt-3">Nenhum pedido realizado</p>
                            <a href="index.php?route=produtos" class="btn btn-success mt-2 rounded-pill">
                                <i class="bi bi-search me-1"></i> Buscar Produtos
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produto</th>
                                        <th>Valor</th>
                                        <th>Status</th>
                                        <th>Data</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach(array_slice($data['ultimos_pedidos'], 0, 5) as $pedido): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-medium"><?= htmlspecialchars($pedido['produto_nome']) ?></div>
                                                <small class="text-muted"><?= number_format($pedido['quantidade_solicitada'], 2) ?> ton</small>
                                            </td>
                                            <td class="fw-bold text-success"><?= number_format($pedido['valor_total'], 2) ?> Kz</td>
                                            <td>
                                                <span class="badge status-<?= $pedido['status'] ?>">
                                                    <?= str_replace('_', ' ', $pedido['status']) ?>
                                                </span>
                                            </td>
                                            <td class="text-muted small"><?= date('d/m/Y', strtotime($pedido['created_at'])) ?></td>
                                            <td>
                                                <a href="index.php?route=pedido_detalhes&id=<?= $pedido['id'] ?>" class="btn btn-sm btn-light rounded-circle">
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
                        <a href="index.php?route=produtos" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 border-0 rounded-3 hover-bg">
                            <span><i class="bi bi-search text-success me-2"></i> Buscar Produtos</span>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                        <a href="index.php?route=pedidos" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 border-0 rounded-3 hover-bg">
                            <span><i class="bi bi-clipboard-list text-primary me-2"></i> Meus Pedidos</span>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                        <a href="index.php?route=transportes_status" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 border-0 rounded-3 hover-bg">
                            <span><i class="bi bi-truck text-warning me-2"></i> Acompanhar Transportes</span>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                        <a href="index.php?route=mensagens" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 border-0 rounded-3 hover-bg">
                            <span><i class="bi bi-chat-dots text-info me-2"></i> Mensagens</span>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Quick Stats -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-graph-up me-2 text-success"></i> Resumo Rápido</h6>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Compras este mês</span>
                        <span class="fw-bold"><?= $data['total_compras'] ?? 0 ?></span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Pedidos ativos</span>
                        <span class="fw-bold text-warning"><?= $data['pedidos_ativos'] ?? 0 ?></span>
                    </div>
                    <div class="d-flex justify-content-between py-2">
                        <span class="text-muted">Mensagens não lidas</span>
                        <span class="fw-bold text-danger"><?= $data['mensagens_nao_lidas'] ?? 0 ?></span>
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