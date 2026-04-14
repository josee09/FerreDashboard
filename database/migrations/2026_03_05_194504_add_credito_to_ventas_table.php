<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->enum('tipo', ['contado', 'credito'])->default('contado')->after('usuario');
            $table->string('cliente_nombre')->nullable()->after('tipo');
            $table->string('cliente_telefono')->nullable()->after('cliente_nombre');
            $table->decimal('abono_inicial', 10, 2)->nullable()->after('cliente_telefono');
            $table->decimal('saldo_pendiente', 10, 2)->nullable()->after('abono_inicial');
            $table->date('fecha_limite_pago')->nullable()->after('saldo_pendiente');
            $table->enum('estado_pago', ['pendiente', 'pagado'])->default('pendiente')->after('fecha_limite_pago');
        });
    }

    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->dropColumn([
                'tipo', 'cliente_nombre', 'cliente_telefono',
                'abono_inicial', 'saldo_pendiente',
                'fecha_limite_pago', 'estado_pago'
            ]);
        });
    }
};