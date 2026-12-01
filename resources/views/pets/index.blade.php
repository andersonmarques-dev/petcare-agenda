@extends('layouts.app')

@section('titulo', 'Pets')

@section('conteudo')
    <header class="cabecalho">
        <div>
            <div class="rotulo mono">cadastro · pacientes</div>
            <h1>Pets</h1>
            <p>Animais atendidos, vinculados ao tutor responsável.</p>
        </div>
        <button class="btn btn-verde" data-novo @disabled($clientes->isEmpty())><i class="bi bi-plus-lg me-1"></i> Novo pet</button>
    </header>

    @if ($clientes->isEmpty())
        <div class="aviso erro mb-4" style="animation:none"><i class="bi bi-info-circle"></i><span>Cadastre um cliente antes de cadastrar pets.</span></div>
    @endif

    <div class="cartao">
        <div class="cartao-cab">
            <div class="barra-filtros">
                <div class="busca"><i class="bi bi-search"></i><input type="search" class="form-control" id="busca" placeholder="Nome, raça ou tutor"></div>
                <select id="filtroEspecie" class="form-select" style="min-width:170px">
                    <option value="">Todas as espécies</option>
                    @foreach (['Cachorro', 'Gato', 'Ave', 'Roedor', 'Outro'] as $e)<option>{{ $e }}</option>@endforeach
                </select>
            </div>
            <span class="mono small text-secondary" id="totalRegistros"></span>
        </div>
        <div class="table-responsive">
            <table class="tabela" id="tabela">
                <thead><tr><th>Pet</th><th>Espécie</th><th>Porte</th><th>Nascimento</th><th>Peso</th><th>Tutor</th><th></th></tr></thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalPet" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form class="modal-content" novalidate>
                <div class="modal-header">
                    <h5 class="modal-title">Novo pet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Nome *</label><input name="nome" class="form-control"></div>
                        <div class="col-md-6">
                            <label class="form-label">Tutor *</label>
                            <select name="cliente_id" class="form-select">
                                <option value="">Selecione…</option>
                                @foreach ($clientes as $c)<option value="{{ $c->id }}">{{ $c->nome }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Espécie *</label>
                            <select name="especie" class="form-select">
                                <option value="">Selecione…</option>
                                @foreach (['Cachorro', 'Gato', 'Ave', 'Roedor', 'Outro'] as $e)<option>{{ $e }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-4"><label class="form-label">Raça</label><input name="raca" class="form-control" placeholder="SRD se não souber"></div>
                        <div class="col-md-4">
                            <label class="form-label">Sexo *</label>
                            <select name="sexo" class="form-select"><option value="">Selecione…</option><option value="M">Macho</option><option value="F">Fêmea</option></select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Porte *</label>
                            <select name="porte" class="form-select"><option value="">Selecione…</option><option>Pequeno</option><option>Médio</option><option>Grande</option></select>
                        </div>
                        <div class="col-md-4"><label class="form-label">Nascimento</label><input name="nascimento" type="date" class="form-control" max="{{ now()->toDateString() }}"></div>
                        <div class="col-md-4"><label class="form-label">Peso (kg)</label><input name="peso" type="number" step="0.01" min="0" class="form-control"></div>
                        <div class="col-12"><label class="form-label">Observações</label><textarea name="observacoes" rows="2" class="form-control" placeholder="Alergias, comportamento, cuidados especiais…"></textarea></div>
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
    const icones = { Cachorro: '🐕', Gato: '🐈', Ave: '🐦', Roedor: '🐹', Outro: '🐾' };

    function idade(nasc) {
        if (!nasc) return '';
        const anos = Math.floor((Date.now() - new Date(nasc)) / 31557600000);
        return anos < 1 ? 'menos de 1 ano' : `${anos} ano${anos > 1 ? 's' : ''}`;
    }

    const pets = App.crud({
        url: '{{ route('pets.index') }}',
        $tabela: $('#tabela'),
        $modal: $('#modalPet'),
        colunas: 7,
        titulos: { novo: 'Novo pet', editar: 'Editar pet' },
        filtros: () => ({ busca: $('#busca').val(), especie: $('#filtroEspecie').val() }),
        linha: p => `
            <tr>
                <td><div class="principal">${icones[p.especie] || ''} ${App.esc(p.nome)}</div><div class="sub">${App.esc(p.raca || 'raça não informada')} · ${p.sexo === 'M' ? 'macho' : 'fêmea'}</div></td>
                <td><span class="selo selo-neutro">${p.especie}</span></td>
                <td>${p.porte}</td>
                <td>${App.dataBR(p.nascimento)}<div class="sub">${idade(p.nascimento)}</div></td>
                <td class="mono">${p.peso ? Number(p.peso).toLocaleString('pt-BR') + ' kg' : '—'}</td>
                <td><div>${App.esc(p.cliente.nome)}</div><div class="sub">${App.esc(p.cliente.telefone)}</div></td>
                <td><div class="acoes">
                    <button class="btn-icone" title="Editar" data-editar="${p.id}"><i class="bi bi-pencil"></i></button>
                    <button class="btn-icone perigo" title="Excluir" data-excluir="${p.id}" data-nome="${App.esc(p.nome)}"><i class="bi bi-trash3"></i></button>
                </div></td>
            </tr>`,
        preencher: ($f, p) => {
            ['nome','cliente_id','especie','raca','sexo','porte','nascimento','peso','observacoes']
                .forEach(k => $f.find(`[name=${k}]`).val(p[k]));
        }
    });

    let espera;
    $('#busca').on('input', () => { clearTimeout(espera); espera = setTimeout(pets.carregar, 300); });
    $('#filtroEspecie').on('change', pets.carregar);
</script>
@endpush
