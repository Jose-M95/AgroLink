        </div>
    </main>
    
    <footer class="bg-white border-top mt-5 py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="bg-success rounded-3 p-2">
                            <i class="bi bi-tree-fill text-white"></i>
                        </div>
                        <span class="fw-bold fs-5 text-dark">AgroLink</span>
                    </div>
                    <p class="text-muted small">Conectando produtores, empresas e transportadores para um agro mais eficiente em Angola.</p>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3">Links Rápidos</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php?route=produtos" class="text-muted text-decoration-none small">Produtos</a></li>
                        <li class="mb-2"><a href="index.php?route=mensagens" class="text-muted text-decoration-none small">Mensagens</a></li>
                        <li class="mb-2"><a href="index.php?route=perfil" class="text-muted text-decoration-none small">Meu Perfil</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3">Contato</h6>
                    <ul class="list-unstyled small text-muted">
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i> suporte@agrolink.ao</li>
                        <li class="mb-2"><i class="bi bi-telephone me-2"></i> +244 923 456 789</li>
                        <li class="mb-2"><i class="bi bi-geo-alt me-2"></i> Lubango, Huíla, Angola</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center text-muted small">
                &copy; 2026 AgroLink - Todos os direitos reservados
            </div>
        </div>
    </footer>
    
    <!-- ============================================ -->
    <!-- MOBILE QUICK ACCESS BAR (aparece apenas em celular) -->
    <!-- ============================================ -->
    <?php if(Auth::isLoggedIn()): ?>
    <div class="d-block d-md-none fixed-bottom bg-white border-top shadow-lg py-2 px-3" style="z-index: 1000; backdrop-filter: blur(10px); background-color: rgba(255,255,255,0.95) !important;">
        <div class="row text-center g-0">
            <div class="col-3">
                <a href="index.php?route=dashboard" class="text-decoration-none text-muted <?= ($_GET['route'] ?? '') == 'dashboard' ? 'text-success' : '' ?>">
                    <i class="bi bi-house fs-5 d-block"></i>
                    <small style="font-size: 0.6rem;">Início</small>
                </a>
            </div>
            <div class="col-3">
                <a href="index.php?route=produtos" class="text-decoration-none text-muted <?= ($_GET['route'] ?? '') == 'produtos' ? 'text-success' : '' ?>">
                    <i class="bi bi-box-seam fs-5 d-block"></i>
                    <small style="font-size: 0.6rem;">Produtos</small>
                </a>
            </div>
            <div class="col-3">
                <a href="index.php?route=mensagens" class="text-decoration-none text-muted position-relative <?= ($_GET['route'] ?? '') == 'mensagens' ? 'text-success' : '' ?>">
                    <i class="bi bi-chat-dots fs-5 d-block"></i>
                    <small style="font-size: 0.6rem;">Chat</small>
                    <?php 
                        if(isset($_SESSION['user_id'])) {
                            try {
                                $mensagemModel = new Mensagem();
                                $unread = $mensagemModel->getUnreadCount($_SESSION['user_id']);
                                if($unread > 0): 
                    ?>
                        <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-danger" style="font-size: 0.5rem; padding: 3px 5px;">
                            <?= $unread ?>
                        </span>
                    <?php 
                            endif;
                        } catch(Exception $e) {}
                    } 
                    ?>
                </a>
            </div>
            <div class="col-3">
                <a href="index.php?route=perfil" class="text-decoration-none text-muted <?= ($_GET['route'] ?? '') == 'perfil' ? 'text-success' : '' ?>">
                    <i class="bi bi-person fs-5 d-block"></i>
                    <small style="font-size: 0.6rem;">Perfil</small>
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Auto-fechar alerts após 5 segundos
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 300);
                }, 4500);
            });
        }, 500);
        
        // Fechar menu mobile ao clicar em um link
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
            const navbarCollapse = document.getElementById('navbarNav');
            
            if (navbarCollapse) {
                const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
                
                navLinks.forEach(function(link) {
                    link.addEventListener('click', function() {
                        if (window.innerWidth < 992 && bsCollapse) {
                            bsCollapse.hide();
                        }
                    });
                });
            }
        });
        
        // Active link na barra inferior
        document.addEventListener('DOMContentLoaded', function() {
            const currentRoute = '<?= $_GET['route'] ?? '' ?>';
            const bottomLinks = document.querySelectorAll('.fixed-bottom .col-3 a');
            
            bottomLinks.forEach(function(link) {
                const href = link.getAttribute('href');
                if (href && href.includes('route=' + currentRoute)) {
                    link.classList.add('text-success');
                    link.classList.remove('text-muted');
                }
            });
        });
    </script>
</body>
</html>