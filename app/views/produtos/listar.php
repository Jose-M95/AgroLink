<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h2 fw-bold text-dark">Produtos Disponíveis</h1>
        <p class="text-muted">Encontre os melhores produtos agrícolas</p>
    </div>
    <?php if(Auth::isProdutor()): ?>
        <a href="index.php?route=produtos_cadastrar" class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i> Novo Produto
        </a>
    <?php endif; ?>
</div>

<!-- Filtros -->
<?php if(Auth::isEmpresa()): ?>
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h6 class="fw-bold mb-3"><i class="bi bi-funnel me-2"></i>Filtrar Produtos</h6>
        <form method="GET" action="index.php" class="row g-3">
            <input type="hidden" name="route" value="produtos">
            <div class="col-md-3">
                <input type="text" name="regiao" class="form-control" placeholder="Região" value="<?= htmlspecialchars($_GET['regiao'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <input type="text" name="categoria" class="form-control" placeholder="Categoria" value="<?= htmlspecialchars($_GET['categoria'] ?? '') ?>">
            </div>
            <div class="col-md-2">
                <input type="number" name="min_preco" class="form-control" placeholder="Preço min" value="<?= htmlspecialchars($_GET['min_preco'] ?? '') ?>">
            </div>
            <div class="col-md-2">
                <input type="number" name="max_preco" class="form-control" placeholder="Preço max" value="<?= htmlspecialchars($_GET['max_preco'] ?? '') ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i> Buscar
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- Products Grid -->
<?php if(empty($produtos)): ?>
<div class="card shadow-sm">
    <div class="card-body text-center py-5">
        <i class="bi bi-box-seam fs-1 text-muted"></i>
        <p class="text-muted mt-3">Nenhum produto encontrado</p>
        <?php if(Auth::isProdutor()): ?>
            <a href="index.php?route=produtos_cadastrar" class="btn btn-success mt-2">
                <i class="bi bi-plus-lg me-1"></i> Cadastrar Produto
            </a>
        <?php endif; ?>
    </div>
</div>
<?php else: ?>
<div class="row g-4">
    <?php foreach($produtos as $produto): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100 hover-scale">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h5 class="fw-bold mb-0"><?= htmlspecialchars($produto['nome']) ?></h5>
                        <?php if(Auth::isProdutor() && isset($produto['id_produtor']) && $produto['id_produtor'] == Auth::user()['id']): ?>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="index.php?route=produtos_editar&id=<?= $produto['id'] ?>"><i class="bi bi-pencil me-2"></i>Editar</a></li>
                                    <li><a class="dropdown-item text-danger" href="index.php?route=produtos_deletar&id=<?= $produto['id'] ?>" onclick="return confirm('Tem certeza?')"><i class="bi bi-trash me-2"></i>Excluir</a></li>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <p class="text-muted small"><?= htmlspecialchars(substr($produto['descricao'] ?? '', 0, 80)) ?>...</p>
                    
                    <hr class="my-3">
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Preço/ton:</span>
                        <span class="fw-bold text-success"><?= number_format($produto['preco_ton'], 2) ?> Kz</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Quantidade:</span>
                        <span><?= number_format($produto['quantidade_ton'], 2) ?> ton</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted small">Região:</span>
                        <span><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($produto['regiao']) ?></span>
                    </div>
                    
                    <?php if(Auth::isEmpresa()): ?>
                        <!-- Botão que abre o modal -->
                        <button type="button" class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#modalComprar<?= $produto['id'] ?>">
                            <i class="bi bi-cart-plus me-1"></i> Comprar
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- MODAL DE COMPRA (FORA DO CARD) -->
        <?php if(Auth::isEmpresa()): ?>
        <div class="modal fade" id="modalComprar<?= $produto['id'] ?>" tabindex="-1" aria-labelledby="modalComprarLabel<?= $produto['id'] ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="index.php?route=pedido_criar" method="POST">
                        <input type="hidden" name="produto_id" value="<?= $produto['id'] ?>">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title fw-bold" id="modalComprarLabel<?= $produto['id'] ?>">
                                <i class="bi bi-cart-plus me-2"></i> Comprar <?= htmlspecialchars($produto['nome']) ?>
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Produto</label>
                                <div class="form-control bg-light"><?= htmlspecialchars($produto['nome']) ?></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Preço por tonelada</label>
                                <div class="form-control bg-light"><?= number_format($produto['preco_ton'], 2) ?> Kz</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Quantidade Disponível</label>
                                <div class="form-control bg-light"><?= number_format($produto['quantidade_ton'], 2) ?> toneladas</div>
                            </div>
                            <div class="mb-3">
                                <label for="quantidade_<?= $produto['id'] ?>" class="form-label fw-semibold">
                                    Quantidade (toneladas) *
                                </label>
                                <input type="number" 
                                       name="quantidade" 
                                       id="quantidade_<?= $produto['id'] ?>" 
                                       class="form-control" 
                                       step="0.1" 
                                       min="0.1" 
                                       max="<?= $produto['quantidade_ton'] ?>" 
                                       required
                                       placeholder="Digite a quantidade desejada">
                                <small class="text-muted">Disponível: <?= number_format($produto['quantidade_ton'], 2) ?> toneladas</small>
                            </div>
                            <div class="mb-3">
                                <label for="observacao_<?= $produto['id'] ?>" class="form-label fw-semibold">
                                    Observações
                                </label>
                                <textarea name="observacao" id="observacao_<?= $produto['id'] ?>" class="form-control" rows="2" placeholder="Observações sobre o pedido (opcional)"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="bi bi-x-lg me-1"></i> Cancelar
                            </button>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-lg me-1"></i> Finalizar Compra
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Script para garantir que os modals funcionem -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inicializar todos os modals manualmente (garantia)
        var modals = document.querySelectorAll('.modal');
        modals.forEach(function(modal) {
            new bootstrap.Modal(modal);
        });
    });
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>