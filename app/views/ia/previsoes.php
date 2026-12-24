<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="container-fluid px-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <h1 class="h2 fw-bold text-dark mb-1">🌤️ Previsões Climáticas</h1>
                            <p class="text-muted mb-0">Acompanhe as condições climáticas para sua região</p>
                        </div>
                        <div>
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                <i class="bi bi-geo-alt me-1"></i> <?= Auth::user()['regiao'] ?? 'Huíla' ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Resumo Climático -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-warning bg-opacity-10 rounded-3 p-3 me-3">
                            <i class="bi bi-thermometer-high fs-3 text-warning"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Temperatura Média</small>
                            <h4 class="fw-bold mb-0"><?= round(($media['temp_min_media'] ?? 0 + $media['temp_max_media'] ?? 0) / 2, 1) ?>°C</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3 me-3">
                            <i class="bi bi-droplet fs-3 text-primary"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Precipitação Anual</small>
                            <h4 class="fw-bold mb-0"><?= round($media['precipitacao_media'] ?? 0, 1) ?> mm</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-info bg-opacity-10 rounded-3 p-3 me-3">
                            <i class="bi bi-moisture fs-3 text-info"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Humidade Média</small>
                            <h4 class="fw-bold mb-0"><?= round($media['humidade_media'] ?? 0, 1) ?>%</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-danger bg-opacity-10 rounded-3 p-3 me-3">
                            <i class="bi bi-exclamation-triangle fs-3 text-danger"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Alertas</small>
                            <h4 class="fw-bold mb-0"><?= count($alertas ?? []) ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Previsão dos Próximos Dias -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-calendar3 me-2 text-success"></i> Previsão para os Próximos 7 Dias
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <?php foreach($previsaoClima ?? [] as $dia): ?>
                            <div class="col-md">
                                <div class="card border-0 bg-light rounded-4 text-center p-3">
                                    <small class="text-muted"><?= date('d/m', strtotime($dia['data'])) ?></small>
                                    <div class="my-2">
                                        <?php
                                        $icone = 'bi-cloud-sun';
                                        if ($dia['precipitacao'] > 20) $icone = 'bi-cloud-rain-heavy';
                                        elseif ($dia['precipitacao'] > 5) $icone = 'bi-cloud-rain';
                                        elseif ($dia['precipitacao'] > 0) $icone = 'bi-cloud-drizzle';
                                        ?>
                                        <i class="bi <?= $icone ?> fs-2 text-warning"></i>
                                    </div>
                                    <div>
                                        <span class="fw-bold"><?= round($dia['temp_max']) ?>°</span>
                                        <span class="text-muted">/ <?= round($dia['temp_min']) ?>°</span>
                                    </div>
                                    <small class="text-muted"><?= round($dia['precipitacao']) ?>mm</small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Alertas Climáticos -->
    <?php if(!empty($alertas)): ?>
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-exclamation-triangle me-2 text-danger"></i> Alertas Climáticos
                    </h5>
                </div>
                <div class="card-body p-4">
                    <?php foreach($alertas as $alerta): ?>
                        <div class="alert alert-<?= $alerta['nivel'] == 'critico' ? 'danger' : 'warning' ?> d-flex align-items-center" role="alert">
                            <i class="bi bi-<?= $alerta['nivel'] == 'critico' ? 'exclamation-octagon' : 'info-circle' ?> fs-5 me-3"></i>
                            <div>
                                <strong><?= date('d/m/Y', strtotime($alerta['data'])) ?>:</strong>
                                <?= $alerta['mensagem'] ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>