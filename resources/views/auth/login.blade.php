@extends('layouts.auth')

@section('content')

<div class="container mt-5 d-flex justify-content-center">
    <div class="card bg-dark text-light border-danger p-4 shadow-lg" style="width: 400px;">
<div class="text-center mb-4">
    <img src="{{ asset('imagens/darkflowTcc.png') }}" alt="DarkFlow Logo" style="width: 300px;">
</div>
        <h3 class="text-center mb-4">Login</h3>

        @if(session('erro'))
            <div class="alert alert-danger">{{ session('erro') }}</div>
        @endif

        <form method="POST" action="/login">
            @csrf

            <div class="mb-3">
                <input type="email" name="email" placeholder="Email" class="form-control bg-secondary text-light border-danger">
            </div>

            <div class="mb-3">
                <input type="password" name="senha" placeholder="Senha" class="form-control bg-secondary text-light border-danger">
            </div>

            <button class="btn btn-danger w-100">Entrar</button>
        </form>

        <div class="text-center mt-3">
            <a href="/register" class="text-danger">Criar conta</a>
        </div>

    </div>
</div>

@endsection