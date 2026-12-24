<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="container">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h2 fw-bold text-dark">
                        <i class="bi bi-chat-dots me-2 text-success"></i>Mensagens
                    </h1>
                    <p class="text-muted">Suas conversas com produtores, empresas e camionistas</p>
                </div>
                <div>
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                        <i class="bi bi-people me-1"></i> <?= count($conversas ?? []) ?> conversas
                    </span>
                </div>
            </div>
            
            <?php if(empty($conversas)): ?>
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center py-5">
                        <div class="display-1 text-muted opacity-25 mb-3">
                            <i class="bi bi-chat-dots"></i>
                        </div>
                        <h5 class="fw-bold">Nenhuma conversa ainda</h5>
                        <p class="text-muted">Comece a conversar com produtores ou empresas</p>
                        <?php if(Auth::isEmpresa()): ?>
                            <a href="index.php?route=produtos" class="btn btn-success mt-3">
                                <i class="bi bi-search me-2"></i> Buscar Produtos
                            </a>
                        <?php elseif(Auth::isProdutor()): ?>
                            <a href="index.php?route=produtos" class="btn btn-success mt-3">
                                <i class="bi bi-box-seam me-2"></i> Ver Produtos
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="card shadow-sm border-0">
                    <div class="card-body p-0">
                        <?php foreach($conversas as $conversa): ?>
                            <a href="index.php?route=mensagens_conversa&id=<?= $conversa['contato_id'] ?>" 
                               class="text-decoration-none text-dark">
                                <div class="d-flex align-items-center p-3 border-bottom hover-bg-light transition <?= $conversa['nao_lidas'] > 0 ? 'bg-light' : '' ?>">
                                    <div class="position-relative me-3">
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 55px; height: 55px;">
                                            <?php if($conversa['contato_tipo'] == 'produtor'): ?>
                                                <i class="bi bi-tree fs-3 text-success"></i>
                                            <?php elseif($conversa['contato_tipo'] == 'empresa'): ?>
                                                <i class="bi bi-building fs-3 text-primary"></i>
                                            <?php else: ?>
                                                <i class="bi bi-truck fs-3 text-warning"></i>
                                            <?php endif; ?>
                                        </div>
                                        <?php if($conversa['nao_lidas'] > 0): ?>
                                            <span class="position-absolute top-0 end-0 translate-middle badge rounded-pill bg-danger">
                                                <?= $conversa['nao_lidas'] ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="flex-grow-1 min-w-0">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h6 class="fw-bold mb-0 text-truncate">
                                                <?= htmlspecialchars($conversa['contato_nome']) ?>
                                            </h6>
                                            <small class="text-muted flex-shrink-0 ms-2">
                                                <?php 
                                                    $diff = time() - strtotime($conversa['ultima_mensagem']);
                                                    if ($diff < 60) echo 'agora';
                                                    elseif ($diff < 3600) echo floor($diff / 60) . 'min';
                                                    elseif ($diff < 86400) echo floor($diff / 3600) . 'h';
                                                    else echo date('d/m/Y', strtotime($conversa['ultima_mensagem']));
                                                ?>
                                            </small>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <p class="text-muted small mb-0 text-truncate" style="max-width: 70%;">
                                                <?php if($conversa['nao_lidas'] > 0): ?>
                                                    <span class="fw-bold text-success">●</span>
                                                <?php endif; ?>
                                                <?= htmlspecialchars(substr($conversa['ultimo_conteudo'] ?? '', 0, 50)) ?>
                                                <?php if(strlen($conversa['ultimo_conteudo'] ?? '') > 50): ?>...<?php endif; ?>
                                            </p>
                                            <small class="text-muted flex-shrink-0">
                                                <?php if($conversa['contato_tipo'] == 'produtor'): ?>
                                                    <span class="badge bg-success bg-opacity-10 text-success">Produtor</span>
                                                <?php elseif($conversa['contato_tipo'] == 'empresa'): ?>
                                                    <span class="badge bg-primary bg-opacity-10 text-primary">Empresa</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning bg-opacity-10 text-warning">Camionista</span>
                                                <?php endif; ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    .hover-bg-light:hover {
        background-color: #f8f9fa !important;
    }
    .transition {
        transition: all 0.2s ease;
    }
    .min-w-0 {
        min-width: 0;
    }
</style>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>