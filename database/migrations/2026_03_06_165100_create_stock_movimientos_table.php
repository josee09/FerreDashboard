<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');
            $table->integer('cantidad_anterior');
            $table->integer('cantidad_nueva');
            $table->integer('diferencia');
            $table->enum('tipo', ['venta', 'ajuste', 'entrada']);
            $table->string('motivo')->nullable();
            $table->string('usuario');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movimientos');
    }
};