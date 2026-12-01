<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if (! $request->wantsJson()) {
            return view('clientes.index');
        }

        $busca = trim((string) $request->query('busca'));

        $clientes = Cliente::withCount('pets')
            ->when($busca, fn ($q) => $q->where(fn ($w) => $w
                ->where('nome', 'like', "%{$busca}%")
                ->orWhere('cpf', 'like', "%{$busca}%")
                ->orWhere('cidade', 'like', "%{$busca}%")))
            ->orderBy('nome')
            ->get()
            ->map(fn ($c) => $c->append('endereco_completo'));

        return response()->json($clientes);
    }

    public function show(Cliente $cliente): JsonResponse
    {
        return response()->json($cliente->load('pets'));
    }

    public function store(Request $request): JsonResponse
    {
        $cliente = Cliente::create($this->validar($request));

        return response()->json(['message' => 'Cliente cadastrado com sucesso.', 'cliente' => $cliente], 201);
    }

    public function update(Request $request, Cliente $cliente): JsonResponse
    {
        $cliente->update($this->validar($request, $cliente));

        return response()->json(['message' => 'Cliente atualizado com sucesso.', 'cliente' => $cliente]);
    }

    public function destroy(Cliente $cliente): JsonResponse
    {
        if ($cliente->pets()->exists()) {
            return response()->json([
                'message' => 'Este cliente possui pets cadastrados. Exclua ou transfira os pets antes.',
            ], 409);
        }

        $cliente->delete();

        return response()->json(['message' => 'Cliente excluído.']);
    }

    private function validar(Request $request, ?Cliente $cliente = null): array
    {
        return $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'cpf' => ['required', 'regex:/^\d{3}\.\d{3}\.\d{3}-\d{2}$/', Rule::unique('clientes', 'cpf')->ignore($cliente)],
            'telefone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:120'],
            'cep' => ['required', 'regex:/^\d{5}-\d{3}$/'],
            'logradouro' => ['required', 'string', 'max:150'],
            'numero' => ['required', 'string', 'max:10'],
            'complemento' => ['nullable', 'string', 'max:80'],
            'bairro' => ['required', 'string', 'max:80'],
            'cidade' => ['required', 'string', 'max:80'],
            'uf' => ['required', 'string', 'size:2'],
        ]);
    }
}
