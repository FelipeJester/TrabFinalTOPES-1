@extends('layout')

@section('titulo', 'Estoque')

@section('conteudo')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-slate-800">Nosso Estoque</h1>
        <a href="{{ route('carros.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
            + Cadastrar Novo Carro
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        @forelse($carros as $carro)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                <img src="{{ asset('storage/' . $carro->foto) }}" alt="{{ $carro->modelo }}" class="w-full h-48 object-cover">
                
                <div class="p-4">
                    <h2 class="text-xl font-bold text-gray-800">{{ $carro->modelo }}</h2>
                    <p class="text-gray-600">{{ $carro->marca }} • {{ $carro->ano }}</p>
                    <p class="text-2xl font-bold text-green-600 mt-2">R$ {{ number_format($carro->preco, 2, ',', '.') }}</p>
                    
                    <div class="mt-4 flex space-x-2">
                        <a href="{{ route('carros.edit', $carro->id) }}" class="flex-1 bg-yellow-500 text-white text-center py-2 rounded hover:bg-yellow-600 transition">
                            Editar
                        </a>
                        
                        <form action="{{ route('carros.destroy', $carro->id) }}" method="POST" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-500 text-white py-2 rounded hover:bg-red-600 transition" onclick="return confirm('Tem certeza que quer vender (excluir) essa nave?')">
                                Excluir
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-10">
                <p class="text-gray-500 text-lg">Nenhum carro no estoque ainda, patrão!</p>
                <p class="text-gray-400">Clique em cadastrar para adicionar o primeiro.</p>
            </div>
        @endforelse

    </div>
@endsection