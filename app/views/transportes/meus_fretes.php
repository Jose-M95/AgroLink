
<?php require_once __DIR__ . '/../partials/header.php'; ?>

<?php
$fretes = is_array($fretes ?? null) ? $fretes : [];

$estados = [
    'aguardando' => [
        'texto' => 'Proposta pendente',
        'icone' => 'bi-hourglass-split',
        'classe' => 'pending'
    ],
    'aceito' => [
        'texto' => 'Aceite',
        'icone' => 'bi-check-circle-fill',
        'classe' => 'accepted'
    ],
    'em_rota' => [
        'texto' => 'Em rota',
        'icone' => 'bi-truck',
        'classe' => 'transit'
    ],
    'entregue' => [
        'texto' => 'Entregue',
        'icone' => 'bi-check-circle-fill',
        'classe' => 'completed'
    ],
    'cancelado' => [
        'texto' => 'Rejeitado / Cancelado',
        'icone' => 'bi-x-circle-fill',
        'classe' => 'cancelled'
    ]
];
?>

<style>
/* =========================================
   AGROLINK - MEUS FRETES
========================================= */

.fretes-page {
    max-width: 1400px;
    margin: 0 auto;
    padding: 25px 20px 45px;
    color: #26352e;
}

.fretes-page * {
    box-sizing: border-box;
}

.fretes-page i.bi {
    display: inline-block;
    line-height: 1;
    vertical-align: middle;
}

/* CABEÇALHO */

.fretes-hero {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
    padding: 34px;
    margin-bottom: 25px;
    border-radius: 20px;
    color: #fff;
    background: linear-gradient(120deg, #123d2c, #17633e 65%, #258653);
    box-shadow: 0 10px 28px rgba(20, 83, 45, .13);
}

.fretes-hero::before,
.fretes-hero::after {
    content: "";
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,.055);
    pointer-events: none;
}

.fretes-hero::before {
    width: 250px;
    height: 250px;
    right: 5%;
    top: -160px;
}

.fretes-hero::after {
    width: 180px;
    height: 180px;
    right: -50px;
    bottom: -120px;
}

.fretes-hero-content {
    position: relative;
    z-index: 1;
}

.fretes-brand {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #bce7cc;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 12px;
}

.fretes-brand i {
    font-size: 16px;
}

.fretes-hero h1 {
    color: #fff !important;
    font-size: 30px;
    font-weight: 800;
    line-height: 1.25;
    margin: 0 0 9px;
}

.fretes-hero p {
    color: #d5ecdd !important;
    font-size: 14px;
    line-height: 1.7;
    margin: 0;
    max-width: 620px;
}

.fretes-hero-icon {
    position: relative;
    z-index: 1;
    width: 82px;
    height: 82px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 22px;
    color: #fff;
    background: rgba(255,255,255,.13);
    border: 1px solid rgba(255,255,255,.18);
}

.fretes-hero-icon i {
    font-size: 39px;
}

/* MENSAGENS */

.fretes-alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 15px 18px;
    margin-bottom: 16px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 600;
}

.fretes-alert i {
    font-size: 19px;
    margin-top: 1px;
}

.fretes-alert.success {
    color: #176b3d;
    background: #edf9f1;
    border: 1px solid #cdebd7;
}

.fretes-alert.error {
    color: #a73535;
    background: #fff1f1;
    border: 1px solid #f1d0d0;
}

/* RESUMO */

.fretes-summary {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 20px;
}

.fretes-summary h2 {
    font-size: 20px;
    font-weight: 800;
    color: #26352e;
    margin: 0;
}

.fretes-summary p {
    color: #8a958e;
    font-size: 13px;
    margin: 5px 0 0;
}

.fretes-total {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 15px;
    border-radius: 30px;
    color: #187344;
    background: #edf7f0;
    border: 1px solid #d7ebdc;
    font-size: 12px;
    font-weight: 800;
    white-space: nowrap;
}

/* LISTAGEM */

.fretes-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

/* CARTÃO */

.frete-card {
    overflow: hidden;
    background: #fff;
    border: 1px solid #e8eeea;
    border-radius: 17px;
    box-shadow: 0 4px 17px rgba(20, 45, 30, .045);
    transition: transform .2s ease, box-shadow .2s ease;
}

.frete-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 9px 26px rgba(20, 45, 30, .075);
}

.frete-card-bar {
    height: 4px;
    background: #d6a039;
}

.frete-card-bar.pending { background: #e3a32f; }
.frete-card-bar.accepted { background: #4387c5; }
.frete-card-bar.transit { background: #6566d7; }
.frete-card-bar.completed { background: #159b59; }
.frete-card-bar.cancelled { background: #dc5252; }

.frete-card-body {
    padding: 25px;
}

/* IDENTIFICAÇÃO */

.frete-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 15px;
    padding-bottom: 21px;
    border-bottom: 1px solid #edf0ee;
}

.frete-product {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
}

.frete-product-icon {
    width: 54px;
    height: 54px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 15px;
    background: #edf7f0;
    color: #187344;
}

.frete-product-icon i {
    font-size: 25px;
}

.frete-product-info {
    min-width: 0;
}

.frete-product-info small {
    display: block;
    color: #98a29b;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-bottom: 4px;
}

.frete-product-info h3 {
    color: #26352e;
    font-size: 19px;
    font-weight: 800;
    margin: 0;
    overflow-wrap: anywhere;
}

.frete-product-info p {
    color: #929c95;
    font-size: 12px;
    margin: 5px 0 0;
}

.frete-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 9px 14px;
    border-radius: 30px;
    border: 1px solid transparent;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

.frete-status.pending {
    color: #a56b0b;
    background: #fff7e7;
    border-color: #f4dfb2;
}

.frete-status.accepted {
    color: #2763a0;
    background: #eaf3ff;
    border-color: #d0e4fb;
}

.frete-status.transit {
    color: #5455a7;
    background: #eeeeff;
    border-color: #dcdcff;
}

.frete-status.completed {
    color: #167443;
    background: #e9f8ef;
    border-color: #c9ebd6;
}

.frete-status.cancelled {
    color: #b43c3c;
    background: #fff0f0;
    border-color: #f3d0d0;
}

/* PERCURSO */

.frete-route {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 110px minmax(0, 1fr);
    align-items: center;
    gap: 15px;
    margin: 22px 0;
    padding: 20px;
    border: 1px solid #edf0ee;
    border-radius: 14px;
    background: #f8faf9;
}

.frete-route-label {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #98a39b;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .7px;
    text-transform: uppercase;
    margin-bottom: 8px;
}

.frete-route-label i {
    color: #19834b;
    font-size: 14px;
}

.frete-route-place {
    color: #26352e;
    font-size: 15px;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.frete-route-destination {
    text-align: right;
}

.frete-route-destination .frete-route-label {
    justify-content: flex-end;
}

.frete-route-middle {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 7px;
    color: #19834b;
}

.frete-route-line {
    width: 100%;
    border-top: 2px dashed #c6d5ca;
}

.frete-route-middle i {
    font-size: 23px;
}

.frete-route-caption {
    color: #9ba59e;
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
}

/* INFORMAÇÕES */

.frete-info-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 22px;
}

.frete-info {
    min-width: 0;
    padding: 15px;
    border: 1px solid #edf0ee;
    border-radius: 12px;
    background: #fff;
}

.frete-info-label {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #98a29b;
    font-size: 10px;
    font-weight: 700;
    margin-bottom: 9px;
}

.frete-info-label i {
    color: #19834b;
    font-size: 15px;
}

.frete-info-value {
    color: #34433b;
    font-size: 13px;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.frete-info-value.price {
    color: #18834a;
    font-size: 17px;
}

/* PARTICIPANTES */

.frete-participants {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 22px;
}

.frete-person {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    padding: 14px;
    border-radius: 12px;
    background: #f8faf9;
    border: 1px solid #edf0ee;
}

.frete-person-icon {
    width: 39px;
    height: 39px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    color: #187344;
    background: #e9f4ed;
}

.frete-person-icon i {
    font-size: 18px;
}

.frete-person-info {
    min-width: 0;
}

.frete-person-info small {
    display: block;
    color: #98a29b;
    font-size: 10px;
    margin-bottom: 4px;
}

.frete-person-info strong {
    display: block;
    color: #34433b;
    font-size: 12px;
    font-weight: 800;
    overflow-wrap: anywhere;
}

/* ÁREA DE AÇÃO */

.frete-action-area {
    padding-top: 20px;
    border-top: 1px solid #edf0ee;
}

.frete-notice {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 15px 17px;
    border-radius: 12px;
    margin-bottom: 16px;
}

.frete-notice > i {
    flex-shrink: 0;
    font-size: 20px;
    margin-top: 1px;
}

.frete-notice strong {
    display: block;
    font-size: 13px;
    font-weight: 800;
    margin-bottom: 4px;
}

.frete-notice p {
    font-size: 12px;
    line-height: 1.6;
    margin: 0;
}

.frete-notice.pending {
    color: #93600d;
    background: #fff9ec;
    border: 1px solid #f2e2bf;
}

.frete-notice.accepted {
    color: #2763a0;
    background: #f1f7ff;
    border: 1px solid #d6e6fa;
}

.frete-notice.completed {
    color: #167443;
    background: #effaf3;
    border: 1px solid #d0ebda;
}

.frete-notice.cancelled {
    color: #ae3e3e;
    background: #fff4f4;
    border: 1px solid #f1dada;
}

.frete-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.frete-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 43px;
    padding: 11px 19px;
    border-radius: 9px;
    border: 1px solid transparent;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    cursor: pointer;
    transition: background .2s, transform .2s;
}

.frete-btn:hover {
    transform: translateY(-1px);
}

.frete-btn.accept {
    color: #fff !important;
    background: #19834b;
}

.frete-btn.accept:hover {
    background: #12673a;
}

.frete-btn.reject {
    color: #b43c3c !important;
    background: #fff;
    border-color: #efcccc;
}

.frete-btn.reject:hover {
    background: #fff2f2;
}

.frete-btn.confirm {
    color: #fff !important;
    background: #286caa;
}

.frete-btn.confirm:hover {
    background: #1e568a;
}

/* ESTADO VAZIO */

.fretes-empty {
    padding: 60px 25px;
    text-align: center;
    background: #fff;
    border: 1px solid #e8eeea;
    border-radius: 18px;
    box-shadow: 0 4px 17px rgba(20,45,30,.04);
}

.fretes-empty-icon {
    width: 78px;
    height: 78px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    border-radius: 22px;
    color: #187344;
    background: #edf7f0;
}

.fretes-empty-icon i {
    font-size: 36px;
}

.fretes-empty h3 {
    color: #26352e;
    font-size: 20px;
    font-weight: 800;
    margin: 0 0 9px;
}

.fretes-empty p {
    max-width: 470px;
    margin: 0 auto;
    color: #87928a;
    font-size: 13px;
    line-height: 1.7;
}

.fretes-empty-btn {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    margin-top: 22px;
    padding: 12px 20px;
    border-radius: 9px;
    color: #fff !important;
    background: #187344;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    transition: background .2s;
}

.fretes-empty-btn:hover {
    background: #105b34;
}

/* RESPONSIVIDADE */

@media (max-width: 1000px) {
    .frete-info-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 650px) {
    .fretes-page {
        padding: 15px 10px 30px;
    }

    .fretes-hero {
        padding: 24px 19px;
        border-radius: 15px;
    }

    .fretes-hero h1 {
        font-size: 24px;
    }

    .fretes-hero-icon {
        display: none;
    }

    .fretes-summary {
        align-items: flex-start;
        flex-direction: column;
    }

    .frete-card-body {
        padding: 17px;
    }

    .frete-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .frete-status {
        align-self: flex-start;
    }

    .frete-route {
        grid-template-columns: minmax(0, 1fr) 48px minmax(0, 1fr);
        gap: 7px;
        padding: 15px 10px;
    }

    .frete-route-place {
        font-size: 12px;
    }

    .frete-route-middle i {
        font-size: 19px;
    }

    .frete-route-caption {
        font-size: 8px;
    }

    .frete-info-grid {
        gap: 9px;
    }

    .frete-info {
        padding: 12px;
    }

    .frete-info-value {
        font-size: 12px;
    }

    .frete-info-value.price {
        font-size: 15px;
    }

    .frete-participants {
        grid-template-columns: 1fr;
    }

    .frete-actions {
        flex-direction: column;
    }

    .frete-btn {
        width: 100%;
    }

    .fretes-empty {
        padding: 45px 18px;
    }
}
</style>

<div class="fretes-page">

    <!-- CABEÇALHO -->
    <section class="fretes-hero">
        <div class="fretes-hero-content">

            <div class="fretes-brand">
                <i class="bi bi-truck"></i>
                AGROLINK · LOGÍSTICA
            </div>

            <h1>Meus Fretes</h1>

            <p>
                Consulte as propostas recebidas, analise os valores
                e acompanhe o estado dos seus transportes.
            </p>

        </div>

        <div class="fretes-hero-icon">
            <i class="bi bi-box-seam"></i>
        </div>
    </section>

    <!-- MENSAGENS -->
    <?php if (!empty($_SESSION['sucesso'])): ?>

        <div class="fretes-alert success">
            <i class="bi bi-check-circle-fill"></i>
            <div>
                <?= htmlspecialchars($_SESSION['sucesso']) ?>
            </div>
        </div>

        <?php unset($_SESSION['sucesso']); ?>

    <?php endif; ?>

    <?php if (!empty($_SESSION['erro'])): ?>

        <div class="fretes-alert error">
            <i class="bi bi-exclamation-circle-fill"></i>
            <div>
                <?= htmlspecialchars($_SESSION['erro']) ?>
            </div>
        </div>

        <?php unset($_SESSION['erro']); ?>

    <?php endif; ?>

    <!-- RESUMO -->
    <div class="fretes-summary">
        <div>
            <h2>As minhas operações</h2>
            <p>Gerencie as propostas e acompanhe as suas entregas.</p>
        </div>

        <?php if (!empty($fretes)): ?>
            <div class="fretes-total">
                <i class="bi bi-truck"></i>
                <?= count($fretes) ?> frete(s)
            </div>
        <?php endif; ?>
    </div>

    <?php if (empty($fretes)): ?>

        <!-- ESTADO VAZIO -->
        <div class="fretes-empty">

            <div class="fretes-empty-icon">
                <i class="bi bi-truck"></i>
            </div>

            <h3>Ainda não tem propostas ou transportes</h3>

            <p>
                Quando receber uma proposta ou aceitar um frete público,
                poderá consultar os detalhes e acompanhar o progresso nesta página.
            </p>

            <a href="index.php?route=fretes_disponiveis"
               class="fretes-empty-btn">
                <i class="bi bi-search"></i>
                Ver Fretes Disponíveis
            </a>

        </div>

    <?php else: ?>

        <div class="fretes-list">

            <?php foreach ($fretes as $frete): ?>

                <?php
                    $estado = $frete['status'] ?? 'aguardando';

                    if (!isset($estados[$estado])) {
                        $estado = 'aguardando';
                    }

                    $estadoInfo = $estados[$estado];

                    $valorFrete = $frete['valor_frete'] ?? null;
                    $quantidade = (float)($frete['quantidade_solicitada'] ?? 0);
                ?>

                <article class="frete-card">

                    <div class="frete-card-bar <?= htmlspecialchars($estadoInfo['classe']) ?>"></div>

                    <div class="frete-card-body">

                        <!-- IDENTIFICAÇÃO -->
                        <div class="frete-header">

                            <div class="frete-product">

                                <div class="frete-product-icon">
                                    <i class="bi bi-box-seam"></i>
                                </div>

                                <div class="frete-product-info">

                                    <small>
                                        Frete #<?= (int)($frete['id'] ?? 0) ?>
                                    </small>

                                    <h3>
                                        <?= htmlspecialchars($frete['produto_nome'] ?? 'Produto') ?>
                                    </h3>

                                    <p>
                                        <i class="bi bi-box"></i>
                                        <?= number_format($quantidade, 2, ',', '.') ?> toneladas
                                    </p>

                                </div>

                            </div>

                            <span class="frete-status <?= htmlspecialchars($estadoInfo['classe']) ?>">
                                <i class="bi <?= htmlspecialchars($estadoInfo['icone']) ?>"></i>
                                <?= htmlspecialchars($estadoInfo['texto']) ?>
                            </span>

                        </div>

                        <!-- PERCURSO -->
                        <div class="frete-route">

                            <div>
                                <div class="frete-route-label">
                                    <i class="bi bi-geo-alt-fill"></i>
                                    Origem
                                </div>

                                <div class="frete-route-place">
                                    <?= htmlspecialchars($frete['origem'] ?? 'Não informada') ?>
                                </div>
                            </div>

                            <div class="frete-route-middle">
                                <div class="frete-route-line"></div>
                                <i class="bi bi-truck"></i>
                                <div class="frete-route-caption">Percurso</div>
                                <div class="frete-route-line"></div>
                            </div>

                            <div class="frete-route-destination">
                                <div class="frete-route-label">
                                    Destino
                                    <i class="bi bi-geo-alt-fill"></i>
                                </div>

                                <div class="frete-route-place">
                                    <?= htmlspecialchars($frete['destino'] ?? 'Não informado') ?>
                                </div>
                            </div>

                        </div>

                        <!-- INFORMAÇÕES PRINCIPAIS -->
                        <div class="frete-info-grid">

                            <div class="frete-info">
                                <div class="frete-info-label">
                                    <i class="bi bi-box-seam"></i>
                                    Quantidade
                                </div>

                                <div class="frete-info-value">
                                    <?= number_format($quantidade, 2, ',', '.') ?> toneladas
                                </div>
                            </div>

                            <div class="frete-info">
                                <div class="frete-info-label">
                                    <i class="bi bi-cash-coin"></i>
                                    Valor do frete
                                </div>

                                <div class="frete-info-value price">
                                    <?php if ($valorFrete !== null): ?>
                                        <?= number_format((float)$valorFrete, 2, ',', '.') ?> Kz
                                    <?php else: ?>
                                        Não indicado
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="frete-info">
                                <div class="frete-info-label">
                                    <i class="bi bi-calendar3"></i>
                                    Data de retirada
                                </div>

                                <div class="frete-info-value">
                                    <?php if (!empty($frete['data_retirada'])): ?>
                                        <?= date('d/m/Y', strtotime($frete['data_retirada'])) ?>
                                    <?php else: ?>
                                        Não indicada
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="frete-info">
                                <div class="frete-info-label">
                                    <i class="bi bi-hash"></i>
                                    Referência
                                </div>

                                <div class="frete-info-value">
                                    #<?= (int)($frete['id'] ?? 0) ?>
                                </div>
                            </div>

                        </div>

                        <!-- PARTICIPANTES -->
                        <div class="frete-participants">

                            <div class="frete-person">
                                <div class="frete-person-icon">
                                    <i class="bi bi-person-fill"></i>
                                </div>

                                <div class="frete-person-info">
                                    <small>Produtor</small>
                                    <strong>
                                        <?= htmlspecialchars($frete['produtor_nome'] ?? 'Não informado') ?>
                                    </strong>
                                </div>
                            </div>

                            <div class="frete-person">
                                <div class="frete-person-icon">
                                    <i class="bi bi-building"></i>
                                </div>

                                <div class="frete-person-info">
                                    <small>Empresa</small>
                                    <strong>
                                        <?= htmlspecialchars($frete['empresa_nome'] ?? 'Não informada') ?>
                                    </strong>
                                </div>
                            </div>

                        </div>

                        <!-- AÇÕES CONFORME ESTADO -->
                        <div class="frete-action-area">

                            <?php if ($estado === 'aguardando'): ?>

                                <div class="frete-notice pending">
                                    <i class="bi bi-envelope-paper"></i>

                                    <div>
                                        <strong>Recebeu uma proposta de transporte!</strong>
                                        <p>
                                            Analise os dados e escolha se pretende aceitar
                                            ou rejeitar este serviço.
                                        </p>
                                    </div>
                                </div>

                                <div class="frete-actions">

                                    <a href="index.php?route=negociacao_aceitar&id=<?= (int)$frete['id'] ?>"
                                       onclick="return confirm('Tem a certeza de que pretende aceitar esta proposta?')"
                                       class="frete-btn accept">

                                        <i class="bi bi-check-circle"></i>
                                        Aceitar Proposta

                                    </a>

                                    <a href="index.php?route=negociacao_rejeitar&id=<?= (int)$frete['id'] ?>"
                                       onclick="return confirm('Tem a certeza de que pretende rejeitar esta proposta?')"
                                       class="frete-btn reject">

                                        <i class="bi bi-x-circle"></i>
                                        Rejeitar Proposta

                                    </a>

                                </div>

                            <?php elseif (in_array($estado, ['aceito', 'em_rota'])): ?>

                                <div class="frete-notice accepted">
                                    <i class="bi bi-truck"></i>

                                    <div>
                                        <strong>Transporte aceite!</strong>
                                        <p>
                                            Este transporte está associado à sua conta.
                                            Depois de concluir a entrega, confirme-a no sistema.
                                        </p>
                                    </div>
                                </div>

                                <a href="index.php?route=transporte_confirmar_entrega&id=<?= (int)$frete['id'] ?>"
                                   onclick="return confirm('Confirma que a entrega deste transporte foi realizada?')"
                                   class="frete-btn confirm">

                                    <i class="bi bi-check2-circle"></i>
                                    Confirmar Entrega

                                </a>

                            <?php elseif ($estado === 'entregue'): ?>

                                <div class="frete-notice completed">
                                    <i class="bi bi-check-circle-fill"></i>

                                    <div>
                                        <strong>Entrega confirmada!</strong>
                                        <p>
                                            Este transporte foi concluído com sucesso.
                                        </p>
                                    </div>
                                </div>

                            <?php elseif ($estado === 'cancelado'): ?>

                                <div class="frete-notice cancelled">
                                    <i class="bi bi-x-circle-fill"></i>

                                    <div>
                                        <strong>Proposta rejeitada ou transporte cancelado.</strong>
                                        <p>
                                            Esta operação já não se encontra activa.
                                        </p>
                                    </div>
                                </div>

                            <?php endif; ?>

                        </div>

                    </div>
                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
