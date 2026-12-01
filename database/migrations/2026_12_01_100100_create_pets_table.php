<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->restrictOnDelete();
            $table->string('nome', 60);
            $table->enum('especie', ['Cachorro', 'Gato', 'Ave', 'Roedor', 'Outro']);
            $table->string('raca', 60)->nullable();
            $table->enum('sexo', ['M', 'F']);
            $table->enum('porte', ['Pequeno', 'Médio', 'Grande']);
            $table->date('nascimento')->nullable();
            $table->decimal('peso', 5, 2)->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
