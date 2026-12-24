<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-check-circle me-2"></i> Finalizar Negociação
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        Preencha os dados finais para contratar o camionista.
                    </div>
                    
                    <form action="index.php?route=negociacao_finalizar" method="POST">
                        <input type="hidden" name="pedido_id" value="<?= $_GET['pedido_id'] ?>">
                        <input type="hidden" name="camionista_id" value="<?= $_GET['camionista_id'] ?>">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-cash text-success me-1"></i> Valor Combinado (Kz) *
                            </label>
                            <input type="number" name="valor_combinado" class="form-control" required step="100" min="100" placeholder="Ex: 15000">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-geo-alt text-success me-1"></i> Origem *
                            </label>
                            <input type="text" name="origem" class="form-control" required placeholder="Ex: Fazenda do João, Huíla">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-geo-alt text-danger me-1"></i> Destino *
                            </label>
                            <input type="text" name="destino" class="form-control" required placeholder="Ex: Fábrica, Lubango">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-calendar text-warning me-1"></i> Data de Retirada *
                            </label>
                            <input type="date" name="data_retirada" class="form-control" required min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="index.php?route=pedidos" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-truck me-1"></i> Contratar Camionista
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>