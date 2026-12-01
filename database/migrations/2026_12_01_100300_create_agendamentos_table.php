<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agendamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pet_id')->constrained('pets')->restrictOnDelete();
            $table->foreignId('servico_id')->constrained('servicos')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->dateTime('data_hora');
            $table->decimal('valor', 8, 2);
            $table->enum('status', ['agendado', 'concluido', 'cancelado'])->default('agendado');
            $table->string('observacoes', 255)->nullable();
            $table->timestamps();

            $table->index('data_hora');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agendamentos');
    }
};
