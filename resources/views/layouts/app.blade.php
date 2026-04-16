<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DarkFlow TCC</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-black text-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow border-bottom border-danger border-3">
    <div class="container">
        <a class="navbar-brand fw-bold text-danger" href="{{ route('home') }}">DarkFlow TCC</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('tcc*') ? 'active fw-bold text-danger' : '' }}" href="{{ route('tcc.index') }}">TCCs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('banca*') ? 'active fw-bold text-danger' : '' }}" href="{{ route('banca.index') }}">Bancas</a>
                </li>

                @if(session()->has('usuario'))
                    @php
                        $usuarioLogado = \App\Models\Usuario::find(session('usuario'));
                    @endphp

                     <li class="nav-item ms-lg-3">
                <span class="nav-link me-2" style="cursor: default;">
                    Olá, <span class="text-danger fw-bold">{{ $usuarioLogado->nome ?? 'Usuário' }}</span>
                </span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-danger btn-sm fw-bold px-3" href="{{ route('logout') }}">Sair</a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
