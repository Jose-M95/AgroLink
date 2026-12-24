<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h2 class="text-2xl font-bold text-gray-800">📋 Meus Fretes</h2>
    <p class="text-gray-600">Acompanhe seus fretes aceitos</p>
</div>

<?php if(empty($fretes)): ?>
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <p class="text-gray-500">Você ainda não aceitou nenhum frete.</p>
        <a href="index.php?route=fretes_disponiveis" class="inline-block mt-4 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
            🔍 Ver Fretes Disponíveis
        </a>
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 gap-6">
        <?php foreach($fretes as $frete): ?>
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-xl font-bold text-gray-800">📦 <?= htmlspecialchars($frete['produto_nome']) ?></h3>
                        <span class="px-2 py-1 rounded text-sm font-semibold status-<?= $frete['status'] ?>">
                            <?= str_replace('_', ' ', $frete['status']) ?>
                        </span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <p><strong>Produtor:</strong> <?= htmlspecialchars($frete['produtor_nome']) ?></p>
                            <p><strong>Empresa:</strong> <?= htmlspecialchars($frete['empresa_nome']) ?></p>
                            <p><strong>Quantidade:</strong> <?= number_format($frete['quantidade_solicitada'], 2) ?> toneladas</p>
                        </div>
                        <div>
                            <p><strong>Origem:</strong> <?= htmlspecialchars($frete['origem']) ?></p>
                            <p><strong>Destino:</strong> <?= htmlspecialchars($frete['destino']) ?></p>
                            <p><strong>Valor:</strong> <span class="font-bold text-green-600"><?= number_format($frete['valor_frete'], 2) ?> Kz</span></p>
                        </div>
                    </div>
                    
                    <?php if($frete['status'] == 'aceito'): ?>
                        <div class="mt-4">
                            <a href="index.php?route=transporte_confirmar_entrega&id=<?= $frete['id'] ?>" 
                               onclick="return confirm('Confirmar que a entrega foi realizada?')"
                               class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                                ✅ Confirmar Entrega
                            </a>
                        </div>
                    <?php elseif($frete['status'] == 'entregue'): ?>
                        <div class="mt-4 text-green-600">
                            ✅ Entrega confirmada! Obrigado pelo serviço.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>