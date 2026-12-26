<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">

    <title>AgroLink - Plataforma de Conexão Agrícola</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Estilos do AgroLink -->
    <link rel="stylesheet" href="assets/css/agrolink.css">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background-color: #f8f9fc;
        }
        
        /* Status Badges */
        .status-pendente { background-color: #fff3cd; color: #856404; }
        .status-aprovado { background-color: #cfe2ff; color: #084298; }
        .status-em_transporte { background-color: #cfe2ff; color: #084298; }
        .status-entregue { background-color: #d1e7dd; color: #0f5132; }
        .status-cancelado { background-color: #f8d7da; color: #842029; }
        .status-aguardando { background-color: #fff3cd; color: #856404; }
        .status-aceito { background-color: #cfe2ff; color: #084298; }
        
        /* Cards */
        .card {
            border: none;
            border-radius: 16px;
            transition: all 0.3s ease;
        }
        
        .card:hover {
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        }
        
        /* Botões */
        .btn {
            border-radius: 10px;
            font-weight: 500;
            padding: 8px 20px;
        }
        
        .btn-sm {
            padding: 5px 12px;
            font-size: 0.8rem;
        }
        
        /* Formulários */
        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            padding: 10px 15px;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #198754;
            box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.25);
        }
        
        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }
        
        /* ============================================
           MOBILE RESPONSIVE STYLES
           ============================================ */
        
        /* Smartphones (portrait) */
        @media (max-width: 576px) {
            .navbar-brand span {
                font-size: 1.1rem !important;
            }
            
            .navbar-brand .badge {
                font-size: 0.6rem !important;
            }
            
            .nav-link {
                font-size: 0.9rem;
                padding: 8px 10px !important;
            }
            
            .nav-link i {
                font-size: 1.1rem;
            }
            
            .card-body {
                padding: 16px !important;
            }
            
            .card-header {
                padding: 12px 16px !important;
            }
            
            .table {
                font-size: 0.8rem;
            }
            
            .table td, .table th {
                padding: 8px 6px !important;
            }
            
            .btn {
                font-size: 0.85rem;
                padding: 6px 14px;
            }
            
            .btn-sm {
                font-size: 0.7rem;
                padding: 4px 8px;
            }
            
            .display-4 {
                font-size: 2.5rem !important;
            }
            
            h1, .h1 {
                font-size: 1.5rem !important;
            }
            
            h2, .h2 {
                font-size: 1.3rem !important;
            }
            
            h3, .h3 {
                font-size: 1.1rem !important;
            }
            
            /* Stats cards no mobile */
            .stats-card .number {
                font-size: 1.8rem !important;
            }
            
            .stats-card .label {
                font-size: 0.7rem !important;
            }
            
            .stats-card .icon {
                font-size: 1.5rem !important;
                padding: 8px !important;
            }
            
            /* Chat no mobile */
            .chat-container {
                height: 350px !important;
            }
            
            .message-bubble {
                max-width: 85% !important;
            }
            
            .message-bubble p {
                font-size: 0.9rem !important;
            }
            
            /* Tabelas no mobile - scroll horizontal */
            .table-responsive {
                -webkit-overflow-scrolling: touch;
            }
            
            /* Modal no mobile */
            .modal-dialog {
                margin: 10px !important;
            }
            
            .modal-content {
                border-radius: 16px !important;
            }
            
            /* Footer no mobile */
            footer .row > div {
                text-align: center !important;
                margin-bottom: 20px;
            }
            
            /* Menu dropdown no mobile */
            .dropdown-menu {
                border-radius: 12px !important;
                box-shadow: 0 10px 40px rgba(0,0,0,0.1) !important;
            }
            
            .dropdown-item {
                padding: 10px 16px !important;
                font-size: 0.9rem;
            }
            
            /* Badges no mobile */
            .badge {
                font-size: 0.65rem !important;
                padding: 4px 8px !important;
            }
            
            /* Container padding */
            .container {
                padding-left: 12px !important;
                padding-right: 12px !important;
            }
            
            /* Cards no mobile */
            .card .card-body .row .col-6 {
                margin-bottom: 8px;
            }
        }
        
        /* Tablets */
        @media (min-width: 577px) and (max-width: 992px) {
            .container {
                padding-left: 20px !important;
                padding-right: 20px !important;
            }
            
            .table {
                font-size: 0.85rem;
            }
            
            .stats-card .number {
                font-size: 2rem !important;
            }
            
            .chat-container {
                height: 400px !important;
            }
        }
        
        /* Desktop */
        @media (min-width: 993px) {
            .container {
                padding-left: 30px !important;
                padding-right: 30px !important;
            }
        }
        
        /* Touch-friendly para mobile */
        @media (hover: none) {
            .hover-scale:hover {
                transform: none !important;
            }
            
            .nav-link:active {
                background-color: rgba(0,0,0,0.05);
                border-radius: 8px;
            }
            
            .btn:active {
                transform: scale(0.96);
            }
            
            .list-group-item:active {
                background-color: #f8f9fa !important;
            }
        }
        
        /* Animação do sino */
        @keyframes bell-ring {
            0% { transform: rotate(0); }
            25% { transform: rotate(15deg); }
            50% { transform: rotate(-15deg); }
            75% { transform: rotate(10deg); }
            100% { transform: rotate(0); }
        }
        .bell-ring {
            animation: bell-ring 0.5s ease;
        }
        
        /* Menu IA hover */
        .dropdown-menu {
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        
        .dropdown-item:hover {
            background-color: #f8f9fa;
        }
        
        .dropdown-item i {
            width: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <?php if(Auth::isLoggedIn()): ?>
    <!-- Top Navigation Bar - Mobile First -->
    <nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top px-2 px-sm-4 py-2">
        <div class="container-fluid">
            <!-- Logo -->
            <a class="navbar-brand d-flex align-items-center" href="index.php?route=dashboard">
                <div class="bg-success rounded-3 p-1 p-sm-2 me-1 me-sm-2">
                    <i class="bi bi-tree-fill text-white fs-5 fs-sm-4"></i>
                </div>
                <span class="fw-bold text-dark" style="font-size: clamp(1rem, 4vw, 1.3rem);">Agro<span class="text-success">Link</span></span>
                <span class="badge bg-light text-dark ms-1 ms-sm-2" style="font-size: clamp(0.5rem, 1.5vw, 0.7rem);">v1.0</span>
            </a>
            
            <!-- Toggle Button Mobile -->
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation"
                    style="padding: 8px 10px;">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Menu Items -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?route=produtos">
                            <i class="bi bi-box-seam me-1"></i> <span>Produtos</span>
                        </a>
                    </li>
                    
                    <?php if(Auth::isProdutor()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?route=produtos_cadastrar">
                            <i class="bi bi-plus-circle me-1"></i> <span>Novo Produto</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?route=pedidos">
                            <i class="bi bi-cart me-1"></i> <span>Pedidos</span>
                        </a>
                    </li>
                    <?php elseif(Auth::isEmpresa()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?route=pedidos">
                            <i class="bi bi-clipboard-list me-1"></i> <span>Meus Pedidos</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?route=transportes_status">
                            <i class="bi bi-truck me-1"></i> <span>Transportes</span>
                        </a>
                    </li>
                    <?php elseif(Auth::isCamionista()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?route=fretes_disponiveis">
                            <i class="bi bi-search me-1"></i> <span>Fretes</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?route=meus_fretes">
                            <i class="bi bi-list-check me-1"></i> <span>Meus Fretes</span>
                        </a>
                    </li>
                    <?php endif; ?>
                    
                    <!-- ============================================ -->
                    <!-- MENU IA - AGRICULTURA INTELIGENTE            -->
                    <!-- ============================================ -->
                    <?php if(Auth::isProdutor()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="iaDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-robot me-1"></i> <span>IA</span>
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="iaDropdown">
                            <li>
                                <a class="dropdown-item" href="index.php?route=ia_recomendacoes">
                                    <i class="bi bi-lightbulb text-warning me-2"></i> Recomendações
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?route=ia_previsoes">
                                    <i class="bi bi-cloud-sun text-primary me-2"></i> Previsões
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?route=ia_monitoramento">
                                    <i class="bi bi-satellite text-success me-2"></i> Monitoramento
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalSobreIA">
                                    <i class="bi bi-info-circle text-info me-2"></i> Sobre a IA
                                </a>
                            </li>
                        </ul>
                    </li>
                    <?php endif; ?>
                    
                    <li class="nav-item position-relative">
                        <a class="nav-link" href="index.php?route=mensagens">
                            <i class="bi bi-chat-dots me-1"></i> <span>Mensagens</span>
                            <?php 
                                if(isset($_SESSION['user_id'])) {
                                    try {
                                        $mensagemModel = new Mensagem();
                                        $unread = $mensagemModel->getUnreadCount($_SESSION['user_id']);
                                        if($unread > 0): 
                            ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                                    <?= $unread ?>
                                </span>
                            <?php 
                                    endif;
                                } catch(Exception $e) {}
                            } 
                            ?>
                        </a>
                    </li>
                    
                    <!-- NOTIFICAÇÕES -->
                    <li class="nav-item position-relative">
                        <a class="nav-link" href="index.php?route=notificacoes" id="notificacao-link">
                            <i class="bi bi-bell me-1" id="notificacao-icon"></i> <span>Notificações</span>
                            <span id="notificacao-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display: none; font-size: 0.6rem;">0</span>
                        </a>
                    </li>
                </ul>
                
                <!-- User Menu -->
                <div class="dropdown profile-dropdown mt-2 mt-lg-0">
                    <div class="d-flex align-items-center gap-2 text-dark text-decoration-none" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer; padding: 5px 10px; border-radius: 10px;">
                        <?php 
                            $perfilModel = new Perfil();
                            $userPerfil = $perfilModel->getPerfil($_SESSION['user_id'] ?? 0);
                            if(!empty($userPerfil['foto_perfil'])):
                        ?>
                            <img src="http://localhost/agrolink/public/<?= $userPerfil['foto_perfil'] ?>" class="rounded-circle" width="32" height="32" style="object-fit: cover;">
                        <?php else: ?>
                            <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                <i class="bi bi-person text-success"></i>
                            </div>
                        <?php endif; ?>
                        <span class="fw-medium d-none d-sm-inline"><?= htmlspecialchars($_SESSION['user_nome'] ?? 'Usuário') ?></span>
                        <i class="bi bi-chevron-down small"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                        <li>
                            <a class="dropdown-item" href="index.php?route=perfil">
                                <i class="bi bi-person-circle me-2"></i> Meu Perfil
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="index.php?route=dashboard">
                                <i class="bi bi-speedometer2 me-2"></i> Dashboard
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="index.php?route=notificacoes">
                                <i class="bi bi-bell me-2"></i> Notificações
                                <span id="notificacao-badge-dropdown" class="badge bg-danger" style="display: none;">0</span>
                            </a>
                        </li>
                        <?php if(Auth::isProdutor()): ?>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="index.php?route=ia_recomendacoes">
                                <i class="bi bi-robot text-success me-2"></i> IA - Recomendações
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="index.php?route=ia_previsoes">
                                <i class="bi bi-cloud-sun text-primary me-2"></i> IA - Previsões
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="index.php?route=ia_monitoramento">
                                <i class="bi bi-satellite text-info me-2"></i> IA - Monitoramento
                            </a>
                        </li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="index.php?route=logout">
                                <i class="bi bi-box-arrow-right me-2"></i> Sair
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    <?php endif; ?>
    
    <main class="py-3 py-sm-4">
        <div class="container py-2 py-sm-3">
            <?php if(isset($_SESSION['sucesso'])): ?>
                <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center" role="alert">
                    <i class="bi bi-check-circle-fill fs-5 me-3"></i>
                    <div><?= $_SESSION['sucesso']; unset($_SESSION['sucesso']); ?></div>
                </div>
            <?php endif; ?>
            
            <?php if(isset($_SESSION['erro'])): ?>
                <div class="alert alert-danger border-0 shadow-sm rounded-3 d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5 me-3"></i>
                    <div><?= $_SESSION['erro']; unset($_SESSION['erro']); ?></div>
                </div>
            <?php endif; ?>