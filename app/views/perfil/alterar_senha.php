<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="max-w-md mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">🔒 Alterar Senha</h2>
            <a href="index.php?route=perfil" class="text-gray-600 hover:text-gray-800">← Voltar</a>
        </div>
        
        <form action="index.php?route=perfil_change_password" method="POST" class="space-y-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="senha_atual">
                    Senha Atual *
                </label>
                <input type="password" name="senha_atual" id="senha_atual" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
            </div>
            
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="nova_senha">
                    Nova Senha * (mínimo 6 caracteres)
                </label>
                <input type="password" name="nova_senha" id="nova_senha" required minlength="6"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
            </div>
            
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="confirmar_senha">
                    Confirmar Nova Senha *
                </label>
                <input type="password" name="confirmar_senha" id="confirmar_senha" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
            </div>
            
            <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 text-sm text-yellow-700">
                ⚠️ Dica: Use uma senha forte com letras, números e caracteres especiais.
            </div>
            
            <div class="flex space-x-4 pt-4">
                <button type="submit" class="bg-green-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-green-700 transition">
                    ✅ Alterar Senha
                </button>
                <a href="index.php?route=perfil" class="bg-gray-400 text-white font-bold py-2 px-6 rounded-lg hover:bg-gray-500 transition">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    // Validação de confirmação de senha
    const form = document.querySelector('form');
    const novaSenha = document.getElementById('nova_senha');
    const confirmarSenha = document.getElementById('confirmar_senha');
    
    form.addEventListener('submit', function(e) {
        if (novaSenha.value !== confirmarSenha.value) {
            e.preventDefault();
            alert('As senhas não conferem!');
            confirmarSenha.focus();
        }
    });
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>