# 🌱 AgroLink — Plataforma Digital de Conexão Agrícola

**Conectando produtores, compradores e transportadores através da tecnologia.**

**AgroLink** is a web-based agricultural marketplace designed to connect agricultural producers, companies, consumers and truck drivers in Angola.

O AgroLink é uma plataforma web desenvolvida para facilitar a comercialização de produtos agrícolas, aproximando produtores, compradores e transportadores num único ambiente digital.

O projeto procura contribuir para a transformação digital do setor agrícola angolano, facilitando oportunidades de negócio, comunicação e serviços de transporte.

---

# 🇦🇴 Português

## 🎯 Objetivo do projeto

Desenvolver uma solução digital que facilite a ligação entre quem produz, quem compra e quem transporta produtos agrícolas.

## 🚀 Principais funcionalidades

### 👨‍🌾 Produtores agrícolas
- Registo e gestão de contas.
- Publicação de produtos agrícolas.
- Gestão de quantidades e preços.
- Divulgação de produtos disponíveis.
- Receção e acompanhamento de pedidos.

### 🏢 Empresas e consumidores
- Consulta de produtos publicados.
- Realização e acompanhamento de pedidos.
- Comunicação com produtores.
- Negociação de produtos agrícolas.

### 🚚 Transportadores
- Acesso a oportunidades de transporte.
- Solicitação e gestão de fretes.
- Acompanhamento do estado dos transportes.
- Consulta do histórico de movimentações.

### 💬 Comunicação
- Sistema de mensagens entre utilizadores.
- Conversas relacionadas com negociações.
- Comunicação entre os diferentes perfis.

## 🖥️ Demonstração visual

### Registo e perfis

![Cadastro](screenshots/apresentacao/cadastro.png)

![Perfil](screenshots/apresentacao/perfil.png)

### Produtos e compradores

![Produtos disponíveis](screenshots/apresentacao/produtos-disponiveis.png)

![Compradores](screenshots/apresentacao/compradores.png)

### Comunicação

![Conversas](screenshots/apresentacao/conversas.png)

### Transportes

![Solicitar transporte](screenshots/apresentacao/solicitar-transporte.png)

![Estado do transporte](screenshots/apresentacao/estado-transporte.png)

## 👥 Tipos de utilizadores

| Perfil | Responsabilidades |
|---|---|
| Produtor | Publica produtos, gere quantidades e preços e recebe pedidos. |
| Empresa / Consumidor | Consulta produtos, realiza pedidos e negoceia. |
| Camionista | Participa nos serviços de transporte e acompanha fretes. |

## 🛠️ Tecnologias utilizadas

| Tecnologia | Aplicação |
|---|---|
| PHP | Lógica de negócio e processamento no servidor |
| MySQL | Gestão e armazenamento de dados |
| HTML5 | Estrutura das páginas |
| CSS3 | Estilização e apresentação visual |
| JavaScript | Interatividade no frontend |
| Bootstrap 5 | Componentes e organização visual |
| Bootstrap Icons | Ícones da interface |
| Apache | Servidor web |
| Git e GitHub | Controlo de versões |

## 🏗️ Estrutura do projeto

```text
AgroLink/
│
├── app/
│   ├── controllers/
│   ├── core/
│   ├── helpers/
│   ├── models/
│   └── views/
│
├── config/
│
├── database/
│   ├── migrations/
│   └── agrolink_database.sql
│
├── public/
│   ├── assets/
│   ├── js/
│   └── index.php
│
├── screenshots/
│   └── apresentacao/
│
├── .gitignore
└── README.md
```

## ⚙️ Instalação e execução

### 1. Requisitos

- PHP.
- MySQL.
- Apache.
- WAMP Server ou ambiente equivalente.
- Git.
- Navegador web atualizado.

### 2. Clonar o repositório

```bash
git clone https://github.com/Jose-M95/AgroLink.git
```

### 3. Configurar o servidor

Coloque a pasta do projeto no diretório `www` do WAMP Server.

### 4. Criar a base de dados

- Aceda ao phpMyAdmin.
- Crie a base de dados MySQL para o AgroLink.
- Importe o ficheiro `database/agrolink_database.sql`.
- Verifique as migrações disponíveis em `database/migrations/` e aplique as necessárias, respeitando a ordem e as dependências.

### 5. Configurar a ligação à base de dados

Crie localmente o ficheiro:

```text
config/database.php
```

Configure a ligação utilizando as credenciais do seu ambiente MySQL e a estrutura de configuração esperada pela aplicação.

**Importante:** não publique credenciais, palavras-passe, tokens ou outros dados sensíveis no repositório.

### 6. Executar a aplicação

Inicie os serviços Apache e MySQL no WAMP Server.

Aceda através do navegador:

```text
http://localhost/AgroLink/public/
```

O endereço poderá variar conforme o nome da pasta e a configuração do servidor.

## 🔭 Melhorias futuras

- Desenvolvimento de funcionalidades de inteligência artificial para apoio agrícola.
- Implementação de recomendações e previsões agrícolas.
- Expansão das funcionalidades de monitorização.
- Melhorias na experiência e acessibilidade da plataforma.

*Estas funcionalidades são propostas de evolução e não devem ser consideradas funcionalidades já implementadas.*

## 💡 Competências técnicas demonstradas

- Desenvolvimento web com PHP.
- Modelação e gestão de bases de dados relacionais.
- Operações CRUD.
- Arquitetura baseada em modelos, controladores e interfaces.
- Implementação de regras de negócio.
- Gestão de sessões e autenticação.
- Desenvolvimento de funcionalidades de comunicação e transporte.
- Integração entre frontend e backend.
- Controlo de versões com Git e GitHub.
- Resolução de problemas e testes funcionais.

## 👨‍💻 Desenvolvedor

**José Augusto Paixão Miguel**

Estudante de Engenharia Informática | Desenvolvedor Web

**Áreas de interesse:**
- Desenvolvimento de software.
- Desenvolvimento web.
- Bases de dados.
- Redes de computadores.
- Tecnologias de informação.

GitHub: [Jose-M95](https://github.com/Jose-M95)

Repositório: [AgroLink](https://github.com/Jose-M95/AgroLink)

---

# 🇬🇧 English

## Project Overview

AgroLink is a web platform designed to improve connections across the agricultural supply chain in Angola.

It brings together agricultural producers, companies, consumers and truck drivers, providing a digital environment for product listings, purchase requests, communication and transportation services.

## Main Features

- User registration and profile management.
- Agricultural product listings.
- Product quantity and price management.
- Product browsing and purchase requests.
- Communication between producers and buyers.
- Transportation and freight management.
- Transportation status tracking.
- User messaging system.

## Technologies

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- Bootstrap 5
- Apache
- Git and GitHub

## Installation

1. Clone the repository:

```bash
git clone https://github.com/Jose-M95/AgroLink.git
```

2. Place the project inside your WAMP `www` directory.
3. Create a MySQL database using phpMyAdmin.
4. Import `database/agrolink_database.sql`.
5. Review and apply the required SQL migrations.
6. Create the local `config/database.php` file with your database connection settings.
7. Start Apache and MySQL.
8. Open the application:

```text
http://localhost/AgroLink/public/
```

## Future Improvements

- AI-powered agricultural recommendations.
- Agricultural forecasting.
- Advanced monitoring features.
- Further improvements to user experience.

These items represent planned development and are not currently implemented features.

## Developer

**José Augusto Paixão Miguel**

Computer Engineering Student | Web Developer

GitHub: [Jose-M95](https://github.com/Jose-M95)

Project Repository: [AgroLink](https://github.com/Jose-M95/AgroLink)

---

*AgroLink — Connecting agriculture through technology.*