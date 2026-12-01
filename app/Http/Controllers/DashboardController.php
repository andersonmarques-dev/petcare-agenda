<?php

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\Cliente;
use App\Models\Pet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard');
    }

    public function resumo(Request $request): JsonResponse
    {
        $hoje = now()->toDateString();

        $agendaHoje = Agendamento::with(['pet.cliente', 'servico'])
            ->whereDate('data_hora', $hoje)
            ->orderBy('data_hora')
            ->get()
            ->map(fn ($a) => [
                'id' => $a->id,
                'hora' => $a->data_hora->format('H:i'),
                'pet' => $a->pet->nome,
                'especie' => $a->pet->especie,
                'tutor' => $a->pet->cliente->nome,
                'servico' => $a->servico->nome,
                'status' => $a->status,
            ]);

        return response()->json([
            'clientes' => Cliente::count(),
            'pets' => Pet::count(),
            'hoje' => $agendaHoje->where('status', '!=', 'cancelado')->count(),
            'faturamento_mes' => (float) Agendamento::where('status', 'concluido')
                ->whereYear('data_hora', now()->year)
                ->whereMonth('data_hora', now()->month)
                ->sum('valor'),
            'agenda' => $agendaHoje->values(),
        ]);
    }
}
