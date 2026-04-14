<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovimiento extends Model
{
    protected $fillable = [
        'producto_id',
        'cantidad_anterior',
        'cantidad_nueva',
        'diferencia',
        'tipo',
        'motivo',
        'usuario',
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}