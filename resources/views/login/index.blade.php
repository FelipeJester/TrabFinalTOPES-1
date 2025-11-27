<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Garagem VIP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-900 h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-lg shadow-2xl w-96 border-t-4 border-red-600">
        
        <div class="text-center mb-6">
            <div class="text-5xl mb-2">🏎️</div>
            <h1 class="text-3xl font-bold text-gray-800">Garagem VIP</h1>
            <p class="text-gray-400 text-sm mt-1">Gerenciamento de Estoque</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 p-3 rounded mb-4 text-sm">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label for="email" class="block text-gray-700 font-bold mb-2 text-sm uppercase tracking-wide">Email Corporativo</label>
                <input type="email" name="email" id="email" placeholder="admin@admin.com" required 
                       class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition">
            </div>

            <div class="mb-6">
                <label for="password" class="block text-gray-700 font-bold mb-2 text-sm uppercase tracking-wide">Senha de Acesso</label>
                <input type="password" name="password" id="password" placeholder="••••••" required 
                       class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition">
            </div>

            <button type="submit" class="w-full bg-red-600 text-white font-bold py-3 rounded hover:bg-red-700 transition duration-300 shadow-lg transform hover:-translate-y-1">
                ACESSAR SISTEMA
            </button>
        </form>
        
        <p class="text-center mt-6 text-gray-300 text-xs">
            &copy; 2025 Garagem VIP System
        </p>
    </div>

</body>
</html>