<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarroController;
use App\Http\Controllers\LoginController;

// Rotas de Login (Qualquer um pode acessar)
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->name('login.destroy');

// Grupo de rotas PROTEGIDAS (Só acessa se tiver logado)
Route::middleware('auth')->group(function () {
    
    // Rota raiz agora vai direto pros carros
    Route::get('/', function () {
        return redirect()->route('carros.index');
    });

    // Todas as rotas do CRUD de carros
    Route::resource('carros', CarroController::class);
});

use Illuminate\Support\Facades\Cookie; // Não esquece de importar isso se der erro

// Rota para trocar o tema (Cookie)
Route::get('/alternar-tema', function () {
    // Verifica qual é o tema atual (o padrão é 'claro')
    $temaAtual = Cookie::get('tema', 'claro');
    
    // Inverte o tema
    $novoTema = ($temaAtual == 'escuro') ? 'claro' : 'escuro';
    
    // Cria o cookie que dura 60 minutos (ou o tempo que quiser)
    // E redireciona de volta pra onde o usuário estava
    return back()->withCookie(cookie('tema', $novoTema, 60));
})->name('alternar-tema');