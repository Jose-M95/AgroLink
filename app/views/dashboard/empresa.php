
<?php require_once __DIR__ . '/../partials/header.php'; ?>

<?php
$nomeUtilizador = htmlspecialchars(
    $_SESSION['user_nome'] ?? 'Utilizador',
    ENT_QUOTES,
    'UTF-8'
);

$totalCompras = $data['total_compras'] ?? 0;
$pedidosAtivos = $data['pedidos_ativos'] ?? 0;
$mensagensNaoLidas = $data['mensagens_nao_lidas'] ?? 0;
$ultimosPedidos = $data['ultimos_pedidos'] ?? [];
?>

<div class="container-fluid dashboard-empresa">

    <!-- CABEÇALHO -->
    <section class="dashboard-welcome mb-4">
        <div class="dashboard-welcome-content">
            <div>
                <span class="dashboard-eyebrow">
                    <i class="bi bi-grid me-1"></i>
                    PAINEL DE CONTROLO
                </span>

                <h1>Bem-vindo, <?= $nomeUtilizador ?>!</h1>

                <p>
                    Acompanhe as suas compras, pedidos e transportes
                    num só lugar.
                </p>
            </div>

            <div class="dashboard-user-info">
                <div class="dashboard-date">
                    <i class="bi bi-calendar3"></i>
                    <?= date('d/m/Y') ?>
                </div>

                <div class="dashboard-role">
                    <i class="bi bi-building"></i>
                    Empresa
                </div>
            </div>
        </div>
    </section>


    <!-- INDICADORES -->
    <section class="row g-4 mb-4 dashboard-stats">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dashboard-stat-card stat-blue">
                <div class="stat-card-top">
                    <div class="stat-icon">
                        <i class="bi bi-cart-check"></i>
                    </div>
                    <span class="stat-label">TOTAL</span>
                </div>

                <h2><?= (int)$totalCompras ?></h2>
                <p>Compras realizadas</p>

                <div class="stat-footer">
                    <i class="bi bi-bag-check"></i>
                    Histórico de compras
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dashboard-stat-card stat-orange">
                <div class="stat-card-top">
                    <div class="stat-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <span class="stat-label">EM CURSO</span>
                </div>

                <h2><?= (int)$pedidosAtivos ?></h2>
                <p>Pedidos ativos</p>

                <div class="stat-footer">
                    <i class="bi bi-hourglass-split"></i>
                    Aguardam conclusão
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dashboard-stat-card stat-green">
                <div class="stat-card-top">
                    <div class="stat-icon">
                        <i class="bi bi-truck"></i>
                    </div>
                    <span class="stat-label">ENTREGAS</span>
                </div>

                <h2><?= (int)$totalCompras ?></h2>
                <p>Pedidos entregues</p>

                <div class="stat-footer">
                    <i class="bi bi-check-circle"></i>
                    Consulte os seus pedidos
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dashboard-stat-card stat-cyan">
                <div class="stat-card-top">
                    <div class="stat-icon">
                        <i class="bi bi-chat-dots"></i>
                    </div>
                    <span class="stat-label">MENSAGENS</span>
                </div>

                <h2><?= (int)$mensagensNaoLidas ?></h2>
                <p>Mensagens não lidas</p>

                <a href="index.php?route=mensagens" class="stat-footer">
                    <i class="bi bi-envelope"></i>
                    Consultar mensagens
                    <i class="bi bi-arrow-up-right ms-auto"></i>
                </a>
            </div>
        </div>

    </section>


    <!-- CONTEÚDO PRINCIPAL -->
    <div class="row g-4">

        <!-- ÚLTIMOS PEDIDOS -->
        <div class="col-xl-8">

            <section class="dashboard-panel h-100">

                <div class="dashboard-panel-header">
                    <div class="dashboard-panel-title">
                        <div class="panel-title-icon">
                            <i class="bi bi-receipt"></i>
                        </div>

                        <div>
                            <h4>Últimos pedidos</h4>
                            <p>Acompanhe as suas compras recentes.</p>
                        </div>
                    </div>

                    <a href="index.php?route=pedidos"
                       class="btn btn-outline-success btn-panel-action">
                        Ver todos
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <div class="dashboard-panel-body">

                    <?php if (empty($ultimosPedidos)): ?>

                        <div class="dashboard-empty">
                            <div class="empty-icon">
                                <i class="bi bi-bag-x"></i>
                            </div>

                            <h5>Ainda não existem pedidos</h5>

                            <p>
                                Quando realizar uma compra, poderá acompanhar
                                os seus pedidos nesta área.
                            </p>

                            <a href="index.php?route=produtos"
                               class="btn btn-success">
                                <i class="bi bi-search me-2"></i>
                                Explorar produtos
                            </a>
                        </div>

                    <?php else: ?>

                        <div class="table-responsive">
                            <table class="table dashboard-orders-table align-middle">

                                <thead>
                                    <tr>
                                        <th>Produto</th>
                                        <th>Valor</th>
                                        <th>Estado</th>
                                        <th>Data</th>
                                        <th class="text-end">Ação</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php foreach (
                                        array_slice($ultimosPedidos, 0, 5)
                                        as $pedido
                                    ): ?>

                                        <?php
                                        $statusPedido = $pedido['status'] ?? '';
                                        $statusClasse = preg_replace(
                                            '/[^a-zA-Z0-9_-]/',
                                            '',
                                            $statusPedido
                                        );
                                        ?>

                                        <tr>
                                            <td>
                                                <div class="order-product-name">
                                                    <?= htmlspecialchars(
                                                        $pedido['produto_nome'] ?? '',
                                                        ENT_QUOTES,
                                                        'UTF-8'
                                                    ) ?>
                                                </div>

                                                <small class="order-quantity">
                                                    <?= number_format(
                                                        (float)($pedido['quantidade_solicitada'] ?? 0),
                                                        2,
                                                        ',',
                                                        '.'
                                                    ) ?> ton
                                                </small>
                                            </td>

                                            <td>
                                                <span class="order-value">
                                                    <?= number_format(
                                                        (float)($pedido['valor_total'] ?? 0),
                                                        2,
                                                        ',',
                                                        '.'
                                                    ) ?> Kz
                                                </span>
                                            </td>

                                            <td>
                                                <span class="badge status-<?= htmlspecialchars(
                                                    $statusClasse,
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>">
                                                    <?= htmlspecialchars(
                                                        ucfirst(str_replace('_', ' ', $statusPedido)),
                                                        ENT_QUOTES,
                                                        'UTF-8'
                                                    ) ?>
                                                </span>
                                            </td>

                                            <td class="order-date">
                                                <?= !empty($pedido['created_at'])
                                                    ? date('d/m/Y', strtotime($pedido['created_at']))
                                                    : '—' ?>
                                            </td>

                                            <td class="text-end">
                                                <a
                                                    href="index.php?route=pedido_detalhes&id=<?= (int)$pedido['id'] ?>"
                                                    class="btn btn-order-view"
                                                    aria-label="Ver detalhes do pedido"
                                                >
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
            </section>

        </div>


        <!-- COLUNA LATERAL -->
        <div class="col-xl-4">

            <!-- AÇÕES RÁPIDAS -->
            <section class="dashboard-panel mb-4">

                <div class="dashboard-panel-header">
                    <div class="dashboard-panel-title">
                        <div class="panel-title-icon panel-icon-orange">
                            <i class="bi bi-lightning-charge"></i>
                        </div>

                        <div>
                            <h4>Ações rápidas</h4>
                            <p>Aceda às principais funcionalidades.</p>
                        </div>
                    </div>
                </div>

                <div class="quick-actions">

                    <a href="index.php?route=produtos" class="quick-action">
                        <div class="quick-action-icon action-green">
                            <i class="bi bi-search"></i>
                        </div>

                        <div class="quick-action-text">
                            <strong>Buscar produtos</strong>
                            <small>Explore as ofertas disponíveis</small>
                        </div>

                        <i class="bi bi-chevron-right quick-arrow"></i>
                    </a>

                    <a href="index.php?route=pedidos" class="quick-action">
                        <div class="quick-action-icon action-blue">
                            <i class="bi bi-clipboard-check"></i>
                        </div>

                        <div class="quick-action-text">
                            <strong>Meus pedidos</strong>
                            <small>Consulte as suas encomendas</small>
                        </div>

                        <i class="bi bi-chevron-right quick-arrow"></i>
                    </a>

                    <a href="index.php?route=transportes_status" class="quick-action">
                        <div class="quick-action-icon action-orange">
                            <i class="bi bi-truck"></i>
                        </div>

                        <div class="quick-action-text">
                            <strong>Acompanhar transportes</strong>
                            <small>Consulte o estado das entregas</small>
                        </div>

                        <i class="bi bi-chevron-right quick-arrow"></i>
                    </a>

                    <a href="index.php?route=mensagens" class="quick-action">
                        <div class="quick-action-icon action-cyan">
                            <i class="bi bi-chat-dots"></i>
                        </div>

                        <div class="quick-action-text">
                            <strong>Mensagens</strong>
                            <small>Fale com outros utilizadores</small>
                        </div>

                        <i class="bi bi-chevron-right quick-arrow"></i>
                    </a>

                </div>

            </section>


            <!-- RESUMO RÁPIDO -->
            <section class="dashboard-panel dashboard-summary">

                <div class="dashboard-panel-header">
                    <div class="dashboard-panel-title">
                        <div class="panel-title-icon panel-icon-purple">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>

                        <div>
                            <h4>Resumo rápido</h4>
                            <p>Visão geral da sua atividade.</p>
                        </div>
                    </div>
                </div>

                <div class="summary-list">

                    <div class="summary-item">
                        <span>
                            <i class="bi bi-bag-check"></i>
                            Compras registadas
                        </span>

                        <strong><?= (int)$totalCompras ?></strong>
                    </div>

                    <div class="summary-item">
                        <span>
                            <i class="bi bi-clock"></i>
                            Pedidos ativos
                        </span>

                        <strong class="summary-orange">
                            <?= (int)$pedidosAtivos ?>
                        </strong>
                    </div>

                    <div class="summary-item">
                        <span>
                            <i class="bi bi-envelope"></i>
                            Mensagens não lidas
                        </span>

                        <strong class="summary-cyan">
                            <?= (int)$mensagensNaoLidas ?>
                        </strong>
                    </div>

                </div>

            </section>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
