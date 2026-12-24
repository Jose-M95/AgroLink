<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 fw-bold text-dark">
            <i class="bi bi-bell me-2 text-success"></i>Notificações
        </h1>
        <div>
            <span class="badge bg-success me-2">
                <i class="bi bi-check-circle me-1"></i>
                <?= count($notificacoes ?? []) ?> notificações
            </span>
            <button class="btn btn-outline-success btn-sm" id="mark-all-read">
                <i class="bi bi-check-all me-1"></i> Marcar todas lidas
            </button>
        </div>
    </div>
    
    <?php if(empty($notificacoes)): ?>
        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-5">
                <i class="bi bi-check-circle fs-1 text-success"></i>
                <h5 class="mt-3">Tudo limpo!</h5>
                <p class="text-muted">Você não tem notificações no momento.</p>
            </div>
        </div>
    <?php else: ?>
        <div id="notificacoes-lista">
            <?php foreach($notificacoes as $notif): ?>
                <div class="card mb-3 shadow-sm border-0 <?= $notif['lida'] ? 'bg-light' : 'border-start border-4 border-success' ?>">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="d-flex align-items-start">
                                <div class="me-3 fs-3">
                                    <?php if($notif['tipo'] == 'novo_frete'): ?>🚛
                                    <?php elseif($notif['tipo'] == 'frete_aceito'): ?>🚚
                                    <?php elseif($notif['tipo'] == 'novo_pedido'): ?>📦
                                    <?php elseif($notif['tipo'] == 'transporte_solicitado'): ?>📦
                                    <?php elseif($notif['tipo'] == 'entrega_confirmada'): ?>✅
                                    <?php elseif($notif['tipo'] == 'nova_mensagem'): ?>💬
                                    <?php else: ?>🔔<?php endif; ?>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1 <?= $notif['lida'] ? 'text-muted' : '' ?>">
                                        <?= htmlspecialchars($notif['titulo']) ?>
                                    </h6>
                                    <p class="mb-1 text-muted small" style="white-space: pre-line;">
                                        <?= nl2br(htmlspecialchars($notif['mensagem'])) ?>
                                    </p>
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>
                                        <?= date('d/m/Y H:i', strtotime($notif['created_at'])) ?>
                                        <?php if($notif['remetente_nome']): ?>
                                            · <?= htmlspecialchars($notif['remetente_nome']) ?>
                                        <?php endif; ?>
                                    </small>
                                </div>
                            </div>
                            <?php if(!$notif['lida']): ?>
                                <button class="btn btn-sm btn-outline-success mark-read" data-id="<?= $notif['id'] ?>">
                                    <i class="bi bi-check-lg me-1"></i> Marcar lida
                                </button>
                            <?php else: ?>
                                <span class="badge bg-secondary">Lida</span>
                            <?php endif; ?>
                        </div>
                        <?php if($notif['link']): ?>
                            <a href="<?= htmlspecialchars($notif['link']) ?>" class="btn btn-sm btn-link mt-2 p-0 text-success">
                                Ver mais <i class="bi bi-arrow-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
document.querySelectorAll('.mark-read').forEach(btn => {
    btn.addEventListener('click', async function() {
        const id = this.dataset.id;
        try {
            const formData = new FormData();
            formData.append('id', id);
            const response = await fetch('index.php?route=notificacao_marcar_lida', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();
            if (data.success) {
                window.location.reload();
            }
        } catch (e) {
            console.error('Erro:', e);
        }
    });
});

document.getElementById('mark-all-read')?.addEventListener('click', async function() {
    try {
        const response = await fetch('index.php?route=notificacao_marcar_todas', {
            method: 'POST'
        });
        const data = await response.json();
        if (data.success) {
            window.location.reload();
        }
    } catch (e) {
        console.error('Erro:', e);
    }
});
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>