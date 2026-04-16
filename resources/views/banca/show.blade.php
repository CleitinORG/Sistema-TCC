@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="card bg-dark text-light border-danger shadow-lg">

<div class="card text-light border-danger shadow-lg p-4" style="background-color: #212529;">
            <h3 class="mb-0"> Detalhes da Banca</h3>
        </div>

        <div class="card-body">

            <div class="mb-3">
                <strong>Nome:</strong>
                <p class="text-secondary">{{ $banca->nome }}</p>
            </div>

            <div class="mb-4">
                <strong>Titulação:</strong>
                <p class="text-secondary">{{ $banca->titulacao }}</p>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('banca.index') }}" class="btn btn-outline-light">
                     Voltar
                </a>

                <a href="{{ route('banca.edit', $banca->id) }}" class="btn btn-danger">
                     Editar
                </a>
            </div>

        </div>
    </div>

</div>

@endsection