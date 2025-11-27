<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carro; // Importante pro Model funcionar

class CarroController extends Controller
{
    /**
     * Lista todos os carros (Vitrine)
     */
    public function index()
    {
        $carros = Carro::all();
        return view('carros.index', compact('carros'));
    }

    /**
     * Mostra o formulário de cadastro
     */
    public function create()
    {
        // Retorna a view que criamos com o formulário
        return view('carros.create');
    }

    /**
     * Recebe os dados do formulário e salva no banco
     */
    public function store(Request $request)
    {
        // 1. Validação (Requisito: aceitar apenas PNG ou JPG) 
        $request->validate([
            'modelo' => 'required',
            'marca' => 'required',
            'ano' => 'required|integer',
            'preco' => 'required|numeric',
            'foto' => 'required|image|mimes:jpeg,png,jpg' 
        ]);

        // 2. Upload da Foto (Requisito: salvar em storage/app/public) 
        // O método store() do Laravel já faz o upload e retorna o caminho do arquivo
        $caminhoImagem = $request->file('foto')->store('carros', 'public');

        // 3. Criar no Banco de Dados (Requisito: CRUD - Create) 
        Carro::create([
            'modelo' => $request->modelo,
            'marca' => $request->marca,
            'ano' => $request->ano,
            'preco' => $request->preco,
            'foto' => $caminhoImagem,
        ]);

        // 4. Redirecionar com mensagem de sucesso
        return redirect()->route('carros.index')->with('sucesso', 'Nave cadastrada com sucesso!');
    }

    /**
     * (Ainda vamos fazer) Mostrar detalhes de um carro
     */
    public function show(string $id)
    {
        //
    }

    /**
     * (Ainda vamos fazer) Mostrar formulário de edição
     */
public function edit(string $id)
    {
        $carro = Carro::findOrFail($id); // Busca o carro ou dá erro 404 se não achar
        return view('carros.edit', compact('carro'));
    }

    /**
     * (Ainda vamos fazer) Atualizar os dados no banco
     */
public function update(Request $request, string $id)
    {
        $carro = Carro::findOrFail($id);

        // Validação (Foto é 'nullable' aqui, pq o cara pode não querer trocar a foto)
        $request->validate([
            'modelo' => 'required',
            'marca' => 'required',
            'ano' => 'required|integer',
            'preco' => 'required|numeric',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg' 
        ]);

        // Preenche os dados novos (menos a foto por enquanto)
        $carro->modelo = $request->modelo;
        $carro->marca = $request->marca;
        $carro->ano = $request->ano;
        $carro->preco = $request->preco;

        // Se o cara mandou uma foto nova, a gente troca
        if ($request->hasFile('foto')) {
            // (Opcional) Poderíamos deletar a foto antiga aqui pra limpar espaço
            $caminhoImagem = $request->file('foto')->store('carros', 'public');
            $carro->foto = $caminhoImagem;
        }

        $carro->save();

        return redirect()->route('carros.index')->with('sucesso', 'Nave atualizada com sucesso!');
    }

    /**
     * (Ainda vamos fazer) Deletar o carro
     */
public function destroy(string $id)
    {
        $carro = Carro::findOrFail($id);
        $carro->delete();

        return redirect()->route('carros.index')->with('sucesso', 'Vendeu a nave! (Excluído com sucesso)');
    }
}