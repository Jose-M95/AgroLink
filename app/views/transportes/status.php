
<?php require_once __DIR__ . '/../partials/header.php'; ?>

<?php
$estados = [
    'aguardando' => [
        'texto' => 'Aguardando',
        'icone' => 'bi-hourglass-split'
    ],
    'aceito' => [
        'texto' => 'Aceite',
        'icone' => 'bi-truck'
    ],
    'em_rota' => [
        'texto' => 'Em rota',
        'icone' => 'bi-geo-alt'
    ],
    'entregue' => [
        'texto' => 'Entregue',
        'icone' => 'bi-check-circle-fill'
    ],
    'cancelado' => [
        'texto' => 'Cancelado',
        'icone' => 'bi-x-circle-fill'
    ]
];

$transportes = is_array($transportes ?? null) ? $transportes : [];

$total = count($transportes);

$contagem = [
    'aguardando' => 0,
    'aceito' => 0,
    'em_rota' => 0,
    'entregue' => 0,
    'cancelado' => 0
];

foreach ($transportes as $item) {
    $status = $item['status'] ?? 'aguardando';

    if (isset($contagem[$status])) {
        $contagem[$status]++;
    }
}
?>

<style>
/* =====================================
   AGROLINK - STATUS DOS TRANSPORTES
===================================== */

.agro-status {
    width: 100%;
    max-width: 1400px;
    margin: 0 auto;
    padding: 24px 20px 40px;
    color: #1f2937;
    font-family: inherit;
}

.agro-status * {
    box-sizing: border-box;
}

.agro-status i.bi {
    display: inline-block;
    line-height: 1;
    vertical-align: middle;
}

/* CABEÇALHO */

.agro-hero {
    position: relative;
    overflow: hidden;
    background: linear-gradient(120deg, #123d2c, #17633e 65%, #218451);
    border-radius: 18px;
    padding: 35px;
    color: #ffffff;
    margin-bottom: 25px;
    box-shadow: 0 8px 24px rgba(20, 83, 45, .13);
}

.agro-hero::after {
    content: "";
    position: absolute;
    width: 260px;
    height: 260px;
    right: -70px;
    top: -100px;
    border-radius: 50%;
    background: rgba(255,255,255,.07);
}

.agro-hero-content {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
}

.agro-brand {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
    color: #bce7cc;
    text-transform: uppercase;
    margin-bottom: 12px;
}

.agro-brand i {
    margin-right: 7px;
    font-size: 15px;
}

.agro-hero h1 {
    color: #ffffff !important;
    font-size: 30px;
    font-weight: 800;
    line-height: 1.25;
    margin: 0 0 10px;
}

.agro-hero p {
    color: #d5ecdd !important;
    font-size: 14px;
    margin: 0;
    max-width: 600px;
}

.agro-total {
    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.22);
    border-radius: 15px;
    padding: 20px 25px;
    min-width: 165px;
}

.agro-total small {
    display: block;
    color: #d5ecdd;
    font-size: 11px;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 1px;
}

.agro-total strong {
    display: block;
    font-size: 38px;
    line-height: 1.3;
    color: #ffffff;
    margin-top: 5px;
}

/* ESTATÍSTICAS */

.agro-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 32px;
}

.agro-stat {
    background: #ffffff;
    border: 1px solid #e8edf0;
    border-radius: 14px;
    padding: 20px;
    box-shadow: 0 3px 12px rgba(0,0,0,.035);
    transition: transform .2s, box-shadow .2s;
}

.agro-stat:hover {
    transform: translateY(-3px);
    box-shadow: 0 7px 20px rgba(0,0,0,.07);
}

.agro-stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.agro-stat-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 20px;
}

.agro-stat-icon i {
    font-size: 21px;
}

.agro-stat-label {
    color: #87919c;
    font-size: 12px;
    font-weight: 600;
}

.agro-stat-number {
    font-size: 30px;
    font-weight: 800;
    color: #202b37;
    margin-top: 14px;
}

.agro-stat-name {
    font-size: 13px;
    color: #7b8794;
    margin-top: 2px;
}

/* TÍTULO DA LISTAGEM */

.agro-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 18px;
}

.agro-section-heading h2 {
    font-size: 21px;
    font-weight: 800;
    color: #26352e;
    margin: 0;
}

.agro-section-heading p {
    color: #89939c;
    font-size: 13px;
    margin: 5px 0 0;
}

.agro-count {
    background: #edf7f0;
    color: #237447;
    border: 1px solid #d7ebdc;
    border-radius: 30px;
    padding: 8px 14px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

/* CARTÃO DE TRANSPORTE */

.agro-transport-card {
    background: #ffffff;
    border: 1px solid #e8edf0;
    border-radius: 16px;
    margin-bottom: 20px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,.035);
    transition: box-shadow .2s;
}

.agro-transport-card:hover {
    box-shadow: 0 8px 25px rgba(0,0,0,.07);
}

.agro-card-bar {
    height: 4px;
    background: #17834b;
}

.agro-card-bar.aguardando { background: #e7a52e; }
.agro-card-bar.aceito { background: #3b82c4; }
.agro-card-bar.em_rota { background: #6366d9; }
.agro-card-bar.entregue { background: #159b59; }
.agro-card-bar.cancelado { background: #dc5252; }

.agro-card-body {
    padding: 24px;
}

.agro-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 22px;
}

.agro-product {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
}

.agro-product-icon {
    width: 52px;
    height: 52px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    background: #edf7f0;
}

.agro-product-icon i {
    font-size: 25px;
    color: #187344;
}

.agro-product-info {
    min-width: 0;
}

.agro-product-info small {
    display: block;
    color: #9aa3ad;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.agro-product-info h3 {
    color: #26352e;
    font-size: 19px;
    font-weight: 800;
    margin: 4px 0;
    overflow-wrap: anywhere;
}

.agro-product-info p {
    color: #929ca5;
    font-size: 12px;
    margin: 0;
}

.agro-badge {
    padding: 9px 15px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 800;
    white-space: nowrap;
    border: 1px solid transparent;
}

.agro-badge i {
    margin-right: 5px;
}

.agro-badge.aguardando { background: #fff7e7; color: #a56b0b; border-color: #f4dfb2; }
.agro-badge.aceito { background: #eaf3ff; color: #2763a0; border-color: #d0e4fb; }
.agro-badge.em_rota { background: #eeeeff; color: #5455a7; border-color: #dcdcff; }
.agro-badge.entregue { background: #e9f8ef; color: #167443; border-color: #c9ebd6; }
.agro-badge.cancelado { background: #fff0f0; color: #b43c3c; border-color: #f3d0d0; }

/* PERCURSO */

.agro-route {
    background: #f8faf9;
    border: 1px solid #edf0ee;
    border-radius: 13px;
    padding: 20px;
    margin-bottom: 20px;
}

.agro-route-title {
    color: #87928a;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-bottom: 18px;
}

.agro-route-content {
    display: grid;
    grid-template-columns: 1fr 100px 1fr;
    align-items: center;
    gap: 15px;
}

.agro-location-label {
    font-size: 10px;
    font-weight: 700;
    color: #9aa39d;
    text-transform: uppercase;
    margin-bottom: 6px;
}

.agro-location-label i {
    margin-right: 4px;
    color: #19834b;
}

.agro-location-name {
    color: #26352e;
    font-size: 16px;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.agro-location-end {
    text-align: right;
}

.agro-route-middle {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 5px;
    color: #25834d;
}

.agro-route-line {
    width: 100%;
    border-top: 2px dashed #c6d5ca;
}

.agro-route-truck i {
    font-size: 22px;
}

/* DETALHES */

.agro-details-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 20px;
}

.agro-detail-box {
    border: 1px solid #edf0f1;
    border-radius: 13px;
    padding: 19px;
}

.agro-detail-title {
    display: flex;
    align-items: center;
    gap: 9px;
    font-size: 13px;
    font-weight: 800;
    color: #34433b;
    margin-bottom: 17px;
}

.agro-detail-title i {
    font-size: 17px;
    color: #187344;
}

.agro-person,
.agro-detail-row {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-bottom: 15px;
}

.agro-person:last-child,
.agro-detail-row:last-child {
    margin-bottom: 0;
}

.agro-mini-icon {
    width: 37px;
    height: 37px;
    flex-shrink: 0;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f0f5f2;
}

.agro-mini-icon i {
    font-size: 18px;
    color: #187344;
}

.agro-person-info,
.agro-detail-info {
    min-width: 0;
}

.agro-person-info small,
.agro-detail-info small {
    display: block;
    color: #98a19b;
    font-size: 11px;
    margin-bottom: 3px;
}

.agro-person-info strong,
.agro-detail-info strong {
    display: block;
    color: #34433b;
    font-size: 13px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.agro-person-info span {
    display: block;
    color: #87928a;
    font-size: 11px;
    margin-top: 3px;
}

.agro-person-info span i {
    margin-right: 4px;
}

.agro-price {
    color: #18834a !important;
    font-size: 16px !important;
    font-weight: 800 !important;
}

/* ESTADO E PROGRESSO */

.agro-progress-box {
    border-radius: 13px;
    padding: 18px;
    border: 1px solid #e7eee9;
    background: #f7faf8;
}

.agro-progress-box.aguardando { background: #fffbf2; border-color: #f5e9cc; }
.agro-progress-box.aceito { background: #f3f8ff; border-color: #dce9f9; }
.agro-progress-box.em_rota { background: #f5f5ff; border-color: #e1e1f9; }
.agro-progress-box.entregue { background: #f0faf4; border-color: #d5efdf; }
.agro-progress-box.cancelado { background: #fff5f5; border-color: #f2dede; }

.agro-progress-header {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.agro-progress-icon {
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: #ffffff;
}

.agro-progress-icon i {
    font-size: 20px;
}

.agro-progress-text strong {
    display: block;
    font-size: 13px;
    color: #34433b;
    font-weight: 800;
}

.agro-progress-text p {
    color: #78847d;
    font-size: 12px;
    line-height: 1.6;
    margin: 4px 0 0;
}

.agro-progress-track {
    height: 8px;
    border-radius: 20px;
    background: #e4eae5;
    overflow: hidden;
    margin-top: 20px;
}

.agro-progress-fill {
    height: 100%;
    border-radius: 20px;
    background: #19834b;
    transition: width .4s ease;
}

.agro-progress-fill.cancelado {
    background: #dc5252;
}

.agro-progress-labels {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 4px;
    margin-top: 10px;
}

.agro-progress-labels span {
    color: #a1aaa4;
    font-size: 10px;
    font-weight: 600;
    text-align: center;
}

.agro-progress-labels span.active {
    color: #17804a;
}

/* ESTADO VAZIO */

.agro-empty {
    background: #ffffff;
    border: 1px solid #e8edf0;
    border-radius: 16px;
    text-align: center;
    padding: 55px 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,.035);
}

.agro-empty-icon {
    width: 75px;
    height: 75px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #edf7f0;
    border-radius: 20px;
    margin: 0 auto 20px;
}

.agro-empty-icon i {
    font-size: 34px;
    color: #187344;
}

.agro-empty h3 {
    font-size: 20px;
    color: #26352e;
    font-weight: 800;
    margin: 0 0 9px;
}

.agro-empty p {
    color: #87928a;
    font-size: 13px;
    max-width: 440px;
    margin: 0 auto;
    line-height: 1.7;
}

.agro-empty a {
    display: inline-block;
    margin-top: 22px;
    padding: 12px 22px;
    border-radius: 9px;
    background: #187344;
    color: white !important;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
}

.agro-empty a:hover {
    background: #105b34;
}

/* RESPONSIVIDADE */

@media (max-width: 900px) {
    .agro-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 650px) {
    .agro-status {
        padding: 15px 10px 30px;
    }

    .agro-hero {
        padding: 23px 19px;
    }

    .agro-hero-content {
        flex-direction: column;
        align-items: flex-start;
    }

    .agro-hero h1 {
        font-size: 24px;
    }

    .agro-total {
        width: 100%;
        padding: 14px 18px;
    }

    .agro-total strong {
        font-size: 30px;
    }

    .agro-stats {
        gap: 10px;
    }

    .agro-stat {
        padding: 14px;
    }

    .agro-stat-number {
        font-size: 25px;
    }

    .agro-section-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .agro-card-body {
        padding: 16px;
    }

    .agro-card-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .agro-route-content {
        grid-template-columns: 1fr 55px 1fr;
        gap: 8px;
    }

    .agro-location-name {
        font-size: 13px;
    }

    .agro-details-grid {
        grid-template-columns: 1fr;
    }

    .agro-progress-labels span {
        font-size: 9px;
    }
}
</style>

<div class="agro-status">

    <!-- CABEÇALHO -->
    <section class="agro-hero">
        <div class="agro-hero-content">

            <div>
                <div class="agro-brand">
                    <i class="bi bi-truck"></i>
                    AGROLINK · LOGÍSTICA
                </div>

                <h1>Status dos Transportes</h1>

                <p>
                    Acompanhe os seus transportes, consulte os participantes
                    e acompanhe cada etapa das suas entregas.
                </p>
            </div>

            <div class="agro-total">
                <small>Total de transportes</small>
                <strong><?= $total ?></strong>
                <small>Registos associados à sua conta</small>
            </div>

        </div>
    </section>

    <!-- ESTATÍSTICAS -->
    <?php if ($total > 0): ?>

        <section class="agro-stats">

            <div class="agro-stat">
                <div class="agro-stat-top">
                    <div class="agro-stat-icon" style="background:#fff5df;">
                        <i class="bi bi-hourglass-split" style="color:#c18419;"></i>
                    </div>
                    <span class="agro-stat-label">Pendente</span>
                </div>
                <div class="agro-stat-number"><?= $contagem['aguardando'] ?></div>
                <div class="agro-stat-name">Aguardando</div>
            </div>

            <div class="agro-stat">
                <div class="agro-stat-top">
                    <div class="agro-stat-icon" style="background:#eaf3ff;">
                        <i class="bi bi-truck" style="color:#2763a0;"></i>
                    </div>
                    <span class="agro-stat-label">Confirmado</span>
                </div>
                <div class="agro-stat-number"><?= $contagem['aceito'] ?></div>
                <div class="agro-stat-name">Aceites</div>
            </div>

            <div class="agro-stat">
                <div class="agro-stat-top">
                    <div class="agro-stat-icon" style="background:#eeeeff;">
                        <i class="bi bi-geo-alt" style="color:#5455a7;"></i>
                    </div>
                    <span class="agro-stat-label">Em curso</span>
                </div>
                <div class="agro-stat-number"><?= $contagem['em_rota'] ?></div>
                <div class="agro-stat-name">Em rota</div>
            </div>

            <div class="agro-stat">
                <div class="agro-stat-top">
                    <div class="agro-stat-icon" style="background:#e8f7ed;">
                        <i class="bi bi-check-circle-fill" style="color:#167443;"></i>
                    </div>
                    <span class="agro-stat-label">Concluído</span>
                </div>
                <div class="agro-stat-number"><?= $contagem['entregue'] ?></div>
                <div class="agro-stat-name">Entregues</div>
            </div>

        </section>

    <?php endif; ?>

    <!-- TÍTULO DA LISTAGEM -->
    <div class="agro-section-heading">
        <div>
            <h2>Os seus transportes</h2>
            <p>Consulte os detalhes e o progresso de cada operação.</p>
        </div>

        <?php if ($total > 0): ?>
            <span class="agro-count">
                <?= $total ?> transporte(s)
            </span>
        <?php endif; ?>
    </div>

    <?php if (empty($transportes)): ?>

        <!-- SEM TRANSPORTES -->
        <div class="agro-empty">

            <div class="agro-empty-icon">
                <i class="bi bi-box-seam"></i>
            </div>

            <h3>Nenhum transporte encontrado</h3>

            <p>
                Ainda não existem transportes associados à sua conta.
                Quando houver uma operação, poderá acompanhar todos os detalhes nesta página.
            </p>

            <?php if (Auth::isEmpresa()): ?>
                <a href="index.php?route=produtos">
                    Explorar produtos
                    <i class="bi bi-arrow-right"></i>
                </a>
            <?php endif; ?>

        </div>

    <?php else: ?>

        <?php foreach ($transportes as $transporte): ?>

            <?php
                $estado = $transporte['status'] ?? 'aguardando';

                if (!isset($estados[$estado])) {
                    $estado = 'aguardando';
                }

                $camionistaAtribuido = !empty($transporte['id_camionista']);

                $valorFrete = $transporte['valor_frete'] ?? null;
                $dataRetirada = $transporte['data_retirada'] ?? null;
                $telefoneCamionista = $transporte['camionista_telefone'] ?? null;

                $camionistaNome = $transporte['camionista_nome'] ?? null;

                $progresso = [
                    'aguardando' => 15,
                    'aceito' => 40,
                    'em_rota' => 75,
                    'entregue' => 100,
                    'cancelado' => 0
                ];

                $percentagem = $progresso[$estado];

                $descricoes = [
                    'aguardando' => $camionistaAtribuido
                        ? 'A empresa enviou uma proposta ao camionista seleccionado. Aguarda-se a sua resposta.'
                        : 'Este frete está disponível e aguarda a atribuição ou aceitação de um camionista.',

                    'aceito' => 'O camionista aceitou o frete. A entrega está preparada para avançar.',

                    'em_rota' => 'O produto encontra-se em processo de transporte.',

                    'entregue' => 'A entrega foi confirmada e o transporte está concluído.',

                    'cancelado' => 'Este transporte foi cancelado e não se encontra activo.'
                ];
            ?>

            <article class="agro-transport-card">

                <div class="agro-card-bar <?= htmlspecialchars($estado) ?>"></div>

                <div class="agro-card-body">

                    <!-- IDENTIFICAÇÃO -->
                    <div class="agro-card-header">

                        <div class="agro-product">

                            <div class="agro-product-icon">
                                <i class="bi bi-box-seam"></i>
                            </div>

                            <div class="agro-product-info">
                                <small>Transporte #<?= (int)($transporte['id'] ?? 0) ?></small>

                                <h3>
                                    <?= htmlspecialchars($transporte['produto_nome'] ?? 'Produto') ?>
                                </h3>

                                <p>
                                    Pedido #<?= (int)($transporte['pedido_id'] ?? $transporte['id_pedido'] ?? 0) ?>
                                </p>
                            </div>

                        </div>

                        <span class="agro-badge <?= htmlspecialchars($estado) ?>">
                            <i class="bi <?= htmlspecialchars($estados[$estado]['icone']) ?>"></i>
                            <?= htmlspecialchars($estados[$estado]['texto']) ?>
                        </span>

                    </div>

                    <!-- PERCURSO -->
                    <div class="agro-route">

                        <div class="agro-route-title">
                            <i class="bi bi-signpost-2"></i>
                            Percurso da entrega
                        </div>

                        <div class="agro-route-content">

                            <div>
                                <div class="agro-location-label">
                                    <i class="bi bi-circle-fill"></i>
                                    Origem
                                </div>

                                <div class="agro-location-name">
                                    <?= htmlspecialchars($transporte['origem'] ?? 'Não indicada') ?>
                                </div>
                            </div>

                            <div class="agro-route-middle">
                                <div class="agro-route-line"></div>
                                <div class="agro-route-truck">
                                    <i class="bi bi-truck"></i>
                                </div>
                                <div class="agro-route-line"></div>
                            </div>

                            <div class="agro-location-end">
                                <div class="agro-location-label">
                                    Destino
                                    <i class="bi bi-geo-alt-fill"></i>
                                </div>

                                <div class="agro-location-name">
                                    <?= htmlspecialchars($transporte['destino'] ?? 'Não indicado') ?>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- DETALHES -->
                    <div class="agro-details-grid">

                        <!-- PARTICIPANTES -->
                        <div class="agro-detail-box">

                            <div class="agro-detail-title">
                                <i class="bi bi-people"></i>
                                Participantes
                            </div>

                            <?php if (Auth::isProdutor() || Auth::isCamionista()): ?>

                                <div class="agro-person">
                                    <div class="agro-mini-icon">
                                        <i class="bi bi-building"></i>
                                    </div>

                                    <div class="agro-person-info">
                                        <small>Empresa</small>
                                        <strong>
                                            <?= htmlspecialchars($transporte['empresa_nome'] ?? 'Não disponível') ?>
                                        </strong>
                                    </div>
                                </div>

                            <?php endif; ?>

                            <?php if (Auth::isEmpresa() || Auth::isCamionista()): ?>

                                <div class="agro-person">
                                    <div class="agro-mini-icon">
                                        <i class="bi bi-flower1"></i>
                                    </div>

                                    <div class="agro-person-info">
                                        <small>Produtor</small>
                                        <strong>
                                            <?= htmlspecialchars($transporte['produtor_nome'] ?? 'Não disponível') ?>
                                        </strong>
                                    </div>
                                </div>

                            <?php endif; ?>

                            <div class="agro-person">
                                <div class="agro-mini-icon">
                                    <i class="bi bi-truck"></i>
                                </div>

                                <div class="agro-person-info">
                                    <small>Camionista</small>

                                    <?php if ($camionistaNome): ?>

                                        <strong>
                                            <?= htmlspecialchars($camionistaNome) ?>
                                        </strong>

                                        <?php if ($telefoneCamionista): ?>
                                            <span>
                                                <i class="bi bi-telephone"></i>
                                                <?= htmlspecialchars($telefoneCamionista) ?>
                                            </span>
                                        <?php endif; ?>

                                    <?php else: ?>

                                        <strong style="color:#c18419;">
                                            Aguardando atribuição
                                        </strong>

                                    <?php endif; ?>
                                </div>
                            </div>

                        </div>

                        <!-- INFORMAÇÕES -->
                        <div class="agro-detail-box">

                            <div class="agro-detail-title">
                                <i class="bi bi-clipboard-data"></i>
                                Detalhes do transporte
                            </div>

                            <div class="agro-detail-row">
                                <div class="agro-mini-icon">
                                    <i class="bi bi-calendar3"></i>
                                </div>

                                <div class="agro-detail-info">
                                    <small>Data de retirada</small>

                                    <strong>
                                        <?php if ($dataRetirada): ?>
                                            <?= date('d/m/Y', strtotime($dataRetirada)) ?>
                                        <?php else: ?>
                                            Não indicada
                                        <?php endif; ?>
                                    </strong>
                                </div>
                            </div>

                            <div class="agro-detail-row">
                                <div class="agro-mini-icon">
                                    <i class="bi bi-cash-coin"></i>
                                </div>

                                <div class="agro-detail-info">
                                    <small>Valor do frete</small>

                                    <strong class="agro-price">
                                        <?php if ($valorFrete !== null): ?>
                                            <?= number_format((float)$valorFrete, 2, ',', '.') ?> Kz
                                        <?php else: ?>
                                            Não indicado
                                        <?php endif; ?>
                                    </strong>
                                </div>
                            </div>

                        </div>

                    </div>

                    <!-- ESTADO E PROGRESSO -->
                    <div class="agro-progress-box <?= htmlspecialchars($estado) ?>">

                        <div class="agro-progress-header">

                            <div class="agro-progress-icon">
                                <i class="bi <?= htmlspecialchars($estados[$estado]['icone']) ?>"></i>
                            </div>

                            <div class="agro-progress-text">
                                <strong>
                                    <?= htmlspecialchars($estados[$estado]['texto']) ?>
                                </strong>

                                <p>
                                    <?= htmlspecialchars($descricoes[$estado]) ?>
                                </p>
                            </div>

                        </div>

                        <?php if ($estado !== 'cancelado'): ?>

                            <div class="agro-progress-track">
                                <div class="agro-progress-fill"
                                     style="width:<?= $percentagem ?>%">
                                </div>
                            </div>

                            <div class="agro-progress-labels">

                                <span class="active">Proposta</span>

                                <span class="<?= $percentagem >= 40 ? 'active' : '' ?>">
                                    Aceite
                                </span>

                                <span class="<?= $percentagem >= 75 ? 'active' : '' ?>">
                                    Em rota
                                </span>

                                <span class="<?= $percentagem >= 100 ? 'active' : '' ?>">
                                    Entregue
                                </span>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>
            </article>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
