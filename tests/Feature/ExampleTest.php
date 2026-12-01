<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_visitante_e_redirecionado_para_o_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_tela_de_login_carrega(): void
    {
        $this->get('/login')->assertOk()->assertSee('Entrar no sistema');
    }
}
