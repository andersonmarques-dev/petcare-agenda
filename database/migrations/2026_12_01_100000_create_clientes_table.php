<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 120);
            $table->string('cpf', 14)->unique();
            $table->string('telefone', 20);
            $table->string('email', 120)->nullable();
            $table->string('cep', 9);
            $table->string('logradouro', 150);
            $table->string('numero', 10);
            $table->string('complemento', 80)->nullable();
            $table->string('bairro', 80);
            $table->string('cidade', 80);
            $table->char('uf', 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
