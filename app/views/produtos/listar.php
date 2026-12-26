
<?php require_once __DIR__ . '/../partials/header.php'; ?>

<?php
$isProdutor = Auth::isProdutor();
$isEmpresa = Auth::isEmpresa();
?>

<!-- CABEÇALHO PRINCIPAL -->
<section class="produtos-hero mb-4">
    <div class="produtos-hero-content">
        <div>
            <span class="produtos-eyebrow">
                <i class="bi bi-grid me-1"></i> MERCADO AGRÍCOLA
            </span>

            <h1>Produtos Agrícolas</h1>

            <p>
                Descubra produtos, consulte preços e encontre oportunidades
                para fazer crescer o seu negócio.
            </p>
        </div>

        <?php if ($isProdutor): ?>
            <a href="index.php?route=produtos_cadastrar"
               class="btn btn-success btn-novo-produto">
                <i class="bi bi-plus-lg me-2"></i>
                Cadastrar Novo Produto
            </a>
        <?php endif; ?>
    </div>
</section>

<!-- ÁREA DE FILTROS -->
<?php if ($isEmpresa): ?>
<section class="card filtros-produtos mb-4">
    <div class="card-body">
        <div class="filtros-heading">
            <div class="filtros-icon">
                <i class="bi bi-sliders"></i>
            </div>

            <div>
                <h5>Encontre o produto ideal</h5>
                <p>Utilize os filtros para refinar a sua pesquisa.</p>
            </div>
        </div>

        <form method="GET" action="index.php" class="row g-3 align-items-end">
            <input type="hidden" name="route" value="produtos">

            <div class="col-md-6 col-lg-3">
                <label class="form-label">Região</label>
                <div class="input-icon-wrapper">
                    <i class="bi bi-geo-alt"></i>
                    <input
                        type="text"
                        name="regiao"
                        class="form-control"
                        placeholder="Ex.: Huíla"
                        value="<?= htmlspecialchars($_GET['regiao'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    >
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <label class="form-label">Categoria</label>
                <div class="input-icon-wrapper">
                    <i class="bi bi-tags"></i>
                    <input
                        type="text"
                        name="categoria"
                        class="form-control"
                        placeholder="Categoria do produto"
                        value="<?= htmlspecialchars($_GET['categoria'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    >
                </div>
            </div>

            <div class="col-md-6 col-lg-2">
                <label class="form-label">Preço mínimo</label>
                <input
                    type="number"
                    name="min_preco"
                    class="form-control"
                    placeholder="Mínimo"
                    value="<?= htmlspecialchars($_GET['min_preco'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div class="col-md-6 col-lg-2">
                <label class="form-label">Preço máximo</label>
                <input
                    type="number"
                    name="max_preco"
                    class="form-control"
                    placeholder="Máximo"
                    value="<?= htmlspecialchars($_GET['max_preco'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div class="col-md-12 col-lg-2">
                <button type="submit" class="btn btn-success btn-filtrar w-100">
                    <i class="bi bi-search me-2"></i> Buscar
                </button>
            </div>
        </form>
    </div>
</section>
<?php endif; ?>


<!-- TÍTULO DA LISTAGEM -->
<div class="produtos-list-heading mb-3">
    <div>
        <h4>Explorar produtos</h4>
        <p>Consulte as ofertas disponíveis no AgroLink.</p>
    </div>
</div>


<!-- ESTADO VAZIO -->
<?php if (empty($produtos)): ?>

    <section class="empty-products">
        <div class="empty-products-icon">
            <i class="bi bi-box-seam"></i>
        </div>

        <h4>Nenhum produto encontrado</h4>

        <p>
            Ainda não existem produtos para apresentar nesta área.
            Volte mais tarde ou experimente outra pesquisa.
        </p>

        <?php if ($isProdutor): ?>
            <a href="index.php?route=produtos_cadastrar"
               class="btn btn-success mt-2">
                <i class="bi bi-plus-lg me-2"></i>
                Cadastrar primeiro produto
            </a>
        <?php endif; ?>
    </section>

<?php else: ?>

    <!-- CARTÕES DOS PRODUTOS -->
    <div class="row g-4">

        <?php foreach ($produtos as $produto): ?>

            <?php
                $descricao = trim($produto['descricao'] ?? '');
                $descricaoCurta = '';

                if ($descricao !== '') {
                    $descricaoCurta = mb_substr($descricao, 0, 100, 'UTF-8');

                    if (mb_strlen($descricao, 'UTF-8') > 100) {
                        $descricaoCurta .= '...';
                    }
                }

                $nomeProduto = htmlspecialchars(
                    $produto['nome'] ?? 'Produto sem nome',
                    ENT_QUOTES,
                    'UTF-8'
                );

                $regiaoProduto = htmlspecialchars(
                    $produto['regiao'] ?? 'Não informada',
                    ENT_QUOTES,
                    'UTF-8'
                );

                $precoProduto = number_format(
                    (float)($produto['preco_ton'] ?? 0),
                    2,
                    ',',
                    '.'
                );

                $quantidadeProduto = number_format(
                    (float)($produto['quantidade_ton'] ?? 0),
                    2,
                    ',',
                    '.'
                );
            ?>

            <div class="col-md-6 col-xl-4">

                <article class="card produto-card h-100">

                    <!-- TOPO DO CARTÃO -->
                    <div class="produto-card-top">
                        <div class="produto-icon">
                            <i class="bi bi-flower1"></i>
                        </div>

                        <?php if (
                            $isProdutor
                            && isset($produto['id_produtor'])
                            && $produto['id_produtor'] == Auth::user()['id']
                        ): ?>

                            <div class="dropdown">
                                <button
                                    class="btn produto-menu-btn"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-label="Opções do produto"
                                >
                                    <i class="bi bi-three-dots"></i>
                                </button>

                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a
                                            class="dropdown-item"
                                            href="index.php?route=produtos_editar&id=<?= (int)$produto['id'] ?>"
                                        >
                                            <i class="bi bi-pencil me-2"></i>
                                            Editar produto
                                        </a>
                                    </li>

                                    <li>
                                        <a
                                            class="dropdown-item text-danger"
                                            href="index.php?route=produtos_deletar&id=<?= (int)$produto['id'] ?>"
                                            onclick="return confirm('Tem certeza que deseja excluir este produto?')"
                                        >
                                            <i class="bi bi-trash me-2"></i>
                                            Excluir produto
                                        </a>
                                    </li>
                                </ul>
                            </div>

                        <?php endif; ?>
                    </div>

                    <!-- INFORMAÇÕES DO PRODUTO -->
                    <div class="produto-card-content">

                        <h5 class="produto-nome">
                            <?= $nomeProduto ?>
                        </h5>

                        <p class="produto-descricao">
                            <?php if ($descricao !== ''): ?>
                                <?= htmlspecialchars($descricaoCurta, ENT_QUOTES, 'UTF-8') ?>
                            <?php else: ?>
                                Sem descrição disponível.
                            <?php endif; ?>
                        </p>

                        <!-- PREÇO -->
                        <div class="produto-preco-area">
                            <span class="produto-info-label">
                                Preço por tonelada
                            </span>

                            <div class="produto-preco">
                                <?= $precoProduto ?>
                                <small>Kz</small>
                            </div>
                        </div>

                        <!-- DETALHES -->
                        <div class="produto-detalhes">

                            <div class="produto-detalhe-item">
                                <div class="produto-detalhe-icon">
                                    <i class="bi bi-box-seam"></i>
                                </div>

                                <div>
                                    <small>Quantidade disponível</small>
                                    <strong><?= $quantidadeProduto ?> ton</strong>
                                </div>
                            </div>

                            <div class="produto-detalhe-item">
                                <div class="produto-detalhe-icon">
                                    <i class="bi bi-geo-alt"></i>
                                </div>

                                <div>
                                    <small>Localização</small>
                                    <strong><?= $regiaoProduto ?></strong>
                                </div>
                            </div>

                        </div>

                        <!-- AÇÃO DE COMPRA -->
                        <?php if ($isEmpresa): ?>

                            <button
                                type="button"
                                class="btn btn-success btn-comprar-produto w-100"
                                data-bs-toggle="modal"
                                data-bs-target="#modalComprar<?= (int)$produto['id'] ?>"
                            >
                                <i class="bi bi-cart-plus me-2"></i>
                                Comprar produto
                            </button>

                        <?php endif; ?>

                    </div>
                </article>

            </div>


            <!-- MODAL DE COMPRA -->
            <?php if ($isEmpresa): ?>

                <div
                    class="modal fade"
                    id="modalComprar<?= (int)$produto['id'] ?>"
                    tabindex="-1"
                    aria-labelledby="modalComprarLabel<?= (int)$produto['id'] ?>"
                    aria-hidden="true"
                >
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">

                            <form action="index.php?route=pedido_criar" method="POST">

                                <input
                                    type="hidden"
                                    name="produto_id"
                                    value="<?= (int)$produto['id'] ?>"
                                >

                                <div class="modal-header bg-success text-white">
                                    <h5
                                        class="modal-title fw-bold"
                                        id="modalComprarLabel<?= (int)$produto['id'] ?>"
                                    >
                                        <i class="bi bi-cart-plus me-2"></i>
                                        Comprar <?= $nomeProduto ?>
                                    </h5>

                                    <button
                                        type="button"
                                        class="btn-close btn-close-white"
                                        data-bs-dismiss="modal"
                                        aria-label="Fechar"
                                    ></button>
                                </div>

                                <div class="modal-body">

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Produto</label>
                                        <div class="form-control bg-light">
                                            <?= $nomeProduto ?>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            Preço por tonelada
                                        </label>
                                        <div class="form-control bg-light">
                                            <?= $precoProduto ?> Kz
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            Quantidade disponível
                                        </label>
                                        <div class="form-control bg-light">
                                            <?= $quantidadeProduto ?> toneladas
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label
                                            for="quantidade_<?= (int)$produto['id'] ?>"
                                            class="form-label fw-semibold"
                                        >
                                            Quantidade (toneladas) *
                                        </label>

                                        <input
                                            type="number"
                                            name="quantidade"
                                            id="quantidade_<?= (int)$produto['id'] ?>"
                                            class="form-control"
                                            step="0.1"
                                            min="0.1"
                                            max="<?= (float)$produto['quantidade_ton'] ?>"
                                            required
                                            placeholder="Digite a quantidade desejada"
                                        >
                                    </div>

                                    <div class="mb-3">
                                        <label
                                            for="observacao_<?= (int)$produto['id'] ?>"
                                            class="form-label fw-semibold"
                                        >
                                            Observações
                                        </label>

                                        <textarea
                                            name="observacao"
                                            id="observacao_<?= (int)$produto['id'] ?>"
                                            class="form-control"
                                            rows="3"
                                            placeholder="Observações sobre o pedido (opcional)"
                                        ></textarea>
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button
                                        type="button"
                                        class="btn btn-light"
                                        data-bs-dismiss="modal"
                                    >
                                        Cancelar
                                    </button>

                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-lg me-1"></i>
                                        Finalizar compra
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

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
