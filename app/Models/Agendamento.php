<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Agendamento extends Model
{
    protected $table = 'agendamentos';

    public const STATUS = ['agendado', 'concluido', 'cancelado'];

    protected $fillable = ['pet_id', 'servico_id', 'user_id', 'data_hora', 'valor', 'status', 'observacoes'];

    protected $casts = [
        'data_hora' => 'datetime:Y-m-d H:i',
        'valor' => 'decimal:2',
    ];

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }

    public function servico(): BelongsTo
    {
        return $this->belongsTo(Servico::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
