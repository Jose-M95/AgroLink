
<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="container">
    <div class="row">
        <div class="col-lg-8 mx-auto">

            <?php if (
                isset($_GET['negociacao']) &&
                $_GET['negociacao'] == 1 &&
                Auth::isEmpresa()
            ): ?>

                <div class="card border-success shadow-sm mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-truck me-2"></i>
                            Enviar Proposta de Frete
                        </h5>
                    </div>

                    <div class="card-body">
                        <p class="text-muted">
                            Preencha os dados do transporte e envie a proposta
                            ao camionista seleccionado.
                        </p>

                        <?php if (!empty($_SESSION['erro'])): ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($_SESSION['erro']) ?>
                            </div>
                            <?php unset($_SESSION['erro']); ?>
                        <?php endif; ?>

                        <form action="index.php?route=negociacao_finalizar" method="POST">

                            <input type="hidden" name="pedido_id"
                                   value="<?= (int)($_SESSION['negociacao_pedido_id'] ?? 0) ?>">

                            <input type="hidden" name="camionista_id"
                                   value="<?= (int)($_SESSION['negociacao_camionista_id'] ?? 0) ?>">

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Origem (local de retirada)
                                </label>
                                <input
                                    type="text"
                                    name="origem"
                                    class="form-control"
                                    placeholder="Ex.: Fazenda, Huíla"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Destino
                                </label>
                                <input
                                    type="text"
                                    name="destino"
                                    class="form-control"
                                    placeholder="Ex.: Armazém, Luanda"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Data de retirada
                                </label>
                                <input
                                    type="date"
                                    name="data_retirada"
                                    class="form-control"
                                    min="<?= date('Y-m-d') ?>"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Valor do frete (Kz)
                                </label>
                                <input
                                    type="number"
                                    name="valor_combinado"
                                    class="form-control"
                                    min="100"
                                    step="100"
                                    placeholder="Ex.: 25000"
                                    required
                                >
                            </div>

                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-send me-2"></i>
                                Enviar Proposta ao Camionista
                            </button>

                        </form>
                    </div>
                </div>

            <?php endif; ?>

            <div class="card shadow-sm border-0 overflow-hidden">

                <div class="card-header bg-white border-0 p-3 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">

                        <a href="index.php?route=mensagens"
                           class="btn btn-sm btn-outline-secondary me-3">
                            <i class="bi bi-arrow-left"></i>
                        </a>

                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 45px; height: 45px;">

                            <?php if($contato['tipo'] == 'produtor'): ?>
                                <i class="bi bi-tree fs-3 text-success"></i>
                            <?php elseif($contato['tipo'] == 'empresa'): ?>
                                <i class="bi bi-building fs-3 text-primary"></i>
                            <?php else: ?>
                                <i class="bi bi-truck fs-3 text-warning"></i>
                            <?php endif; ?>

                        </div>

                        <div>
                            <h6 class="fw-bold mb-0">
                                <?= htmlspecialchars($contato['nome']) ?>
                            </h6>

                            <small class="text-muted">
                                <?php if($contato['tipo'] == 'produtor'): ?>
                                    <i class="bi bi-tree me-1"></i>Produtor
                                <?php elseif($contato['tipo'] == 'empresa'): ?>
                                    <i class="bi bi-building me-1"></i>Empresa
                                <?php else: ?>
                                    <i class="bi bi-truck me-1"></i>Camionista
                                <?php endif; ?>

                                <?php if(!empty($contato['regiao'])): ?>
                                    · <i class="bi bi-geo-alt me-1"></i>
                                    <?= htmlspecialchars($contato['regiao']) ?>
                                <?php endif; ?>
                            </small>
                        </div>
                    </div>

                    <div>
                        <span class="badge bg-success bg-opacity-10 text-success">
                            <i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i>
                            Online
                        </span>
                    </div>
                </div>

                <div class="card-body p-0"
                     style="height: 460px; overflow-y: auto; background-color: #f8f9fc;"
                     id="chat-messages">

                    <?php if(empty($mensagens)): ?>

                        <div class="d-flex flex-column align-items-center justify-content-center h-100 text-center p-4"
                             id="empty-message">

                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-3"
                                 style="width: 80px; height: 80px;">
                                <i class="bi bi-chat-dots fs-1 text-muted"></i>
                            </div>

                            <h6 class="fw-bold">Nenhuma mensagem ainda</h6>
                            <p class="text-muted small">
                                Envie uma mensagem para iniciar a conversa!
                            </p>
                        </div>

                    <?php else: ?>

                        <div class="p-3" id="mensagens-container">

                            <?php foreach($mensagens as $msg): ?>

                                <?php $isRemetente = ($msg['id_remetente'] == Auth::user()['id']); ?>

                                <div class="d-flex <?= $isRemetente ? 'justify-content-end' : 'justify-content-start' ?> mb-3 message-item"
                                     data-id="<?= $msg['id'] ?>">

                                    <?php if(!$isRemetente): ?>

                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2 flex-shrink-0"
                                             style="width: 35px; height: 35px;">

                                            <?php if($contato['tipo'] == 'produtor'): ?>
                                                <i class="bi bi-tree text-success"></i>
                                            <?php elseif($contato['tipo'] == 'empresa'): ?>
                                                <i class="bi bi-building text-primary"></i>
                                            <?php else: ?>
                                                <i class="bi bi-truck text-warning"></i>
                                            <?php endif; ?>

                                        </div>

                                    <?php endif; ?>

                                    <div class="<?= $isRemetente ? 'bg-success text-white' : 'bg-white shadow-sm' ?> rounded-3 px-3 py-2"
                                         style="max-width: 70%;">

                                        <p class="mb-1" style="word-wrap: break-word;">
                                            <?= nl2br(htmlspecialchars($msg['conteudo'])) ?>
                                        </p>

                                        <small class="<?= $isRemetente ? 'text-white-50' : 'text-muted' ?> d-flex justify-content-end align-items-center"
                                               style="font-size: 10px;">

                                            <?= date('H:i', strtotime($msg['created_at'])) ?>

                                            <?php if($isRemetente && $msg['lida']): ?>
                                                <i class="bi bi-check2-all ms-1"></i>
                                            <?php elseif($isRemetente): ?>
                                                <i class="bi bi-check2 ms-1"></i>
                                            <?php endif; ?>

                                        </small>
                                    </div>
                                </div>

                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>

                </div>

                <div class="card-footer bg-white border-0 p-3">

                    <form id="chat-form" class="d-flex gap-2">

                        <input
                            type="text"
                            name="mensagem"
                            id="mensagem-input"
                            class="form-control rounded-pill"
                            placeholder="Digite sua mensagem..."
                            required
                            style="border-color: #e2e8f0;"
                            autocomplete="off"
                        >

                        <button type="submit"
                                class="btn btn-success rounded-pill px-4"
                                id="send-btn">
                            <i class="bi bi-send-fill"></i>
                        </button>

                    </form>

                </div>
            </div>

            <div class="card shadow-sm border-0 mt-3">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center">

                    <div>
                        <small class="text-muted d-block">
                            Informações de Contacto
                        </small>

                        <span>
                            <i class="bi bi-envelope me-1"></i>
                            <?= htmlspecialchars($contato['email'] ?? 'Não informado') ?>
                        </span>

                        <?php if(!empty($contato['telefone'])): ?>
                            <span class="ms-3">
                                <i class="bi bi-telephone me-1"></i>
                                <?= htmlspecialchars($contato['telefone']) ?>
                            </span>
                        <?php endif; ?>

                        <?php if(!empty($contato['regiao'])): ?>
                            <span class="ms-3">
                                <i class="bi bi-geo-alt me-1"></i>
                                <?= htmlspecialchars($contato['regiao']) ?>
                            </span>
                        <?php endif; ?>

                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    var chatMessages = document.getElementById('chat-messages');
    var chatForm = document.getElementById('chat-form');
    var messageInput = document.getElementById('mensagem-input');
    var sendBtn = document.getElementById('send-btn');

    var contatoId = <?= (int)($contato['id'] ?? 0) ?>;
    var userId = <?= (int)(Auth::user()['id'] ?? 0) ?>;

    function scrollToBottom() {
        if (chatMessages) {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
    }

    function addMessage(mensagem, isRemetente, time) {

        var emptyMsg = document.getElementById('empty-message');

        if (emptyMsg) {
            emptyMsg.style.display = 'none';
        }

        var messagesDiv = document.getElementById('mensagens-container');

        if (!messagesDiv) {
            messagesDiv = document.createElement('div');
            messagesDiv.className = 'p-3';
            messagesDiv.id = 'mensagens-container';
            chatMessages.appendChild(messagesDiv);
        }

        var messageDiv = document.createElement('div');

        var isRemetenteClass = isRemetente
            ? 'justify-content-end'
            : 'justify-content-start';

        messageDiv.className =
            'd-flex ' + isRemetenteClass + ' mb-3 message-item';

        var avatarHtml = '';

        if (!isRemetente) {

            var contatoTipo = '<?= $contato['tipo'] ?? 'empresa' ?>';

            var icon = 'bi-building';
            var color = 'text-primary';

            if (contatoTipo === 'produtor') {
                icon = 'bi-tree';
                color = 'text-success';
            } else if (contatoTipo === 'camionista') {
                icon = 'bi-truck';
                color = 'text-warning';
            }

            avatarHtml =
                '<div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2 flex-shrink-0" style="width: 35px; height: 35px;">' +
                '<i class="bi ' + icon + ' ' + color + '"></i>' +
                '</div>';
        }

        var mensagemEscapada = mensagem
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/\n/g, '<br>');

        var timeStr = time || new Date().toLocaleTimeString(
            'pt-BR',
            {hour: '2-digit', minute: '2-digit'}
        );

        var bgClass = isRemetente
            ? 'bg-success text-white'
            : 'bg-white shadow-sm';

        messageDiv.innerHTML =
            avatarHtml +
            '<div class="' + bgClass + ' rounded-3 px-3 py-2" style="max-width: 70%;">' +
                '<p class="mb-1" style="word-wrap: break-word;">' +
                    mensagemEscapada +
                '</p>' +
                '<small class="' +
                    (isRemetente ? 'text-white-50' : 'text-muted') +
                    ' d-flex justify-content-end align-items-center" style="font-size: 10px;">' +
                    timeStr +
                    (isRemetente ? '<i class="bi bi-check2 ms-1"></i>' : '') +
                '</small>' +
            '</div>';

        messagesDiv.appendChild(messageDiv);

        scrollToBottom();
    }

    chatForm.addEventListener('submit', async function(e) {

        e.preventDefault();

        var mensagem = messageInput.value.trim();

        if (!mensagem) {
            return;
        }

        sendBtn.disabled = true;
        sendBtn.innerHTML =
            '<span class="spinner-border spinner-border-sm" role="status"></span>';

        try {

            var formData = new FormData();

            formData.append('mensagem', mensagem);
            formData.append('ajax', '1');

            var response = await fetch(window.location.href, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            if (!response.ok) {
                throw new Error('Erro no servidor: ' + response.status);
            }

            var text = await response.text();
            var data;

            try {
                data = JSON.parse(text);
            } catch (e) {
                console.error('Resposta não é JSON:', e);
                return;
            }

            if (data.success) {

                messageInput.value = '';

                addMessage(mensagem, true, data.time);

                scrollToBottom();
                messageInput.focus();

            } else {
                console.warn('Erro ao enviar mensagem:', data.message);
            }

        } catch (error) {

            console.error('Erro no envio:', error);

        } finally {

            sendBtn.disabled = false;
            sendBtn.innerHTML = '<i class="bi bi-send-fill"></i>';

        }
    });

    function getLastMessageId() {

        var items = document.querySelectorAll('.message-item');

        if (items.length > 0) {

            var lastItem = items[items.length - 1];
            var id = parseInt(lastItem.dataset.id);

            return id > 0 ? id : 0;
        }

        return 0;
    }

    async function fetchNewMessages() {

        var lastId = getLastMessageId();

        try {

            var response = await fetch(
                'index.php?route=mensagens_novas&contato_id=' +
                contatoId + '&last_id=' + lastId
            );

            if (!response.ok) {
                throw new Error('Erro ao buscar mensagens');
            }

            var data = await response.json();

            if (
                data.success &&
                data.mensagens &&
                data.mensagens.length > 0
            ) {

                data.mensagens.forEach(function(msg) {

                    var isRemetente = (msg.id_remetente == userId);

                    var time = new Date(msg.created_at).toLocaleTimeString(
                        'pt-BR',
                        {hour: '2-digit', minute: '2-digit'}
                    );

                    addMessage(msg.conteudo, isRemetente, time);

                });
            }

        } catch (error) {

            console.error('Erro ao buscar mensagens:', error);

        }
    }

    scrollToBottom();

    messageInput.focus();

    setInterval(fetchNewMessages, 3000);

});
</script>

<style>
#chat-messages {
    scroll-behavior: smooth;
}

#chat-messages::-webkit-scrollbar {
    width: 6px;
}

#chat-messages::-webkit-scrollbar-track {
    background: transparent;
}

#chat-messages::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 10px;
}

#chat-messages::-webkit-scrollbar-thumb:hover {
    background: #a1a1a1;
}

.rounded-3 {
    border-radius: 18px !important;
}

.bg-success {
    background-color: #198754 !important;
    color: white !important;
    border-bottom-right-radius: 4px !important;
}

.bg-white {
    background-color: #ffffff !important;
    border-bottom-left-radius: 4px !important;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.message-item {
    animation: slideIn 0.3s ease;
}
</style>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
