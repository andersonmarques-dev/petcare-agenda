<?php

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\Pet;
use App\Models\Servico;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AgendamentoController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if (! $request->wantsJson()) {
            return view('agendamentos.index', [
                'pets' => Pet::with('cliente:id,nome')->orderBy('nome')->get(['id', 'nome', 'cliente_id', 'especie']),
                'servicos' => Servico::where('ativo', true)->orderBy('nome')->get(['id', 'nome', 'preco', 'duracao_min']),
            ]);
        }

        $data = $request->query('data');
        $status = $request->query('status');

        $agendamentos = Agendamento::with(['pet.cliente:id,nome,telefone', 'servico:id,nome,duracao_min'])
            ->when($data, fn ($q) => $q->whereDate('data_hora', $data))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderBy('data_hora')
            ->get();

        return response()->json($agendamentos);
    }

    public function show(Agendamento $agendamento): JsonResponse
    {
        return response()->json($agendamento->load(['pet', 'servico']));
    }

    public function store(Request $request): JsonResponse
    {
        $dados = $this->validar($request);
        $dados['user_id'] = $request->user()->id;
        $dados['status'] = 'agendado';

        $agendamento = Agendamento::create($dados);

        return response()->json(['message' => 'Agendamento criado.', 'agendamento' => $agendamento], 201);
    }

    public function update(Request $request, Agendamento $agendamento): JsonResponse
    {
        $dados = $this->validar($request, $agendamento);
        $dados['status'] = $request->validate(['status' => ['required', Rule::in(Agendamento::STATUS)]])['status'];

        $agendamento->update($dados);

        return response()->json(['message' => 'Agendamento atualizado.', 'agendamento' => $agendamento]);
    }

    /**
     * Troca rápida de status (concluir / cancelar) direto da listagem.
     */
    public function status(Request $request, Agendamento $agendamento): JsonResponse
    {
        $dados = $request->validate(['status' => ['required', Rule::in(Agendamento::STATUS)]]);
        $agendamento->update($dados);

        return response()->json(['message' => 'Status alterado para '.$dados['status'].'.']);
    }

    public function destroy(Agendamento $agendamento): JsonResponse
    {
        $agendamento->delete();

        return response()->json(['message' => 'Agendamento excluído.']);
    }

    private function validar(Request $request, ?Agendamento $atual = null): array
    {
        $dados = $request->validate([
            'pet_id' => ['required', 'exists:pets,id'],
            'servico_id' => ['required', 'exists:servicos,id'],
            'data_hora' => ['required', 'date', $atual ? 'nullable' : 'after:now'],
            'valor' => ['required', 'numeric', 'min:0'],
            'observacoes' => ['nullable', 'string', 'max:255'],
        ], [
            'data_hora.after' => 'O agendamento precisa ser para uma data e hora futura.',
        ]);

        // Mesmo pet não pode ter dois atendimentos sobrepostos.
        $inicio = Carbon::parse($dados['data_hora']);
        $duracao = Servico::find($dados['servico_id'])->duracao_min;
        $fim = $inicio->copy()->addMinutes($duracao);

        $conflito = Agendamento::with('servico')
            ->where('pet_id', $dados['pet_id'])
            ->where('status', '!=', 'cancelado')
            ->when($atual, fn ($q) => $q->where('id', '!=', $atual->id))
            ->whereDate('data_hora', $inicio->toDateString())
            ->get()
            ->first(function ($a) use ($inicio, $fim) {
                $aFim = $a->data_hora->copy()->addMinutes($a->servico->duracao_min);

                return $inicio < $aFim && $fim > $a->data_hora;
            });

        if ($conflito) {
            throw ValidationException::withMessages([
                'data_hora' => 'Este pet já tem um atendimento às '.$conflito->data_hora->format('H:i').' neste dia.',
            ]);
        }

        return $dados;
    }
}
