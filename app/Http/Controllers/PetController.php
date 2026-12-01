<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Pet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PetController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if (! $request->wantsJson()) {
            return view('pets.index', [
                'clientes' => Cliente::orderBy('nome')->get(['id', 'nome']),
            ]);
        }

        $busca = trim((string) $request->query('busca'));
        $especie = $request->query('especie');

        $pets = Pet::with('cliente:id,nome,telefone')
            ->when($busca, fn ($q) => $q->where(fn ($w) => $w
                ->where('nome', 'like', "%{$busca}%")
                ->orWhere('raca', 'like', "%{$busca}%")
                ->orWhereHas('cliente', fn ($c) => $c->where('nome', 'like', "%{$busca}%"))))
            ->when($especie, fn ($q) => $q->where('especie', $especie))
            ->orderBy('nome')
            ->get();

        return response()->json($pets);
    }

    public function show(Pet $pet): JsonResponse
    {
        return response()->json($pet->load('cliente:id,nome'));
    }

    public function store(Request $request): JsonResponse
    {
        $pet = Pet::create($this->validar($request));

        return response()->json(['message' => 'Pet cadastrado com sucesso.', 'pet' => $pet], 201);
    }

    public function update(Request $request, Pet $pet): JsonResponse
    {
        $pet->update($this->validar($request));

        return response()->json(['message' => 'Pet atualizado com sucesso.', 'pet' => $pet]);
    }

    public function destroy(Pet $pet): JsonResponse
    {
        if ($pet->agendamentos()->exists()) {
            return response()->json([
                'message' => 'Este pet possui agendamentos no histórico e não pode ser excluído.',
            ], 409);
        }

        $pet->delete();

        return response()->json(['message' => 'Pet excluído.']);
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'cliente_id' => ['required', 'exists:clientes,id'],
            'nome' => ['required', 'string', 'max:60'],
            'especie' => ['required', 'in:Cachorro,Gato,Ave,Roedor,Outro'],
            'raca' => ['nullable', 'string', 'max:60'],
            'sexo' => ['required', 'in:M,F'],
            'porte' => ['required', 'in:Pequeno,Médio,Grande'],
            'nascimento' => ['nullable', 'date', 'before_or_equal:today'],
            'peso' => ['nullable', 'numeric', 'min:0', 'max:200'],
            'observacoes' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
