@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Lista de Bancas</h2>
        <a href="{{ route('banca.create') }}" class="btn btn-danger">Nova Banca</a>
    </div>

    <div class="card text-light border-danger shadow-lg p-4" style="background-color: #212529;">
        <div class="card-body">

            <table class="table table-dark table-hover align-middle">
                <thead class="table-danger text-dark">
                    <tr>
                        <th>Nome</th>
                        <th>Titulação</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($bancas as $banca)
                    <tr>
                        <td>{{ $banca->nome }}</td>
                        <td>{{ $banca->titulacao }}</td>

                        <td class="text-end">
                            <a href="{{ route('banca.edit', $banca->id) }}" class="btn btn-sm btn-warning">
                                Editar
                            </a>

                            <form method="POST" action="{{ route('banca.destroy', $banca->id) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja excluir?')">
                                    Excluir
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection