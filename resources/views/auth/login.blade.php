<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Entrar · PetCare Agenda</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="login">
    <section class="login-arte">
        <div class="marca p-0">
            <span class="marca-simbolo"></span>
            <span class="marca-nome">petcare<small>agenda</small></span>
        </div>

        <h1>Cada pet,<br>na hora<br><em>certa.</em></h1>

        <div class="pegadas" aria-hidden="true">
            @for ($i = 0; $i < 8; $i++)<span></span>@endfor
        </div>

        <div class="rodape">BANHO · TOSA · CONSULTAS · VACINAS — controle de clientes e agenda</div>
    </section>

    <section class="login-form">
        <div class="login-caixa">
            <div class="mono text-uppercase small mb-2" style="letter-spacing:.16em;color:var(--verde-escuro)">acesso restrito</div>
            <h2>Entrar no sistema</h2>
            <p class="text-secondary mb-4">Use seu e-mail e senha de atendente.</p>

            @if (session('status'))
                <div class="aviso sucesso mb-3" style="animation:none"><i class="bi bi-check2-circle"></i><span>{{ session('status') }}</span></div>
            @endif

            <form id="formLogin" novalidate>
                <div class="mb-3">
                    <label class="form-label" for="email">E-mail</label>
                    <input type="email" class="form-control form-control-lg" id="email" name="email" autocomplete="username" autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Senha</label>
                    <input type="password" class="form-control form-control-lg" id="password" name="password" autocomplete="current-password">
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="lembrar" name="lembrar" value="1">
                    <label class="form-check-label" for="lembrar">Manter conectado</label>
                </div>
                <div id="erroLogin" class="aviso erro mb-3 d-none" style="animation:none"><i class="bi bi-exclamation-octagon"></i><span></span></div>
                <button type="submit" class="btn btn-tinta btn-lg w-100">Entrar <i class="bi bi-arrow-right ms-1"></i></button>
            </form>

            <div class="dica">usuário de teste: admin@petcare.com<br>senha: petcare123</div>
        </div>
    </section>
</div>

<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script>
    $('#formLogin').on('submit', function (e) {
        e.preventDefault();
        const $btn = $(this).find('button').prop('disabled', true).html('Entrando…');
        $('#erroLogin').addClass('d-none');

        $.ajax({
            url: '{{ route('login.store') }}',
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        })
            .done(res => window.location.href = res.redirect)
            .fail(xhr => {
                let msg = xhr.responseJSON?.message || 'Não foi possível entrar.';
                if (xhr.responseJSON?.errors) msg = Object.values(xhr.responseJSON.errors)[0][0];
                $('#erroLogin').removeClass('d-none').find('span').text(msg);
                $btn.prop('disabled', false).html('Entrar <i class="bi bi-arrow-right ms-1"></i>');
            });
    });
</script>
</body>
</html>
