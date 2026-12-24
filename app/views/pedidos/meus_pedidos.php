<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold text-dark">Meus Pedidos</h1>
            <p class="text-muted">Acompanhe todos os seus pedidos</p>
        </div>
    </div>

    <?php if(empty($pedidos)): ?>
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-cart-x fs-1 text-muted"></i>
                <p class="text-muted mt-3">Nenhum pedido encontrado</p>
                <?php if(Auth::isEmpresa()): ?>
                    <a href="index.php?route=produtos" class="btn btn-success mt-2">
                        <i class="bi bi-search me-1"></i> Buscar Produtos
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Produto</th>
                                <th>Quantidade</th>
                                <th>Valor Total</th>
                                <th>Status</th>
                                <th>Data</th>
                                <th>Acoes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($pedidos as $pedido): ?>
                                <tr>
                                    <td class="fw-bold">#<?= $pedido['id'] ?></td>
                                    <td class="fw-medium"><?= htmlspecialchars($pedido['produto_nome']) ?></td>
                                    <td><?= number_format($pedido['quantidade_solicitada'], 2) ?> ton</td>
                                    <td class="fw-bold text-success"><?= number_format($pedido['valor_total'], 2) ?> Kz</td>
                                    <td>
                                        <span class="badge status-<?= $pedido['status'] ?>">
                                            <?= str_replace('_', ' ', $pedido['status']) ?>
                                        </span>
                                    </td>
                                    <td class="text-muted small"><?= date('d/m/Y', strtotime($pedido['created_at'])) ?></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="index.php?route=pedido_detalhes&id=<?= $pedido['id'] ?>" class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            
                                            <?php if(Auth::isEmpresa() && $pedido['status'] == 'pendente'): ?>
                                                <a href="index.php?route=negociacao_escolher&pedido_id=<?= $pedido['id'] ?>" 
                                                   class="btn btn-sm btn-warning">
                                                    <i class="bi bi-truck me-1"></i> Contratar Transporte
                                                </a>
                                            <?php endif; ?>
                                            
                                            <?php if(Auth::isEmpresa() && $pedido['status'] == 'pendente'): ?>
                                                <a href="index.php?route=transporte_solicitar&pedido_id=<?= $pedido['id'] ?>" 
                                                   class="btn btn-sm btn-success">
                                                    <i class="bi bi-truck me-1"></i> Solicitar Transporte
                                                </a>
                                            <?php endif; ?>
                                            
                                            <?php if($pedido['status'] == 'pendente' && Auth::isEmpresa()): ?>
                                                <a href="index.php?route=pedido_cancelar&id=<?= $pedido['id'] ?>" 
                                                   onclick="return confirm('Cancelar este pedido?')"
                                                   class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-x-lg"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>