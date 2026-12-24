<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 text-center">
                    <h1 class="h2 fw-bold text-dark mb-1">Bem-vindo, <?= htmlspecialchars($_SESSION['user_nome'] ?? 'Usuário') ?>! 👋</h1>
                    <p class="text-muted">Dashboard do AgroLink</p>
                    <div class="mt-3">
                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                            <i class="bi bi-calendar-check me-1"></i> <?= date('d/m/Y') ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 text-center py-5">
                    <i class="bi bi-speedometer2 fs-1 text-muted opacity-25"></i>
                    <h5 class="fw-bold mt-3">Painel em Construção</h5>
                    <p class="text-muted">Este dashboard está sendo personalizado para seu perfil.</p>
                    <a href="index.php?route=produtos" class="btn btn-success rounded-pill mt-2">
                        <i class="bi bi-box-seam me-1"></i> Ver Produtos
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>