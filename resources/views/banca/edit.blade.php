@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="card bg-dark text-light border-danger shadow-lg">

        <div class="card-header bg-danger text-white">
            <h3 class="mb-0">Editar Banca</h3>
        </div>

        <div class="card-body">

            <form method="POST" action="{{ route('banca.update', $banca->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nome</label>
                    <input type="text" name="nome" value="{{ $banca->nome }}" class="form-control bg-secondary text-light border-danger">
                </div>

                <div class="mb-4">
                    <label class="form-label">Titulação</label>
                    <input type="text" name="titulacao" value="{{ $banca->titulacao }}" class="form-control bg-secondary text-light border-danger">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="/banca" class="btn btn-outline-light">Voltar</a>
                    <button type="submit" class="btn btn-danger px-4">Atualizar</button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection