@extends('layouts.app')

@section('content')

<div class="container mt-5">
    <div class="card bg-dark text-light shadow-lg border-danger">
        
        <div class="card-header bg-danger text-white">
            <h3 class="mb-0">Editar TCC</h3>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('tcc.update', $tcc->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Título</label>
                    <input type="text" name="titulo" value="{{ $tcc->titulo }}" class="form-control bg-secondary text-light border-danger">
                </div>

                <div class="mb-3">
                    <label class="form-label">Aluno</label>
                    <input type="text" name="aluno" value="{{ $tcc->aluno }}" class="form-control bg-secondary text-light border-danger">
                </div>

                <div class="mb-3">
                    <label class="form-label">Orientador</label>
                    <input type="text" name="orientador" value="{{ $tcc->orientador }}" class="form-control bg-secondary text-light border-danger">
                </div>

                <div class="mb-3">
                    <label class="form-label">Número de páginas</label>
                    <input type="number" name="paginas" value="{{ $tcc->paginas }}" class="form-control bg-secondary text-light border-danger">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Data</label>
                        <input type="date" name="data" value="{{ $tcc->data }}" class="form-control bg-secondary text-light border-danger">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Hora</label>
                        <input type="time" name="hora" value="{{ $tcc->hora }}" class="form-control bg-secondary text-light border-danger">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Resumo</label>
                    <textarea name="resumo" class="form-control bg-secondary text-light border-danger" rows="3">{{ $tcc->resumo }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Palavras-chave</label>
                    <input type="text" name="palavras_chave" value="{{ $tcc->palavras_chave }}" class="form-control bg-secondary text-light border-danger">
                </div>

                <div class="mb-3">
                    <label class="form-label">Arquivo</label>
                    <input type="file" name="arquivo" class="form-control bg-secondary text-light border-danger">
                </div>

                <div class="mb-4">
                    <label class="form-label">Banca</label>
                    <select name="banca_id" class="form-select bg-secondary text-light border-danger">
                        @foreach($bancas as $banca)
                            <option value="{{ $banca->id }}" {{ $banca->id == $tcc->banca_id ? 'selected' : '' }}>
                                {{ $banca->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="/tcc" class="btn btn-outline-light">Voltar</a>
                    <button type="submit" class="btn btn-danger px-4">Atualizar</button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection