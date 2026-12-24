<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">➕ Cadastrar Novo Produto</h2>
    
    <form action="index.php?route=produtos_cadastrar" method="POST" class="space-y-4">
        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2" for="nome">
                Nome do Produto *
            </label>
            <input type="text" name="nome" id="nome" required
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
        </div>
        
        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2" for="categoria">
                Categoria *
            </label>
            <select name="categoria" id="categoria" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                <option value="">Selecione...</option>
                <option value="Grãos">🌽 Grãos</option>
                <option value="Leguminosas">🫘 Leguminosas</option>
                <option value="Raízes">🥔 Raízes</option>
                <option value="Frutas">🍎 Frutas</option>
                <option value="Legumes">🥬 Legumes</option>
                <option value="Outros">📦 Outros</option>
            </select>
        </div>
        
        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2" for="descricao">
                Descrição
            </label>
            <textarea name="descricao" id="descricao" rows="3"
                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500"></textarea>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="preco_ton">
                    Preço por Tonelada (Kz) *
                </label>
                <input type="number" name="preco_ton" id="preco_ton" required step="0.01" min="0.01"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
            </div>
            
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="quantidade_ton">
                    Quantidade Disponível (toneladas) *
                </label>
                <input type="number" name="quantidade_ton" id="quantidade_ton" required step="0.1" min="0.1"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
            </div>
        </div>
        
        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2" for="regiao">
                Região *
            </label>
            <select name="regiao" id="regiao" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                <option value="">Selecione...</option>
                <option value="Huíla">Huíla</option>
                <option value="Luanda">Luanda</option>
                <option value="Benguela">Benguela</option>
                <option value="Huambo">Huambo</option>
                <option value="Bié">Bié</option>
                <option value="Namibe">Namibe</option>
                <option value="Cuanza Sul">Cuanza Sul</option>
            </select>
        </div>
        
        <div class="flex space-x-4 pt-4">
            <button type="submit" class="bg-green-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-green-700 transition">
                ✅ Cadastrar Produto
            </button>
            <a href="index.php?route=produtos" class="bg-gray-400 text-white font-bold py-2 px-6 rounded-lg hover:bg-gray-500 transition">
                Cancelar
            </a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>