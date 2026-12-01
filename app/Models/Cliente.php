<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $table = 'clientes';

    protected $fillable = [
        'nome', 'cpf', 'telefone', 'email',
        'cep', 'logradouro', 'numero', 'complemento', 'bairro', 'cidade', 'uf',
    ];

    public function pets(): HasMany
    {
        return $this->hasMany(Pet::class);
    }

    public function getEnderecoCompletoAttribute(): string
    {
        $endereco = "{$this->logradouro}, {$this->numero}";
        if ($this->complemento) {
            $endereco .= " ({$this->complemento})";
        }

        return "{$endereco} - {$this->bairro}, {$this->cidade}/{$this->uf}";
    }
}
