<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - AgroLink</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-green-50 to-green-100 min-h-screen py-8">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-auto p-8">
        <div class="text-center mb-8">
            <div class="text-6xl mb-4">🌾</div>
            <h1 class="text-3xl font-bold text-green-700">AgroLink</h1>
            <p class="text-gray-600">Crie sua conta</p>
        </div>
        
        <h2 class="text-2xl font-semibold text-gray-800 mb-6">Cadastro</h2>
        
        <?php if(isset($_SESSION['erro'])): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?= $_SESSION['erro']; unset($_SESSION['erro']); ?>
            </div>
        <?php endif; ?>
        
        <form action="index.php?route=register_post" method="POST">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="nome">
                        Nome Completo *
                    </label>
                    <input type="text" name="nome" id="nome" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="email">
                        Email *
                    </label>
                    <input type="email" name="email" id="email" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="senha">
                        Senha * (mínimo 6 caracteres)
                    </label>
                    <input type="password" name="senha" id="senha" required minlength="6"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="telefone">
                        Telefone *
                    </label>
                    <input type="tel" name="telefone" id="telefone" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="tipo">
                        Tipo de Conta *
                    </label>
                    <select name="tipo" id="tipo" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                        <option value="">Selecione...</option>
                        <option value="produtor">👨‍🌾 Produtor Agrícola</option>
                        <option value="empresa">🏢 Empresa Consumidora</option>
                        <option value="camionista">🚛 Camionista / Transportador</option>
                    </select>
                </div>
                
                <div class="mb-4">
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
            </div>
            
            <button type="submit" 
                    class="w-full bg-green-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-700 transition duration-300 mt-4">
                Cadastrar
            </button>
        </form>
        
        <p class="text-center text-gray-600 mt-6">
            Já tem conta? 
            <a href="index.php?route=login" class="text-green-600 hover:text-green-700 font-semibold">Faça login</a>
        </p>
    </div>
</body>
</html>