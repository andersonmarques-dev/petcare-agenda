/* PetCare Agenda — funções compartilhadas (jQuery + AJAX/JSON) */

// Token CSRF só nas requisições para o próprio sistema (a API externa não deve recebê-lo).
$.ajaxPrefilter(function (options, original, jqXHR) {
    if (!options.crossDomain) {
        jqXHR.setRequestHeader('X-CSRF-TOKEN', $('meta[name="csrf-token"]').attr('content'));
        jqXHR.setRequestHeader('Accept', 'application/json');
    }
});

// Sessão expirada: volta para o login.
$(document).ajaxError(function (e, xhr) {
    if (xhr.status === 401 || xhr.status === 419) {
        window.location.href = '/login';
    }
});

const App = {
    aviso(mensagem, tipo = 'sucesso') {
        const icone = tipo === 'sucesso' ? 'bi-check2-circle' : 'bi-exclamation-octagon';
        const $a = $(`<div class="aviso ${tipo}"><i class="bi ${icone}"></i><span></span></div>`);
        $a.find('span').text(mensagem);
        $('#avisos').append($a);
        setTimeout(() => $a.fadeOut(250, () => $a.remove()), 3800);
    },

    esc(texto) {
        return $('<div>').text(texto ?? '').html();
    },

    moeda(valor) {
        return Number(valor || 0).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    },

    dataBR(iso) {
        if (!iso) return '—';
        const [d] = iso.split(/[ T]/);
        const [a, m, dia] = d.split('-');
        return `${dia}/${m}/${a}`;
    },

    limparErros($form) {
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.invalid-feedback').remove();
    },

    mostrarErros($form, xhr) {
        App.limparErros($form);
        if (xhr.status === 422 && xhr.responseJSON?.errors) {
            $.each(xhr.responseJSON.errors, function (campo, msgs) {
                const $campo = $form.find(`[name="${campo}"]`);
                $campo.addClass('is-invalid');
                $campo.last().after(`<div class="invalid-feedback">${App.esc(msgs[0])}</div>`);
            });
            $form.find('.is-invalid').first().trigger('focus');
            App.aviso('Confira os campos destacados.', 'erro');
        } else {
            App.aviso(xhr.responseJSON?.message || 'Erro inesperado. Tente novamente.', 'erro');
        }
    },

    /** Confirmação em modal (substitui o confirm() do navegador). */
    confirmar(mensagem) {
        return new Promise(resolve => {
            const $m = $('#modalConfirmar');
            $m.find('.texto').text(mensagem);
            const modal = bootstrap.Modal.getOrCreateInstance($m[0]);
            $m.find('.sim').off('click').on('click', () => { resolve(true); modal.hide(); });
            $m.off('hidden.bs.modal').on('hidden.bs.modal', () => resolve(false));
            modal.show();
        });
    },

    /**
     * CRUD genérico em AJAX.
     * opts: { url, $tabela, $modal, colunas, linha(item), preencher($form, item), titulos: {novo, editar}, filtros() }
     */
    crud(opts) {
        const $form = opts.$modal.find('form');
        const modal = bootstrap.Modal.getOrCreateInstance(opts.$modal[0]);
        let editandoId = null;

        function carregar() {
            const $tbody = opts.$tabela.find('tbody');
            $tbody.html(`<tr class="carregando-linha"><td colspan="${opts.colunas}">carregando…</td></tr>`);
            $.getJSON(opts.url, opts.filtros ? opts.filtros() : {})
                .done(function (itens) {
                    if (!itens.length) {
                        $tbody.html(`<tr><td colspan="${opts.colunas}"><div class="vazio"><i class="bi bi-inbox"></i>Nenhum registro encontrado.</div></td></tr>`);
                        return;
                    }
                    $tbody.html(itens.map(opts.linha).join(''));
                    $('#totalRegistros').text(itens.length + (itens.length === 1 ? ' registro' : ' registros'));
                })
                .fail(xhr => App.aviso(xhr.responseJSON?.message || 'Falha ao carregar a lista.', 'erro'));
        }

        function abrirNovo() {
            editandoId = null;
            $form[0].reset();
            App.limparErros($form);
            $form.find('.cep-status').text('').attr('class', 'cep-status');
            opts.$modal.find('.modal-title').text(opts.titulos.novo);
            if (opts.aoAbrir) opts.aoAbrir($form, null);
            modal.show();
        }

        function abrirEdicao(id) {
            $.getJSON(`${opts.url}/${id}`).done(function (item) {
                editandoId = id;
                $form[0].reset();
                App.limparErros($form);
                opts.$modal.find('.modal-title').text(opts.titulos.editar);
                opts.preencher($form, item);
                if (opts.aoAbrir) opts.aoAbrir($form, item);
                modal.show();
            });
        }

        $form.on('submit', function (e) {
            e.preventDefault();
            const $btn = $form.find('[type=submit]').prop('disabled', true);
            $.ajax({
                url: editandoId ? `${opts.url}/${editandoId}` : opts.url,
                method: editandoId ? 'PUT' : 'POST',
                data: $form.serialize(),
                dataType: 'json'
            })
                .done(res => { modal.hide(); App.aviso(res.message); carregar(); })
                .fail(xhr => App.mostrarErros($form, xhr))
                .always(() => $btn.prop('disabled', false));
        });

        opts.$tabela.on('click', '[data-editar]', function () { abrirEdicao($(this).data('editar')); });

        opts.$tabela.on('click', '[data-excluir]', async function () {
            const id = $(this).data('excluir');
            const nome = $(this).data('nome');
            if (!(await App.confirmar(`Excluir "${nome}"? Essa ação não pode ser desfeita.`))) return;
            $.ajax({ url: `${opts.url}/${id}`, method: 'DELETE', dataType: 'json' })
                .done(res => { App.aviso(res.message); carregar(); })
                .fail(xhr => App.aviso(xhr.responseJSON?.message || 'Não foi possível excluir.', 'erro'));
        });

        $('[data-novo]').on('click', abrirNovo);
        carregar();

        return { carregar };
    }
};

// Ao corrigir um campo, remove o destaque de erro dele.
$(document).on('input change', '.is-invalid', function () {
    $(this).removeClass('is-invalid').nextAll('.invalid-feedback').first().remove();
});

/* ---------- Máscaras simples ---------- */
const mascaras = {
    cpf: v => v.replace(/\D/g, '').slice(0, 11)
        .replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d{1,2})$/, '$1-$2'),
    cep: v => v.replace(/\D/g, '').slice(0, 8).replace(/(\d{5})(\d)/, '$1-$2'),
    telefone: v => {
        const d = v.replace(/\D/g, '').slice(0, 11);
        if (d.length <= 10) return d.replace(/(\d{2})(\d)/, '($1) $2').replace(/(\d{4})(\d)/, '$1-$2');
        return d.replace(/(\d{2})(\d)/, '($1) $2').replace(/(\d{5})(\d)/, '$1-$2');
    }
};
$(document).on('input', '[data-mascara]', function () {
    this.value = mascaras[$(this).data('mascara')](this.value);
});

/* ---------- Integração ViaCEP (API externa) ---------- */
$(document).on('input', 'input[name="cep"]', function () {
    const cep = this.value.replace(/\D/g, '');
    const $form = $(this).closest('form');
    const $status = $form.find('.cep-status');

    if (cep.length !== 8) {
        $status.text('').attr('class', 'cep-status');
        return;
    }

    $status.text('consultando ViaCEP…').attr('class', 'cep-status carregando');

    $.ajax({
        url: `https://viacep.com.br/ws/${cep}/json/`,
        dataType: 'json',
        timeout: 8000
    })
        .done(function (end) {
            if (end.erro) {
                $status.text('CEP não encontrado. Preencha o endereço manualmente.').attr('class', 'cep-status erro');
                return;
            }
            $form.find('[name=logradouro]').val(end.logradouro);
            $form.find('[name=bairro]').val(end.bairro);
            $form.find('[name=cidade]').val(end.localidade);
            $form.find('[name=uf]').val(end.uf);
            if (end.complemento && !$form.find('[name=complemento]').val()) {
                $form.find('[name=complemento]').val(end.complemento);
            }
            $form.find('[name=logradouro],[name=bairro],[name=cidade],[name=uf],[name=complemento]').trigger('change');
            $status.text(`✓ endereço preenchido pelo ViaCEP (${end.localidade}/${end.uf})`).attr('class', 'cep-status ok');
            $form.find('[name=numero]').trigger('focus');
        })
        .fail(() => $status.text('Não foi possível consultar o ViaCEP agora.').attr('class', 'cep-status erro'));
});
