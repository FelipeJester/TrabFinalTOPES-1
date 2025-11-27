@extends('layout')

@section('titulo', 'Editar Carro')

@section('conteudo')
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Editar Nave</h2>

        <form action="{{ route('carros.update', $carro->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') <div class="mb-4">
                <label for="modelo" class="block text-gray-700 font-bold mb-2">Modelo:</label>
                <input type="text" name="modelo" value="{{ $carro->modelo }}" required class="w-full border border-gray-300 p-2 rounded">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="marca" class="block text-gray-700 font-bold mb-2">Marca:</label>
                    <input type="text" name="marca" value="{{ $carro->marca }}" required class="w-full border border-gray-300 p-2 rounded">
                </div>
                <div>
                    <label for="ano" class="block text-gray-700 font-bold mb-2">Ano:</label>
                    <input type="number" name="ano" value="{{ $carro->ano }}" required class="w-full border border-gray-300 p-2 rounded">
                </div>
            </div>

            <div class="mb-4">
                <label for="preco" class="block text-gray-700 font-bold mb-2">Preço (R$):</label>
                <input type="number" name="preco" value="{{ $carro->preco }}" required step="0.01" class="w-full border border-gray-300 p-2 rounded">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Foto Atual:</label>
                <img src="{{ asset('storage/' . $carro->foto) }}" alt="Foto atual" class="w-32 h-20 object-cover mb-2 rounded border">
                
                <label for="foto" class="block text-sm text-gray-600">Trocar foto (Opcional):</label>
                <input type="file" name="foto" accept="image/png, image/jpeg" class="w-full text-gray-500">
            </div>

            <div class="flex justify-end space-x-2">
                <a href="{{ route('carros.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Cancelar</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Atualizar Dados</button>
            </div>
        </form>
    </div>
@endsection