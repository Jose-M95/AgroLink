<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AgroLink</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-green-50 to-green-100 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md p-8 transform hover-scale transition">
        <div class="text-center mb-8">
            <div class="text-6xl mb-4">🌾</div>
            <h1 class="text-3xl font-bold text-green-700">AgroLink</h1>
            <p class="text-gray-600 mt-2">Plataforma de Conexão Agrícola</p>
        </div>
        
        <h2 class="text-2xl font-semibold text-gray-800 mb-6">Login</h2>
        
        <?php if(isset($_SESSION['erro'])): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?= $_SESSION['erro']; unset($_SESSION['erro']); ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_SESSION['sucesso'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?= $_SESSION['sucesso']; unset($_SESSION['sucesso']); ?>
            </div>
        <?php endif; ?>
        
        <form action="index.php?route=login_post" method="POST">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="email">
                    Email
                </label>
                <input type="email" name="email" id="email" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500">
            </div>
            
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="senha">
                    Senha
                </label>
                <input type="password" name="senha" id="senha" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500">
            </div>
            
            <button type="submit" 
                    class="w-full bg-green-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-700 transition duration-300">
                Entrar
            </button>
        </form>
        
        <p class="text-center text-gray-600 mt-6">
            Não tem conta? 
            <a href="index.php?route=register" class="text-green-600 hover:text-green-700 font-semibold">Cadastre-se</a>
        </p>
        
        <div class="mt-6 pt-4 border-t text-center text-sm text-gray-500">
            <p>Contas de teste:</p>
            <p>produtor@agrolink.com | empresa@agrolink.com | camionista@agrolink.com</p>
            <p>Senha: 123456</p>
        </div>
    </div>
</body>
</html>