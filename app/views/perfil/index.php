<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="max-w-5xl mx-auto">
    <!-- Profile Header -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-green-800 to-green-600 h-24"></div>
        <div class="px-6 pb-6">
            <div class="flex flex-col md:flex-row justify-between items-start -mt-12 mb-4">
                <div class="relative">
                    <?php if (!empty($perfil['foto_perfil'])): ?>
                        <img src="http://localhost/agrolink/public/<?= $perfil['foto_perfil'] ?>" 
                             class="w-24 h-24 rounded-full border-4 border-white shadow-lg object-cover">
                    <?php else: ?>
                        <div class="w-24 h-24 rounded-full border-4 border-white shadow-lg bg-gray-200 flex items-center justify-center">
                            <i class="fas fa-user text-4xl text-gray-400"></i>
                        </div>
                    <?php endif; ?>
                    
                    <form action="index.php?route=perfil_upload_foto" method="POST" enctype="multipart/form-data" class="absolute bottom-0 right-0">
                        <label class="cursor-pointer bg-white rounded-full p-1.5 shadow-md hover:bg-gray-100 transition">
                            <input type="file" name="foto" accept="image/*" class="hidden" onchange="this.form.submit()">
                            <i class="fas fa-camera text-gray-500 text-sm"></i>
                        </label>
                    </form>
                </div>
                
                <div class="flex space-x-3 mt-4 md:mt-0">
                    <a href="index.php?route=perfil_edit" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition flex items-center space-x-2">
                        <i class="fas fa-pen"></i>
                        <span>Editar</span>
                    </a>
                    <a href="index.php?route=perfil_change_password" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition flex items-center space-x-2">
                        <i class="fas fa-lock"></i>
                        <span>Senha</span>
                    </a>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($perfil['nome'] ?? '') ?></h1>
                    <div class="flex items-center space-x-2 mt-1">
                        <?php 
                            $tipo = $perfil['tipo'] ?? '';
                            if($tipo == 'produtor'): ?>
                                <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded"><i class="fas fa-tractor mr-1"></i>Produtor</span>
                            <?php elseif($tipo == 'empresa'): ?>
                                <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded"><i class="fas fa-building mr-1"></i>Empresa</span>
                            <?php elseif($tipo == 'camionista'): ?>
                                <span class="bg-orange-100 text-orange-700 text-xs px-2 py-1 rounded"><i class="fas fa-truck mr-1"></i>Camionista</span>
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="mt-3 flex items-center space-x-1">
                        <i class="fas fa-star text-yellow-400"></i>
                        <span class="font-semibold"><?= number_format($perfil['reputacao'] ?? 5.0, 1) ?></span>
                        <span class="text-gray-400">/ 5.0</span>
                    </div>
                </div>
                
                <div class="space-y-2">
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-envelope w-6 text-gray-400"></i>
                        <span><?= htmlspecialchars($perfil['email'] ?? '') ?></span>
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-phone w-6 text-gray-400"></i>
                        <span><?= htmlspecialchars($perfil['telefone'] ?? '') ?></span>
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-map-marker-alt w-6 text-gray-400"></i>
                        <span><?= htmlspecialchars($perfil['regiao'] ?? '') ?></span>
                    </div>
                    <?php if (!empty($perfil['endereco'])): ?>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-location-dot w-6 text-gray-400"></i>
                        <span><?= htmlspecialchars($perfil['endereco']) ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-calendar-alt w-6 text-gray-400"></i>
                        <span>Membro desde <?= date('d/m/Y', strtotime($perfil['created_at'] ?? 'now')) ?></span>
                    </div>
                </div>
            </div>
            
            <?php if (!empty($perfil['bio'])): ?>
            <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                <p class="text-gray-600 text-sm"><?= nl2br(htmlspecialchars($perfil['bio'])) ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
            <i class="fas fa-chart-line text-3xl text-green-600 mb-2"></i>
            <div class="text-2xl font-bold text-gray-800">
                <?= $stats['total_produtos'] ?? $stats['total_compras'] ?? $stats['total_fretes'] ?? 0 ?>
            </div>
            <p class="text-gray-500 text-sm">
                <?php if ($perfil['tipo'] == 'produtor'): ?>Produtos Publicados
                <?php elseif ($perfil['tipo'] == 'empresa'): ?>Compras Realizadas
                <?php else: ?>Fretes Realizados<?php endif; ?>
            </p>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
            <i class="fas fa-check-circle text-3xl text-green-600 mb-2"></i>
            <div class="text-2xl font-bold text-gray-800">
                <?= $stats['total_vendas'] ?? $stats['total_compras'] ?? $stats['total_fretes'] ?? 0 ?>
            </div>
            <p class="text-gray-500 text-sm">
                <?php if ($perfil['tipo'] == 'produtor'): ?>Vendas Concluídas
                <?php elseif ($perfil['tipo'] == 'empresa'): ?>Pedidos Entregues
                <?php else: ?>Entregas Concluídas<?php endif; ?>
            </p>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
            <i class="fas fa-star text-3xl text-yellow-400 mb-2"></i>
            <div class="text-2xl font-bold text-gray-800"><?= number_format($perfil['reputacao'] ?? 5.0, 1) ?></div>
            <p class="text-gray-500 text-sm">Classificação</p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>