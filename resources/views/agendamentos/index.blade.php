@extends('layouts.app')

@section('titulo', 'Agenda')

@section('conteudo')
    <header class="cabecalho">
        <div>
            <div class="rotulo mono">atendimento · agenda</div>
            <h1>Agenda</h1>
            <p>Marque, conclua ou cancele atendimentos sem sair da página.</p>
        </div>
        <button class="btn btn-verde" data-novo @disabled($pets->isEmpty() || $servicos->isEmpty())><i class="bi bi-plus-lg me-1"></i> Novo agendamento</button>
    </header>

    <div class="cartao">
        <div class="cartao-cab">
            <div class="barra-filtros">
                <input type="date" id="filtroData" class="form-control" style="min-width:180px" value="{{ now()->toDateString() }}">
                <select id="filtroStatus" class="form-select" style="min-width:170px">
                    <option value="">Todos os status</option>
                    <option value="agendado">Agendado</option>
                    <option value="concluido">Concluído</option>
                    <option value="cancelado">Cancelado</option>
                </select>
                <button class="btn btn-contorno" id="verTodos">Todas as datas</button>
            </div>
            <span class="mono small text-secondary" id="totalRegistros"></span>
        </div>
        <div class="table-responsive">
            <table class="tabela" id="tabela">
                <thead><tr><th>Quando</th><th>Pet / tutor</th><th>Serviço</th><th>Valor</th><th>Status</th><th></th></tr></thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalAgendamento" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" novalidate>
                <div class="modal-header">
                    <h5 class="modal-title">Novo agendamento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Pet *</label>
                            <select name="pet_id" class="form-select">
                                <option value="">Selecione…</option>
                                @foreach ($pets as $p)<option value="{{ $p->id }}">{{ $p->nome }} ({{ $p->especie }}) — {{ $p->cliente->nome }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Serviço *</label>
                            <select name="servico_id" class="form-select">
                                <option value="">Selecione…</option>
                                @foreach ($servicos as $s)
                                    <option value="{{ $s->id }}" data-preco="{{ $s->preco }}">{{ $s->nome }} · {{ $s->duracao_min }} min · R$ {{ number_format($s->preco, 2, ',', '.') }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-7"><label class="form-label">Data e hora *</label><input name="data_hora" type="datetime-local" class="form-control"></div>
                        <div class="col-5"><label class="form-label">Valor (R$) *</label><input name="valor" type="number" step="0.01" min="0" class="form-control"></div>
                        <div class="col-12 campo-status d-none">
                            <label class="form-label">Status *</label>
                            <select name="status" class="form-select">
                                <option value="agendado">Agendado</option>
                                <option value="concluido">Concluído</option>
                                <option value="cancelado">Cancelado</option>
                            </select>
                        </div>
                        <div class="col-12"><label class="form-label">Observações</label><input name="observacoes" class="form-control" placeholder="Ex.: usar shampoo hipoalergênico"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-contorno" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-tinta"><i class="bi bi-check-lg me-1"></i> Salvar</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const rotuloStatus = { agendado: 'agendado', concluido: 'concluído', cancelado: 'cancelado' };

    const agenda = App.crud({
        url: '{{ route('agendamentos.index') }}',
        $tabela: $('#tabela'),
        $modal: $('#modalAgendamento'),
        colunas: 6,
        titulos: { novo: 'Novo agendamento', editar: 'Editar agendamento' },
        filtros: () => ({ data: $('#filtroData').val(), status: $('#filtroStatus').val() }),
        linha: a => {
            const [dia, hora] = a.data_hora.split(' ');
            const pendente = a.status === 'agendado';
            return `
            <tr>
                <td><div class="principal display fs-5">${hora}</div><div class="sub mono">${App.dataBR(dia)}</div></td>
                <td><div class="principal">${App.esc(a.pet.nome)}</div><div class="sub">${App.esc(a.pet.cliente.nome)} · ${App.esc(a.pet.cliente.telefone)}</div></td>
                <td>${App.esc(a.servico.nome)}<div class="sub">${a.servico.duracao_min} min${a.observacoes ? ' · ' + App.esc(a.observacoes) : ''}</div></td>
                <td class="mono fw-semibold">${App.moeda(a.valor)}</td>
                <td><span class="selo selo-${a.status}">${rotuloStatus[a.status]}</span></td>
                <td><div class="acoes">
                    ${pendente ? `<button class="btn-icone ok" title="Concluir" data-status="concluido" data-id="${a.id}"><i class="bi bi-check2"></i></button>
                    <button class="btn-icone perigo" title="Cancelar" data-status="cancelado" data-id="${a.id}"><i class="bi bi-x-lg"></i></button>` : ''}
                    <button class="btn-icone" title="Editar" data-editar="${a.id}"><i class="bi bi-pencil"></i></button>
                    <button class="btn-icone perigo" title="Excluir" data-excluir="${a.id}" data-nome="${App.esc(a.pet.nome)} às ${hora}"><i class="bi bi-trash3"></i></button>
                </div></td>
            </tr>`;
        },
        aoAbrir: ($f, item) => $f.find('.campo-status').toggleClass('d-none', !item),
        preencher: ($f, a) => {
            ['pet_id','servico_id','valor','status','observacoes'].forEach(k => $f.find(`[name=${k}]`).val(a[k]));
            $f.find('[name=data_hora]').val(a.data_hora.replace(' ', 'T'));
        }
    });

    // Ao escolher o serviço, sugere o preço da tabela.
    $('[name=servico_id]').on('change', function () {
        const preco = $(this).find(':selected').data('preco');
        if (preco !== undefined) $('[name=valor]').val(preco);
    });

    // Concluir / cancelar direto da lista (PATCH via AJAX).
    $('#tabela').on('click', '[data-status]', function () {
        $.ajax({
            url: `{{ url('agendamentos') }}/${$(this).data('id')}/status`,
            method: 'PATCH',
            data: { status: $(this).data('status') },
            dataType: 'json'
        })
            .done(res => { App.aviso(res.message); agenda.carregar(); })
            .fail(xhr => App.aviso(xhr.responseJSON?.message || 'Erro ao alterar status.', 'erro'));
    });

    $('#filtroData, #filtroStatus').on('change', agenda.carregar);
    $('#verTodos').on('click', () => { $('#filtroData').val(''); agenda.carregar(); });
</script>
@endpush
