@extends('layouts.auth')

@section('content')

<div class="container mt-5 d-flex justify-content-center">
    <div class="card bg-dark text-light border-danger p-4 shadow-lg" style="width: 400px;">

    <div class="text-center mb-4">
    <img src="{{ asset('imagens/darkflowTcc.png') }}" alt="DarkFlow Logo" style="width: 300px;">
</div>

        <h3 class="text-center mb-4">Criar Conta</h3>

        <form method="POST" action="/register">
            @csrf

            <input type="text" name="nome" placeholder="Nome" class="form-control bg-secondary text-light border-danger mb-3">

            <input type="email" name="email" placeholder="Email" class="form-control bg-secondary text-light border-danger mb-3">

            <input type="password" name="senha" placeholder="Senha" class="form-control bg-secondary text-light border-danger mb-3">

            <button class="btn btn-danger w-100">Cadastrar</button>

             <div class="text-center mt-3">
            <a href="/login" class="text-danger">Voltar</a>
        </div>
        </form>

    </div>
</div>

@endsection