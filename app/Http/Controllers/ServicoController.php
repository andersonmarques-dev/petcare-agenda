<?php

namespace App\Http\Controllers;

use App\Models\Servico;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServicoController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if (! $request->wantsJson()) {
            return view('servicos.index');
        }

        return response()->json(
            Servico::withCount('agendamentos')->orderBy('nome')->get()
        );
    }

    public function show(Servico $servico): JsonResponse
    {
        return response()->json($servico);
    }

    public function store(Request $request): JsonResponse
    {
        $servico = Servico::create($this->validar($request));

        return response()->json(['message' => 'Serviço cadastrado com sucesso.', 'servico' => $servico], 201);
    }

    public function update(Request $request, Servico $servico): JsonResponse
    {
        $servico->update($this->validar($request, $servico));

        return response()->json(['message' => 'Serviço atualizado com sucesso.', 'servico' => $servico]);
    }

    public function destroy(Servico $servico): JsonResponse
    {
        if ($servico->agendamentos()->exists()) {
            return response()->json([
                'message' => 'Serviço já usado em agendamentos. Desative-o em vez de excluir.',
            ], 409);
        }

        $servico->delete();

        return response()->json(['message' => 'Serviço excluído.']);
    }

    private function validar(Request $request, ?Servico $servico = null): array
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:80', Rule::unique('servicos', 'nome')->ignore($servico)],
            'descricao' => ['nullable', 'string', 'max:255'],
            'preco' => ['required', 'numeric', 'min:0'],
            'duracao_min' => ['required', 'integer', 'min:5', 'max:480'],
        ]);
        $dados['ativo'] = $request->boolean('ativo');

        return $dados;
    }
}
