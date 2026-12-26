
<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="cadastro-produto-page">

    <!-- CABEÇALHO -->
    <div class="cadastro-page-heading">
        <div class="cadastro-heading-icon">
            <i class="bi bi-box-seam"></i>
        </div>

        <div>
            <span class="cadastro-eyebrow">ÁREA DO PRODUTOR</span>
            <h1>Cadastrar novo produto</h1>
            <p>Adicione os seus produtos e apresente as suas ofertas ao mercado.</p>
        </div>
    </div>

    <!-- CARTÃO DO FORMULÁRIO -->
    <div class="cadastro-produto-card">

        <div class="cadastro-card-header">
            <div>
                <h4>Informações do produto</h4>
                <p>Preencha os campos abaixo para publicar o seu produto.</p>
            </div>

            <span class="cadastro-required-note">
                * Campos obrigatórios
            </span>
        </div>

        <form action="index.php?route=produtos_cadastrar" method="POST">

            <!-- IDENTIFICAÇÃO -->
            <div class="cadastro-section">
                <div class="cadastro-section-title">
                    <span class="cadastro-section-number">01</span>
                    <div>
                        <h5>Identificação</h5>
                        <p>Informe os dados principais do produto.</p>
                    </div>
                </div>

                <div class="row g-4">

                    <div class="col-md-6">
                        <label for="nome" class="form-label">
                            Nome do produto <span>*</span>
                        </label>

                        <div class="cadastro-input-icon">
                            <i class="bi bi-basket"></i>
                            <input
                                type="text"
                                name="nome"
                                id="nome"
                                class="form-control"
                                placeholder="Ex.: Milho, Feijão, Batata..."
                                required
                            >
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="categoria" class="form-label">
                            Categoria <span>*</span>
                        </label>

                        <select
                            name="categoria"
                            id="categoria"
                            class="form-select"
                            required
                        >
                            <option value="">Selecione uma categoria</option>
                            <option value="Grãos">🌽 Grãos</option>
                            <option value="Leguminosas">🫘 Leguminosas</option>
                            <option value="Raízes">🥔 Raízes</option>
                            <option value="Frutas">🍎 Frutas</option>
                            <option value="Legumes">🥬 Legumes</option>
                            <option value="Outros">📦 Outros</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label for="descricao" class="form-label">
                            Descrição do produto
                        </label>

                        <textarea
                            name="descricao"
                            id="descricao"
                            class="form-control cadastro-textarea"
                            rows="4"
                            placeholder="Descreva o produto, a sua qualidade e outras informações importantes..."
                        ></textarea>

                        <small class="cadastro-help-text">
                            Uma boa descrição ajuda os compradores a conhecer melhor a sua oferta.
                        </small>
                    </div>

                </div>
            </div>

            <div class="cadastro-section-divider"></div>

            <!-- PREÇO E QUANTIDADE -->
            <div class="cadastro-section">
                <div class="cadastro-section-title">
                    <span class="cadastro-section-number">02</span>
                    <div>
                        <h5>Preço e disponibilidade</h5>
                        <p>Indique o valor e a quantidade disponível para venda.</p>
                    </div>
                </div>

                <div class="row g-4">

                    <div class="col-md-6">
                        <label for="preco_ton" class="form-label">
                            Preço por tonelada (Kz) <span>*</span>
                        </label>

                        <div class="cadastro-input-icon">
                            <i class="bi bi-cash-coin"></i>
                            <input
                                type="number"
                                name="preco_ton"
                                id="preco_ton"
                                class="form-control"
                                placeholder="Ex.: 150000"
                                required
                                step="0.01"
                                min="0.01"
                            >
                        </div>
                        <small class="cadastro-help-text">
                            Informe o preço de venda por tonelada.
                        </small>
                    </div>

                    <div class="col-md-6">
                        <label for="quantidade_ton" class="form-label">
                            Quantidade disponível (toneladas) <span>*</span>
                        </label>

                        <div class="cadastro-input-icon">
                            <i class="bi bi-boxes"></i>
                            <input
                                type="number"
                                name="quantidade_ton"
                                id="quantidade_ton"
                                class="form-control"
                                placeholder="Ex.: 10"
                                required
                                step="0.1"
                                min="0.1"
                            >
                        </div>
                        <small class="cadastro-help-text">
                            Indique quantas toneladas tem disponíveis.
                        </small>
                    </div>

                </div>
            </div>

            <div class="cadastro-section-divider"></div>

            <!-- LOCALIZAÇÃO -->
            <div class="cadastro-section">
                <div class="cadastro-section-title">
                    <span class="cadastro-section-number">03</span>
                    <div>
                        <h5>Localização</h5>
                        <p>Informe a província onde o produto está disponível.</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label for="regiao" class="form-label">
                            Região / Província <span>*</span>
                        </label>

                        <div class="cadastro-input-icon">
                            <i class="bi bi-geo-alt"></i>
                            <select
                                name="regiao"
                                id="regiao"
                                class="form-select"
                                required
                            >
                                <option value="">Selecione a província</option>
                                <option value="Huíla">Huíla</option>
                                <option value="Luanda">Luanda</option>
                                <option value="Benguela">Benguela</option>
                                <option value="Huambo">Huambo</option>
                                <option value="Bié">Bié</option>
                                <option value="Namibe">Namibe</option>
                                <option value="Cuanza Sul">Cuanza Sul</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BOTÕES -->
            <div class="cadastro-form-footer">

                <a href="index.php?route=produtos"
                   class="btn btn-cadastro-cancelar">
                    <i class="bi bi-arrow-left me-2"></i>
                    Voltar
                </a>

                <button type="submit" class="btn btn-success btn-cadastro-submit">
                    <i class="bi bi-check-circle me-2"></i>
                    Cadastrar Produto
                </button>

            </div>

        </form>
    </div>

    <!-- NOTA INFORMATIVA -->
    <div class="cadastro-info">
        <i class="bi bi-info-circle"></i>
        <p>
            Antes de publicar, confirme se o preço, a quantidade e a localização
            do produto estão corretos.
        </p>
    </div>

</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
