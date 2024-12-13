<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transacciones', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion')->nullable();
            $table->decimal('monto', 10, 2);
            $table->unsignedBigInteger('cuenta_id');
            $table->unsignedBigInteger('categoria_id');
            $table->unsignedBigInteger('flujo_caja_diario_id')->nullable();
            $table->string('remitido_a');
            $table->boolean('estado')->default(true);
            $table->string('comprobante')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes('deleted_at', 0);

            $table->foreign('cuenta_id')->references('id')->on('cuentas');
            $table->foreign('categoria_id')->references('id')->on('categorias');
            $table->foreign('flujo_caja_diario_id')->references('id')->on('flujos_caja_diarios');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transacciones');
    }
};
