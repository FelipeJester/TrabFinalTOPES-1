@extends('layout')

@section('titulo', 'Cadastrar Carro')

@section('conteudo')
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Cadastrar Nova Nave</h2>

        <form action="{{ route('carros.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label for="modelo" class="block text-gray-700 font-bold mb-2">Modelo do Carro:</label>
                <input type="text" name="modelo" id="modelo" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-blue-500" placeholder="Ex: Civic Type R">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="marca" class="block text-gray-700 font-bold mb-2">Marca:</label>
                    <input type="text" name="marca" id="marca" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-blue-500" placeholder="Ex: Honda">
                </div>
                <div>
                    <label for="ano" class="block text-gray-700 font-bold mb-2">Ano:</label>
                    <input type="number" name="ano" id="ano" required min="1900" max="2026" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-blue-500" placeholder="Ex: 2023">
                </div>
            </div>

            <div class="mb-4">
                <label for="preco" class="block text-gray-700 font-bold mb-2">Preço (R$):</label>
                <input type="number" name="preco" id="preco" required step="0.01" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-blue-500" placeholder="Ex: 150000.00">
            </div>

            <div class="mb-6">
                <label for="foto" class="block text-gray-700 font-bold mb-2">Foto da Nave (JPG ou PNG):</label>
                <input type="file" name="foto" id="foto" required accept="image/png, image/jpeg" class="w-full text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <p class="text-sm text-gray-400 mt-1">Requisito: Apenas arquivos PNG ou JPG.</p>
            </div>

            <div class="flex justify-end space-x-2">
                <a href="{{ route('carros.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Cancelar</a>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Salvar Carro</button>
            </div>
        </form>
    </div>
@endsection