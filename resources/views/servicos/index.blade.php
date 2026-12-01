@extends('layouts.app')

@section('titulo', 'Serviços')

@section('conteudo')
    <header class="cabecalho">
        <div>
            <div class="rotulo mono">cadastro · tabela de preços</div>
            <h1>Serviços</h1>
            <p>Serviços oferecidos, com preço e duração usados na agenda.</p>
        </div>
        <button class="btn btn-verde" data-novo><i class="bi bi-plus-lg me-1"></i> Novo serviço</button>
    </header>

    <div class="cartao">
        <div class="cartao-cab">
            <h2>Tabela de serviços</h2>
            <span class="mono small text-secondary" id="totalRegistros"></span>
        </div>
        <div class="table-responsive">
            <table class="tabela" id="tabela">
                <thead><tr><th>Serviço</th><th>Preço</th><th>Duração</th><th>Usos</th><th>Situação</th><th></th></tr></thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalServico" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" novalidate>
                <div class="modal-header">
                    <h5 class="modal-title">Novo serviço</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label">Nome *</label><input name="nome" class="form-control"></div>
                        <div class="col-12"><label class="form-label">Descrição</label><input name="descricao" class="form-control"></div>
                        <div class="col-6"><label class="form-label">Preço (R$) *</label><input name="preco" type="number" step="0.01" min="0" class="form-control"></div>
                        <div class="col-6"><label class="form-label">Duração (min) *</label><input name="duracao_min" type="number" min="5" step="5" class="form-control"></div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="ativo" value="1" id="ativo" checked>
                                <label class="form-check-label" for="ativo">Disponível para agendamento</label>
                            </div>
                        </div>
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
    App.crud({
        url: '{{ route('servicos.index') }}',
        $tabela: $('#tabela'),
        $modal: $('#modalServico'),
        colunas: 6,
        titulos: { novo: 'Novo serviço', editar: 'Editar serviço' },
        linha: s => `
            <tr>
                <td><div class="principal">${App.esc(s.nome)}</div><div class="sub">${App.esc(s.descricao || '')}</div></td>
                <td class="mono fw-semibold">${App.moeda(s.preco)}</td>
                <td class="mono">${s.duracao_min} min</td>
                <td>${s.agendamentos_count}</td>
                <td>${s.ativo ? '<span class="selo selo-concluido">ativo</span>' : '<span class="selo selo-cancelado">inativo</span>'}</td>
                <td><div class="acoes">
                    <button class="btn-icone" title="Editar" data-editar="${s.id}"><i class="bi bi-pencil"></i></button>
                    <button class="btn-icone perigo" title="Excluir" data-excluir="${s.id}" data-nome="${App.esc(s.nome)}"><i class="bi bi-trash3"></i></button>
                </div></td>
            </tr>`,
        preencher: ($f, s) => {
            ['nome','descricao','preco','duracao_min'].forEach(k => $f.find(`[name=${k}]`).val(s[k]));
            $f.find('[name=ativo]').prop('checked', !!s.ativo);
        }
    });
</script>
@endpush
