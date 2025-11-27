<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garagem VIP - @yield('titulo')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="{{ \Illuminate\Support\Facades\Cookie::get('tema') == 'escuro' ? 'bg-slate-800 text-gray-100' : 'bg-gray-100 text-gray-800' }}">

    <nav class="bg-slate-900 p-4 shadow-lg text-white">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('carros.index') }}" class="text-2xl font-bold text-yellow-500 hover:text-yellow-400">
                🏎️ Garagem VIP
            </a>
            
            <div class="space-x-4 flex items-center">
                @auth
                    <span class="text-gray-400 text-sm hidden md:inline">Olá, {{ Auth::user()->name }}</span>
                    <a href="{{ route('carros.index') }}" class="hover:text-yellow-400 transition">Estoque</a>
                    <a href="{{ route('carros.create') }}" class="hover:text-yellow-400 transition">Cadastrar</a>
                    
                    <form action="{{ route('login.destroy') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-red-400 hover:text-red-300 ml-4 font-bold">Sair</button>
                    </form>
                @endauth
                
                <a href="{{ route('alternar-tema') }}" class="ml-4 bg-gray-700 px-3 py-1 rounded-full text-sm text-white hover:bg-gray-600 transition">
                    {{ \Illuminate\Support\Facades\Cookie::get('tema') == 'escuro' ? '☀️ Modo Claro' : '🌙 Modo Escuro' }}
                </a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto p-6">
        @if(session('sucesso'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded shadow" role="alert">
                <p>{{ session('sucesso') }}</p>
            </div>
        @endif

        @yield('conteudo')
    </main>

    <footer class="bg-slate-900 text-gray-400 text-center p-4 mt-10">
        <p>&copy; 2025 Garagem VIP - Desenvolvido por Felipe</p>
    </footer>

</body>
</html>