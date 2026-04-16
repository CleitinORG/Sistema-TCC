@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="card text-light border-danger shadow-lg p-4" style="background-color: #212529;">

        <div class="card-header bg-danger text-white">
            <h3 class="mb-0">Cadastrar Banca</h3>
        </div>

        <div class="card-body">

            <form method="POST" action="{{ route('banca.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nome</label>
                    <input type="text" name="nome" class="form-control bg-secondary text-light border-danger">
                </div>

                <div class="mb-4">
                    <label class="form-label">Titulação</label>
                    <input type="text" name="titulacao" class="form-control bg-secondary text-light border-danger">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="/banca" class="btn btn-outline-light">Voltar</a>
                    <button type="submit" class="btn btn-danger px-4">Salvar</button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection