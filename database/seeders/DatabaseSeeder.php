<?php

namespace Database\Seeders;

use App\Models\Agendamento;
use App\Models\Cliente;
use App\Models\Pet;
use App\Models\Servico;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Anderson Marques',
            'email' => 'admin@petcare.com',
            'password' => Hash::make('petcare123'),
        ]);

        $servicos = collect([
            ['nome' => 'Banho', 'descricao' => 'Banho com shampoo neutro e secagem', 'preco' => 45, 'duracao_min' => 60],
            ['nome' => 'Tosa higiênica', 'descricao' => 'Tosa de patas, barriga e região íntima', 'preco' => 35, 'duracao_min' => 40],
            ['nome' => 'Banho e tosa', 'descricao' => 'Banho completo com tosa na máquina ou tesoura', 'preco' => 80, 'duracao_min' => 90],
            ['nome' => 'Consulta veterinária', 'descricao' => 'Avaliação clínica geral', 'preco' => 120, 'duracao_min' => 30],
            ['nome' => 'Vacina V10', 'descricao' => 'Aplicação da vacina polivalente', 'preco' => 90, 'duracao_min' => 15],
            ['nome' => 'Corte de unhas', 'descricao' => null, 'preco' => 20, 'duracao_min' => 15],
        ])->map(fn ($s) => Servico::create($s));

        $clientes = [
            ['Mariana Souza Lima', '123.456.789-09', '(38) 99812-4471', 'mariana.lima@email.com', '39400-001', 'Rua Doutor Santos', '215', 'Apto 302', 'Centro', [
                ['Thor', 'Cachorro', 'Golden Retriever', 'M', 'Grande', '2021-03-14', 32.5],
                ['Mel', 'Gato', 'SRD', 'F', 'Pequeno', '2022-08-02', 4.1],
            ]],
            ['Carlos Eduardo Pereira', '987.654.321-00', '(38) 98741-2290', 'carlos.ep@email.com', '39401-002', 'Avenida Cula Mangabeira', '1180', null, 'Santo Expedito', [
                ['Paçoca', 'Cachorro', 'Shih Tzu', 'F', 'Pequeno', '2020-11-20', 6.8],
            ]],
            ['Juliana Ferreira Alves', '456.789.123-45', '(38) 99155-0832', null, '39402-100', 'Rua Coronel Joaquim Costa', '47', 'Casa', 'Todos os Santos', [
                ['Bob', 'Cachorro', 'Vira-lata', 'M', 'Médio', '2019-05-09', 14.2],
                ['Kiwi', 'Ave', 'Calopsita', 'M', 'Pequeno', '2023-01-15', 0.1],
            ]],
            ['Rafael Gomes Ribeiro', '321.654.987-11', '(38) 98820-6619', 'rafael.ribeiro@email.com', '39404-010', 'Rua Padre Augusto', '902', null, 'Ibituruna', [
                ['Luna', 'Gato', 'Persa', 'F', 'Pequeno', '2021-09-30', 3.7],
            ]],
        ];

        $pets = collect();
        foreach ($clientes as [$nome, $cpf, $tel, $email, $cep, $rua, $num, $comp, $bairro, $animais]) {
            $cliente = Cliente::create([
                'nome' => $nome, 'cpf' => $cpf, 'telefone' => $tel, 'email' => $email,
                'cep' => $cep, 'logradouro' => $rua, 'numero' => $num, 'complemento' => $comp,
                'bairro' => $bairro, 'cidade' => 'Montes Claros', 'uf' => 'MG',
            ]);

            foreach ($animais as [$pNome, $especie, $raca, $sexo, $porte, $nasc, $peso]) {
                $pets->push(Pet::create([
                    'cliente_id' => $cliente->id, 'nome' => $pNome, 'especie' => $especie, 'raca' => $raca,
                    'sexo' => $sexo, 'porte' => $porte, 'nascimento' => $nasc, 'peso' => $peso,
                ]));
            }
        }

        // Agenda: alguns atendimentos de hoje, de ontem (concluídos) e dos próximos dias.
        $agenda = [
            [0, 'Banho e tosa', 0, '09:00', 'concluido'],
            [2, 'Banho', 0, '10:30', 'agendado'],
            [1, 'Corte de unhas', 0, '14:00', 'agendado'],
            [5, 'Consulta veterinária', 0, '16:30', 'agendado'],
            [3, 'Vacina V10', -1, '11:00', 'concluido'],
            [4, 'Tosa higiênica', -2, '15:00', 'concluido'],
            [0, 'Consulta veterinária', -3, '08:30', 'cancelado'],
            [2, 'Banho e tosa', 1, '09:30', 'agendado'],
            [4, 'Banho', 2, '13:00', 'agendado'],
        ];

        foreach ($agenda as [$petIdx, $servicoNome, $dias, $hora, $status]) {
            $servico = $servicos->firstWhere('nome', $servicoNome);
            Agendamento::create([
                'pet_id' => $pets[$petIdx]->id,
                'servico_id' => $servico->id,
                'user_id' => $admin->id,
                'data_hora' => now()->addDays($dias)->setTimeFromTimeString($hora),
                'valor' => $servico->preco,
                'status' => $status,
            ]);
        }
    }
}
