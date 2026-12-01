@extends('layouts.app')

@section('titulo', 'Clientes')

@section('conteudo')
    <header class="cabecalho">
        <div>
            <div class="rotulo mono">cadastro · tutores</div>
            <h1>Clientes</h1>
            <p>Tutores responsáveis pelos pets. O endereço é preenchido pelo CEP.</p>
        </div>
        <button class="btn btn-verde" data-novo><i class="bi bi-plus-lg me-1"></i> Novo cliente</button>
    </header>

    <div class="cartao">
        <div class="cartao-cab">
            <div class="barra-filtros">
                <div class="busca"><i class="bi bi-search"></i><input type="search" class="form-control" id="busca" placeholder="Buscar por nome, CPF ou cidade"></div>
            </div>
            <span class="mono small text-secondary" id="totalRegistros"></span>
        </div>
        <div class="table-responsive">
            <table class="tabela" id="tabela">
                <thead><tr><th>Cliente</th><th>CPF</th><th>Telefone</th><th>Endereço</th><th>Pets</th><th></th></tr></thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalCliente" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form class="modal-content" novalidate>
                <div class="modal-header">
                    <h5 class="modal-title">Novo cliente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="secao-form">01 · dados pessoais</div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-8"><label class="form-label">Nome completo *</label><input name="nome" class="form-control"></div>
                        <div class="col-md-4"><label class="form-label">CPF *</label><input name="cpf" class="form-control" data-mascara="cpf" placeholder="000.000.000-00"></div>
                        <div class="col-md-5"><label class="form-label">Telefone *</label><input name="telefone" class="form-control" data-mascara="telefone" placeholder="(38) 99999-9999"></div>
                        <div class="col-md-7"><label class="form-label">E-mail</label><input name="email" type="email" class="form-control"></div>
                    </div>

                    <div class="secao-form">02 · endereço <span class="text-secondary">(via ViaCEP)</span></div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">CEP *</label>
                            <input name="cep" class="form-control" data-mascara="cep" placeholder="00000-000">
                            <div class="cep-status"></div>
                        </div>
                        <div class="col-md-8"><label class="form-label">Logradouro *</label><input name="logradouro" class="form-control"></div>
                        <div class="col-md-3"><label class="form-label">Número *</label><input name="numero" class="form-control"></div>
                        <div class="col-md-4"><label class="form-label">Complemento</label><input name="complemento" class="form-control"></div>
                        <div class="col-md-5"><label class="form-label">Bairro *</label><input name="bairro" class="form-control"></div>
                        <div class="col-md-9"><label class="form-label">Cidade *</label><input name="cidade" class="form-control"></div>
                        <div class="col-md-3"><label class="form-label">UF *</label><input name="uf" class="form-control text-uppercase" maxlength="2"></div>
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
    const clientes = App.crud({
        url: '{{ route('clientes.index') }}',
        $tabela: $('#tabela'),
        $modal: $('#modalCliente'),
        colunas: 6,
        titulos: { novo: 'Novo cliente', editar: 'Editar cliente' },
        filtros: () => ({ busca: $('#busca').val() }),
        linha: c => `
            <tr>
                <td><div class="principal">${App.esc(c.nome)}</div><div class="sub">${App.esc(c.email || 'sem e-mail')}</div></td>
                <td class="mono">${c.cpf}</td>
                <td class="nowrap">${App.esc(c.telefone)}</td>
                <td class="sub">${App.esc(c.endereco_completo)}</td>
                <td><span class="selo selo-neutro">${c.pets_count}</span></td>
                <td><div class="acoes">
                    <button class="btn-icone" title="Editar" data-editar="${c.id}"><i class="bi bi-pencil"></i></button>
                    <button class="btn-icone perigo" title="Excluir" data-excluir="${c.id}" data-nome="${App.esc(c.nome)}"><i class="bi bi-trash3"></i></button>
                </div></td>
            </tr>`,
        preencher: ($f, c) => {
            ['nome','cpf','telefone','email','cep','logradouro','numero','complemento','bairro','cidade','uf']
                .forEach(k => $f.find(`[name=${k}]`).val(c[k]));
            $f.find('.cep-status').text('').attr('class', 'cep-status');
        }
    });

    let espera;
    $('#busca').on('input', () => { clearTimeout(espera); espera = setTimeout(clientes.carregar, 300); });
</script>
@endpush
