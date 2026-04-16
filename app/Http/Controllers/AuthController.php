<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin() {
        if (session()->has('usuario')) return redirect()->route('home');
        return view('auth.login');
    }

    public function login(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'senha' => 'required'
        ]);

        $user = Usuario::where('email', $request->email)->first();

        if ($user && Hash::check($request->senha, $user->senha)) {
            session(['usuario' => $user->id]); 
            $request->session()->regenerate();
            session()->save(); 

            return redirect()->route('home');
        }

        return back()->with('erro', 'Dados inválidos.');
    }

    public function showRegister() { return view('auth.register'); }

    public function register(Request $request) {
        $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:usuarios,email',
            'senha' => 'required|min:4|confirmed',
        ]);

        Usuario::create([
            'nome' => $request->nome,
            'email' => $request->email,
            'senha' => Hash::make($request->senha),
        ]);

        return redirect()->route('login')->with('success', 'Cadastrado!');
    }

    public function logout() {
        session()->forget('usuario');
        session()->invalidate();
        return redirect()->route('login');
    }
}
