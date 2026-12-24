<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h2 class="text-2xl font-bold text-gray-800">🚚 Status dos Transportes</h2>
    <p class="text-gray-600">Acompanhe o andamento das suas entregas</p>
</div>

<?php if(empty($transportes)): ?>
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <p class="text-gray-500">Nenhum transporte solicitado ainda.</p>
        <?php if(Auth::isEmpresa()): ?>
            <a href="index.php?route=produtos" class="inline-block mt-4 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                🔍 Buscar Produtos
            </a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="space-y-6">
        <?php foreach($transportes as $transporte): ?>
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-xl font-bold text-gray-800">📦 <?= htmlspecialchars($transporte['produto_nome']) ?></h3>
                        <span class="px-2 py-1 rounded text-sm font-semibold status-<?= $transporte['status'] ?>">
                            <?= str_replace('_', ' ', $transporte['status']) ?>
                        </span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <p><strong>Pedido:</strong> #<?= $transporte['pedido_id'] ?></p>
                            <p><strong>Produtor:</strong> <?= htmlspecialchars($transporte['produtor_nome']) ?></p>
                            <?php if(Auth::isProdutor()): ?>
                                <p><strong>Empresa:</strong> <?= htmlspecialchars($transporte['empresa_nome']) ?></p>
                            <?php endif; ?>
                        </div>
                        <div>
                            <p><strong>Origem:</strong> <?= htmlspecialchars($transporte['origem']) ?></p>
                            <p><strong>Destino:</strong> <?= htmlspecialchars($transporte['destino']) ?></p>
                            <?php if($transporte['camionista_nome']): ?>
                                <p><strong>Camionista:</strong> <?= htmlspecialchars($transporte['camionista_nome']) ?></p>
                            <?php else: ?>
                                <p><strong>Camionista:</strong> <span class="text-yellow-600">Aguardando...</span></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <?php if($transporte['status'] == 'aguardando' && Auth::isEmpresa()): ?>
                        <div class="mt-4 text-yellow-600">
                            ⏳ Aguardando um camionista aceitar o frete...
                        </div>
                    <?php elseif($transporte['status'] == 'aceito'): ?>
                        <div class="mt-4 text-blue-600">
                            🚛 Frete aceito! O camionista está a caminho para retirada.
                        </div>
                    <?php elseif($transporte['status'] == 'entregue'): ?>
                        <div class="mt-4 text-green-600">
                            ✅ Entrega confirmada! Pedido concluído com sucesso.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>