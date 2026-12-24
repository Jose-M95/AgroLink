<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="bg-white rounded-lg shadow p-6 max-w-3xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">📄 Detalhes do Pedido #<?= $pedido['id'] ?></h2>
        <span class="px-3 py-1 rounded text-sm font-semibold status-<?= $pedido['status'] ?>">
            <?= str_replace('_', ' ', $pedido['status']) ?>
        </span>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-gray-50 rounded-lg p-4">
            <h3 class="font-bold text-gray-700 mb-3">📦 Produto</h3>
            <p><strong>Nome:</strong> <?= htmlspecialchars($pedido['produto_nome']) ?></p>
            <p><strong>Quantidade:</strong> <?= number_format($pedido['quantidade_solicitada'], 2) ?> toneladas</p>
            <p><strong>Valor unitário:</strong> <?= number_format($pedido['preco_ton'], 2) ?> Kz/ton</p>
            <p><strong>Valor total:</strong> <span class="font-bold text-green-600"><?= number_format($pedido['valor_total'], 2) ?> Kz</span></p>
        </div>
        
        <div class="bg-gray-50 rounded-lg p-4">
            <h3 class="font-bold text-gray-700 mb-3">👥 Envolvidos</h3>
            <p><strong>Produtor:</strong> <?= htmlspecialchars($pedido['produtor_nome']) ?></p>
            <p><strong>Telefone:</strong> <?= htmlspecialchars($pedido['produtor_telefone'] ?? 'Não informado') ?></p>
            <p><strong>Empresa:</strong> <?= htmlspecialchars($pedido['empresa_nome']) ?></p>
            <p><strong>Região:</strong> <?= htmlspecialchars($pedido['produtor_regiao'] ?? 'Huíla') ?></p>
        </div>
    </div>
    
    <?php if(!empty($pedido['observacao'])): ?>
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <h3 class="font-bold text-gray-700 mb-2">📝 Observações</h3>
            <p><?= nl2br(htmlspecialchars($pedido['observacao'])) ?></p>
        </div>
    <?php endif; ?>
    
    <!-- AÇÕES DO PEDIDO -->
    <div class="flex flex-wrap gap-3 mt-4">
        <?php if(Auth::isEmpresa() && $pedido['status'] == 'pendente'): ?>
            <!-- Botão para escolher camionista (negociação) -->
            <a href="index.php?route=negociacao_escolher&pedido_id=<?= $pedido['id'] ?>" 
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg transition flex items-center gap-2">
                <i class="bi bi-truck"></i> Contratar Transporte
            </a>
            
            <!-- Botão solicitar transporte (direto) -->
            <a href="index.php?route=transporte_solicitar&pedido_id=<?= $pedido['id'] ?>" 
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition flex items-center gap-2">
                <i class="bi bi-truck"></i> Solicitar Transporte
            </a>
        <?php endif; ?>
        
        <?php if(Auth::isEmpresa() && $pedido['status'] == 'pendente'): ?>
            <a href="index.php?route=pedido_cancelar&id=<?= $pedido['id'] ?>" 
               onclick="return confirm('Tem certeza que deseja cancelar este pedido?')"
               class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition flex items-center gap-2">
                <i class="bi bi-x-circle"></i> Cancelar Pedido
            </a>
        <?php endif; ?>
        
        <a href="index.php?route=pedidos" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg transition flex items-center gap-2">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>