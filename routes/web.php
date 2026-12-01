<?php

use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\ServicoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/resumo', [DashboardController::class, 'resumo'])->name('dashboard.resumo');

    Route::resource('clientes', ClienteController::class)->except(['create', 'edit']);
    Route::resource('pets', PetController::class)->except(['create', 'edit']);
    Route::resource('servicos', ServicoController::class)->except(['create', 'edit']);
    Route::resource('agendamentos', AgendamentoController::class)->except(['create', 'edit']);
    Route::patch('/agendamentos/{agendamento}/status', [AgendamentoController::class, 'status'])->name('agendamentos.status');
});
