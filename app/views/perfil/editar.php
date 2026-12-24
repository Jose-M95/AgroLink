<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">✏️ Editar Perfil</h2>
            <a href="index.php?route=perfil" class="text-gray-600 hover:text-gray-800">← Voltar</a>
        </div>
        
        <form action="index.php?route=perfil_edit" method="POST" class="space-y-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="nome">
                    Nome Completo *
                </label>
                <input type="text" name="nome" id="nome" required value="<?= htmlspecialchars($perfil['nome']) ?>"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
            </div>
            
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="telefone">
                    Telefone *
                </label>
                <input type="tel" name="telefone" id="telefone" required value="<?= htmlspecialchars($perfil['telefone']) ?>"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
            </div>
            
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="regiao">
                    Região *
                </label>
                <select name="regiao" id="regiao" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                    <option value="Huíla" <?= $perfil['regiao'] == 'Huíla' ? 'selected' : '' ?>>Huíla</option>
                    <option value="Luanda" <?= $perfil['regiao'] == 'Luanda' ? 'selected' : '' ?>>Luanda</option>
                    <option value="Benguela" <?= $perfil['regiao'] == 'Benguela' ? 'selected' : '' ?>>Benguela</option>
                    <option value="Huambo" <?= $perfil['regiao'] == 'Huambo' ? 'selected' : '' ?>>Huambo</option>
                    <option value="Bié" <?= $perfil['regiao'] == 'Bié' ? 'selected' : '' ?>>Bié</option>
                    <option value="Namibe" <?= $perfil['regiao'] == 'Namibe' ? 'selected' : '' ?>>Namibe</option>
                    <option value="Cuanza Sul" <?= $perfil['regiao'] == 'Cuanza Sul' ? 'selected' : '' ?>>Cuanza Sul</option>
                </select>
            </div>
            
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="endereco">
                    Endereço Completo
                </label>
                <input type="text" name="endereco" id="endereco" value="<?= htmlspecialchars($perfil['endereco'] ?? '') ?>"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500"
                       placeholder="Bairro, Rua, Número...">
            </div>
            
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="bio">
                    Biografia / Sobre você
                </label>
                <textarea name="bio" id="bio" rows="4" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500"
                          placeholder="Conte um pouco sobre você, sua experiência, produtos, etc..."><?= htmlspecialchars($perfil['bio'] ?? '') ?></textarea>
                <p class="text-sm text-gray-500 mt-1">Máximo 500 caracteres</p>
            </div>
            
            <div class="flex space-x-4 pt-4">
                <button type="submit" class="bg-green-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-green-700 transition">
                    💾 Salvar Alterações
                </button>
                <a href="index.php?route=perfil" class="bg-gray-400 text-white font-bold py-2 px-6 rounded-lg hover:bg-gray-500 transition">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>