-- ============================================
-- TABELAS PARA IA E AGRICULTURA INTELIGENTE
-- ============================================

-- 1. TABELA: culturas (catálogo de culturas)
CREATE TABLE IF NOT EXISTS culturas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    nome_cientifico VARCHAR(100),
    descricao TEXT,
    tipo ENUM('cereal', 'leguminosa', 'tuberculo', 'fruta', 'verdura', 'oleaginosa') NOT NULL,
    ciclo_dias INT NOT NULL COMMENT 'Dias do plantio à colheita',
    temperatura_min DECIMAL(5,2) COMMENT 'Temperatura mínima ideal (°C)',
    temperatura_max DECIMAL(5,2) COMMENT 'Temperatura máxima ideal (°C)',
    precipitacao_min INT COMMENT 'Precipitação mínima ideal (mm)',
    precipitacao_max INT COMMENT 'Precipitação máxima ideal (mm)',
    ph_min DECIMAL(4,2) COMMENT 'pH mínimo ideal',
    ph_max DECIMAL(4,2) COMMENT 'pH máximo ideal',
    profundidade_raiz INT COMMENT 'Profundidade da raiz (cm)',
    epoca_plantio TEXT COMMENT 'Época recomendada de plantio',
    produtividade_media DECIMAL(10,2) COMMENT 'Produtividade média (ton/ha)',
    preco_medio DECIMAL(10,2) COMMENT 'Preço médio de mercado (Kz/ton)',
    imagem VARCHAR(255),
    ativo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. TABELA: dados_climaticos (histórico e previsão)
CREATE TABLE IF NOT EXISTS dados_climaticos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_regiao INT,
    regiao VARCHAR(100) NOT NULL,
    data DATE NOT NULL,
    temperatura_min DECIMAL(5,2),
    temperatura_max DECIMAL(5,2),
    precipitacao DECIMAL(10,2) COMMENT 'Precipitação em mm',
    humidade DECIMAL(5,2),
    vento DECIMAL(5,2),
    radiacao_solar DECIMAL(10,2),
    fonte VARCHAR(50) DEFAULT 'satelite',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_regiao_data (regiao, data)
);

-- 3. TABELA: dados_solo (análise de solo)
CREATE TABLE IF NOT EXISTS dados_solo (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_produtor INT NOT NULL,
    localizacao VARCHAR(255) NOT NULL,
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    data_coleta DATE NOT NULL,
    ph DECIMAL(4,2),
    materia_organica DECIMAL(5,2),
    nitrogenio DECIMAL(5,2),
    fosforo DECIMAL(5,2),
    potassio DECIMAL(5,2),
    textura ENUM('argiloso', 'arenoso', 'siltoso', 'franco') NULL,
    profundidade INT COMMENT 'Profundidade da amostra (cm)',
    capacidade_campo DECIMAL(5,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_produtor) REFERENCES utilizadores(id),
    INDEX idx_produtor (id_produtor)
);

-- 4. TABELA: recomendacoes (recomendações geradas pelo sistema)
CREATE TABLE IF NOT EXISTS recomendacoes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_produtor INT NOT NULL,
    id_cultura INT NOT NULL,
    data_geracao DATE NOT NULL,
    nivel_aptidao ENUM('baixo', 'medio', 'alto') NOT NULL,
    pontuacao INT COMMENT 'Pontuação de 0 a 100',
    motivacao TEXT COMMENT 'Justificativa da recomendação',
    epoca_plantio_inicio DATE,
    epoca_plantio_fim DATE,
    produtividade_estimada DECIMAL(10,2) COMMENT 'Ton/ha estimado',
    rendimento_estimado DECIMAL(15,2) COMMENT 'Rendimento estimado em Kz',
    praticas_recomendadas TEXT,
    status ENUM('pendente', 'aceita', 'rejeitada', 'em_andamento') DEFAULT 'pendente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_produtor) REFERENCES utilizadores(id),
    FOREIGN KEY (id_cultura) REFERENCES culturas(id),
    INDEX idx_produtor (id_produtor)
);

-- 5. TABELA: previsoes (previsões climáticas e de safra)
CREATE TABLE IF NOT EXISTS previsoes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_produtor INT NOT NULL,
    tipo ENUM('clima', 'safra', 'preco') NOT NULL,
    data_previsao DATE NOT NULL,
    dados JSON NOT NULL,
    precisao DECIMAL(5,2) COMMENT 'Precisão da previsão (%)',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_produtor) REFERENCES utilizadores(id)
);

-- 6. TABELA: historico_produtivo (histórico do produtor)
CREATE TABLE IF NOT EXISTS historico_produtivo (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_produtor INT NOT NULL,
    id_cultura INT NOT NULL,
    area_plantada DECIMAL(10,2) COMMENT 'Área em hectares',
    quantidade_produzida DECIMAL(10,2) COMMENT 'Quantidade em toneladas',
    produtividade DECIMAL(10,2) COMMENT 'Produtividade (ton/ha)',
    data_plantio DATE,
    data_colheita DATE,
    investimento_total DECIMAL(15,2),
    receita_total DECIMAL(15,2),
    lucro DECIMAL(15,2),
    observacoes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_produtor) REFERENCES utilizadores(id),
    FOREIGN KEY (id_cultura) REFERENCES culturas(id)
);

-- 7. TABELA: alertas (alertas para o produtor)
CREATE TABLE IF NOT EXISTS alertas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_produtor INT NOT NULL,
    tipo ENUM('clima', 'pragas', 'mercado', 'recomendacao') NOT NULL,
    titulo VARCHAR(255) NOT NULL,
    mensagem TEXT NOT NULL,
    nivel ENUM('info', 'aviso', 'critico') DEFAULT 'info',
    lido BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_produtor) REFERENCES utilizadores(id),
    INDEX idx_produtor_lido (id_produtor, lido)
);

-- ============================================
-- DADOS INICIAIS (Culturas de Angola)
-- ============================================

INSERT INTO culturas (nome, nome_cientifico, tipo, ciclo_dias, temperatura_min, temperatura_max, precipitacao_min, precipitacao_max, ph_min, ph_max, epoca_plantio, produtividade_media, preco_medio) VALUES
('Milho', 'Zea mays', 'cereal', 120, 18, 35, 400, 1200, 5.5, 7.5, 'Outubro-Dezembro', 3.5, 45000),
('Feijão', 'Phaseolus vulgaris', 'leguminosa', 90, 15, 30, 300, 800, 5.5, 6.8, 'Setembro-Novembro', 1.5, 35000),
('Mandioca', 'Manihot esculenta', 'tuberculo', 360, 20, 35, 800, 2000, 4.5, 6.5, 'Ano todo', 12.0, 25000),
('Batata Doce', 'Ipomoea batatas', 'tuberculo', 120, 18, 32, 400, 1000, 5.0, 6.5, 'Novembro-Janeiro', 15.0, 20000),
('Arroz', 'Oryza sativa', 'cereal', 150, 20, 35, 800, 2000, 4.5, 6.5, 'Outubro-Novembro', 4.0, 55000),
('Soja', 'Glycine max', 'oleaginosa', 120, 20, 35, 400, 800, 5.5, 6.5, 'Novembro-Dezembro', 2.8, 40000),
('Amendoim', 'Arachis hypogaea', 'leguminosa', 120, 20, 35, 400, 800, 5.5, 6.5, 'Outubro-Dezembro', 2.0, 38000),
('Café', 'Coffea arabica', 'fruta', 365, 18, 25, 1200, 2000, 4.5, 6.0, 'Setembro-Outubro', 1.5, 85000),
('Banana', 'Musa spp', 'fruta', 270, 25, 32, 1000, 2000, 5.0, 7.0, 'Ano todo', 20.0, 30000),
('Cana-de-açúcar', 'Saccharum officinarum', 'cereal', 365, 20, 35, 1200, 2000, 5.0, 6.5, 'Outubro-Dezembro', 80.0, 20000),
('Sorgo', 'Sorghum bicolor', 'cereal', 120, 20, 35, 300, 800, 5.5, 7.5, 'Outubro-Dezembro', 2.5, 40000),
('Girassol', 'Helianthus annuus', 'oleaginosa', 100, 15, 30, 300, 600, 6.0, 7.5, 'Novembro-Dezembro', 2.0, 42000);