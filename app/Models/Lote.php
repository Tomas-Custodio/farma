<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lote extends Model
{
    protected $fillable = [
        
        'produto_id',
        'numero_lote',
        'data_fabrico',
        'data_validade',
        'quantidade_inicial',
        'quantidade_atual',
    ];

    protected function casts(): array
    {
        return [
            'data_fabrico' => 'date',
            'data_validade' => 'date',
            'quantidade_inicial' => 'integer',
            'quantidade_atual' => 'integer',
        ];
    }

    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class);
    }

    public function itensVenda(): HasMany
    {
        return $this->hasMany(VendaItem::class);
    }
}
