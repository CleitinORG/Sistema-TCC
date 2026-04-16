@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="card bg-dark text-light border-danger shadow-lg">

        <div class="card-header bg-danger text-white">
            <h3 class="mb-0">Detalhes do TCC</h3>
        </div>

        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Título:</strong>
                    <p class="text-secondary">{{ $tcc->titulo }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Aluno:</strong>
                    <p class="text-secondary">{{ $tcc->aluno }}</p>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Orientador:</strong>
                    <p class="text-secondary">{{ $tcc->orientador }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Páginas:</strong>
                    <p class="text-secondary">{{ $tcc->paginas }}</p>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Data:</strong>
                    <p class="text-secondary">{{ $tcc->data }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Hora:</strong>
                    <p class="text-secondary">{{ $tcc->hora }}</p>
                </div>
            </div>

            <div class="mb-3">
                <strong>Resumo:</strong>
                <p class="text-secondary">{{ $tcc->resumo }}</p>
            </div>

            <div class="mb-3">
                <strong>Palavras-chave:</strong>
                <p class="text-secondary">{{ $tcc->palavras_chave }}</p>
            </div>

            <div class="mb-4">
                <strong>Banca:</strong>
                <p class="text-secondary">{{ $tcc->banca->nome }}</p>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('tcc.index') }}" class="btn btn-outline-light">Voltar</a>

                <a href="{{ route('tcc.pdf', $tcc->id) }}" class="btn btn-danger">
                    Ver PDF
                </a>
            </div>

        </div>
    </div>

</div>

@endsection