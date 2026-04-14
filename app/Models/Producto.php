<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\StockMovimiento;

class Producto extends Model
{
    protected $fillable = [
        'nombre',
        'categoria',
        'precio',
        'stock',
        'descripcion',
    ];

    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }

    

public function movimientos()
{
    return $this->hasMany(StockMovimiento::class);
}
}