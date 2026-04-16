@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Lista de TCCs</h2>
        <a href="{{ route('tcc.create') }}" class="btn btn-danger">Novo TCC</a>
    </div>

    <div class="card bg-dark text-light border-danger shadow-lg">
        <div class="card-body">

            <table class="table table-dark table-hover align-middle">
                <thead class="table-danger text-dark">
                    <tr>
                        <th>Título</th>
                        <th>Aluno</th>
                        <th>Banca</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($tccs as $tcc)
                    <tr>
                        <td>{{ $tcc->titulo }}</td>
                        <td>{{ $tcc->aluno }}</td>
                        <td>{{ $tcc->banca->nome }}</td>

                        <td class="text-end">
                            <a href="{{ route('tcc.pdf', $tcc->id) }}" class="btn btn-sm btn-outline-light">
                                PDF
                            </a>

                            <a href="{{ route('tcc.edit', $tcc->id) }}" class="btn btn-sm btn-warning">
                                Editar
                            </a>

                            <form method="POST" action="{{ route('tcc.destroy', $tcc->id) }}" class="d-inline">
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