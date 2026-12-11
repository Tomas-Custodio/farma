<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produto extends Model
{
    protected $fillable = [

        'nome',
        'dosagem', /* miligramas */
        'categoria_id',
        'preco_venda',
        'stock_minimo',
    ];

    protected function casts(): array
    {
        return [
            'preco_venda' => 'decimal:2',
            'stock_minimo' => 'integer',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function lotes(): HasMany
    {
        return $this->hasMany(Lote::class);
    }

    public function itensEncomendados(): HasMany
    {
        return $this->hasMany(EncomendaItem::class);
    }

    public function itensCarrinho(): HasMany
    {
        return $this->hasMany(CarrinhoItem::class);
    }
}
