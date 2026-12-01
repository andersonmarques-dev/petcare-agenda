@extends('layouts.app')

@section('titulo', 'Painel')

@section('conteudo')
    <header class="cabecalho">
        <div>
            <div class="rotulo mono">{{ now()->translatedFormat('l, d \d\e F \d\e Y') }}</div>
            <h1>Olá, {{ strtok(auth()->user()->name, ' ') }}.</h1>
            <p>Resumo do dia e atalhos para o atendimento.</p>
        </div>
        <a href="{{ route('agendamentos.index') }}" class="btn btn-verde"><i class="bi bi-plus-lg me-1"></i> Novo agendamento</a>
    </header>

    <section class="indicadores">
        <div class="indicador"><i class="bi bi-people"></i><div class="rotulo mono">clientes</div><div class="valor" id="indClientes">—</div></div>
        <div class="indicador"><i class="bi bi-heart"></i><div class="rotulo mono">pets</div><div class="valor" id="indPets">—</div></div>
        <div class="indicador"><i class="bi bi-calendar-check"></i><div class="rotulo mono">atendimentos hoje</div><div class="valor" id="indHoje">—</div></div>
        <div class="indicador"><i class="bi bi-cash-stack"></i><div class="rotulo mono">faturado no mês</div><div class="valor" id="indFaturamento" style="font-size:2rem">—</div></div>
    </section>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="cartao">
                <div class="cartao-cab">
                    <h2>Agenda de hoje</h2>
                    <a href="{{ route('agendamentos.index') }}" class="link-seta">ver agenda completa →</a>
                </div>
                <ul class="linha-tempo" id="agendaHoje">
                    <li><span class="mono text-secondary">carregando…</span></li>
                </ul>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="atalhos">
                <a class="atalho" href="{{ route('clientes.index') }}"><i class="bi bi-person-plus"></i> Cadastrar cliente</a>
                <a class="atalho" href="{{ route('pets.index') }}"><i class="bi bi-heart"></i> Cadastrar pet</a>
                <a class="atalho" href="{{ route('servicos.index') }}"><i class="bi bi-scissors"></i> Tabela de serviços</a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $.getJSON('{{ route('dashboard.resumo') }}').done(function (r) {
        $('#indClientes').text(r.clientes);
        $('#indPets').text(r.pets);
        $('#indHoje').text(r.hoje);
        $('#indFaturamento').text(App.moeda(r.faturamento_mes));

        if (!r.agenda.length) {
            $('#agendaHoje').html('<li><div class="vazio w-100" style="grid-column:1/-1"><i class="bi bi-cup-hot"></i>Nenhum atendimento marcado para hoje.</div></li>');
            return;
        }
        $('#agendaHoje').html(r.agenda.map(a => `
            <li class="${a.status}">
                <span class="hora">${a.hora}</span>
                <div>
                    <div class="pet">${App.esc(a.pet)} <span class="selo selo-neutro ms-1">${App.esc(a.especie)}</span></div>
                    <div class="det">${App.esc(a.servico)} · tutor: ${App.esc(a.tutor)}</div>
                </div>
                <span class="selo selo-${a.status}">${{agendado:'agendado',concluido:'concluído',cancelado:'cancelado'}[a.status]}</span>
            </li>`).join(''));
    });
</script>
@endpush
