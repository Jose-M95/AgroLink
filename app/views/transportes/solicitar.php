<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-truck me-2"></i> Solicitar Transporte
                    </h5>
                </div>
                <div class="card-body">
                    
                    <?php if(isset($_SESSION['erro'])): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <?= $_SESSION['erro']; unset($_SESSION['erro']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(isset($_SESSION['sucesso'])): ?>
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-2"></i>
                            <?= $_SESSION['sucesso']; unset($_SESSION['sucesso']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Verificar se $pedido existe -->
                    <?php if(isset($pedido) && $pedido): ?>
                    
                    <!-- Resumo do Pedido -->
                    <div class="alert alert-info">
                        <h6 class="fw-bold mb-2"><i class="bi bi-receipt me-2"></i>Resumo do Pedido #<?= $pedido['id'] ?></h6>
                        <div class="row g-3">
                            <div class="col-6">
                                <small class="text-muted d-block">Produto</small>
                                <span class="fw-medium"><?= htmlspecialchars($pedido['produto_nome']) ?></span>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Quantidade</small>
                                <span class="fw-medium"><?= number_format($pedido['quantidade_solicitada'], 2) ?> toneladas</span>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Valor Total</small>
                                <span class="fw-bold text-success"><?= number_format($pedido['valor_total'], 2) ?> Kz</span>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Produtor</small>
                                <span><?= htmlspecialchars($pedido['produtor_nome']) ?></span>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Telefone do Produtor</small>
                                <span><?= htmlspecialchars($pedido['produtor_telefone'] ?? 'Não informado') ?></span>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Região</small>
                                <span><?= htmlspecialchars($pedido['produtor_regiao'] ?? 'Huíla') ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Formulário -->
                    <form action="index.php?route=transporte_solicitar" method="POST" class="mt-4">
                        <input type="hidden" name="pedido_id" value="<?= $pedido['id'] ?>">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-geo-alt text-success me-1"></i> Origem (Local de retirada) *
                            </label>
                            <input type="text" name="origem" class="form-control" required 
                                   value="<?= htmlspecialchars($pedido['produtor_regiao'] ?? 'Huíla') ?>"
                                   placeholder="Ex: Fazenda do João, Huíla">
                            <small class="text-muted">Endereço completo onde o produto será retirado</small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-geo-alt text-danger me-1"></i> Destino *
                            </label>
                            <input type="text" name="destino" class="form-control" required 
                                   placeholder="Ex: Fábrica, Lubango">
                            <small class="text-muted">Endereço completo onde o produto será entregue</small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-calendar text-warning me-1"></i> Data de Retirada *
                            </label>
                            <input type="date" name="data_retirada" class="form-control" required 
                                   min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-cash text-success me-1"></i> Valor do Frete (Kz) *
                            </label>
                            <input type="number" name="valor_frete" class="form-control" required 
                                   step="100" min="100" placeholder="Ex: 15000">
                            <small class="text-muted">Valor que será pago ao camionista pelo transporte</small>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="index.php?route=pedidos" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle me-1"></i> Solicitar Transporte
                            </button>
                        </div>
                    </form>
                    
                    <?php else: ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Pedido não encontrado. <a href="index.php?route=pedidos" class="alert-link">Voltar para meus pedidos</a>
                        </div>
                    <?php endif; ?>
                    
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>