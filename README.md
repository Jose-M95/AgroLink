# 🌱 AgroLink — Plataforma Digital de Conexão Agrícola

**Conectando produtores, compradores e transportadores através da tecnologia.**

O **AgroLink** é uma plataforma web desenvolvida para facilitar a comercialização de produtos agrícolas e aproximar os principais intervenientes da cadeia de abastecimento em Angola.

A solução permite conectar produtores agrícolas, empresas, consumidores e camionistas num único ambiente digital, promovendo oportunidades de negócio, comunicação e acesso a serviços de transporte.

O projecto procura contribuir para a transformação digital do sector agrícola angolano, utilizando tecnologias web para responder a desafios reais de comercialização e distribuição.

---

## 🎯 Objectivo do projecto

Desenvolver uma solução digital que facilite a ligação entre quem produz, quem compra e quem transporta produtos agrícolas, contribuindo para:

- Melhorar a divulgação e comercialização de produtos agrícolas.
- Facilitar o contacto e a negociação entre produtores e compradores.
- Aproximar produtores de prestadores de serviços de transporte.
- Melhorar o acompanhamento de pedidos e entregas.
- Promover a utilização da tecnologia no sector agrícola.

## 🚀 Principais funcionalidades

### 👨‍🌾 Gestão de produtores
- Registo e gestão de contas.
- Publicação de produtos agrícolas.
- Gestão de quantidades e preços.
- Gestão do stock disponível.

### 🏢 Empresas e consumidores
- Consulta de produtos publicados.
- Realização e acompanhamento de pedidos.
- Comunicação e negociação com produtores.

### 🚚 Gestão de transportes
- Disponibilização de serviços de transporte.
- Ligação entre produtores e camionistas.
- Negociação de fretes.
- Acompanhamento do estado dos transportes.
- Histórico de movimentações e entregas.

### 💬 Comunicação
- Sistema de mensagens entre utilizadores.
- Conversas relacionadas com negociações.
- Acompanhamento das actividades da plataforma.

### 🤖 Módulo de apoio agrícola inteligente
O projecto inclui uma estrutura dedicada à utilização de dados agrícolas, com foco em recomendações, previsões e informações que podem apoiar a actividade dos produtores.

---

## 👥 Tipos de utilizadores

| Perfil | Responsabilidades |
|---|---|
| Produtor | Publica produtos, gere quantidades e preços e recebe pedidos. |
| Camionista | Disponibiliza serviços de transporte e acompanha fretes. |
| Empresa/Consumidor | Consulta produtos, realiza pedidos e negoceia com produtores. |

---

## 🛠️ Tecnologias utilizadas

| Tecnologia | Aplicação |
|---|---|
| PHP | Lógica de negócio e processamento no servidor |
| MySQL | Gestão e armazenamento de dados |
| HTML5 | Estrutura das páginas |
| CSS3 | Estilização e apresentação visual |
| JavaScript | Interactividade no frontend |
| Apache | Servidor web através do WAMP |

## 🏗️ Estrutura do projecto

```text
AgroLink/
│
├── app/
│   ├── controllers/    # Controladores da aplicação
│   ├── core/           # Componentes centrais
│   ├── helpers/        # Funções auxiliares
│   ├── models/         # Modelos e acesso aos dados
│   └── views/          # Interfaces da aplicação
│
├── config/             # Configurações locais
│
├── database/
│   └── migrations/     # Migrações SQL
│
├── public/
│   ├── assets/         # Recursos visuais e CSS
│   ├── js/             # Scripts JavaScript
│   └── index.php       # Ponto de entrada
│
├── .gitignore
└── README.md
```

## ⚙️ Instalação e execução

### 1. Requisitos

Antes de executar o projecto, é necessário ter:

- Windows, Linux ou outro sistema compatível.
- PHP.
- MySQL.
- Apache.
- WAMP Server ou ambiente equivalente.
- Git.

### 2. Clonar o repositório

```bash
git clone https://github.com/Jose-M95/AgroLink.git
```

### 3. Configurar o ambiente

Coloca a pasta do projecto no directório `www` do WAMP Server.

### 4. Criar a base de dados

Acede ao phpMyAdmin, cria a base de dados MySQL e importa os scripts SQL disponibilizados na pasta `database/migrations/`, respeitando a ordem das migrações.

### 5. Configurar a ligação à base de dados

Cria localmente o ficheiro de configuração `config/database.php`, utilizando as credenciais do teu ambiente MySQL.

**Importante:** as credenciais e chaves privadas devem permanecer fora do repositório público.

### 6. Executar a aplicação

Inicia os serviços Apache e MySQL no WAMP Server.

Abre o navegador e acede ao endereço local correspondente à pasta pública do projecto:

```text
http://localhost/AgroLink/public/
```

Ajusta o endereço caso o nome da pasta ou a configuração local sejam diferentes.

---

## 💡 Competências técnicas demonstradas

O desenvolvimento do AgroLink envolve a aplicação prática de conhecimentos em:

- Desenvolvimento web com PHP.
- Modelação e gestão de bases de dados relacionais.
- Operações CRUD.
- Organização de código com separação entre modelos, controladores e interfaces.
- Implementação de regras de negócio.
- Gestão de sessões e autenticação.
- Desenvolvimento de funcionalidades de negociação e transporte.
- Integração entre frontend e backend.
- Controlo de versões com Git e GitHub.
- Resolução de problemas e testes funcionais.

## 👨‍💻 Desenvolvedor

**José Augusto Paixão Miguel**

Estudante de Engenharia Informática | Desenvolvedor Web

Interesses profissionais:
- Desenvolvimento de software.
- Desenvolvimento web.
- Bases de dados.
- Redes de computadores e tecnologias de informação.

**GitHub:** [Jose-M95](https://github.com/Jose-M95)

**Repositório do projecto:** [AgroLink](https://github.com/Jose-M95/AgroLink)

---

*AgroLink — Conectando a agricultura através da tecnologia.*