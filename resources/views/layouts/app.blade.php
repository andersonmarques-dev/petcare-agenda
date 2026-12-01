<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo') · PetCare Agenda</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="app">
    <aside class="lateral">
        <a href="{{ route('dashboard') }}" class="marca">
            <span class="marca-simbolo"></span>
            <span class="marca-nome">petcare<small>agenda</small></span>
        </a>

        @php
            $itens = [
                ['dashboard', 'Painel', 'bi-grid-1x2'],
                ['agendamentos.index', 'Agenda', 'bi-calendar2-week'],
                ['clientes.index', 'Clientes', 'bi-people'],
                ['pets.index', 'Pets', 'bi-heart'],
                ['servicos.index', 'Serviços', 'bi-scissors'],
            ];
        @endphp
        <ul class="menu">
            @foreach ($itens as $i => [$rota, $rotulo, $icone])
                <li>
                    <a href="{{ route($rota) }}" @class(['ativo' => request()->routeIs(str_replace('.index', '*', $rota))])>
                        <span class="num">0{{ $i + 1 }}</span>
                        <span><i class="bi {{ $icone }} me-2"></i>{{ $rotulo }}</span>
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="usuario">
            <div class="rotulo mono">conectado como</div>
            <div class="nome">{{ auth()->user()->name }}</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-sair"><i class="bi bi-box-arrow-left me-1"></i> sair</button>
            </form>
        </div>
    </aside>

    <main class="conteudo">
        @yield('conteudo')
    </main>
</div>

<div class="avisos" id="avisos"></div>

<div class="modal fade" id="modalConfirmar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: var(--alerta)">
                <h5 class="modal-title">Confirmar exclusão</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body"><p class="texto mb-0 fw-semibold"></p></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-contorno" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-tinta sim" style="background: var(--alerta)">Excluir</button>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
