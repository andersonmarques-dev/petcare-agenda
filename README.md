# PetCare Agenda

Sistema web para pet shop: cadastro de clientes (tutores), pets e serviços, e uma agenda de atendimentos (banho, tosa, consultas, vacinas).

Trabalho prático final da disciplina **Programação II**, do curso de Engenharia de Sistemas da Unimontes.
Autor: **Anderson Marques**.

## Funcionalidades

- Login e logout. O login é feito por AJAX e bloqueia o acesso após 5 tentativas erradas.
- CRUD de **clientes**, com busca. O CEP é consultado na API **ViaCEP**, que preenche o endereço.
- CRUD de **pets**, vinculados ao tutor, com filtro por espécie.
- CRUD de **serviços**, com preço, duração e opção de ativar ou desativar.
- **Agenda**: CRUD de agendamentos com filtro por data e status. Permite concluir ou cancelar um atendimento direto da lista e impede que o mesmo pet tenha dois horários sobrepostos.
- **Painel** com indicadores (clientes, pets, atendimentos do dia e faturamento do mês) e a agenda de hoje.
- Todas as telas usam jQuery + AJAX e trocam dados em JSON com os controllers, sem recarregar a página.

## Tecnologias

| Camada | Tecnologia |
|---|---|
| Back-end | PHP 8.2+, Laravel 12 (MVC, Eloquent ORM) |
| Banco de dados | MariaDB 10.6+ ou MySQL 8 |
| Interface | Blade, Bootstrap 5, Bootstrap Icons, jQuery 3.7 (AJAX/JSON) |
| Integração externa | API pública ViaCEP (`viacep.com.br`) |

As bibliotecas de front-end já estão em `public/vendor`, então não é preciso Node/NPM.

## Como executar

Pré-requisitos: PHP 8.2+ (extensões `pdo_mysql`, `mbstring`, `openssl`), Composer e MariaDB/MySQL.

```bash
git clone https://github.com/andersonmarques-dev/petcare-agenda.git
cd petcare-agenda
composer install
cp .env.example .env
php artisan key:generate
```

Crie o banco no MariaDB:

```sql
CREATE DATABASE petcare CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Ajuste `DB_USERNAME` e `DB_PASSWORD` no `.env` e depois crie as tabelas com os dados de exemplo:

```bash
php artisan migrate --seed
php artisan serve
```

Acesse `http://localhost:8000`.

| Usuário | Senha |
|---|---|
| admin@petcare.com | petcare123 |

> O arquivo `database/petcare.sql` tem o mesmo banco exportado (estrutura + dados de exemplo), caso prefira importar direto pelo phpMyAdmin/HeidiSQL.

## Estrutura do banco

```
users (1) ──< agendamentos >── (1) servicos
                   │
                   └── (N:1) pets >── (N:1) clientes
```

- `clientes`: nome, CPF (único), telefone, e-mail e endereço completo (CEP, logradouro, número, complemento, bairro, cidade, UF)
- `pets`: tutor (`cliente_id`), nome, espécie, raça, sexo, porte, nascimento, peso e observações
- `servicos`: nome (único), descrição, preço, duração em minutos e se está ativo
- `agendamentos`: pet, serviço, atendente (`user_id`), data/hora, valor, status (`agendado`, `concluido`, `cancelado`) e observações

As chaves estrangeiras usam `RESTRICT`. O sistema não permite excluir um cliente que tenha pets, nem um pet ou serviço que já apareça em agendamentos.

## Organização do código

```
app/Http/Controllers/
  Auth/LoginController.php   login e logout
  DashboardController.php    painel e resumo em JSON
  ClienteController.php      CRUD de clientes
  PetController.php          CRUD de pets
  ServicoController.php      CRUD de serviços
  AgendamentoController.php  CRUD da agenda e troca de status
app/Models/                  Cliente, Pet, Servico, Agendamento, User
database/migrations/         estrutura das tabelas
database/seeders/            dados de exemplo
resources/views/             telas em Blade
public/js/app.js             AJAX, máscaras e integração com o ViaCEP
public/css/app.css           identidade visual
```
