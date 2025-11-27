<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Mostra a tela de login
    public function index() {
        return view('login.index');
    }

    // Tenta fazer o login (cria a sessão)
    public function store(Request $request) {
        // Valida os dados
        $credenciais = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Tenta logar (O Laravel faz a mágica da sessão aqui)
        if (Auth::attempt($credenciais)) {
            $request->session()->regenerate(); // Segurança da sessão
            return redirect()->intended('/carros'); // Manda pra vitrine
        }

        // Se errou a senha
        return back()->withErrors([
            'email' => 'Email ou senha inválidos.',
        ]);
    }

    // Faz logout (destrói a sessão)
    public function destroy(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}