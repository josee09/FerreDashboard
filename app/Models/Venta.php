<?php

namespace App\Models;

use App\Models\Abono;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $fillable = [
        'total',
        'usuario',
        'tipo',
        'cliente_nombre',
        'cliente_telefono',
        'abono_inicial',
        'saldo_pendiente',
        'fecha_limite_pago',
        'estado_pago',
    ];

    protected $casts = [
        'fecha_limite_pago' => 'date',
    ];

    public function detalles()
    {
        return $this->hasMany(VentaDetalle::class);
    }

    public function abonos()
    {
        return $this->hasMany(Abono::class);
    }

    public function esCredito(): bool
    {
        return $this->tipo === 'credito';
    }

    public function estaVencida(): bool
    {
        return $this->esCredito()
            && $this->estado_pago === 'pendiente'
            && $this->fecha_limite_pago < now()->toDateString();
    }
}