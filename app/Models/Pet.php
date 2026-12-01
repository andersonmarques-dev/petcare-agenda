<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pet extends Model
{
    protected $table = 'pets';

    protected $fillable = [
        'cliente_id', 'nome', 'especie', 'raca', 'sexo', 'porte', 'nascimento', 'peso', 'observacoes',
    ];

    protected $casts = [
        'nascimento' => 'date:Y-m-d',
        'peso' => 'decimal:2',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function agendamentos(): HasMany
    {
        return $this->hasMany(Agendamento::class);
    }
}
